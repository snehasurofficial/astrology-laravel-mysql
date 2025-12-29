<?php

namespace App\Livewire\CourseManagement;

use App\Models\Course;
use Livewire\Component;

class CreateCourse extends Component
{
    public $title = '';
    public $summary = '';
    public $price = 0;

    protected $rules = [
        'title' => 'required|string|max:255',
        'summary' => 'nullable|string',
        'price' => 'required|numeric|min:0',
    ];

    public function save()
    {
        $this->validate();

        $course = Course::create([
            'instructor_id' => auth()->id(),
            'title' => $this->title,
            'summary' => $this->summary,
            'price' => $this->price,
            'slug' => null,
        ]);

        // TODO: generate slug, redirect to course edit

        session()->flash('success', 'Course created.');

        return redirect()->route('courses.edit', $course);
    }

    public function render()
    {
        return view('livewire.course-management.create-course');
    }
}
