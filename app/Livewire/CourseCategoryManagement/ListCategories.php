<?php

namespace App\Livewire\CourseCategoryManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CourseCategory;
use App\Traits\WithSweetAlert;

class ListCategories extends Component
{
    use WithPagination, WithSweetAlert;

    public $name = '';
    public $slug = '';
    public $description = '';
    public $search = '';
    public bool $slugManuallyEdited = false;
    public ?int $editingId = null;

    protected $listeners = ['deleteConfirmed' => 'deleteCategory'];

    protected function rules(): array
    {
        $slugRule = 'required|max:255|unique:course_categories,slug';
        if ($this->editingId) {
            $slugRule = 'required|max:255|unique:course_categories,slug,' . $this->editingId;
        }
        return [
            'name' => 'required|string|max:255',
            'slug' => $slugRule,
            'description' => 'nullable|string',
        ];
    }

    public function updatedName(): void
    {
        $this->syncSlugFromName();
    }

    public function updatedSlug(): void
    {
        $this->slugManuallyEdited = true;
    }

    public function syncSlugFromName(): void
    {
        if ($this->slugManuallyEdited) {
            return;
        }
        $this->slug = function_exists('createSlug')
            ? createSlug($this->name, \App\Models\CourseCategory::class)
            : strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $this->name)));
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function saveCategory(): void
    {
        $data = $this->validate();

        if ($this->editingId) {
            $category = CourseCategory::find($this->editingId);
            if (! $category) {
                $this->toast('Error', 'Category not found.', 'error');
                return;
            }
            $category->update($data);
            $this->toast('Updated', 'Category updated.', 'success');
        } else {
            CourseCategory::create($data);
            $this->toast('Success', 'Category created.', 'success');
        }

        $this->reset(['name', 'slug', 'description', 'editingId', 'slugManuallyEdited']);
        $this->resetPage();
    }

    public function editCategory(int $categoryId): void
    {
        $category = CourseCategory::find($categoryId);
        if (! $category) {
            return;
        }
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = $category->description;
        $this->slugManuallyEdited = true;
    }

    public function cancelEdit(): void
    {
        $this->reset(['name', 'slug', 'description', 'editingId', 'slugManuallyEdited']);
    }

    public function deleteCategory(int $categoryId): void
    {
        $category = CourseCategory::find($categoryId);
        if (! $category) {
            return;
        }
        $category->delete();
        if ($this->editingId === $categoryId) {
            $this->cancelEdit();
        }
        $this->toast('Deleted', 'Category removed.', 'success');
        $this->resetPage();
    }

    public function confirmDelete(int $categoryId): void
    {
        $this->dispatch('showDeleteConfirm', $categoryId);
    }

    public function render()
    {
        $query = CourseCategory::query();
        if ($this->search !== '') {
            $like = '%' . $this->search . '%';
            $query->where('name', 'like', $like)->orWhere('slug', 'like', $like);
        }
        $categories = $query->orderBy('name')->paginate(10);
        return view('livewire.course-category-management.list-categories', [
            'categories' => $categories,
        ]);
    }
}
