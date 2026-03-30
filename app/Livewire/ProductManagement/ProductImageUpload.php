<?php

namespace App\Livewire\ProductManagement;

use App\Models\Product;
use App\Services\ImageService;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;

class ProductImageUpload extends Component
{
    use WithFileUploads, WithSweetAlert, WithTinyMCE;
    public $productId = null; // nullable for create

    public $newImage = null;
    public array $previews = [];
    public array $existingPreviews = [];
    public int $mainIndex = 0;
    public int $maxImages = 10;
    protected ImageService $imageService;

    // boot() runs on every Livewire request — inject here, not mount()
    public function boot(ImageService $imageService): void
    {
        $this->imageService = $imageService;
    }

    public function mount($productId = null): void
    {
        $this->productId = $productId;
        if ($this->productId) {
            $this->loadExistingImages();
        }
    }

    protected function loadExistingImages(): void
    {
        if (!$this->productId) return;
        $this->existingPreviews = Product::findOrFail($this->productId)
            ->getMedia('product_image')
            ->map(fn ($m) => [
                'id' => $m->id,
                'url' => $m->getUrl(),
                'is_main' => (bool) $m->getCustomProperty('is_main'),
            ])
            ->toArray();
    }

    // -------------------------------------------------------------------------
    // Upload lifecycle
    // -------------------------------------------------------------------------

    public function updatedNewImage(): void
    {
        $this->validate([
            'newImage' => 'required|image|mimes:jpeg,png,webp|max:5120',
        ]);

        try {
            $realPath = $this->newImage->getRealPath();

            // ✅ Use ImageService — 960x600 WebP for the preview/save
            $bytes = $this->imageService->resize($realPath, 960, 600);

            $tmpPath = 'tmp/product-uploads/'.uniqid('img_', true).'.webp';
            Storage::put($tmpPath, $bytes);

            $this->previews[] = [
                'url' => 'data:image/webp;base64,'.base64_encode($bytes),
                'tmp' => $tmpPath,
                'is_main' => count($this->previews) === 0 ? 1 : 0,
            ];

            $this->dispatch('image-upload-complete');

        } catch (\Throwable $e) {
            Log::error('Image processing failed', ['error' => $e->getMessage()]);
            $this->addError('newImage', 'Image processing failed: '.$e->getMessage());
            $this->dispatch('image-upload-error');
        } finally {
            $this->reset('newImage');
        }
    }

    // -------------------------------------------------------------------------
    // Preview management
    // -------------------------------------------------------------------------

    public function setMain(int $index): void
    {
        if (! isset($this->previews[$index])) {
            return;
        }
        foreach ($this->previews as $i => $_) {
            $this->previews[$i]['is_main'] = ($i === $index) ? 1 : 0;
        }
        $this->mainIndex = $index;

        $this->toast('Success', 'Main image updated successfully', 'success');

    }

    public function removeImage(int $index): void
    {
        if (! isset($this->previews[$index])) {
            return;
        }
        if (! empty($this->previews[$index]['tmp'])) {
            Storage::delete($this->previews[$index]['tmp']);
        }
        unset($this->previews[$index]);
        $this->previews = array_values($this->previews);

        $hasMain = collect($this->previews)->contains('is_main', 1);
        if (! $hasMain && count($this->previews) > 0) {
            $this->previews[0]['is_main'] = 1;
            $this->mainIndex = 0;
        }

        $this->toast('Success', 'Image removed successfully', 'success');

    }

    // -------------------------------------------------------------------------
    // Existing image management
    // -------------------------------------------------------------------------

    public function setMainExisting(int $mediaId): void
    {
        if (!$this->productId) return;
        Product::findOrFail($this->productId)
            ->getMedia('product_image')
            ->each(function ($media) use ($mediaId) {
                $media->setCustomProperty('is_main', $media->id === $mediaId);
                $media->save();
            });
        $this->loadExistingImages();
        $this->toast('Success', 'Main image updated successfully', 'success');
    }

    public function removeExistingImage(int $mediaId): void
    {
        if (!$this->productId) return;
        Product::findOrFail($this->productId)
            ->getMedia('product_image')
            ->firstWhere('id', $mediaId)
            ?->delete();
        $this->loadExistingImages();
        $this->toast('Success', 'Image removed successfully', 'success');
    }

    // -------------------------------------------------------------------------
    // Persist
    // -------------------------------------------------------------------------

    #[On('emitImagesForCreate')]
    public function emitImagesForCreate()
    {
        $this->dispatch('imagesReadyForCreate', previews: $this->previews);
    }

    public function save(): void
    {
        if (empty($this->previews)) {
            $this->addError('newImage', 'Please upload at least one image.');
            return;
        }

        if ($this->productId) {
            // Edit mode: save to product
            $product = Product::findOrFail($this->productId);
            $safeTmpDir = storage_path('app'.DIRECTORY_SEPARATOR.'tmp'.DIRECTORY_SEPARATOR.'spatie-safe');
            if (! is_dir($safeTmpDir)) {
                mkdir($safeTmpDir, 0777, true);
            }
            foreach ($this->previews as $i => $img) {
                if (empty($img['tmp']) || ! Storage::exists($img['tmp'])) {
                    continue;
                }
                $originalPath = Storage::path($img['tmp']);
                if (! file_exists($originalPath)) {
                    Log::warning('Tmp file missing', ['path' => $originalPath]);
                    continue;
                }
                $filename = uniqid('product_', true).'.webp';
                $safePath = $safeTmpDir.DIRECTORY_SEPARATOR.$filename;
                copy($originalPath, $safePath);
                $product->addMedia($safePath)
                    ->usingFileName($filename)
                    ->withCustomProperties(['is_main' => $img['is_main'] == 1])
                    ->toMediaCollection('product_image');
                Storage::delete($img['tmp']);
                $this->previews[$i]['tmp'] = null;
            }
            $this->previews = [];
            $this->loadExistingImages();
            $this->toast('Success', 'Images saved successfully', 'success');
        }
    }

    public function discardTempFiles(): void
    {
        foreach ($this->previews as $preview) {
            if (! empty($preview['tmp'])) {
                Storage::delete($preview['tmp']);
            }
        }
        $this->previews = [];
        $this->mainIndex = 0;
    }

    public function render()
    {
        return view('livewire.product-image-upload');
    }
}
