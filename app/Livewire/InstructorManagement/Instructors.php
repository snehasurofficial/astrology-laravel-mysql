<?php

namespace App\Livewire\InstructorManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Traits\WithSweetAlert;
use Livewire\Attributes\On;

class Instructors extends Component
{
    use WithPagination, WithSweetAlert;

    // UI state
    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $filterStatus = 'all'; // all / Y / N
    public $selected = [];
    public $selectAll = false;

    // confirmations
    public $confirmingDeleteId = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'filterStatus' => ['except' => 'all'],
        'perPage' => ['except' => 10],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selected = $this->query()->pluck('users.id')->map(function ($id) {
                return (string)$id;
            })->toArray();
        } else {
            $this->selected = [];
        }
    }

    protected function query()
    {
        $q = User::query()
            ->select('users.*')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'instructor');
            });

        // Search filter
        if ($this->search) {
            $q->where(function ($sub) {
                $sub->where('users.first_name', 'like', "%{$this->search}%")
                    ->orWhere('users.last_name', 'like', "%{$this->search}%")
                    ->orWhere('users.email', 'like', "%{$this->search}%")
                    ->orWhere('users.mobile_no', 'like', "%{$this->search}%");
            });
        }

        // Status filter
        if (in_array($this->filterStatus, ['Y', 'N'])) {
            $q->where('users.status', $this->filterStatus);
        }

        // Sorting
        $allowedSort = ['first_name', 'email', 'created_at', 'status'];
        if (in_array($this->sortField, $allowedSort)) {
            $q->orderBy($this->sortField, $this->sortDirection);
        }

        return $q;
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function confirmDelete($id)
    {
        $this->confirmingDeleteId = $id;
    }

    #[On('deleteConfirmed')]
    public function deleteInstructor()
    {
        if (!$this->confirmingDeleteId) {
            return;
        }

        $instructor = User::find($this->confirmingDeleteId);

        if ($instructor) {
            // Check if instructor has courses
            $coursesCount = $instructor->taughtCourses()->count();
            
            if ($coursesCount > 0) {
                $this->toast('Cannot Delete', "This instructor has {$coursesCount} course(s). Please reassign or delete them first.", 'error');
                $this->confirmingDeleteId = null;
                return;
            }

            $instructor->removeRole('instructor');
            $instructor->delete();

            $this->toast('Deleted!', 'Instructor removed successfully.');
        }

        $this->confirmingDeleteId = null;
    }

    public function render()
    {
        $instructors = $this->query()
            ->with(['taughtCourses', 'country'])
            ->paginate($this->perPage);

        return view('livewire.instructor-management.instructors', [
            'instructors' => $instructors,
        ]);
    }
}
