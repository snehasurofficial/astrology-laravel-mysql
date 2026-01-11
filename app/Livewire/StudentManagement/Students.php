<?php

namespace App\Livewire\StudentManagement;

use App\Models\Course;
use App\Models\User;
use App\Traits\WithSweetAlert;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class Students extends Component
{
    use WithPagination;
    use WithSweetAlert;

    public string $search = '';
    public int $perPage = 10;
    public string $sortField = 'created_at';
    public string $sortDirection = 'desc';
    public string $filterStatus = 'all'; // all / Y / N
    public string $filterEnrollmentStatus = ''; // active / completed / suspended
    public ?int $filterCourseId = null;


    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'filterStatus' => ['except' => 'all'],
        'filterEnrollmentStatus' => ['except' => ''],
        'filterCourseId' => ['except' => null],
        'perPage' => ['except' => 10],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingFilterEnrollmentStatus(): void
    {
        $this->resetPage();
    }

    public function updatingFilterCourseId(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';

            return;
        }

        $this->sortField = $field;
        $this->sortDirection = 'asc';
    }

    public function confirmDelete(int $id): void
    {
        if (!auth()->user()?->can('delete students')) {
            $this->toast('Unauthorized', 'You do not have permission to delete students.', 'error');

            return;
        }

        $studentId = (int) $id;
        if ($studentId <= 0) {
            return;
        }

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
    public function deleteStudent($id): void
    {
        if (!auth()->user()?->can('delete students')) {
            $this->toast('Unauthorized', 'You do not have permission to delete students.', 'error');

            return;
        }

        $studentId = (int) $id;
        if ($studentId <= 0) {
            return;
        }

        $student = User::find($studentId);

        if (!$student || !$student->hasAnyRole(['Student', 'student'])) {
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
        $this->resetPage();
    }

    protected function isAdminLike(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin']);
    }

    protected function isInstructorLike(User $user): bool
    {
        return $user->hasAnyRole(['Instructor', 'instructor']);
    }

    protected function query(): Builder
    {
        $q = User::query()
            ->select('users.*')
            ->whereHas('roles', function (Builder $query) {
                $query->whereIn('name', ['Student', 'student']);
            });

        // Limit instructors to students enrolled in their taught courses
        $authUser = auth()->user();
        if ($authUser && $this->isInstructorLike($authUser) && !$this->isAdminLike($authUser)) {
            $q->whereHas('enrollments.course.instructors', function (Builder $sub) use ($authUser) {
                $sub->where('users.id', $authUser->id);
            });
        }

        if ($this->search !== '') {
            $search = $this->search;
            $q->where(function (Builder $sub) use ($search) {
                $sub->where('users.first_name', 'like', "%{$search}%")
                    ->orWhere('users.last_name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%")
                    ->orWhere('users.mobile_no', 'like', "%{$search}%");
            });
        }

        if (in_array($this->filterStatus, ['Y', 'N'], true)) {
            $q->where('users.status', $this->filterStatus);
        }

        if (!empty($this->filterEnrollmentStatus)) {
            $q->whereHas('enrollments', function (Builder $sub) {
                $sub->where('status', $this->filterEnrollmentStatus);

                if ($this->filterCourseId) {
                    $sub->where('course_id', $this->filterCourseId);
                }
            });
        } elseif ($this->filterCourseId) {
            $q->whereHas('enrollments', function (Builder $sub) {
                $sub->where('course_id', $this->filterCourseId);
            });
        }

        $allowedSort = ['first_name', 'email', 'created_at', 'status'];
        if (in_array($this->sortField, $allowedSort, true)) {
            $q->orderBy($this->sortField, $this->sortDirection);
        }

        return $q;
    }

    public function render()
    {
        $coursesQuery = Course::query()->orderBy('title');

        $authUser = auth()->user();
        if ($authUser && $this->isInstructorLike($authUser) && !$this->isAdminLike($authUser)) {
            $coursesQuery->whereHas('instructors', function (Builder $q) use ($authUser) {
                $q->where('users.id', $authUser->id);
            });
        }

        $courses = $coursesQuery->get(['id', 'title']);

        $students = $this->query()
            ->with(['country'])
            ->withCount('enrollments')
            ->paginate($this->perPage);

        return view('livewire.student-management.students', [
            'students' => $students,
            'courses' => $courses,
        ]);
    }
}
