<?php

namespace App\Livewire\CustomersManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Customer;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\DB;

class Customers extends Component
{
    use WithPagination, WithSweetAlert;

    // UI state
    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $filterStatus = 'all'; // all / Y / N
    public $filterNew = false; // last 30 days
    public $selected = []; // selected user ids for bulk actions
    public $selectAll = false;

    // confirmations
    public $confirmingDeleteId = null;
    public $confirmingBulkDelete = false;
    public $bulkAction = null; // 'delete'|'set_active'|'set_inactive'

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'filterStatus' => ['except' => 'all'],
        'perPage' => ['except' => 10],
    ];

    protected $listeners = [
        'refreshCustomers' => '$refresh',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterNew()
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
        ->leftJoin('customers', 'users.id', '=', 'customers.user_id')
        ->select('users.*')

        //  ONLY users with Customer role
        ->whereHas('roles', function ($query) {
            $query->where('name', 'Customer');
        });

    //  Search filter
    if ($this->search) {
        $q->where(function ($sub) {
            $sub->where('users.first_name', 'like', "%{$this->search}%")
                ->orWhere('users.last_name', 'like', "%{$this->search}%")
                ->orWhere('users.email', 'like', "%{$this->search}%")
                ->orWhere('users.mobile_no', 'like', "%{$this->search}%");
        });
    }

    //  Status filter
    if (in_array($this->filterStatus, ['Y', 'N'])) {
        $q->where('users.status', $this->filterStatus);
    }

    //  New users (last 30 days)
    if ($this->filterNew) {
        $q->where('users.created_at', '>=', now()->subDays(30));
    }

    //  Sorting (whitelisted)
    $allowedSort = ['first_name', 'email', 'created_at', 'status'];

    if (! in_array($this->sortField, $allowedSort)) {
        $this->sortField = 'created_at';
    }

    $q->orderBy('users.' . $this->sortField, $this->sortDirection);

    return $q;
}


    // protected function query()
    // {
    //     $q = User::query()
    //         ->leftJoin('customers', 'users.id', '=', 'customers.user_id')
    //         ->select('users.*');
    //         whereDoesntHave('roles', function ($query) {
    //             $query->whereIn('name', ['Super Admin', 'User']);
    //         })->pluck('name', 'id');

    //     if ($this->search) {
    //         $q->where(function ($sub) {
    //             $sub->where('users.first_name', 'like', "%{$this->search}%")
    //                 ->orWhere('users.last_name', 'like', "%{$this->search}%")
    //                 ->orWhere('users.email', 'like', "%{$this->search}%")
    //                 ->orWhere('users.mobile_no', 'like', "%{$this->search}%");
    //         });
    //     }

    //     if ($this->filterStatus === 'Y' || $this->filterStatus === 'N') {
    //         $q->where('users.status', $this->filterStatus);
    //     }

    //     if ($this->filterNew) {
    //         $q->where('users.created_at', '>=', now()->subDays(30));
    //     }

    //     // allow sorting by some fields only
    //     $allowedSort = ['first_name', 'email', 'created_at', 'status'];
    //     if (!in_array($this->sortField, $allowedSort)) {
    //         $this->sortField = 'created_at';
    //     }

    //     $q->orderBy($this->sortField, $this->sortDirection);

    //     return $q;
    // }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function toggleStatus($userId, $value)
    {
        $user = User::find($userId);
        if (! $user) return;

        $user->status = $value;
        $user->save();

         $this->toast('Success', 'Status updated', 'success');

    }

    // Single delete confirm
    public function confirmDelete($id)
    {
        $this->confirmingDeleteId = $id;
        $this->dispatch('open-delete-modal');
    }

    public function delete()
    {
        if (! $this->confirmingDeleteId) return;

        DB::transaction(function () {
            $id = $this->confirmingDeleteId;
            // optionally remove related customers entry
            Customer::where('user_id', $id)->delete();
            User::where('id', $id)->delete();
        });

        $this->confirmingDeleteId = null;
        $this->toast('Success', 'Customer deleted', 'success');
        $this->resetBulkSelection();
        $this->dispatch('refreshCustomers');
    }

    // Bulk actions
    public function confirmBulkAction($action)
    {
        if (empty($this->selected)) {
            $this->toast('Success', 'No customers selected', 'error');
            return;
        }
        $this->bulkAction = $action;
        if ($action === 'delete') {
            $this->confirmingBulkDelete = true;
            $this->dispatch('open-bulk-delete-modal');
        } else {
            $this->performBulkAction();
        }
    }

    public function performBulkAction()
    {
        if ($this->bulkAction === 'delete') {
            User::whereIn('id', $this->selected)->each(function ($u) {
                Customer::where('user_id', $u->id)->delete();
                $u->delete();
            });
            $this->toast('Success', 'Selected customers deleted', 'success');
        } elseif ($this->bulkAction === 'set_active') {
            User::whereIn('id', $this->selected)->update(['status' => 'Y']);
            $this->toast('Success', 'Selected set to Active', 'success');
        } elseif ($this->bulkAction === 'set_inactive') {
            User::whereIn('id', $this->selected)->update(['status' => 'N']);
            $this->toast('Success', 'Selected set to Inactive', 'success');
        }

        $this->resetBulkSelection();
        $this->dispatch('refreshCustomers');
    }

    public function resetBulkSelection()
    {
        $this->selected = [];
        $this->selectAll = false;
        $this->bulkAction = null;
        $this->confirmingBulkDelete = false;
    }

    public function render()
    {
        $users = $this->query()->paginate($this->perPage);

        return view('livewire.customers-management.customers', [
            'users' => $users
        ]);
    }
        public function show($id)
        {
            return redirect()->route('customer.show', $id);
        }


}
