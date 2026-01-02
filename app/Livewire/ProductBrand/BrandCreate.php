<?php

namespace App\Livewire\ProductBrand;

use Livewire\Component;
use App\Models\Brand;
use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;

class BrandCreate extends Component
{
    use WithSweetAlert, WithTinyMCE, WithFileUploads;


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

    public function save()
    {
        $this->validate($this->Rules());

        $category = new Brand();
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
            $category->addMedia($this->image->getRealPath())
                ->usingFileName($this->image->getClientOriginalName())
                ->toMediaCollection('brand');
        }
        $this->toast('Success', 'Brand created successfully!', 'success');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.product-brand.create');
    }
}
