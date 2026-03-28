<?php

namespace App\Livewire\ProductManagement;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProductImageUpload extends Component
{
    use WithFileUploads, WithSweetAlert, WithTinyMCE;

    /**
     * Single-file upload slot. A dedicated property means updatedNewImage()
     * fires once per crop and appends to $previews rather than rebuilding it.
     */
    public $newImage = null;

    /**
     * Accumulated preview entries. Each entry:
     *
     *   'url'     => string       — data URI (before save) or Storage URL (after save)
     *   'tmp'     => string|null  — temp disk path, null after save()
     *   'path'    => string|null  — permanent disk path, set by save()
     *   'is_main' => 0|1
     *
     * Raw bytes are NEVER stored here — only small strings survive the
     * Livewire JSON round-trip without bloating the payload.
     */
    public array $previews = [];

    public int $mainIndex = 0;

    /**
     * The maximum number of images allowed for upload.
     */
    public int $maxImages = 10;

    /**
     * boot() runs on every Livewire request cycle, unlike mount() which only
     * runs on initial render. ImageManager is not serialisable so it must be
     * rebuilt here rather than kept as a property.
     */
    public function boot(): void
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    protected ImageManager $imageManager;

    // -------------------------------------------------------------------------
    // Upload lifecycle
    // -------------------------------------------------------------------------

    public function updatedNewImage(): void
    {
        \Log::debug('updatedNewImage called', [
            'newImage' => $this->newImage,
        ]);
        $this->validate([
            'newImage' => 'required|image|mimes:jpeg,png,webp|max:5120',
        ]);

        try {
            if (!$this->newImage) {
                \Log::error('No newImage received in updatedNewImage');
                $this->addError('newImage', 'No image received.');
                return;
            }
            $realPath = $this->newImage->getRealPath();
            \Log::debug('Processing image', ['realPath' => $realPath]);
            $encoded = $this->imageManager
                ->read($realPath)
                ->cover(800, 800)
                ->toWebp(82);

            $bytes = (string) $encoded;

            // Write to a private temp location — only the path goes into state.
            $tmpPath = 'tmp/product-uploads/' . uniqid('img_', true) . '.webp';
            Storage::put($tmpPath, $bytes);

            // base64 preview: one-way push to browser, never round-tripped back.
            $base64 = 'data:image/webp;base64,' . base64_encode($bytes);

            $this->previews[] = [
                'url'     => $base64,
                'tmp'     => $tmpPath,
                'path'    => null,
                'is_main' => count($this->previews) === 0 ? 1 : 0,
            ];
            \Log::debug('Image processed and preview added', ['tmpPath' => $tmpPath]);
$this->dispatch('image-upload-complete');
        } catch (\Throwable $e) {
             $this->dispatch('image-upload-error');
            \Log::error('Image processing failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->addError('newImage', 'Image processing failed: ' . $e->getMessage());
        } finally {
            // $this->newImage = null does NOT reliably reset a WithFileUploads
            // property. reset() clears Livewire's internal upload state too.
            $this->reset('newImage');
        }
    }

    // -------------------------------------------------------------------------
    // Preview management
    // -------------------------------------------------------------------------

    public function setMain(int $index): void
    {
        if (!isset($this->previews[$index])) {
            return;
        }

        foreach ($this->previews as $i => $_) {
            $this->previews[$i]['is_main'] = ($i === $index) ? 1 : 0;
        }

        $this->mainIndex = $index;
    }

    public function removeImage(int $index): void
    {
        if (!isset($this->previews[$index])) {
            return;
        }

        $entry = $this->previews[$index];

        // Clean up whichever file exists — temp before save, permanent after.
        if (!empty($entry['tmp'])) {
            Storage::delete($entry['tmp']);
        }
        if (!empty($entry['path'])) {
            Storage::delete($entry['path']);
        }

        unset($this->previews[$index]);
        $this->previews = array_values($this->previews);

        // Promote the first remaining image to main if needed.
        $hasMain = collect($this->previews)->contains('is_main', 1);
        if (!$hasMain && count($this->previews) > 0) {
            $this->previews[0]['is_main'] = 1;
            $this->mainIndex = 0;
        }
    }

    // -------------------------------------------------------------------------
    // Persist
    // -------------------------------------------------------------------------

public function save(): void
{
    if (empty($this->previews)) {
        $this->addError('newImage', 'Please upload at least one image.');
        return;
    }

    $safeTmpDir = storage_path('app/tmp/spatie-safe');

    // ✅ Create directory if it doesn't exist
    if (!is_dir($safeTmpDir)) {
        mkdir($safeTmpDir, 0777, true);
    }

    foreach ($this->previews as $i => $img) {
        if (empty($img['tmp']) || !Storage::exists($img['tmp'])) {
            continue;
        }

        // ✅ Use storage_path consistently — no mixed slashes
        $originalTmpPath = Storage::path($img['tmp']);
        $safeTmpPath     = $safeTmpDir . DIRECTORY_SEPARATOR . basename($img['tmp']);

        if (!file_exists($originalTmpPath)) {
            \Log::warning('Tmp file missing, skipping', ['path' => $originalTmpPath]);
            continue;
        }

        copy($originalTmpPath, $safeTmpPath);

        $this->product->addMedia($safeTmpPath)
            ->usingFileName(uniqid('product_', true) . '.webp')
            ->withCustomProperties([
                'is_main' => $img['is_main'] == 1,
            ])
            ->toMediaCollection('product_image');

        // Clean up the original tmp file
        Storage::delete($img['tmp']);

        $this->previews[$i]['tmp']  = null;
        $this->previews[$i]['path'] = 'spatie-managed';
    }

    session()->flash('message', 'Images saved successfully!');
}
    // -------------------------------------------------------------------------
    // Cleanup
    // -------------------------------------------------------------------------

    /**
     * Discard all temp files without saving. Call from a parent component's
     * cancel / navigate-away hook to avoid orphaned files on disk.
     */
    public function discardTempFiles(): void
    {
        foreach ($this->previews as $preview) {
            if (!empty($preview['tmp'])) {
                Storage::delete($preview['tmp']);
            }
        }

        $this->previews  = [];
        $this->mainIndex = 0;
    }

    // -------------------------------------------------------------------------
    // Render
    // -------------------------------------------------------------------------

    public function render()
    {
        return view('livewire.product-image-upload');
    }
}
