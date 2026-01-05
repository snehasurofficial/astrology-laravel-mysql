<?php

namespace App\Livewire\CourseManagement;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;

class CoursesList extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search'];

    public function render()
    {
        $query = Course::query();

        if ($this->search) {
            $query->where('title', 'like', "%{$this->search}%");
        }

        $courses = $query->with('instructors')->latest()->paginate(10);

        return view('livewire.course-management.courses-list', compact('courses'));
    }
}
