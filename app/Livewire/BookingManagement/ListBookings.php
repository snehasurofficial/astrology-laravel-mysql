<?php

namespace App\Livewire\BookingManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Booking;
use App\Models\Astrologer;
use App\Models\User;

class ListBookings extends Component
{
    public $previewBooking = null;
    public $showPreviewModal = false;

    public function preview($id)
    {
        $this->previewBooking = Booking::with(['user', 'astrologer'])->find($id);
        $this->showPreviewModal = true;
    }

    public function closePreviewModal()
    {
        $this->showPreviewModal = false;
        $this->previewBooking = null;
    }

    use WithPagination;

    public $search = '';
    public $filterStatus = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function deleteBooking($id)
    {
        $booking = Booking::find($id);
        if ($booking) {
            $booking->delete();
            session()->flash('message', 'Booking deleted successfully.');
        }
    }

    public function render()
    {
        $query = Booking::query()->with(['user', 'astrologer', 'slot']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('phone', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%");
            });
            $query->orWhereHas('astrologer', function($q) {
                $q->where('name', 'like', "%{$this->search}%");
            });
        }
        if ($this->filterStatus !== '') {
            $query->where('status', $this->filterStatus);
        }
        $query->orderBy($this->sortField, $this->sortDirection);

        $bookings = $query->paginate(15);

        return view('livewire.booking-management.list-bookings', [
            'bookings' => $bookings,
        ]);
    }
}
