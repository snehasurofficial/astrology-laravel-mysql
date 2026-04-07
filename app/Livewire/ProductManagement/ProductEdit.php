<?php

namespace App\Livewire\ProductManagement;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Country;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSpecification;
use App\Models\ProductVariation;
use App\Models\ProductVariationOption;
use App\Models\ProductVideo;
use App\Models\RattiCarat;
use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;
use Illuminate\Http\UploadedFile;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Spatie\MediaLibrary\MediaCollections\Models\Media;



class ProductEdit extends Component
{
    /**
     * @var \Intervention\Image\ImageManager
     */
    protected $imageService;

    use WithFileUploads, WithSweetAlert, WithTinyMCE;

    private $lastUpdated = null;

    public $currentStep = 1;

    public $totalSteps = 6;

    public $productId;

    public $product;

    public $product_grade_id;

    public $product_grades = [];

    public $name;

    public $slug;

    public $brand_id;

    public $origin;

    public $product_type = 'simple';

    public $sort_description = '';

    public $long_description = '';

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

    public $existingImages = [];

    // Variation
    public $variations = [];

    public $showVariationInput = false;

    public $newVariationName = '';

    public $optionImage = null;

    public $categorys = [];

    public $brands = [];

    public $countries = [];

    public $deletedVariations = [];

    public $deletedOptions = [];

    public $ratti;

    public $carat;

    public $main_id = 0;

