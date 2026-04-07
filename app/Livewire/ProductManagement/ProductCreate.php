<?php

namespace App\Livewire\ProductManagement;

use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Country;
use App\Models\ProductCategory;
use App\Models\ProductSpecification;
use App\Models\ProductGrade;
use App\Models\ProductVideo;
use App\Models\ProductVariation;
use App\Models\ProductVariationOption;
use App\Models\RattiCarat;

use Livewire\Attributes\On;
use Illuminate\Support\Facades\Storage;


class ProductCreate extends Component
{
    use WithSweetAlert, WithTinyMCE, WithFileUploads;

    /** Step Control */
    public $currentStep = 1;
    public $totalSteps = 6;

    public $name;
    public $slug;
    public $brand_id;
    public $origin;
    public $product_type = 'simple';
    public $short_description = '';
    public $long_description = '';
    public $product_grade_id;
    public $price = 0;
    public $discount_rate = 0;
    public $gst_rate = 0;

    public $discount_price = 0;
    public $gst_amount = 0;
    public $cgst = 0;
    public $sgst = 0;
    public $total_price = 0;


    public $stock = 0;
    public $sku;
    public $barcode;
    public $weight;
    public $dimensions;
    public $is_home = '0';
    public $is_special = '0';
    public $is_featured = '0';
    public $is_active = '0';
    public $is_visible = '1';
    public $selected_category = [];

    public $available_variables = [];
    public $video_links = [];

    public $images = [];       // uploaded files
    public $previews = [];     // preview data
    public $mainIndex = null;

    // Variation
    public $variations = [];
    public $showVariationInput = false;
    public $newVariationName = '';
    public $optionImage = null;

    public $ratti = 0;
    public $carat = 0;

    public $product_grades = [];
    public $countries = [];

    public function mount()
    {
        $this->available_variables = [
            [
                'title' => '',
                'description' => ''
            ]
        ];
        $this->video_links = $this->video_links ? $this->video_links : [''];
        $this->product_grades = ProductGrade::all();
        $this->countries = Country::where('is_visible', 1)->orderBy('name')->get();
    }

    public function updatedPrice()
    {
        $this->calculatePrice();
    }

    public function updatedDiscountRate()
    {
        $this->calculatePrice();
    }

    public function updatedGstRate()
    {
        $this->calculatePrice();
    }

    public function calculatePrice()
    {
        $price = (float) $this->price;
        $discountRate = (float) $this->discount_rate;
        $gstRate = (float) $this->gst_rate;

        // Discount
        $this->discount_price = ($price * $discountRate) / 100;
        $priceAfterDiscount = $price - $this->discount_price;

        // GST
        $this->gst_amount = ($priceAfterDiscount * $gstRate) / 100;

        // CGST & SGST
        $this->cgst = $this->gst_amount / 2;
        $this->sgst = $this->gst_amount / 2;

        // Total
        $this->total_price = round($priceAfterDiscount + $this->gst_amount, 2);
    }

    public function addVariable()
    {
        $this->available_variables[] = [
            'title' => '',
            'description' => ''
        ];
    }

    public function removeVariable($index)
    {
        unset($this->available_variables[$index]);
        $this->available_variables = array_values($this->available_variables);
    }

    public function addVideolinks()
    {
        $this->video_links[] = '';
    }

    public function removeVideolinks($index)
    {
        unset($this->video_links[$index]);
        $this->video_links = array_values($this->video_links);
    }

    // public function updatedImages()
    // {
    //     // Reset previews when new images are selected
    //     $this->previews = [];

    //     // Validate files as soon as they are selected
    //     $this->validate([
    //         'images.*' => [
    //             'required',
    //             'image',
    //             'mimes:jpg,jpeg,png,webp',
    //             'max:5120',
    //             //'dimensions:min_width=130,min_height=100,max_width=1500,max_height=1200',
    //         ],
    //     ]);

