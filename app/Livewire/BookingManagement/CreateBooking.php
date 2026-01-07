<?php

namespace App\Livewire\BookingManagement;

use Livewire\Component;
use App\Models\Booking;
use App\Models\Slot;
use App\Models\Astrologer;
use App\Traits\WithWalletPayment;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CreateBooking extends Component
{
    use WithWalletPayment;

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
    public $bookingAmount = 0;

    public function mount()
    {
        $this->availableAstrologers = Astrologer::all();
        $this->initializeWalletPayment();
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
        $this->updateBookingAmount();
    }

    public function updatedDuration()
    {
        $this->updateBookingAmount();
    }

    public function updateBookingAmount()
    {
        if ($this->astrologer && $this->duration) {
            $astrologer = Astrologer::find($this->astrologer);
            if ($astrologer && $astrologer->rate) {
                // Calculate based on duration (rate is per 30 minutes typically)
                $this->bookingAmount = ($astrologer->rate / 30) * $this->duration;
            }
        }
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
            'payment' => ['required', Rule::in(['upi','card','cod','wallet'])],
        ]);

        $slot = Slot::find($this->timeSlot);
        if (!$slot || $slot->is_booked) {
            $this->addError('timeSlot', 'Selected slot is no longer available.');
            return;
        }

        try {
            DB::beginTransaction();

            // Calculate wallet payment split
            $astrologer = Astrologer::find($this->astrologer);
            $totalAmount = ($astrologer->rate / 30) * $this->duration;
            
            $paymentSplit = $this->calculateWalletPayment($totalAmount);
            $walletAmount = $paymentSplit['wallet_amount'];
            $remainingAmount = $paymentSplit['remaining_amount'];

            // Process wallet payment if applicable
            if ($walletAmount > 0) {
                $this->processWalletPayment(
                    userId: auth()->id(),
                    amount: $walletAmount,
                    type: 'booking_payment',
                    description: "Booking payment for {$astrologer->name}",
                    relatedId: null, // Will update after booking creation
                    relatedType: 'App\Models\Booking'
                );
            }

            $booking = Booking::create([
                'user_id' => auth()->id(),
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
                'payment_method' => $this->getPaymentMethodWithWallet($this->payment, $paymentSplit['fully_paid']),
                'promo_code' => $this->promo,
                'status' => $paymentSplit['fully_paid'] ? 'confirmed' : 'pending',
                'type' => 'scheduled',
                'rate' => $totalAmount,
            ]);

            $slot->is_booked = true;
            $slot->save();

            // Send notification
            app(NotificationService::class)->send(
                userId: auth()->id(),
                title: 'Booking Confirmed',
                message: "Your booking with {$astrologer->name} has been confirmed for " . $slot->start_time->format('M d, Y h:i A'),
                type: 'booking',
                relatedId: $booking->id,
                relatedType: 'App\Models\Booking'
            );

            DB::commit();

            session()->flash('message', 'Booking created successfully!' . ($walletAmount > 0 ? " ₹{$walletAmount} paid from wallet." : ''));
            return redirect()->route('bookings.list');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Failed to create booking: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.booking-management.create-booking', [
            'astrologers' => $this->availableAstrologers,
            'slots' => $this->availableSlots,
        ]);
    }
}
