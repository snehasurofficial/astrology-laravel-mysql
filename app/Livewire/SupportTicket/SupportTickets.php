<?php

namespace App\Livewire\SupportTicket;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SupportTicket;
use App\Traits\WithSweetAlert;

class SupportTickets extends Component
{
    use WithPagination, WithSweetAlert;

    /* -------------------------
     |  UI State
     |-------------------------*/
    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public $selected = [];
    public $selectAll = false;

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
        $q = SupportTicket::with('order');

        // 🔍 Search
        if ($this->search) {
            $q->where(function ($sub) {
                $sub->where('subject', 'like', "%{$this->search}%")
                    ->orWhere('reason', 'like', "%{$this->search}%")
                    ->orWhere('category', 'like', "%{$this->search}%")
                    ->orWhere('status', 'like', "%{$this->search}%")
                    ->orWhereHas('order', function ($order) {
                        $order->where('order_number', 'like', "%{$this->search}%");
                    });
            });
        }

        // 🔃 Allowed sorting fields
        $allowedSorts = [
            'id',
            'created_at',
            'status',
            'category',
        ];

        if (!in_array($this->sortField, $allowedSorts)) {
            $this->sortField = 'created_at';
        }

        return $q->orderBy($this->sortField, $this->sortDirection);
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
     |  Delete Ticket
     |-------------------------*/
    public function confirmDelete($id)
    {
        $this->confirmingDeleteId = $id;
        $this->dispatch('open-delete-modal');
    }

    public function delete()
    {
        if (!$this->confirmingDeleteId) return;

        SupportTicket::find($this->confirmingDeleteId)?->delete();

        $this->confirmingDeleteId = null;
        $this->toast('Success', 'Support ticket deleted', 'success');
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
        return view('livewire.support-tickets.index', [
            'tickets' => $this->query()->paginate($this->perPage),
        ]);
    }
}