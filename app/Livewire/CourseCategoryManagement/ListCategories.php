<?php
namespace App\Livewire\CourseCategoryManagement;

use Livewire\Component;
use App\Models\CourseCategory;
use Livewire\WithPagination;

class ListCategories extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    public function render()
    {
        $categories = CourseCategory::query()
            ->when($this->search, fn($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->orderByDesc('id')
            ->paginate($this->perPage);

        return view('livewire.course-category-management.list-categories', [
            'categories' => $categories,
        ]);
    }
}
