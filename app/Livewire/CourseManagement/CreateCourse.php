<?php

namespace App\Livewire\CourseManagement;

use App\Models\Course;
use App\Traits\WithSweetAlert;
use Livewire\Component;

class CreateCourse extends Component
{
    use WithSweetAlert;
    public $activeTab = 'form';
    public $title = '';
    public $summary = '';
    public $price = 0;
    public $course_category_id = null;
    public $instructor_ids = [];
    public $selectedInstructors = [];
    public $categories = [];
    public $instructors = [];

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
        'course_category_id' => 'required|exists:course_categories,id',
        'difficulty_level' => 'required|string|in:beginner,intermediate,advanced',
    ];

    public function save()
    {
        $this->validate();

        $course = Course::create([
            'title' => $this->title,
            'course_category_id' => $this->course_category_id,
            'difficulty_level' => $this->difficulty_level,
            'summary' => null,
            'price' => 0,
            'slug' => null,
            'status' => 'draft',
        ]);

        // Attach instructors via pivot table - auto-assign current user if instructor role
        if (auth()->user()->hasRole('instructor')) {
            $course->instructors()->sync([auth()->id()]);
        }

        $this->toast('Success', 'Course created successfully.', 'success');
        return $this->redirect(route('courses.edit', $course), navigate: true);
    }

    public function mount()
    {
        $this->categories = \App\Models\CourseCategory::all();
        $this->instructors = \App\Models\User::whereHas('roles', function($q) {
            $q->where('name', 'instructor');
        })->where('status', 'Y')->orderBy('first_name')->get();
        
        // Auto-assign if user is instructor
        if (auth()->user()->hasRole('instructor')) {
            $this->instructor_ids = [auth()->id()];
        }
    }

    public function removeInstructor($instructorId)
    {
        $this->instructor_ids = array_values(array_filter($this->instructor_ids, fn($id) => $id != $instructorId));
        $this->activeTab = 'instructors';
        $this->toast('Success', 'Instructor removed.', 'success');
    }

    public function openInstructorModal()
    {
        $this->selectedInstructors = $this->instructor_ids;
    }

    public function addSelectedInstructors()
    {
        if (empty($this->selectedInstructors)) {
            $this->toast('Warning', 'Please select at least one instructor.', 'warning');
            return;
        }

        $this->instructor_ids = array_values(array_unique($this->selectedInstructors));
        $this->activeTab = 'instructors';
        $this->toast('Success', 'Instructors added successfully.', 'success');
        $this->dispatch('close-instructor-modal');
    }

    public function render()
    {
        return view('livewire.course-management.create-course', [
            'categories' => $this->categories,
            'instructors' => $this->instructors,
            'difficultyLevels' => $this->difficultyLevels,
        ]);
    }
}
