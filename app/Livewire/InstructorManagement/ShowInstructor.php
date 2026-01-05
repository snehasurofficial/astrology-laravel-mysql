<?php

namespace App\Livewire\InstructorManagement;

use Livewire\Component;
use App\Models\User;

class ShowInstructor extends Component
{
    public User $instructor;

    public function mount(User $instructor)
    {
        // Verify instructor role
        if (!$instructor->hasRole('instructor')) {
            abort(404);
        }

        $this->instructor = $instructor;
    }

    public function render()
    {
        $instructor = $this->instructor->load(['taughtCourses', 'country']);
        
        // Get statistics
        $coursesCount = $instructor->taughtCourses()->count();
        $publishedCourses = $instructor->taughtCourses()->where('status', 'published')->count();
        $studentsCount = $instructor->taughtCourses()
            ->withCount('enrollments')
            ->get()
            ->sum('enrollments_count');

        return view('livewire.instructor-management.show-instructor', [
            'instructor' => $instructor,
            'coursesCount' => $coursesCount,
            'publishedCourses' => $publishedCourses,
            'studentsCount' => $studentsCount,
        ]);
    }
}
