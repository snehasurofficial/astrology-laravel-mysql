<?php

namespace App\Livewire\AstrologerManagement;

use Livewire\Component;
use App\Models\Astrologer;

class ShowAstrologer extends Component
{
    public Astrologer $astrologer;

    public function mount(Astrologer $astrologer)
    {
        $this->astrologer = $astrologer;
    }

    public function render()
    {
        $astrologer = $this->astrologer->load([
            'languages',
            'skills',
            'availabilities',
            'user',
            'bookings'
        ]);
        
        // Get statistics
        $totalBookings = $astrologer->bookings()->count();
        $completedBookings = $astrologer->bookings()->where('status', 'completed')->count();
        
        // Calculate total earnings from rate * duration
        $completedBookingsList = $astrologer->bookings()
            ->where('status', 'completed')
            ->get();
        $totalEarnings = $completedBookingsList->sum(function($booking) {
            return ($booking->rate ?? 0) * ($booking->duration ?? 0);
        });

        return view('livewire.astrologer-management.show-astrologer', [
            'astrologer' => $astrologer,
            'totalBookings' => $totalBookings,
            'completedBookings' => $completedBookings,
            'totalEarnings' => $totalEarnings,
        ]);
    }
}
