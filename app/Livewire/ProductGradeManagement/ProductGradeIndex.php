<?php

namespace App\Livewire\ProductGradeManagement;

use Livewire\Component;
use App\Models\ProductGrade;
use App\Traits\WithSweetAlert;
class ProductGradeIndex extends Component
{
    use WithSweetAlert;

    public $grades;
    public $name;
    public $editId = null;
    public $editName = '';

    public function mount()
    {
        $this->fetchGrades();
    }

    public function fetchGrades()
    {
        $this->grades = ProductGrade::orderBy('name')->get();
    }

    public function save()
    {
        $this->validate(['name' => 'required|string|max:50|unique:product_grades,name']);
        ProductGrade::create(['name' => $this->name]);
        $this->reset('name');
        $this->fetchGrades();
        $this->toast('Success', 'Grade added!', 'success');
    }

    public function edit($id)
    {
        $grade = ProductGrade::findOrFail($id);
        $this->editId = $id;
        $this->editName = $grade->name;
    }

    public function update()
    {
        $this->validate(['editName' => 'required|string|max:50|unique:product_grades,name,' . $this->editId]);
        $grade = ProductGrade::findOrFail($this->editId);
        $grade->update(['name' => $this->editName]);
        $this->reset('editId', 'editName');
        $this->fetchGrades();
        $this->toast('Success', 'Grade updated!', 'success');
    }


    public $deleteId = null;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->js("Swal.fire({
            title: 'Are you sure?',
            text: 'This will delete the grade permanently!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('deleteConfirmed');
            }
        });");
    }

    #[\Livewire\Attributes\On('deleteConfirmed')]
    public function delete()
    {
        if ($this->deleteId) {
            ProductGrade::findOrFail($this->deleteId)->delete();
            $this->fetchGrades();
            $this->toast('Success', 'Grade deleted!', 'success');
            $this->deleteId = null;
        }
    }

    public function render()
    {
        return view('livewire.product-grade-management.index');
    }
}
