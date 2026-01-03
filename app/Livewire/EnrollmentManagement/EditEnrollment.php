<?php

namespace App\Livewire\EnrollmentManagement;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Livewire\Component;

class EditEnrollment extends Component
{
    public Enrollment $enrollment;
    public $user_id;
    public $course_id;
    public $status;
    public $purchased_at;

    protected $rules = [
        'user_id' => 'required|exists:users,id',
        'course_id' => 'required|exists:courses,id',
        'status' => 'required|in:active,completed,suspended',
        'purchased_at' => 'nullable|date',
    ];

    public function mount(Enrollment $enrollment)
    {
        $this->enrollment = $enrollment;
        $this->user_id = $enrollment->user_id;
        $this->course_id = $enrollment->course_id;
        $this->status = $enrollment->status;
        $this->purchased_at = $enrollment->purchased_at ? $enrollment->purchased_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i');
    }

    public function update()
    {
        $this->validate();

        // Check if enrollment already exists (excluding current enrollment)
        $existingEnrollment = Enrollment::where('user_id', $this->user_id)
            ->where('course_id', $this->course_id)
            ->where('id', '!=', $this->enrollment->id)
            ->first();

        if ($existingEnrollment) {
            session()->flash('error', 'User is already enrolled in this course.');
            return;
        }

        $this->enrollment->update([
            'user_id' => $this->user_id,
            'course_id' => $this->course_id,
            'status' => $this->status,
            'purchased_at' => $this->purchased_at,
        ]);

        session()->flash('success', 'Enrollment updated successfully.');
        return redirect()->route('enrollments.index');
    }

    public function render()
    {
        return view('livewire.enrollment-management.edit-enrollment', [
            'users' => User::orderBy('first_name')->get(),
            'courses' => Course::orderBy('title')->get(),
        ]);
    }
}
