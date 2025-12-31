<?php

namespace App\Livewire\CourseManagement;

use App\Models\Course;
use App\Traits\WithSweetAlert;
use Livewire\Component;

class CreateCourse extends Component
{
    use WithSweetAlert;
    public $title = '';
    public $summary = '';
    public $price = 0;
    public $course_category_id = null;
    public $categories = [];

    protected $rules = [
        'title' => 'required|string|max:255',
        'summary' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'course_category_id' => 'required|exists:course_categories,id',
    ];

    public function save()
    {
        $this->validate();

        $course = Course::create([
            'instructor_id' => auth()->id(),
            'title' => $this->title,
            'summary' => $this->summary,
            'price' => $this->price,
            'course_category_id' => $this->course_category_id,
            'slug' => null,
        ]);

        $this->toast('Success', 'Course created.', 'success');
        return redirect()->route('courses.edit', $course);
    }

    public function mount()
    {
        $this->categories = \App\Models\CourseCategory::all();
    }

    public function render()
    {
        return view('livewire.course-management.create-course', [
            'categories' => $this->categories,
        ]);
    }
}
