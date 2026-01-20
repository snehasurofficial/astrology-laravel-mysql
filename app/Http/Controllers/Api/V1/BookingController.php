<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Astrologer;
use App\Models\Booking;
use App\Services\NotificationService;
use App\Traits\WithWalletPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    use WithWalletPayment;

    /**
     * List bookings for authenticated user
     */
    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 403);
        }
        $bookings = Booking::with(['astrologer', 'astrologer.skills', 'astrologer.languages'])
            ->where('user_id', $user->id)
            ->orderByDesc('scheduled_at')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $bookings
        ]);
    }
    /**
     * Get astrologers list
     */
    public function astrologers()
    {
        $astrologers = Astrologer::select([
            'id',
            'name',
            'rate',
            'duration',
            'experience'
        ])->with(['skills:id,name', 'languages:id,name'])->get();

        $data = $astrologers->map(function ($astrologer) {
            return [
                'id' => $astrologer->id,
                'name' => $astrologer->name,
                'rate' => $astrologer->rate,
                'duration' => $astrologer->duration,
                'image_url' => method_exists($astrologer, 'getFirstMediaUrl') ? $astrologer->getFirstMediaUrl('photo') : null,
                'experience' => $astrologer->experience,
                'rating' => $astrologer->rating,
                'reviews_count' => $astrologer->reviews_count,
                'skills' => $astrologer->skills->pluck('name'),
                'languages' => $astrologer->languages->pluck('name'),
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    /**
     * Get available slots for astrologer & date
     */
    public function availableSlots(Request $request)
    {
        $request->validate([
            'astrologer_id' => 'required|exists:astrologers,id',
            'date' => 'required|date',
        ]);

        $astrologer = Astrologer::find($request->astrologer_id);
        $duration = $astrologer->duration ?? 30;
        $day = date('l', strtotime($request->date));

        $availabilities = $astrologer->availabilities()
            ->where('day', $day)
            ->get();

        $existingBookings = Booking::where('astrologer_id', $astrologer->id)
            ->whereDate('scheduled_at', $request->date)
            ->whereIn('status', ['pending','confirmed'])
            ->get(['scheduled_at','duration']);

        $slots = [];

        foreach ($availabilities as $availability) {
            $from = strtotime($request->date.' '.$availability->from_time);
            $to   = strtotime($request->date.' '.$availability->to_time);
            $step = $duration * 60;

            for ($start = $from; $start + $step <= $to; $start += $step) {

                $end = $start + $step;
                $overlap = false;

                foreach ($existingBookings as $booking) {
                    $bs = strtotime($booking->scheduled_at);
                    $be = $bs + ($booking->duration * 60);

                    if ($start < $be && $end > $bs) {
                        $overlap = true;
                        break;
                    }
                }

                if (!$overlap) {
                    $slots[] = [
                        'id' => 'generated_'.$availability->id.'_'.$start,
                        'start_time' => date('H:i', $start),
                        'end_time'   => date('H:i', $end),
                    ];
                }
            }
        }

        return response()->json([
            'status' => true,
            'duration' => $duration,
            'slots' => $slots
        ]);
    }

    /**
     * Create booking
     */
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'email' => 'nullable|email',
        'consultation_type' => ['required', Rule::in(['video','phone','inperson'])],
        'astrologer_id' => 'required|exists:astrologers,id',
        'date' => 'required|date',
        'slot_id' => 'required|string',
        'payment_method' => ['required', Rule::in(['upi','card','cod','wallet'])],
    ]);

    $astrologer = Astrologer::find($request->astrologer_id);
    $duration   = $astrologer->duration ?? 30;

    // Parse slot_id: 'generated_3_1705833600' or 'availability_3_1705833600'
    $parts = explode('_', $request->slot_id);
    if (count($parts) !== 3) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid slot_id format'
        ], 422);
    }
    [$prefix, $availabilityId, $startTimestamp] = $parts;

    // Create Carbon instance from timestamp
    $slotStart = \Carbon\Carbon::createFromTimestamp((int)$startTimestamp);
    
    // Combine the requested date with the slot's time
    $scheduledAt = \Carbon\Carbon::parse($request->date)
        ->setTimeFrom($slotStart)
        ->format('Y-m-d H:i:s');
    
    // Calculate end time
    $endTime = \Carbon\Carbon::parse($scheduledAt)
        ->addMinutes($duration)
        ->format('Y-m-d H:i:s');

    // Overlap check
    $overlap = Booking::where('astrologer_id', $astrologer->id)
        ->whereDate('scheduled_at', $request->date)
        ->whereIn('status',['pending','confirmed'])
        ->where(function($q) use ($scheduledAt, $endTime) {
            $q->where('scheduled_at','<',$endTime)
              ->whereRaw("DATE_ADD(scheduled_at, INTERVAL duration MINUTE) > ?", [$scheduledAt]);
        })
        ->exists();

    if ($overlap) {
        return response()->json([
            'status' => false,
            'message' => 'Selected slot is already booked'
        ], 422);
    }

    DB::beginTransaction();

    try {
        $totalAmount = ($astrologer->rate / 30) * $duration;

        $paymentSplit = $this->calculateWalletPayment($totalAmount);

        $userId = $request->user_id;

        if ($paymentSplit['wallet_amount'] > 0) {
            $this->processWalletPayment(
                userId: $userId,
                amount: $paymentSplit['wallet_amount'],
                type: 'booking_payment',
                description: "Booking payment for {$astrologer->name}",
                relatedId: null,
                relatedType: Booking::class
            );
        }

        $booking = Booking::create([
            'user_id' => $userId,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'consultation_type' => $request->consultation_type,
            'astrologer_id' => $astrologer->id,
            'duration' => $duration,
            'scheduled_at' => $scheduledAt,
            'slot_id' => null, // Store the original slot_id
            'birth_date' => $request->birth_date,
            'birth_time' => $request->birth_time,
            'place' => $request->birth_place,
            'notes' => $request->notes,
            'payment_method' => $this->getPaymentMethodWithWallet(
                $request->payment_method,
                $paymentSplit['fully_paid']
            ),
            'status' => $paymentSplit['fully_paid'] ? 'confirmed' : 'pending',
            'type' => 'scheduled',
            'rate' => $totalAmount,
        ]);

        // Format notification time properly
        $formattedTime = \Carbon\Carbon::parse($scheduledAt)->format('M d, Y h:i A');
        
        app(NotificationService::class)->send(
            userId: $userId,
            title: 'Booking Confirmed',
            message: "Your booking with {$astrologer->name} is scheduled on {$formattedTime}",
            type: 'booking',
            relatedId: $booking->id,
            relatedType: Booking::class
        );

        DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'Booking created successfully',
            'data' => $booking
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'phone' => 'required|string|max:20',
    //         'email' => 'nullable|email',
    //         'consultation_type' => ['required', Rule::in(['video','phone','inperson'])],
    //         'astrologer_id' => 'required|exists:astrologers,id',
    //         'date' => 'required|date',
    //         'slot_id' => 'required|string',
    //         'payment_method' => ['required', Rule::in(['upi','card','cod','wallet'])],
    //     ]);

    //     $astrologer = Astrologer::find($request->astrologer_id);
    //     $duration   = $astrologer->duration ?? 30;

    //     // Example slot_id: 'generated_3_1705833600'
    //     $parts = explode('_', $request->slot_id);
    //     if (count($parts) !== 3) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Invalid slot_id format'
    //         ], 422);
    //     }
    //     [$prefix, $availabilityId, $startTimestamp] = $parts;

    //     $startTime = date('H:i:s', (int)$startTimestamp);
    //     $scheduledAt = $request->date . ' ' . $startTime;
    //     $endTime = date('Y-m-d H:i:s', strtotime($scheduledAt) + ($duration * 60));

    //     // Overlap check
    //     $overlap = Booking::where('astrologer_id', $astrologer->id)
    //         ->whereDate('scheduled_at', $request->date)
    //         ->whereIn('status',['pending','confirmed'])
    //         ->where(function($q) use ($scheduledAt, $endTime) {
    //             $q->where('scheduled_at','<',$endTime)
    //               ->whereRaw("DATE_ADD(scheduled_at, INTERVAL duration MINUTE) > ?", [$scheduledAt]);
    //         })
    //         ->exists();

    //     if ($overlap) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Selected slot is already booked'
    //         ], 422);
    //     }

    //     DB::beginTransaction();

    //     try {
    //         $totalAmount = ($astrologer->rate / 30) * $duration;

    //         $paymentSplit = $this->calculateWalletPayment($totalAmount);

    //         $userId = $request->user_id;

    //         if ($paymentSplit['wallet_amount'] > 0) {
    //             $this->processWalletPayment(
    //                 userId: $userId,
    //                 amount: $paymentSplit['wallet_amount'],
    //                 type: 'booking_payment',
    //                 description: "Booking payment for {$astrologer->name}",
    //                 relatedId: null,
    //                 relatedType: Booking::class
    //             );
    //         }

    //         $booking = Booking::create([
    //             'user_id' => $userId,
    //             'name' => $request->name,
    //             'phone' => $request->phone,
    //             'email' => $request->email,
    //             'consultation_type' => $request->consultation_type,
    //             'astrologer_id' => $astrologer->id,
    //             'duration' => $duration,
    //             'scheduled_at' => $scheduledAt,
    //             'notes' => $request->notes,
    //             'payment_method' => $this->getPaymentMethodWithWallet(
    //                 $request->payment_method,
    //                 $paymentSplit['fully_paid']
    //             ),
    //             'status' => $paymentSplit['fully_paid'] ? 'confirmed' : 'pending',
    //             'type' => 'scheduled',
    //             'rate' => $totalAmount,
    //         ]);

    //         app(NotificationService::class)->send(
    //             userId: $userId,
    //             title: 'Booking Confirmed',
    //             message: "Your booking with {$astrologer->name} is scheduled on ".date('M d, Y h:i A', strtotime($scheduledAt)),
    //             type: 'booking',
    //             relatedId: $booking->id,
    //             relatedType: Booking::class
    //         );

    //         DB::commit();

    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Booking created successfully',
    //             'data' => $booking
    //         ]);

    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         return response()->json([
    //             'status' => false,
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Get session duration by astrologer ID
     */
    public function sessionDuration(Request $request, $astrologerId)
    {
        $astrologer = Astrologer::find($astrologerId);
        if (!$astrologer) {
            return response()->json([
                'status' => false,
                'message' => 'Astrologer not found'
            ], 404);
        }
        return response()->json([
            'status' => true,
            'astrologer_id' => $astrologer->id,
            'duration' => $astrologer->duration
        ]);
    }
}
