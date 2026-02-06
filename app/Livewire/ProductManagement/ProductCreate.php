<?php

namespace App\Livewire\ProductManagement;

use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Facades\Hash;
use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Country;
use App\Models\ProductCategory;
use App\Models\ProductSpecification;
use App\Models\ProductVideo;
use App\Models\ProductVariation;
use App\Models\ProductVariationOption;
use App\Models\RattiCarat;


class ProductCreate extends Component
{
    use WithSweetAlert, WithTinyMCE, WithFileUploads;
    /** Step Control */
    public $currentStep = 1;
    public $totalSteps = 6;
    
    public $name;
    public $slug;
    public $brand_id;
    public $product_type = 'simple'; 
    public $short_description = '';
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

    // Variation
    public $variations = [];
    public $showVariationInput = false;
    public $newVariationName = '';
    public $optionImage = null;

    public $ratti = 0;
    public $carat = 0;

    public function mount()
    {
        $this->available_variables = [
            [
                'title' => '',
                'description' => ''
            ]
        ];
        $this->video_links = $this->video_links ? $this->video_links : [''];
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

    public function updatedImages()
    {
        foreach ($this->images as $image) {
            $this->previews[] = [
                'file' => $image,
                'is_main' => false,
            ];
        }

        // set first image as main automatically
        if ($this->mainIndex === null && count($this->previews)) {
            $this->setMain(0);
        }
    }

    public function setMain($index)
    {
        foreach ($this->previews as $key => $preview) {
            $this->previews[$key]['is_main'] = false;
        }

        $this->previews[$index]['is_main'] = true;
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
        unset($this->variations[$index]);
        $this->variations = array_values($this->variations); // reindex
    }

    public function removeOption($vIndex, $oIndex)
    {
        unset($this->variations[$vIndex]['options'][$oIndex]);

        // reindex options
        $this->variations[$vIndex]['options'] =
            array_values($this->variations[$vIndex]['options']);
    }

    public function updatedRatti($value)
    {
        if (!$value || $value <= 0) {
            $this->carat = 0;
            $this->price = 0;
            return;
        }
        $rate = RattiCarat::first();

        if (!$rate) {
            $this->carat = 0;
            $this->price = 0;
            return;
        }
        $this->carat = round($value * $rate->carat, 3);
        $this->price = round($value * $rate->amount, 2);
    }

    /** Step Validation */
    protected function stepRules()
    {
        // dd($this->all());
        return match ($this->currentStep) {
            1 => [
                'name' => 'required',
                'brand_id' => 'required',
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
                'available_variables.*.title' => 'required|string|max:100',
                'available_variables.*.description' => 'required|string|max:255',
            ],
            4 => [
                'video_links.*' => 'nullable|string|max:100'
            ],
            5 => [
                'sku' => 'required',
                'stock' => 'required',
            ],
            6 => [
                'previews' => 'required|array|min:1',
                'previews.*.file' => [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:1024',
                    'dimensions:min_width=1300,min_height=1000,max_width=1500,max_height=1200',
                ],
            ],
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

    public function save()
    {
        // dd($this->all());
        if($this->product_type == 'attribute'){
            $this->price = 0;
            $this->discount_rate = 0;
            $this->gst_rate = 0;
            $this->discount_price = 0;
            $this->gst_amount = 0;
            $this->total_price = 0;
        }else if($this->product_type == 'gems'){
            $this->discount_rate = 0;
            $this->gst_rate = 0;
            $this->discount_price = 0;
            $this->gst_amount = 0;
            $this->total_price = $this->price;
        }
        $this->validate($this->stepRules());

        $product = new Product();
        $product->name = $this->name;
        $product->slug = createSlug($this->name, Product::class);
        $product->brand_id = $this->brand_id;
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
        $product->stock	= $this->stock ?? 0;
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

        foreach ($this->previews as $img) {
            if ($img['file']) {
                $product->addMedia($img['file']->getRealPath())
                    ->usingFileName($img['file']->getClientOriginalName())
                    ->withCustomProperties([
                        'is_main' => $img['is_main'] == 1
                    ])
                    ->toMediaCollection('product_image');
            }
        }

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
        $categorys = Category::where('is_visible',1)->where('parent_id',null)->get();
        $brands = Brand::where('is_visible',1)->get();
        return view('livewire.product-management.create',['categorys'=>$categorys,'brands'=>$brands]);
    }
}
