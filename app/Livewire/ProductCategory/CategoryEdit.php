<?php

namespace App\Livewire\ProductCategory;

use Livewire\Component;
use App\Models\Category;
use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;

class CategoryEdit extends Component
{
    use WithSweetAlert, WithTinyMCE, WithFileUploads;

    public $categoryId;
    public $existingImage;

    /** Profile */
    public $name;
    public $slug;
    public $parent_id;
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
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'is_visible' => 'required|in:0,1'
        ];
    }

    public function mount($id)
    {
        $category = Category::findOrFail($id);

        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->parent_id = $category->parent_id;
        $this->description = $category->description;
        $this->is_visible = $category->is_visible;
        $this->is_home = $category->is_home;
        $this->is_popular = $category->is_popular;
        $this->is_menu = $category->is_menu;
        $this->is_special = $category->is_special;
        $this->existingImage = $category->getFirstMediaUrl('category');
    }

    public function save()
    {
        $this->validate($this->Rules());

        $category = Category::findOrFail($this->categoryId);
        $category->name = $this->name;
        $category->slug = createSlug($this->name,Category::class);
        $category->parent_id = $this->parent_id;
        $category->description = $this->description;
        $category->is_visible = $this->is_visible;
        $category->is_home = $this->is_home;
        $category->is_popular = $this->is_popular;
        $category->is_menu = $this->is_menu;
        $category->is_special = $this->is_special;
       $category->save();
        if ($this->image) {
            $category->clearMediaCollection('category');
            $category->addMedia($this->image->getRealPath())
                ->usingFileName($this->image->getClientOriginalName())
                ->toMediaCollection('category');
        }
        $this->toast('Success', 'Category updated successfully!', 'success');
        $this->reset();
    }

    /**
     * Recursively build a flat, indented list of all categories for dropdown, excluding the current category
     */
    protected function buildCategoryTree($categories, $excludeId, $prefix = '')
    {
        $result = [];
        foreach ($categories as $cat) {
            if ($cat->id == $excludeId) continue;
            $result[] = [
                'id' => $cat->id,
                'name' => $cat->name,
                'indent' => $prefix,
            ];
            if ($cat->children && $cat->children->count()) {
                $result = array_merge($result, $this->buildCategoryTree($cat->children, $excludeId, $prefix . '&nbsp;&nbsp;&nbsp;'));
            }
        }
        return $result;
    }

    public function render()
    {
        $all = Category::with('children')->whereNull('parent_id')->get();
        $allCategories = $this->buildCategoryTree($all, $this->categoryId);
        return view('livewire.product-category.edit', [
            'allCategories' => $allCategories,
        ]);
    }
}
