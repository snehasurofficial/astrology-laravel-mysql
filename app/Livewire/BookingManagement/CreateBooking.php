<?php

namespace App\Livewire\BookingManagement;

use Livewire\Component;
use App\Models\Booking;
use App\Models\Slot;
use App\Models\Astrologer;
use Illuminate\Validation\Rule;

class CreateBooking extends Component
{
    public $name;
    public $phone;
    public $email;
    public $consultationType = 'video';
    public $birthDate;
    public $birthTime;
    public $place;
    public $astrologer;
    public $duration = 30;
    public $date;
    public $timeSlot;
    public $notes;
    public $payment = 'upi';
    public $promo;

    public $availableAstrologers = [];
    public $availableSlots = [];

    public function mount()
    {
        $this->availableAstrologers = Astrologer::all();
    }

    public function updatedDate()
    {
        $this->availableSlots = [];
        if ($this->astrologer && $this->date) {
            $this->availableSlots = Slot::where('astrologer_id', $this->astrologer)
                ->whereDate('start_time', $this->date)
                ->where('is_booked', false)
                ->get();
        }
    }

    public function updatedAstrologer()
    {
        $this->updatedDate();
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'consultationType' => ['required', Rule::in(['video','phone','inperson'])],
            'duration' => 'required|integer',
            'date' => 'required|date',
            'timeSlot' => 'required|exists:slots,id',
            'payment' => ['required', Rule::in(['upi','card','cod'])],
        ]);

        $slot = Slot::find($this->timeSlot);
        if (!$slot || $slot->is_booked) {
            $this->addError('timeSlot', 'Selected slot is no longer available.');
            return;
        }

        $booking = Booking::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'consultation_type' => $this->consultationType,
            'birth_date' => $this->birthDate,
            'birth_time' => $this->birthTime,
            'place' => $this->place,
            'astrologer_id' => $this->astrologer,
            'duration' => $this->duration,
            'scheduled_at' => $slot->start_time,
            'slot_id' => $slot->id,
            'notes' => $this->notes,
            'payment_method' => $this->payment,
            'promo_code' => $this->promo,
            'status' => 'pending',
            'type' => 'scheduled',
            'rate' => $slot->astrologer->rate ?? null,
        ]);
        $slot->is_booked = true;
        $slot->save();
        session()->flash('message', 'Booking created successfully!');
        return redirect()->route('bookings.list');
    }

    public function render()
    {
        return view('livewire.booking-management.create-booking', [
            'astrologers' => $this->availableAstrologers,
            'slots' => $this->availableSlots,
        ]);
    }
}
