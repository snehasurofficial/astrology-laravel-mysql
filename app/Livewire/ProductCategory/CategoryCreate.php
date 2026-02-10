<?php

namespace App\Livewire\ProductCategory;

use Livewire\Component;
use App\Models\Category;
use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;

class CategoryCreate extends Component
{
    use WithSweetAlert, WithTinyMCE, WithFileUploads;

    /** Profile */
    public $name;
    public $slug;
    public $parent_id;
    public $description = '';
    public $is_visible = 1;
    public $is_home = 0;
    public $is_popular = 0;
    public $is_menu = 0;
    public $is_special = 0;
    public $image;

    /** Step Validation */
    protected function Rules()
    {
        return [
            'name' => 'required|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'slug' => 'nullable|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'is_visible' => 'required|in:0,1'
        ];
    }


    public function save()
    {
        $this->validate($this->Rules());

        $category = new Category();
        $category->name = $this->name;
        $category->slug = createSlug($this->name, Category::class);

        // Assign parent_id directly (can be any category or null)
        $category->parent_id = $this->parent_id;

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
                ->toMediaCollection('category');
        }
        $this->toast('Success', 'Category created successfully!', 'success');
        $this->reset();
    }


    /**
     * Recursively build a flat, indented list of all categories for dropdown
     */
    protected function buildCategoryTree($categories, $prefix = '')
    {
        $result = [];
        foreach ($categories as $cat) {
            $result[] = [
                'id' => $cat->id,
                'name' => $cat->name,
                'indent' => $prefix,
            ];
            if ($cat->children && $cat->children->count()) {
                $result = array_merge($result, $this->buildCategoryTree($cat->children, $prefix . '&nbsp;&nbsp;&nbsp;'));
            }
        }
        return $result;
    }

    public function render()
    {
        $all = Category::with('children')->whereNull('parent_id')->get();
        $allCategories = $this->buildCategoryTree($all);
        return view('livewire.product-category.create', [
            'allCategories' => $allCategories,
        ]);
    }
}
