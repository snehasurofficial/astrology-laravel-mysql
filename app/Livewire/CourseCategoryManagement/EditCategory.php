<?php
namespace App\Livewire\CourseCategoryManagement;

use Livewire\Component;
use App\Models\CourseCategory;

class EditCategory extends Component
{
    public $categoryId;
    public $name = '';
    public $description = '';
    public $showModal = false;

    protected $listeners = ['editCategory' => 'loadCategory'];

    protected $rules = [
        'name' => 'required|string|max:100',
        'description' => 'nullable|string|max:255',
    ];

    public function loadCategory($id)
    {
        $cat = CourseCategory::findOrFail($id);
        $this->categoryId = $cat->id;
        $this->name = $cat->name;
        $this->description = $cat->description;
        $this->showModal = true;
    }

    public function update()
    {
        $this->validate();
        $cat = CourseCategory::findOrFail($this->categoryId);
        $cat->update([
            'name' => $this->name,
            'description' => $this->description,
        ]);
        $this->showModal = false;
        $this->dispatch('categoryUpdated');
        $this->js("Swal.fire('Category updated!','Changes have been saved.','success')");
    }

    public function render()
    {
        return view('livewire.course-category-management.edit-category');
    }
}
