<?php

namespace App\Livewire\EnrollmentManagement;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Livewire\Component;

class CreateEnrollment extends Component
{
    public $user_id = '';
    public $course_id = '';
    public $status = 'active';
    public $purchased_at;

    protected $rules = [
        'user_id' => 'required|exists:users,id',
        'course_id' => 'required|exists:courses,id',
        'status' => 'required|in:active,completed,suspended',
        'purchased_at' => 'nullable|date',
    ];

    public function mount()
    {
        $this->purchased_at = now()->format('Y-m-d\TH:i');
    }

    public function save()
    {
        $this->validate();

        // Check if enrollment already exists
        $existingEnrollment = Enrollment::where('user_id', $this->user_id)
            ->where('course_id', $this->course_id)
            ->first();

        if ($existingEnrollment) {
            session()->flash('error', 'User is already enrolled in this course.');
            return;
        }

        Enrollment::create([
            'user_id' => $this->user_id,
            'course_id' => $this->course_id,
            'status' => $this->status,
            'purchased_at' => $this->purchased_at,
        ]);

        session()->flash('success', 'Enrollment created successfully.');
        return redirect()->route('enrollments.index');
    }

    public function render()
    {
        return view('livewire.enrollment-management.create-enrollment', [
            'users' => User::orderBy('first_name')->get(),
            'courses' => Course::where('status', 'published')->orderBy('title')->get(),
        ]);
    }
}
