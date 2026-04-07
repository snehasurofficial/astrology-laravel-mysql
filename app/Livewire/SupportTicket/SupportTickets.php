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
    public $filterStatus = 'all';
    public $filterCategory = 'all';

    public $confirmingDeleteId = null;

    protected $queryString = [
        'search'        => ['except' => ''],
        'sortField'     => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'filterStatus'  => ['except' => 'all'],
        'filterCategory'=> ['except' => 'all'],
        'perPage'       => ['except' => 10],
    ];

    /* -------------------------
     |  Lifecycle
     |-------------------------*/
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterCategory()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    /* -------------------------
     |  Query Builder
     |-------------------------*/
    protected function query()
    {
        $q = SupportTicket::query()->with(['user', 'assignedAdmin', 'order']);

        if ($this->search) {
            $q->where(function ($sub) {
                $search = "%{$this->search}%";

                $sub->where('id', 'like', $search)
                    ->orWhere('subject', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('reason', 'like', $search)
                    ->orWhere('category', 'like', $search)
                    ->orWhere('status', 'like', $search)
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('first_name', 'like', $search)
                            ->orWhere('last_name', 'like', $search)
                            ->orWhere('email', 'like', $search);
                    })
                    ->orWhereHas('order', function ($order) use ($search) {
                        $order->where('order_number', 'like', $search);
                    });
            });
        }

        if ($this->filterStatus !== 'all') {
            $q->where('status', $this->filterStatus);
        }

        if ($this->filterCategory !== 'all') {
            $q->where('category', $this->filterCategory);
        }

        $allowedSorts = [
            'id',
            'created_at',
            'updated_at',
            'status',
            'category',
            'subject',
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
    }

    /* -------------------------
     |  Render
     |-------------------------*/
    public function render()
    {
        return view('livewire.support-tickets.index', [
            'tickets' => $this->query()->paginate($this->perPage),
            'ticketCategories' => SupportTicket::categoryOptions(),
        ]);
    }
}