    public function mount($id)
    {
        $this->imageService = new ImageManager(new Driver);
        $this->productId = $id;
        $this->product = Product::findOrFail($id);

        $this->fill([
            'name' => $this->product->name,
            'brand_id' => $this->product->brand_id,
            'origin' => $this->product->origin,
            'product_grade_id' => $this->product->product_grade_id,
            'product_type' => $this->product->product_type,
            'ratti' => (float) $this->product->ratti,
            'carat' => $this->product->carat,
            'sort_description' => $this->product->sort_description,
            'long_description' => $this->product->long_description,
            'price' => $this->product->price,
            'product_price' => $this->product->product_price,
            'discount_rate' => $this->product->discount_rate,
            'discount_price' => $this->product->discount_price,
            'gst_rate' => $this->product->gst_rate,
            'gst_amount' => $this->product->gst_amount,
            'total_price' => $this->product->total_price,
            'is_special' => $this->product->is_special,
            'is_home' => $this->product->is_home,
            'is_featured' => $this->product->is_featured,
            'is_visible' => $this->product->is_visible,
            'sku' => $this->product->sku,
            'stock' => $this->product->stock,
        ]);

        // Initialize tax breakdown fields based on current price/discount/GST
        $this->calculatePrice();
        $this->product_grades = \App\Models\ProductGrade::all();

        $this->categorys = Category::where('is_visible', 1)
            ->whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->where('is_visible', 1)
                    ->with(['children' => function ($childQuery) {
                        $childQuery->where('is_visible', 1);
                    }]);
            }])
            ->get();
        $this->brands = Brand::where('is_visible', 1)->get();
        $this->countries = Country::where('is_visible', 1)->orderBy('name')->get();

        $this->selected_category = $this->product->categories()->pluck('categories.id')->toArray();

        $this->available_variables = $this->product->specifications
            ->map(function ($spec) {
                return [
                    'id' => $spec->id,
                    'title' => $spec->title,
                    'description' => $spec->description,
                ];
            })
            ->toArray();

        if (empty($this->available_variables)) {
            $this->available_variables = [
                ['title' => '', 'description' => ''],
            ];
        }

        $this->video_links = $this->product->video->pluck('video_link')->toArray();
        if (empty($this->video_links)) {
            $this->video_links = [''];
        }

        $this->existingImages = $this->product
            ->getMedia('product_image')
            ->map(function ($media) {
                return [
                    'id' => $media->id,
                    'url' => $media->getUrl(),
                    'is_main' => (bool) $media->getCustomProperty('is_main'),
                ];
            })
            ->toArray();

        $this->variations = [];

        if ($this->product->product_type === 'attribute') {
            foreach ($this->product->variations as $variation) {
                $this->variations[] = [
                    'id' => $variation->id,
                    'name' => $variation->name,
                    'show_option_form' => false,
                    'new_option' => [
                        'type' => 'text',
                        'name' => '',
                        'value' => '',
                        'price' => '',
                        'stock' => '',
                    ],
                    'options' => $variation->options->map(function ($option) {
                        return [
                            'id' => $option->id,
                            'type' => $option->variation_type,
                            'name' => $option->variation_name,
                            'value' => $option->variation_type === 'image'
                                ? $option->getFirstMediaUrl('variation_options_image')
                                : $option->value,
                            'price' => $option->price,
                            'stock' => $option->stock,
                        ];
                    })->toArray(),
                ];
            }
        }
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
        $this->cgst = ($priceAfterDiscount * ($gstRate / 2)) / 100;
        $this->sgst = ($priceAfterDiscount * ($gstRate / 2)) / 100;

        // Total
        $this->total_price = round($priceAfterDiscount + $this->gst_amount, 2);
        // dd($this->gst_amount);
    }

    public function addVariable()
    {
        $this->available_variables[] = [
            'title' => '',
            'description' => '',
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

        if (count($this->video_links) === 0) {
            $this->video_links[] = '';
        }
    }


// public function updatedImages()
// {
//     $this->validate([
//         'images.*' => 'image|max:5120',
//     ]);

//     $this->previews = [];

//     foreach ($this->images as $index => $file) {
//         try {
//             $image = $this->imageService
//                 ->read($file->getRealPath())

//                 // ✅ Resize
//                 ->resize(800, 800)

//                 // ✅ Convert + Compress
//                 ->toWebp(80);

//             // ✅ Base64 preview
//             $base64 = 'data:image/webp;base64,' . base64_encode($image);

//         } catch (\Exception $e) {
//             $this->addError("images.$index", 'Image processing failed');
//             continue;
//         }

//         $this->previews[] = [
//             'file' => $file,
//             'processed' => $image, // store processed version
//             'url' => $base64,
//             'is_main' => ($index === $this->mainIndex) ? 1 : 0,
//         ];
//     }

//     if (!collect($this->previews)->where('is_main', 1)->count() && count($this->previews)) {
//         $this->previews[0]['is_main'] = 1;
//         $this->mainIndex = 0;
//     }
// }
    // public function updatedImages()
    // {
    //     $this->validate([
    //         'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
    //     ]);

    //     if (! $this->imageService) {
    //         $this->imageService = new \Intervention\Image\ImageManager(
    //             new \Intervention\Image\Drivers\Gd\Driver
    //         );
    //     }

    //     $this->previews = [];

    //     foreach ($this->images as $index => $file) {
    //         try {
    //             $image = $this->imageService
    //                 ->read($file->getRealPath())
    //                 ->toWebp(90);

    //             // ✅ Convert to base64 for preview
    //             $base64 = 'data:image/webp;base64,'.base64_encode($image);

    //         } catch (\Exception $e) {
    //             $this->addError("images.$index", 'Image processing failed');

    //             continue;
    //         }

    //         $this->previews[] = [
    //             'file' => $file, // keep original
    //             'url' => $base64, // ✅ preview works always
    //             'is_main' => ($index === $this->mainIndex) ? 1 : 0,
    //         ];
    //     }

    //     if (! collect($this->previews)->where('is_main', 1)->count() && count($this->previews)) {
    //         $this->previews[0]['is_main'] = 1;
    //         $this->mainIndex = 0;
    //     }
    // }
    // public function updatedImages()
    //     {
    //         $this->validate([
    //             'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
    //         ]);

    //         // Ensure imageService is always initialized
    //         if (!$this->imageService) {
    //             $this->imageService = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
    //         }

    //         $this->previews = [];

    //         foreach ($this->images as $index => $file) {
    //             try {
    //                 // Convert to webp using Intervention Image v3 (use read instead of make)
    //                 $image = $this->imageService->read($file->getRealPath())->toWebp(90);
    //                 $path = sys_get_temp_dir() . '/' . uniqid() . '.webp';
    //                 file_put_contents($path, $image);

    //                 $resizedFile = new UploadedFile(
    //                     $path,
    //                     $file->getClientOriginalName(),
    //                     'image/webp',
    //                     null,
    //                     true
    //                 );

    //             } catch (\Exception $e) {
    //                 $this->addError("images.$index", 'Image processing failed');
    //                 continue;
    //             }

    //             $this->previews[] = [
    //                 'file' => $resizedFile,
    //                 'url' => $file->temporaryUrl(),
    //                 'is_main' => ($index === $this->mainIndex) ? 1 : 0,
    //             ];
    //         }

    //         if (!collect($this->previews)->where('is_main', 1)->count() && count($this->previews)) {
    //             $this->previews[0]['is_main'] = 1;
    //             $this->mainIndex = 0;
    //         }
    //     }
    // public function updatedImages()
    // {
    //     // Validate each image as soon as it's uploaded
    //     $rules = [
    //         'images' => 'nullable|array|min:1',
    //         'images.*' => [
    //             'required',
    //             'image',
    //             'mimes:jpg,jpeg,png,webp',
    //             'max:5120',
    //             // No strict dimensions validation
    //         ],
    //     ];
    //     try {
    //         $this->validate($rules);
    //     } catch (\Illuminate\Validation\ValidationException $e) {
    //         // Show all errors for each image
    //         $errors = $e->validator->errors()->getMessages();
    //         foreach ($errors as $key => $messages) {
    //             foreach ($messages as $message) {
    //                 $this->addError($key, $message);
    //             }
    //         }
    //         // Optionally, clear previews for invalid upload
    //         $this->previews = [];
    //         return;
    //     }

    //     $mainIndex = $this->mainIndex;
    //     $this->previews = [];
    //     foreach ($this->images as $index => $file) {
    //         // Resize image to 960x600 using Intervention Image
    //         $resizedPath = null;
    //         try {
    //             $image = Image::make($file->getRealPath())
    //                 ->resize(960, 600, function ($constraint) {
    //                     $constraint->upsize();
    //                 })
    //                 ->encode($file->getClientOriginalExtension());
    //             $tmpName = uniqid('resized_', true) . '.' . $file->getClientOriginalExtension();
    //             $resizedPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $tmpName;
    //             file_put_contents($resizedPath, $image);
    //             // Create a new UploadedFile instance for the resized image
    //             $resizedFile = new UploadedFile(
    //                 $resizedPath,
    //                 $file->getClientOriginalName(),
    //                 $file->getMimeType(),
    //                 null,
    //                 true
    //             );
    //         } catch (\Exception $e) {
    //             $this->addError('images.' . $index, 'Failed to resize image: ' . $e->getMessage());
    //             continue;
    //         }
    //         // Use Livewire's temporaryUrl for preview (original file, since temp file is not managed by Livewire)
    //         $url = $file->temporaryUrl();
    //         $this->previews[] = [
    //             'file' => $resizedFile ?? $file,
    //             'url'  => $url,
    //             'is_main' => ($index === $mainIndex) ? 1 : 0,
    //         ];
    //     }
    //     // Enforce only one main image
    //     $mainCount = 0;
    //     foreach ($this->previews as $key => $preview) {
    //         if ($preview['is_main'] == 1) {
    //             $mainCount++;
    //             if ($mainCount > 1) {
    //                 $this->previews[$key]['is_main'] = 0;
    //             }
    //         }
    //     }
    //     // If no main image, set first as main
    //     if ($mainCount == 0 && count($this->previews)) {
    //         $this->previews[0]['is_main'] = 1;
    //         $this->mainIndex = 0;
    //     }
    // }

    public function setMain($index)
    {
        foreach ($this->previews as $key => $preview) {
            $this->previews[$key]['is_main'] = 0;
        }
        $this->previews[$index]['is_main'] = 1;
        $this->mainIndex = $index;
    }

    public function removeImage($index)
    {
        unset($this->previews[$index]);
        unset($this->images[$index]);

        $this->previews = array_values($this->previews);
        $this->images = array_values($this->images);

        if ($this->mainIndex === $index) {
            $this->mainIndex = null;
            if (count($this->previews)) {
                $this->setMain(0);
            }
        }
    }

    public function setMainExisting($mediaId)
    {
        $this->product->getMedia('product_image')->each(function ($media) {
            $media->setCustomProperty('is_main', false);
            $media->save();
        });

        $media = Media::findOrFail($mediaId);
        $media->setCustomProperty('is_main', true);
        $media->save();

        $this->existingImages = $this->product
            ->getMedia('product_image')
            ->map(function ($media) {
                return [
                    'id' => $media->id,
                    'url' => $media->getUrl(),
                    'is_main' => (bool) $media->getCustomProperty('is_main'),
                ];
            })
            ->toArray();
        $this->main_id = $media->id;
        $this->toast('Success', 'Main image updated successfully', 'success');
    }

    public function removeExistingImage($mediaId)
    {
        Media::where('id', $mediaId)->delete();

        $this->existingImages = array_values(
            array_filter($this->existingImages, fn ($img) => $img['id'] != $mediaId)
        );
    }

    // variation
    public function showVariationForm()
    {
        $this->showVariationInput = true;
    }

    public function saveVariation()
    {
        $this->validate([
            'newVariationName' => 'required|string|max:100',
        ]);

        $this->variations[] = [
            'name' => $this->newVariationName,
            'show_option_form' => false,
            'new_option' => [
                'type' => 'text',
                'value' => '',
                'name' => '',
                'price' => '',
                'stock' => '',
            ],
            'options' => [],
        ];

        $this->newVariationName = '';
        $this->showVariationInput = false;
    }

    public function showOptionForm($variationIndex)
    {
        $this->variations[$variationIndex]['show_option_form'] = true;
    }

    public function saveOption($vIndex)
    {
        $option = $this->variations[$vIndex]['new_option'];

        if ($option['type'] === 'image') {
            $option['value'] = $this->optionImage; // store TemporaryUploadedFile
        }

        $this->variations[$vIndex]['options'][] = $option;

        // Reset option form
        $this->variations[$vIndex]['new_option'] = [
            'type' => 'text',
            'name' => '',
            'value' => '',
            'price' => '',
            'stock' => '',
        ];

        $this->optionImage = null;
        $this->variations[$vIndex]['show_option_form'] = false;
    }

    public function removeVariation($index)
    {
        if (! empty($this->variations[$index]['id'])) {
            $this->deletedVariations[] = $this->variations[$index]['id'];
        }

        unset($this->variations[$index]);
        $this->variations = array_values($this->variations);
    }

    public function removeOption($vIndex, $oIndex)
    {
        if (! empty($this->variations[$vIndex]['options'][$oIndex]['id'])) {
            $this->deletedOptions[] =
                $this->variations[$vIndex]['options'][$oIndex]['id'];
        }

        unset($this->variations[$vIndex]['options'][$oIndex]);
        $this->variations[$vIndex]['options'] =
            array_values($this->variations[$vIndex]['options']);
    }

    public function updatedRatti($value)
    {
        if (! $value || $value <= 0) {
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
        if (! $value || $value <= 0) {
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
     * Category tree selection helpers (same behaviour as create page)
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

    protected function stepRules()
    {
        return match ($this->currentStep) {
            1 => [
                'name' => 'required',
                'brand_id' => 'nullable',
                'origin' => 'nullable|exists:countries,id',
                'product_grade_id' => 'nullable|exists:product_grades,id',
                'selected_category' => 'nullable|array',
                'selected_category.*' => 'exists:categories,id',
                'product_type' => 'required',
                'is_special' => 'required',
                'is_featured' => 'required',
                'is_home' => 'required',
                'is_visible' => 'required',
            ],
            2 => [
                'price' => 'nullable',
                'discount_rate' => 'nullable',
                'gst_rate' => 'nullable',
                'total_price' => 'nullable',
            ],
            3 => [
                'available_variables' => 'nullable|array',
                'available_variables.*.title' => 'nullable|string|max:100',
                'available_variables.*.description' => 'nullable|string|max:255',
                'available_variables.*' => function ($attribute, $value, $fail) {
                    if (empty(trim($value['title'] ?? '')) && empty(trim($value['description'] ?? ''))) {
                        $fail('Each variable must have at least a title or description.');
                    }
                },
            ],
            4 => [
                'video_links.*' => 'nullable|string|max:100',
            ],
            5 => [
                'sku' => 'required|unique:products,sku,'.$this->product->id,
                'stock' => 'required',
            ],
            6 => [
                'previews' => 'nullable|array|min:1',
                'previews.*.file' => [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
            ],
        };
    }

    public function goToStep($step)
    {
        if ($step >= 1 && $step <= $this->totalSteps) {
            $this->currentStep = $step;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function saveStep()
    {
        try {
            $this->persist();
            // Delete removed options
            if (! empty($this->deletedOptions)) {
                ProductVariationOption::whereIn('id', $this->deletedOptions)->delete();
            }

            // Delete removed variations
            if (! empty($this->deletedVariations)) {
                ProductVariation::whereIn('id', $this->deletedVariations)->delete();
            }
            $this->toast('Success', 'Changes saved successfully.', 'success');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Let Livewire handle validation errors as usual
            throw $e;
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000 && str_contains($e->getMessage(), 'products_sku_unique')) {
                $this->addError('sku', 'This SKU is already in use. Please enter a unique SKU.');
            } else {
                throw $e;
            }
        }
    }

    public function saveAndNext()
    {
        $this->validate($this->stepRules());
        $this->persist();

        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
        $this->toast('Success', 'Changes saved successfully.', 'success');
    }

    private function persist()
    {
        //dd($this->ratti, $this->carat, $this->price);

        if ($this->product_type == 'attribute') {
            $this->price = 0;
            $this->discount_rate = 0;
            $this->gst_rate = 0;
            $this->discount_price = 0;
            $this->gst_amount = 0;
            $this->total_price = 0;
        }
        $this->validate($this->stepRules());

        $this->product->name = $this->name;
        $this->product->slug = createSlug($this->name, Product::class);
        $this->product->brand_id = $this->brand_id;
        $this->product->origin = $this->origin;
        $this->product->product_grade_id = $this->product_grade_id;
        $this->product->product_type = $this->product_type ?? 'simple';
        $this->product->ratti = $this->ratti;
        $this->product->carat = $this->carat;
        $this->product->sort_description = $this->sort_description;
        $this->product->long_description = $this->long_description;
        $this->product->price = $this->price;
        $this->product->product_price = $this->price;
        $this->product->discount_rate = $this->discount_rate;
        $this->product->discount_price = $this->discount_price;
        $this->product->gst_rate = $this->gst_rate;
        $this->product->gst_amount = $this->gst_amount;
        $this->product->total_price = $this->total_price;
        $this->product->is_special = $this->is_special;
        $this->product->is_home = $this->is_home;
        $this->product->is_featured = $this->is_featured;
        $this->product->is_visible = $this->is_visible;
        $this->product->sku = $this->sku;
        $this->product->stock = $this->stock ?? 0;
        $this->product->update();

        ProductCategory::where('product_id', $this->product->id)->delete();
        if ($this->selected_category) {
            foreach ($this->selected_category as $value) {
                $proCate = new ProductCategory;
                $proCate->product_id = $this->product->id;
                $proCate->category_id = $value;
                $proCate->save();
            }
        }

        ProductSpecification::where('product_id', $this->product->id)->delete();
        if ($this->available_variables) {

            foreach ($this->available_variables as $value) {
                $spec = new ProductSpecification;
                $spec->product_id = $this->product->id;
                $spec->title = $value['title'];
                $spec->description = $value['description'];
                $spec->save();
            }
        }

        ProductVideo::where('product_id', $this->product->id)->delete();
        foreach ($this->video_links as $link) {
            if (empty($link)) {
                continue;
            }
            ProductVideo::create([
                'product_id' => $this->product->id,
                'video_link' => $link,
                'is_visible' => 1,
            ]);
        }

        // $this->product->clearMediaCollection('product_image');
        foreach ($this->previews as $img) {
            if ($img['file']) {
                $this->product->addMedia($img['file']->getRealPath())
                    ->usingFileName($img['file']->getClientOriginalName())
                    ->withCustomProperties([
                        'is_main' => $img['is_main'] == 1,
                    ])
                    ->toMediaCollection('product_image');
            }
        }

        if ($this->product_type == 'attribute') {
            if ($this->variations) {
                foreach ($this->variations as $value) {

                    $variation = isset($value['id'])
                        ? ProductVariation::find($value['id'])
                        : new ProductVariation;

                    $variation->product_id = $this->product->id;
                    $variation->name = $value['name'];
                    $variation->save();

                    foreach ($value['options'] as $option) {

                        $op = isset($option['id'])
                            ? ProductVariationOption::find($option['id'])
                            : new ProductVariationOption;

                        $op->variation_id = $variation->id;
                        $op->variation_type = $option['type'];
                        $op->variation_name = $option['name'];
                        $op->price = $option['price'];
                        $op->stock = $option['stock'];

                        if ($option['value'] instanceof TemporaryUploadedFile) {
                            $op->value = $option['value'];
                        } else {
                            $op->value = $option['value'];
                        }

                        $op->save();

                        if ($option['value'] instanceof TemporaryUploadedFile) {
                            $op->clearMediaCollection('variation_options_image');
                            $op->addMedia($option['value']->getRealPath())
                                ->usingFileName($option['value']->getClientOriginalName())
                                ->toMediaCollection('variation_options_image');
                        }
                    }
                }
            }
        }

        $this->reset(['images', 'previews']);
        if ($this->currentStep == 6) {
            $this->dispatch('redirect-after-delay');
        }
    }

    public function render()
    {
        return view('livewire.product-management.edit');
    }
}
