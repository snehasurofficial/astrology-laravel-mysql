<?php
namespace App\Livewire\CourseCategoryManagement;

use Livewire\Component;
use App\Models\CourseCategory;

class CreateCategory extends Component
{
    public $name = '';
    public $description = '';

    protected $rules = [
        'name' => 'required|string|max:100',
        'description' => 'nullable|string|max:255',
    ];

    public function save()
    {
        $this->validate();
        CourseCategory::create([
            'name' => $this->name,
            'description' => $this->description,
        ]);
        $this->reset(['name', 'description']);
        $this->dispatch('categoryCreated');
        $this->js("Swal.fire('Category added!','New category has been created.','success')");
    }

    public function render()
    {
        return view('livewire.course-category-management.create-category');
    }
}
