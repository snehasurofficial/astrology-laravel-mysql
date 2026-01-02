<?php

namespace App\Livewire\SlotManagement;

use Livewire\Component;
use App\Models\Slot;
use App\Models\Astrologer;
use App\Traits\WithSweetAlert;

class EditSlot extends Component
{
    use WithSweetAlert;

    public $slotId;
    public $slot;
    public $astrologer_id;
    public $start_time;
    public $end_time;
    public $is_booked;

    public function mount($id)
    {
        $this->slotId = $id;
        $this->slot = Slot::findOrFail($id);
        $this->astrologer_id = $this->slot->astrologer_id;
        $this->start_time = $this->slot->start_time;
        $this->end_time = $this->slot->end_time;
        $this->is_booked = $this->slot->is_booked;
    }

    public function save()
    {
        $this->slot->astrologer_id = $this->astrologer_id;
        $this->slot->start_time = $this->start_time;
        $this->slot->end_time = $this->end_time;
        $this->slot->is_booked = $this->is_booked;
        $this->slot->save();
        $this->js("Swal.fire('Saved!', 'Slot updated successfully', 'success')");
    }

    public function render()
    {
        return view('livewire.slot-management.edit-slot');
    }
}
