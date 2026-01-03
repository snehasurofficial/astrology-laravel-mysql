<?php

namespace App\Livewire\OrderManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\DB;

class Orders extends Component
{
    use WithPagination, WithSweetAlert;

    // UI state
    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public $selected = [];
    public $selectAll = false;

    // Delete
    public $confirmingDeleteId = null;

    protected $queryString = [
        'search'        => ['except' => ''],
        'sortField'     => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'perPage'       => ['except' => 10],
    ];

    /* -------------------------
     |  Lifecycle
     |-------------------------*/
    public function updatingSearch()
    {
        $this->resetPage();
    }

    /* -------------------------
     |  Query Builder
     |-------------------------*/
    protected function query()
    {
        $q = Order::query();

        // 🔍 Search
        if ($this->search) {
            $q->where(function ($sub) {
                $sub->where('order_number', 'like', "%{$this->search}%")
                    ->orWhere('payment_method', 'like', "%{$this->search}%")
                    ->orWhere('payment_status', 'like', "%{$this->search}%")
                    ->orWhere('payment_date', 'like', "%{$this->search}%")
                    ->orWhere('order_status', 'like', "%{$this->search}%")
                    ->orWhere('created_at', 'like', "%{$this->search}%");
            });
        }

        // 🔃 Sorting (safe fields)
        $allowedSorts = [
            'order_number',
            'created_at',
        ];

        if (!in_array($this->sortField, $allowedSorts)) {
            $this->sortField = 'created_at';
        }

        $q->orderBy($this->sortField, $this->sortDirection);

        return $q;
    }

    /* -------------------------
     |  Sorting
     |-------------------------*/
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

    /* -------------------------
     |  Toggle Status (generic)
     |-------------------------*/
    public function toggleStatus($orderId, $value, $column)
    {
        if (!in_array($column, ['order_status', 'payment_status'])) {
            return;
        }

        $order = Order::find($orderId);
        if (!$order) return;

        $order->$column = $value;
        $order->save();

        $this->toast('Success', 'Status updated', 'success');
    }

    /* -------------------------
     |  Select All
     |-------------------------*/
    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selected = $this->query()
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->toArray();
        } else {
            $this->selected = [];
        }
    }

    /* -------------------------
     |  Delete
     |-------------------------*/
    public function confirmDelete($id)
    {
        $this->confirmingDeleteId = $id;
        $this->dispatch('open-delete-modal');
    }

    public function delete()
    {
        if (!$this->confirmingDeleteId) return;

        Order::find($this->confirmingDeleteId)?->delete();

        $this->confirmingDeleteId = null;
        $this->toast('Success', 'Order deleted', 'success');
        $this->resetSelection();
    }

    protected function resetSelection()
    {
        $this->selected = [];
        $this->selectAll = false;
    }

    /* -------------------------
     |  Render
     |-------------------------*/
    public function render()
    {
        return view('livewire.order-management.orders', [
            'orders' => $this->query()->paginate($this->perPage),
        ]);
    }
}