    //     foreach ($this->images as $image) {
    //         $this->previews[] = [
    //             'file' => $image,
    //             'is_main' => false,
    //         ];
    //     }

    //     // set first image as main automatically
    //     if ($this->mainIndex === null && count($this->previews)) {
    //         $this->setMain(0);
    //     }
    // }

    // public function setMain($index)
    // {
    //     foreach ($this->previews as $key => $preview) {
    //         $this->previews[$key]['is_main'] = false;
    //     }

    //     $this->previews[$index]['is_main'] = true;
    //     $this->mainIndex = $index;
    // }

    // public function removeImage($index)
    // {
    //     unset($this->previews[$index]);
    //     unset($this->images[$index]);

    //     $this->previews = array_values($this->previews);
    //     $this->images = array_values($this->images);

    //     if ($this->mainIndex === $index) {
    //         $this->mainIndex = null;
    //         if (count($this->previews)) {
    //             $this->setMain(0);
    //         }
    //     }
    // }

    public $manual_price_mode = false;


    public function updatedRatti($value)
    {
        if (!$value || $value <= 0) {
            $this->carat = 0;
            $this->price = 0;
            $this->calculatePrice();
            return;
        }

        $numericValue = (float) $value;
        // Only use the helper for price, and use the same conversion logic as updatedCarat
        $rattiPrice = getFirstRattiPriceFromCategories($this->selected_category, (int) $this->product_grade_id);
        $this->price = $rattiPrice ? round($numericValue * $rattiPrice, 2) : 0;

        $conversionRatio = $this->resolveRattiCaratRatio();
        $this->carat = $conversionRatio ? round($numericValue * $conversionRatio, 3) : $this->carat;
        $this->calculatePrice();
    }

    public function updatedCarat($value)
    {
        if (!$value || $value <= 0) {
            $this->ratti = 0;
            $this->price = 0;
            $this->calculatePrice();
            return;
        }

        $numericValue = (float) $value;
        // Only use the helper for price, and use the same conversion logic as before
        $caratPrice = getFirstCaratPriceFromCategories($this->selected_category, (int) $this->product_grade_id);
        $this->price = $caratPrice ? round($numericValue * $caratPrice, 2) : 0;

        $conversionRatio = $this->resolveRattiCaratRatio();
        $this->ratti = $conversionRatio ? round($numericValue / $conversionRatio, 3) : $this->ratti;
        $this->calculatePrice();
    }

    protected function resolveRattiCaratRatio(): ?float
    {
        $conversion = null;

        if (! empty($this->selected_category)) {
            $conversion = RattiCarat::whereIn('category_id', array_filter($this->selected_category))
                ->where('ratti', '>', 0)
                ->where('carat', '>', 0)
                ->first();
        }

        if (! $conversion) {
            $conversion = RattiCarat::where('ratti', '>', 0)
                ->where('carat', '>', 0)
                ->first();
        }

        if (! $conversion) {
            return null;
        }

        return round(((float) $conversion->carat) / ((float) $conversion->ratti), 6);
    }

    /**
     * Category tree selection helpers
     */

    public function toggleCategory(int $categoryId): void
    {
        $category = Category::find($categoryId);

        if (! $category) {
            return;
        }

        if (in_array($categoryId, $this->selected_category)) {
            $this->unselectCategoryWithDescendants($category);
        } else {
            $this->selectCategoryWithAncestorsAndDescendants($category);
        }

        $this->selected_category = array_values(array_unique($this->selected_category));
    }

    protected function selectCategoryWithAncestorsAndDescendants(Category $category): void
    {
        $idsToAdd = [$category->id];

        // Add ancestors (upwards)
        $current = $category->parent;
        while ($current) {
            $idsToAdd[] = $current->id;
            $current = $current->parent;
        }

        // Add descendants (downwards, up to 3 levels total)
        $idsToAdd = array_merge($idsToAdd, $this->getDescendantIds($category));

        $this->selected_category = array_merge($this->selected_category, $idsToAdd);
    }

