<?php

namespace App\Livewire\AstrologerManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Astrologer;

class ListAstrologers extends Component
{
    use WithPagination;

    public $search = '';
    public $filterKyc = '';
    public $filterStatus = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Astrologer::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('languages', 'like', "%{$this->search}%");
            });
        }

        if ($this->filterKyc !== '') {
            $query->where('kyc_status', $this->filterKyc);
        }

        if ($this->filterStatus !== '') {
            $query->where('online_status', $this->filterStatus);
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        return view('livewire.astrologer-management.list-astrologers', [
            'astrologers' => $query->paginate(15),
        ]);
    }
}
