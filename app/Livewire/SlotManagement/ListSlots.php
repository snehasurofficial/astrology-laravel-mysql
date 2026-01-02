<?php

namespace App\Livewire\SlotManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Slot;
use App\Models\Astrologer;

class ListSlots extends Component
{
    use WithPagination;

    public $search = '';
    public $astrologerId = '';
    public $sortField = 'start_time';
    public $sortDirection = 'asc';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function deleteSlot($id)
    {
        $slot = Slot::find($id);
        if ($slot) {
            $slot->delete();
            session()->flash('message', 'Slot deleted successfully.');
        }
    }

    public function render()
    {
        $query = Slot::query()->with('astrologer');
        if ($this->search) {
            $query->whereHas('astrologer', function($q) {
                $q->where('name', 'like', "%{$this->search}%");
            });
        }
        if ($this->astrologerId) {
            $query->where('astrologer_id', $this->astrologerId);
        }
        $query->orderBy($this->sortField, $this->sortDirection);
        $slots = $query->paginate(15);
        return view('livewire.slot-management.list-slots', [
            'slots' => $slots,
        ]);
    }
}