    protected function unselectCategoryWithDescendants(Category $category): void
    {
        $idsToRemove = [$category->id];
        $idsToRemove = array_merge($idsToRemove, $this->getDescendantIds($category));

        $this->selected_category = array_values(array_diff($this->selected_category, $idsToRemove));

        // Clean up ancestors: if an ancestor has no selected descendants, unselect it too
        $current = $category->parent;
        while ($current) {
            if (! $this->hasSelectedDescendant($current)) {
                $this->selected_category = array_values(array_diff($this->selected_category, [$current->id]));
            }
            $current = $current->parent;
        }
    }

    protected function getDescendantIds(Category $category): array
    {
        $ids = [];

        $children = $category->children()->where('is_visible', 1)->get();
        foreach ($children as $child) {
            $ids[] = $child->id;

            $grandChildren = $child->children()->where('is_visible', 1)->get();
            foreach ($grandChildren as $grandChild) {
                $ids[] = $grandChild->id;
            }
        }

        return $ids;
    }

    protected function hasSelectedDescendant(Category $category): bool
    {
        $descendantIds = $this->getDescendantIds($category);

        return count(array_intersect($this->selected_category, $descendantIds)) > 0;
    }

    /** Step Validation */
    protected function stepRules()
    {
        // dd($this->all());
        return match ($this->currentStep) {
            1 => [
                'name' => 'required',
                'brand_id' => 'nullable',
                'origin' => 'nullable|exists:countries,id',
                'product_grade_id' => 'nullable|exists:product_grades,id',
                'selected_category' => 'required|array|min:1',
                'selected_category.*' => 'exists:categories,id',
                'product_type' => 'required',
                'is_special' => 'required',
                'is_featured' => 'required',
                'is_home' => 'required',
                'is_visible' => 'required',
            ],
            2 => [
                'price'     => 'nullable',
                'discount_rate' => 'nullable',
                'gst_rate'   => 'nullable',
                'total_price'   => 'nullable',
            ],
            3 => [
                'available_variables.*.title' => 'nullable|string|max:100',
                'available_variables.*.description' => 'nullable|string|max:255',
            ],
            4 => [
                'video_links.*' => 'nullable|string|max:100'
            ],
            5 => [
                'sku' => 'required',
                'stock' => 'required',
            ],
            6 => [
                // 'images' => 'required|array|min:1',
                // 'images.*' => [
                //     'required',
                //     'image',
                //     'mimes:jpg,jpeg,png,webp',
                //     'max:5120',
                  // 'dimensions:min_width=1300,min_height=1000,max_width=1500,max_height=1200',
                ],
            // ],
        };
    }

