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

    public $max_students = null;
    public $difficulty_level = '';
    public $enrollment_expiration = null;
    public $is_public = false;
    public $enable_qa = false;
    public $total_duration = '';

    public $image;
    public $difficultyLevels = [
        'beginner' => 'Beginner',
        'intermediate' => 'Intermediate',
        'advanced' => 'Advanced',
    ];

    protected $rules = [
        'title' => 'required|string|max:255',
        'summary' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'course_category_id' => 'required|exists:course_categories,id',
        'max_students' => 'nullable|integer|min:1',
        'difficulty_level' => 'required|string|in:beginner,intermediate,advanced',
        'enrollment_expiration' => 'nullable|date',
        'is_public' => 'boolean',
        'enable_qa' => 'boolean',
        'total_duration' => 'nullable|string|max:50',
        'image' => 'nullable|image|max:2048',
    ];

    public function save()
    {
        $this->validate();

        $course = Course::create([
            'title' => $this->title,
            'summary' => $this->summary,
            'price' => $this->price,
            'course_category_id' => $this->course_category_id,
            'slug' => null,
            'max_students' => $this->max_students,
            'difficulty_level' => $this->difficulty_level,
            'enrollment_expiration' => $this->enrollment_expiration,
            'is_public' => $this->is_public,
            'enable_qa' => $this->enable_qa,
            'total_duration' => $this->total_duration,
        ]);

        // Handle image upload with Spatie MediaLibrary
        if ($this->image) {
            $course->addMedia($this->image->getRealPath())
                ->usingFileName($this->image->getClientOriginalName())
                ->toMediaCollection('covers');
        }

        // Attach instructor via pivot table
        $course->instructors()->attach(auth()->id());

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
            'difficultyLevels' => $this->difficultyLevels,
        ]);
    }
}
