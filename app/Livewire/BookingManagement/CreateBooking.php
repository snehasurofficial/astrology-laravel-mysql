<?php

namespace App\Livewire\BookingManagement;

use Livewire\Component;
use App\Models\Booking;
use App\Models\Slot;
use App\Models\Astrologer;
use App\Traits\WithWalletPayment;
use App\Services\NotificationService;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CreateBooking extends Component
{
    use WithWalletPayment, WithSweetAlert;

    public $name;
    public $phone;
    public $email;
    public $consultationType = 'video';
    public $birthDate;
    public $birthTime;
    public $place;
    public $astrologer;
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
        $this->updatedDate();
    }

    public function updatedDate()
    {
        $this->availableSlots = collect();
        if ($this->astrologer && $this->date) {
            $astrologer = Astrologer::find($this->astrologer);
            $duration = $astrologer?->duration ?? 30;
            $dayOfWeek = date('l', strtotime($this->date));
            $availabilities = $astrologer?->availabilities()->where('day', $dayOfWeek)->get();
            $existingBookings = Booking::where('astrologer_id', $this->astrologer)
                ->whereDate('scheduled_at', $this->date)
                ->whereIn('status', ['pending', 'confirmed'])
                ->get(['scheduled_at', 'duration']);

            $slots = collect();
            foreach ($availabilities as $availability) {
                $from = strtotime($this->date . ' ' . $availability->from_time);
                $to = strtotime($this->date . ' ' . $availability->to_time);
                $durationSec = $duration * 60;
                for ($start = $from; $start + $durationSec <= $to; $start += $durationSec) {
                    $end = $start + $durationSec;
                    $overlap = false;
                    foreach ($existingBookings as $booking) {
                        $bookingStart = strtotime($booking->scheduled_at);
                        $bookingEnd = $bookingStart + ($booking->duration * 60);
                        if ($start < $bookingEnd && $end > $bookingStart) {
                            $overlap = true;
                            break;
                        }
                    }
                    if (!$overlap) {
                        $slots->push((object) [
                            'id' => 'generated_' . $availability->id . '_' . $start,
                            'start_time' => date('H:i', $start),
                            'end_time' => date('H:i', $end),
                            'is_generated' => true
                        ]);
                    }
                }
            }
            $this->availableSlots = $slots;
            logger()->debug('Generated slots:', [
                'astrologer_id' => $this->astrologer,
                'date' => $this->date,
                'duration' => $duration,
                'count' => $slots->count(),
                'slots' => $slots->map(fn($s) => $s->start_time . ' - ' . $s->end_time)->toArray()
            ]);
        }
    }

    public function updatedAstrologer()
    {
        $this->updatedDate();
        $this->updateBookingAmount();
    }


    public function updateBookingAmount()
    {
        if ($this->astrologer) {
            $astrologer = Astrologer::find($this->astrologer);
            $duration = $astrologer?->duration ?? 30;
            if ($astrologer && $astrologer->rate) {
                $this->bookingAmount = ($astrologer->rate / 30) * $duration;
            }
        }
    }

    public function submit()
    {
        $isPseudo = is_string($this->timeSlot) && str_starts_with($this->timeSlot, 'availability_');
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'consultationType' => ['required', Rule::in(['video','phone','inperson'])],
            'date' => 'required|date',
            'timeSlot' => ['required', function($attribute, $value, $fail) {
                $validIds = collect($this->availableSlots)->pluck('id')->all();
                if (!in_array($value, $validIds)) {
                    $fail('The selected time slot is invalid.');
                }
            }],
            'payment' => ['required', Rule::in(['upi','card','cod','wallet'])],
        ]);

        // Determine requested start and end time
        $astrologer = Astrologer::find($this->astrologer);
        $duration = $astrologer?->duration ?? 30;
        $pseudoSlot = collect($this->availableSlots)->first(function($slot) {
            return $slot->id == $this->timeSlot;
        });
        $requestedStart = $this->date . ' ' . (isset($pseudoSlot->start_time) ? $pseudoSlot->start_time : '00:00:00');
        $requestedEnd = $this->date . ' ' . (isset($pseudoSlot->end_time) ? $pseudoSlot->end_time : '00:00:00');
        if (!$pseudoSlot) {
            $this->addError('timeSlot', 'Selected slot is no longer available.');
            return;
        }

        // Check for overlapping bookings for this astrologer on this date
        $overlap = Booking::where('astrologer_id', $this->astrologer)
            ->whereDate('scheduled_at', $this->date)
            ->where(function($query) use ($requestedStart, $requestedEnd) {
                $query->where(function($q) use ($requestedStart, $requestedEnd) {
                    $q->where('scheduled_at', '<', $requestedEnd)
                      ->whereRaw("DATE_ADD(scheduled_at, INTERVAL duration MINUTE) > ?", [$requestedStart]);
                });
            })
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();
        if ($overlap) {
            $this->addError('timeSlot', 'This time slot is already booked for the selected astrologer.');
            return;
        }

        $slot = $slot ?? null;

        try {
            DB::beginTransaction();

            // Calculate wallet payment split
            $astrologer = Astrologer::find($this->astrologer);
            $totalAmount = ($astrologer->rate / 30) * $duration;

            $paymentSplit = $this->calculateWalletPayment($totalAmount);
            $walletAmount = $paymentSplit['wallet_amount'];
            $remainingAmount = $paymentSplit['remaining_amount'];

            // Process wallet payment if applicable
            if ($walletAmount > 0) {
                $this->processWalletPayment(
                    userId: Auth::id(),
                    amount: $walletAmount,
                    type: 'booking_payment',
                    description: "Booking payment for {$astrologer->name}",
                    relatedId: null, // Will update after booking creation
                    relatedType: 'App\\Models\\Booking'
                );
            }

            $booking = Booking::create([
                'user_id' => Auth::id(),
                'name' => $this->name,
                'phone' => $this->phone,
                'email' => $this->email,
                'consultation_type' => $this->consultationType,
                'birth_date' => $this->birthDate,
                'birth_time' => $this->birthTime,
                'place' => $this->place,
                'astrologer_id' => $this->astrologer,
                'duration' => $duration,
                'scheduled_at' => $this->date . ' ' . (isset($pseudoSlot->start_time) ? $pseudoSlot->start_time : '00:00:00'),
                'slot_id' => null,
                'notes' => $this->notes,
                'payment_method' => $this->getPaymentMethodWithWallet($this->payment, $paymentSplit['fully_paid']),
                'promo_code' => $this->promo,
                'status' => $paymentSplit['fully_paid'] ? 'confirmed' : 'pending',
                'type' => 'scheduled',
                'rate' => $totalAmount,
            ]);

            // Prepare start time for notification
            $startTime = $this->date . ' ' . (isset($pseudoSlot->start_time) ? $pseudoSlot->start_time : '00:00:00');
            $startTime = date('M d, Y h:i A', strtotime($startTime));
            app(NotificationService::class)->send(
                userId: Auth::id(),
                title: 'Booking Confirmed',
                message: "Your booking with {$astrologer->name} has been confirmed for $startTime",
                type: 'booking',
                relatedId: $booking->id,
                relatedType: 'App\\Models\\Booking'
            );

            DB::commit();

            $this->toast('Booking created successfully!' . ($walletAmount > 0 ? " ₹{$walletAmount} paid from wallet." : ''), 'success');
            return redirect()->route('bookings.list');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->toast('Failed to create booking: ' . $e->getMessage(), 'error');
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
