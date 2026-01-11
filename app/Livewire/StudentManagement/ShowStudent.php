<?php

namespace App\Livewire\StudentManagement;

use App\Models\Enrollment;
use App\Models\User;
use App\Traits\WithSweetAlert;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\Attributes\On;

class ShowStudent extends Component
{
    use WithSweetAlert;

    public User $student;

    protected function isStudent(User $user): bool
    {
        return $user->hasAnyRole(['Student', 'student']);
    }

    protected function isAdminLike(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin']);
    }

    protected function isInstructorLike(User $user): bool
    {
        return $user->hasAnyRole(['Instructor', 'instructor']);
    }

    public function mount(User $student): void
    {
        if (!$this->isStudent($student)) {
            abort(404);
        }

        $this->student = $student;
    }

    public function confirmDelete(): void
    {
        if (!auth()->user()?->can('delete students')) {
            $this->toast('Unauthorized', 'You do not have permission to delete students.', 'error');

            return;
        }

        $studentId = (int) $this->student->id;
        $this->js(
            "Swal.fire({".
            "title: 'Are you sure?',".
            "text: 'This will delete the student. If they have enrollments, they will be deactivated instead.',".
            "icon: 'warning',".
            "showCancelButton: true,".
            "confirmButtonColor: '#3085d6',".
            "cancelButtonColor: '#d33',".
            "confirmButtonText: 'Yes, delete it!'".
            "}).then((result) => { if (result.isConfirmed) { window.Livewire.dispatch('students:deleteConfirmed', { id: {$studentId} }); } });"
        );
    }

    #[On('students:deleteConfirmed')]
    public function deleteStudent($id)
    {
        if (!auth()->user()?->can('delete students')) {
            $this->toast('Unauthorized', 'You do not have permission to delete students.', 'error');

            return;
        }

        $studentId = (int) $id;
        if ($studentId !== (int) $this->student->id) {
            return;
        }

        $student = $this->student->fresh();
        if (!$student) {
            $this->toast('Not Found', 'Student not found.', 'error');

            return;
        }

        $enrollmentsCount = $student->enrollments()->count();
        if ($enrollmentsCount > 0) {
            $student->update([
                'status' => 'N',
                'last_modified_by' => auth()->id(),
                'last_modified_date' => now(),
            ]);

            $this->toast('Deactivated', "Student has {$enrollmentsCount} enrollment(s) so they were deactivated instead.", 'info');

            return;
        }

        $student->removeRole('Student');
        if ($student->hasRole('student')) {
            $student->removeRole('student');
        }

        $student->delete();

        $this->toast('Deleted!', 'Student deleted successfully.');

        return redirect()->route('students.index');
    }

    public function render()
    {
        $student = $this->student->load(['country']);

        $enrollmentsQuery = Enrollment::query()
            ->with(['course.category'])
            ->where('user_id', $student->id)
            ->orderByDesc('purchased_at');

        $authUser = auth()->user();
        if ($authUser && $this->isInstructorLike($authUser) && !$this->isAdminLike($authUser)) {
            $enrollmentsQuery->whereHas('course.instructors', function (Builder $q) use ($authUser) {
                $q->where('users.id', $authUser->id);
            });
        }

        $enrollments = $enrollmentsQuery->get();

        $stats = [
            'total_enrollments' => $enrollments->count(),
            'active' => $enrollments->where('status', 'active')->count(),
            'completed' => $enrollments->where('status', 'completed')->count(),
            'suspended' => $enrollments->where('status', 'suspended')->count(),
        ];

        return view('livewire.student-management.show-student', [
            'student' => $student,
            'enrollments' => $enrollments,
            'stats' => $stats,
        ]);
    }
}
