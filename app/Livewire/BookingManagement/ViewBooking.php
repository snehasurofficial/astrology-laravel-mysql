<?php

namespace App\Livewire\BookingManagement;

use Livewire\Component;
use App\Models\Booking;
use App\Traits\WithSweetAlert;

class ViewBooking extends Component
{
    use WithSweetAlert;

    public $bookingId;
    public $booking;
    public $status;

    public function mount($id)
    {
        $this->bookingId = $id;
        $this->booking = Booking::with(['user', 'astrologer', 'slot'])->findOrFail($id);
        $this->status = $this->booking->status;
    }

    public function updateStatus()
    {
        $this->booking->status = $this->status;
        $this->booking->save();
        $this->js("Swal.fire('Updated!', 'Booking status updated', 'success')");
    }

    public function render()
    {
        return view('livewire.booking-management.view-booking');
    }
}