    public function nextStep()
    {
        $this->validate($this->stepRules());
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public $pendingSave = false;
    public $pendingPreviews = null;

    #[On('imagesReadyForCreate')]
    public function setUploadedImages($previews)
    {
        $this->pendingPreviews = $previews;
        if ($this->pendingSave) {
            $this->doSave();
        }
    }

    public function save()
    {
        // Ask child to emit previews, then wait for event
        $this->pendingSave = true;
        $this->dispatch('emitImagesForCreate');
    }

    public function doSave()
    {
         $this->pendingSave = false;

        if($this->product_type == 'attribute'){
            $this->price = 0;
            $this->discount_rate = 0;
            $this->gst_rate = 0;
            $this->discount_price = 0;
            $this->gst_amount = 0;
            $this->total_price = 0;
        }
       foreach (range(1, 5) as $step) {
        $savedStep = $this->currentStep;
        $this->currentStep = $step;
        $this->validate($this->stepRules());
        $this->currentStep = $savedStep;
    }

        $product = new Product();
        $product->name = $this->name;
        $product->slug = createSlug($this->name, Product::class);
        $product->brand_id = $this->brand_id;
        $product->origin = $this->origin;
        $product->product_grade_id = $this->product_grade_id;
        $product->product_type = $this->product_type ?? 'simple';
        $product->ratti = $this->ratti;
        $product->carat = $this->carat;
        $product->sort_description = $this->short_description;
        $product->long_description = $this->long_description;
        $product->price = $this->price;
        $product->product_price =$this->price;
        $product->discount_rate = $this->discount_rate;
        $product->discount_price = $this->discount_price;
        $product->gst_rate = $this->gst_rate;
        $product->gst_amount = $this->gst_amount;
        $product->total_price = $this->total_price;
        $product->is_special = $this->is_special;
        $product->is_home = $this->is_home;
        $product->is_featured = $this->is_featured;
        $product->is_visible = $this->is_visible;
        $product->sku = $this->sku;
        $product->stock = $this->stock ?? 0;
        $product->save();

        if($this->selected_category){
            foreach($this->selected_category as $value){
                $proCate = new ProductCategory();
                $proCate->product_id = $product->id;
                $proCate->category_id = $value;
                $proCate->save();
            }
        }

        if($this->available_variables){
            foreach($this->available_variables as $value){
                $spec = new ProductSpecification();
                $spec->product_id = $product->id;
                $spec->title = $value['title'];
                $spec->description = $value['description'];
                $spec->save();
            }
        }

        if($this->video_links){
            foreach($this->video_links as $value){
                $pv = new ProductVideo();
                $pv->product_id = $product->id;
                $pv->video_link = $value;
                $pv->is_visible = 1;
                $pv->save();
            }
        }

        // Use pendingPreviews for images
        $previews = $this->pendingPreviews ?? [];
        $safeTmpDir = storage_path('app'.DIRECTORY_SEPARATOR.'tmp'.DIRECTORY_SEPARATOR.'spatie-safe');
        if (!is_dir($safeTmpDir)) {
            mkdir($safeTmpDir, 0777, true);
        }
        foreach ($previews as $i => $img) {
            if (empty($img['tmp']) || ! Storage::exists($img['tmp'])) {
                continue;
            }
            $originalPath = Storage::path($img['tmp']);
            if (!file_exists($originalPath)) {
                Log::warning('ProductCreate: Tmp file missing', ['path' => $originalPath]);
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
            $previews[$i]['tmp'] = null;
        }
        $this->pendingPreviews = null;

        if($this->product_type == 'attribute')
        {
            if($this->variations){
                foreach($this->variations as $value){

                    $variation = new ProductVariation();
                    $variation->product_id = $product->id;
                    $variation->name = $value['name'];
                    $variation->save();

                    if($value['options']){
                        foreach($value['options'] as $option){
                            $op = new ProductVariationOption();
                            $op->variation_id = $variation->id;
                            $op->variation_type =  $option['type'];
                            $op->variation_name =  $option['name'];
                            if ($option['value'] instanceof TemporaryUploadedFile) {
                                $op->value = $option['value'];
                            } else {
                                $op->value = $option['value'];
                            }
                            $op->price = $option['price'];
                            $op->stock = $option['stock'];
                            $op->save();

                            if ($option['value'] instanceof TemporaryUploadedFile) {
                                $op->addMedia($option['value']->getRealPath())
                                    ->usingFileName($option['value']->getClientOriginalName())
                                    ->toMediaCollection('variation_options_image');
                            }
                        }
                    }
                }
            }
        }

        $this->toast('Success', 'Product created successfully!', 'success');
        $this->reset();
        $this->currentStep = 1;
    }

    public function render()
    {
        // Load visible root categories with their children up to 3 levels
        $categorys = Category::where('is_visible', 1)
            ->whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->where('is_visible', 1)
                    ->with(['children' => function ($childQuery) {
                        $childQuery->where('is_visible', 1);
                    }]);
            }])
            ->get();

        $brands = Brand::where('is_visible', 1)->get();

        return view('livewire.product-management.create', [
            'categorys' => $categorys,
            'brands' => $brands,
            'countries' => $this->countries,
            'product_grades' => $this->product_grades,
        ]);
    }
}
