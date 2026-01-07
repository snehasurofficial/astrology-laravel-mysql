<?php

namespace App\Livewire\BookingManagement;

use App\Models\Booking;
use App\Traits\WithAutoRefund;
use Livewire\Component;
use Livewire\Attributes\On;

class CancelBooking extends Component
{
    use WithAutoRefund;

    public $booking;
    public $cancelReason = '';
    public $showModal = false;
    public $refundInfo = [];

    public function mount(Booking $booking)
    {
        $this->booking = $booking;
        $this->calculateRefund();
    }

    public function calculateRefund()
    {
        $this->refundInfo = $this->calculateRefundAmount(
            $this->booking->rate,
            $this->booking->scheduled_at
        );
    }

    #[On('confirm-cancel')]
    public function confirmCancel()
    {
        $this->showModal = true;
    }

    public function cancel()
    {
        $this->validate([
            'cancelReason' => 'required|string|min:10|max:500',
        ]);

        try {
            $result = $this->cancelBookingWithRefund(
                booking: $this->booking,
                cancelReason: $this->cancelReason,
                autoApprove: true
            );

            if ($result['success']) {
                session()->flash('success', $result['message'] . 
                    ($result['refund_amount'] > 0 
                        ? " Refund of ₹{$result['refund_amount']} will be credited to your wallet." 
                        : ""));
                
                return redirect()->route('bookings.list');
            } else {
                session()->flash('error', $result['message']);
            }

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to cancel booking: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.booking-management.cancel-booking');
    }
}
