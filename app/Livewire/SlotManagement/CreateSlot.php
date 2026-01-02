<?php

namespace App\Livewire\SlotManagement;

use Livewire\Component;
use App\Models\Slot;
use App\Models\Astrologer;
use App\Traits\WithSweetAlert;

class CreateSlot extends Component
{
    use WithSweetAlert;

    public $astrologer_id;
    public $start_time;
    public $end_time;

    public function save()
    {
        $slot = Slot::create([
            'astrologer_id' => $this->astrologer_id,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'is_booked' => false,
        ]);
        $this->js("Swal.fire('Created!', 'Slot created successfully', 'success')");
        $this->reset(['astrologer_id', 'start_time', 'end_time']);
    }

    public function render()
    {
        return view('livewire.slot-management.create-slot');
    }
}
