<?php

namespace App\Livewire\ProductBrand;

use Livewire\Component;
use App\Models\Brand;
use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;

class BrandEdit extends Component
{
    use WithSweetAlert, WithTinyMCE, WithFileUploads;

    public $brandId;
    /** Profile */
    public $name;
    public $slug;
    public $description = '';
    public $is_visible = '1';
    public $is_home = '0';
    public $is_popular = '0';
    public $is_menu = '0';
    public $is_special = '0';
    public $image;
    public $existingImage;
    /** Step Validation */
    protected function Rules()
    {
        return [
            'name' => 'required|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'slug' => 'nullable|max:255',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'is_visible' => 'required|in:0,1'
        ];
    }

    public function mount($id)
    {
        $brand = Brand::findOrFail($id);

        $this->brandId = $brand->id;
        $this->name = $brand->name;
        $this->slug = $brand->slug;
        $this->description = $brand->description;
        $this->is_visible = $brand->is_visible;
        $this->is_home = $brand->is_home;
        $this->is_popular = $brand->is_popular;
        $this->is_menu = $brand->is_menu;
        $this->is_special = $brand->is_special;
        $this->existingImage = $brand->getFirstMediaUrl('brand');
    }

    public function save()
    {
        $this->validate($this->Rules());

        $category = Brand::findOrFail($this->brandId);
        $category->name = $this->name;
        $category->slug = createSlug($this->name,Brand::class);
        $category->description = $this->description;
        $category->is_visible = $this->is_visible;
        $category->is_home = $this->is_home;
        $category->is_popular = $this->is_popular;
        $category->is_menu = $this->is_menu;
        $category->is_special = $this->is_special;
       $category->save();
        if ($this->image) {
            $category->clearMediaCollection('brand');
            $category->addMedia($this->image->getRealPath())
                ->usingFileName($this->image->getClientOriginalName())
                ->toMediaCollection('brand');
        }
        $this->toast('Success', 'Brand updated successfully!', 'success');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.product-brand.edit');
    }
}
