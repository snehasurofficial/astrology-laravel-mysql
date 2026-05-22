<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Astrologer;
use App\Models\Booking;
use App\Services\AuthkeyWhatsappService;
use App\Services\NotificationService;
use App\Traits\WithAutoRefund;
use App\Traits\WithWalletPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    use WithAutoRefund, WithWalletPayment;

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
            'experience',
            'display_name'
        ])
            ->where('is_active', 1)
            ->where('kyc_status', 'approved')
            ->where('id', '!=', 15)
            ->with(['skills:id,name', 'languages:id,name'])
            ->get();

        $data = $astrologers->map(function ($astrologer) {
            return [
                'id' => $astrologer->id,
                'name' => $astrologer->name,
                'display_name' => $astrologer->display_name,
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
        $rate = $astrologer->rate ?? 0;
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
            'rate' => $rate,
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
            'consultation_type' => ['required', Rule::in(['video', 'phone', 'inperson'])],
            'astrologer_id' => 'required|exists:astrologers,id',
            'date' => 'required|date',
            'slot_id' => 'required|string',
            'payment_method' => ['required', Rule::in(['upi', 'card', 'cod', 'wallet', 'razorpay'])],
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
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($q) use ($scheduledAt, $endTime) {
                $q->where('scheduled_at', '<', $endTime)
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
            if($astrologer->id == 15){
                 $totalAmount = ($request->rate / 30) * $duration;
            }else{
                $totalAmount = ($astrologer->rate / 30) * $duration;
            }


            $paymentSplit = $this->calculateWalletPayment($totalAmount);

            $userId = $request->user_id ?? ($request->user() ? $request->user()->id : null);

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
                'place' => $request->place,
                'notes' => $request->notes,
                'payment_method' => $this->getPaymentMethodWithWallet(
                    $request->payment_method,
                    $paymentSplit['fully_paid']
                ),
                // 'status' => $paymentSplit['fully_paid'] ? 'confirmed' : 'pending',
                'status' => 'confirmed',
                'type' => 'scheduled',
                'rate' => $totalAmount,
            ]);

            // Log booking creation
            \App\Models\BookingLog::create([
                'booking_id' => $booking->id,
                'user_id' => $userId,
                'action' => 'created',
                'description' => 'Booking created',
                'meta' => [
                    'scheduled_at' => $scheduledAt,
                    'slot_id' => $request->slot_id,
                    'rate' => $booking->rate,
                ],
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
    /**
     * Show a single booking for the authenticated user
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 403);
        }
        $booking = Booking::with(['astrologer', 'astrologer.skills', 'astrologer.languages'])
            ->where('user_id', $user->id)
            ->find($id);
        if (!$booking) {
            return response()->json([
                'status' => false,
                'message' => 'Booking not found'
            ], 404);
        }
        return response()->json([
            'status' => true,
            'data' => $booking
        ]);
    }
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

        /**
     * Get all bookings for a given astrologer ID
     */
    public function bookingsByAstrologer($astrologerId)
    {
        // Here, $astrologerId is actually user_id
        $astrologer = Astrologer::with(['skills:id,name', 'languages:id,name'])
            ->where('user_id', $astrologerId)
            ->first();

        if (!$astrologer) {
            return response()->json([
                'status' => false,
                'message' => 'Astrologer not found for given user_id',
                'data' => []
            ], 404);
        }

        $bookings = Booking::with(['user'])
            ->where('astrologer_id', $astrologer->id)
            ->orderByDesc('scheduled_at')
            ->get();
        return response()->json([
            'status' => true,
            'data' => $bookings,
            'astrologer_id' => $astrologer->id,
            'astrologer' => [
                'id' => $astrologer->id,
                'user_id' => $astrologer->user_id,
                'name' => $astrologer->name,
                'rate' => $astrologer->rate,
                'duration' => $astrologer->duration,
                'image_url' => method_exists($astrologer, 'getFirstMediaUrl') ? $astrologer->getFirstMediaUrl('photo') : null,
                'experience' => $astrologer->experience,
                'rating' => $astrologer->rating,
                'reviews_count' => $astrologer->reviews_count,
                'skills' => $astrologer->skills->pluck('name'),
                'languages' => $astrologer->languages->pluck('name'),
            ]
        ]);
    }

     /**
     * Get booking details by booking ID (no user check)
     * For admin/system use only
     */
    public function getBookingById($id)
    {
        $booking = Booking::with(['astrologer', 'astrologer.skills', 'astrologer.languages'])->find($id);
        if (!$booking) {
            return response()->json([
                'status' => false,
                'message' => 'Booking not found'
            ], 404);
        }
        return response()->json([
            'status' => true,
            'data' => $booking
        ]);
    }

    /**
     * Update booking details by booking ID (PATCH)
     * Accepts: meeting_id, meeting_started_at, status, astrologer_id
     */
    public function updateBookingById(Request $request, $id, AuthkeyWhatsappService $whatsappService)
    {
        $request->validate([
            'meeting_id' => 'sometimes|nullable|string',
            'meeting_started_at' => 'sometimes|nullable|date',
            'status' => ['sometimes', Rule::in(['pending', 'confirmed', 'completed', 'cancelled', 'rescheduled'])],
            'astrologer_id' => 'sometimes|nullable|exists:astrologers,id',
            'whatsapp_wid' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $booking = Booking::with(['user', 'astrologer', 'astrologer.skills', 'astrologer.languages'])->find($id);

            if (!$booking) {
                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Booking not found'
                ], 404);
            }

            $originalStatus = $booking->status;

            if ($request->has('meeting_id')) {
                $booking->meeting_id = $request->meeting_id;
            }

            if ($request->has('meeting_started_at')) {
                $booking->meeting_started_at = $request->meeting_started_at;
            }

            if ($request->has('status')) {
                $booking->status = $request->status;
            }

            if ($request->has('astrologer_id')) {
                $booking->astrologer_id = $request->astrologer_id;
            }

            $booking->save();

            \App\Models\BookingLog::create([
                'booking_id' => $booking->id,
                'user_id' => $request->user() ? $request->user()->id : null,
                'action' => 'updated',
                'description' => 'Booking updated',
                'meta' => [
                    'fields' => $request->only(['meeting_id', 'meeting_started_at', 'status', 'astrologer_id'])
                ],
            ]);

            DB::commit();

            $whatsAppWid = '29303';
            $recipientMobile = preg_replace('/\D+/', '', (string) ($booking->phone ?: $booking->user?->mobile_no ?: ''));

            if (
                $request->input('status') === 'cancelled'
                && $originalStatus !== 'cancelled'
                && $whatsAppWid
                && $recipientMobile !== ''
            ) {
                $scheduledAt = $booking->scheduled_at ? \Carbon\Carbon::parse($booking->scheduled_at) : null;

                $whatsappSent = $whatsappService->sendBookingCancelled(
                    $recipientMobile,
                    $whatsAppWid,
                    $booking->name ?: ($booking->user?->full_name ?: 'Customer'),
                    $booking->astrologer?->name ?: 'Astrologer',
                    $scheduledAt ? $scheduledAt->format('d-m-Y') : '',
                    $scheduledAt ? $scheduledAt->format('h:i A') : ''
                );

                if (!$whatsappSent) {
                    Log::warning('Booking updated to cancelled but WhatsApp cancellation message failed to send.', [
                        'booking_id' => $booking->id,
                        'mobile' => $recipientMobile,
                    ]);
                }
            }

            return response()->json([
                'status' => true,
                'data' => $booking->fresh(['astrologer', 'astrologer.skills', 'astrologer.languages'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error updating booking', [
                'booking_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Error updating booking: ' . $e->getMessage()
            ], 500);
        }
    }



    public function updateAstrologerNote(Request $request, $id)
    {
        $request->validate([
            'astrologer_note' => 'required|string',
        ]);
        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json([
                'status' => false,
                'message' => 'Booking not found'
            ], 404);
        }
        $booking->astrologer_note = $request->astrologer_note;
        $booking->save();
        return response()->json([
            'status' => true,
            'message' => 'Astrologer note updated successfully',
            'data' => $booking
        ]);
    }

    public function updateAstrologerNoteStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'astrologer_note_status' => ['sometimes', Rule::in(['pending', 'submitted', 'finalized'])],
            'final_confirmation_from_astrologer' => ['sometimes', 'boolean'],
        ]);

        if ($validated === []) {
            return response()->json([
                'status' => false,
                'message' => 'No fields provided to update'
            ], 422);
        }

        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'status' => false,
                'message' => 'Booking not found'
            ], 404);
        }

        foreach ($validated as $field => $value) {
            $booking->{$field} = $value;
        }

        $booking->save();

        \App\Models\BookingLog::create([
            'booking_id' => $booking->id,
            'user_id' => $request->user()?->id,
            'action' => 'astrologer_note_status_updated',
            'description' => 'Astrologer note status updated',
            'meta' => $validated,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Astrologer note status updated successfully',
            'data' => $booking
        ]);
    }

    /**
     * Get details for a specific astrologer
     */
    public function astrologerDetails($idOrSlug)
    {
        $astrologer = is_numeric($idOrSlug)
            ? Astrologer::with(['skills:id,name', 'languages:id,name'])->find($idOrSlug)
            : Astrologer::with(['skills:id,name', 'languages:id,name'])->where('slug', $idOrSlug)->first();

        if (!$astrologer) {
            return response()->json([
                'status' => false,
                'message' => 'Astrologer not found'
            ], 404);
        }

        $data = [
            'id' => $astrologer->id,
            'name' => $astrologer->name,
             'display_name' => $astrologer->display_name,
            'rate' => $astrologer->rate,
            'duration' => $astrologer->duration,
            'image_url' => method_exists($astrologer, 'getFirstMediaUrl') ? $astrologer->getFirstMediaUrl('photo') : null,
            'experience' => $astrologer->experience,
            'rating' => $astrologer->rating,
            'reviews_count' => $astrologer->reviews_count,
            'skills' => $astrologer->skills->pluck('name'),
            'languages' => $astrologer->languages->pluck('name'),
        ];

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    /**
     * Cancel a booking (user or astrologer) with auto-refund.
     */
    public function cancel(Request $request, $id, AuthkeyWhatsappService $whatsappService)
    {
        $request->validate([
            'cancel_reason' => 'nullable|string',
            'whatsapp_wid' => 'nullable|string',
        ]);

        $user = $request->user();
        $booking = Booking::with(['user', 'astrologer', 'slot'])->find($id);

        if (!$booking) {
            return response()->json([
                'status' => false,
                'message' => 'Booking not found'
            ], 404);
        }

        $isAstrologer = $user && $booking->astrologer && $booking->astrologer->user_id == $user->id;
        $isOwner = $user && $booking->user_id == $user->id;

        if (!$isAstrologer && !$isOwner) {
            return response()->json([
                'status' => false,
                'message' => 'Not authorized to cancel this booking'
            ], 403);
        }

        DB::beginTransaction();

        try {
            $cancelReason = $request->input('cancel_reason', 'User requested cancellation');
            $result = $this->cancelBookingWithRefund($booking, $cancelReason);

            if (!$result['success']) {
                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => $result['message']
                ], 422);
            }

            DB::commit();

            $whatsAppWid = $request->input('whatsapp_wid');
            $recipientMobile = preg_replace('/\D+/', '', (string) ($booking->phone ?: $booking->user?->mobile_no ?: ''));

            if ($whatsAppWid && $recipientMobile !== '') {
                $scheduledAt = $booking->scheduled_at ? \Carbon\Carbon::parse($booking->scheduled_at) : null;

                $whatsappSent = $whatsappService->sendBookingCancelled(
                    $recipientMobile,
                    $whatsAppWid,
                    $booking->name ?: ($booking->user?->full_name ?: 'Customer'),
                    $booking->astrologer?->name ?: 'Astrologer',
                    $scheduledAt ? $scheduledAt->format('d-m-Y') : '',
                    $scheduledAt ? $scheduledAt->format('h:i A') : ''
                );

                if (!$whatsappSent) {
                    Log::warning('Booking cancelled but WhatsApp cancellation message failed to send.', [
                        'booking_id' => $booking->id,
                        'mobile' => $recipientMobile,
                    ]);
                }
            }

            return response()->json([
                'status' => true,
                'message' => $result['message'],
                'data' => [
                    'booking' => $booking->fresh(['user', 'astrologer']),
                    'refund' => $result['refund'],
                    'refund_amount' => $result['refund_amount'],
                    'refund_percentage' => $result['refund_percentage'],
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error cancelling booking', [
                'booking_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

     /**
     * Reschedule a booking (user or astrologer)
     */
    public function rescheduleBooking(
        \App\Http\Requests\Api\V1\RescheduleBookingRequest $request,
        AuthkeyWhatsappService $whatsappService
    )
    {
        $user = $request->user();
        $booking = Booking::with(['user', 'astrologer'])->find($request->booking_id);
        if (!$booking) {
            return response()->json([
                'status' => false,
                'message' => 'Booking not found'
            ], 404);
        }

        // Only allow if user is owner or astrologer assigned
        $isAstrologer = $user && $booking->astrologer && $booking->astrologer->user_id == $user->id;
        $isOwner = $user && $booking->user_id == $user->id;
        if (!$isAstrologer && !$isOwner) {
            return response()->json([
                'status' => false,
                'message' => 'Not authorized to reschedule this booking'
            ], 403);
        }

        $astrologer = $booking->astrologer;
        $duration = $booking->duration ?? ($astrologer ? $astrologer->duration : 30);

        // Parse slot_id: 'generated_3_1705833600' or 'availability_3_1705833600'
        $parts = explode('_', $request->slot_id);
        if (count($parts) !== 3) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid slot_id format'
            ], 422);
        }
        [$prefix, $availabilityId, $startTimestamp] = $parts;
        $slotStart = \Carbon\Carbon::createFromTimestamp((int)$startTimestamp);
        $scheduledAt = \Carbon\Carbon::parse($request->date)
            ->setTimeFrom($slotStart)
            ->format('Y-m-d H:i:s');
        $endTime = \Carbon\Carbon::parse($scheduledAt)
            ->addMinutes($duration)
            ->format('Y-m-d H:i:s');

        // Overlap check
        $overlap = Booking::where('astrologer_id', $booking->astrologer_id)
            ->whereDate('scheduled_at', $request->date)
            ->whereIn('status', ['pending','confirmed'])
            ->where('id', '!=', $booking->id)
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
            $booking->scheduled_at = $scheduledAt;
            $booking->slot_id = null; // Optionally store slot_id
            $booking->status = 'rescheduled';
            $booking->type = 'scheduled';
            // Optionally update rate if astrologer rate changed
            if ($astrologer && $astrologer->rate) {
                $booking->rate = ($astrologer->rate / 30) * $duration;
            }
            $booking->save();

            // Log the reschedule action using BookingLog model
            \App\Models\BookingLog::create([
                'booking_id' => $booking->id,
                'user_id' => $user ? $user->id : null,
                'action' => 'rescheduled',
                'description' => 'Booking rescheduled to ' . $scheduledAt,
                'meta' => [
                    'old_scheduled_at' => $booking->getOriginal('scheduled_at'),
                    'new_scheduled_at' => $scheduledAt,
                    'slot_id' => $request->slot_id
                ],
            ]);

            // Format notification time properly
            $formattedTime = \Carbon\Carbon::parse($scheduledAt)->format('M d, Y h:i A');
            app(NotificationService::class)->send(
                userId: $booking->user_id,
                title: 'Booking Rescheduled',
                message: "Your booking with {$astrologer->name} has been rescheduled to {$formattedTime}",
                type: 'booking',
                relatedId: $booking->id,
                relatedType: Booking::class
            );

            DB::commit();

            $whatsAppWid = '29305';
            $recipientMobile = preg_replace('/\D+/', '', (string) ($booking->phone ?: $booking->user?->mobile_no ?: ''));

            if ($whatsAppWid && $recipientMobile !== '') {
                $whatsappSent = $whatsappService->sendBookingRescheduled(
                    $recipientMobile,
                    $whatsAppWid,
                    $booking->name ?: ($booking->user?->full_name ?: 'Customer'),
                    $astrologer?->name ?: 'Astrologer',
                    \Carbon\Carbon::parse($scheduledAt)->format('d-m-Y'),
                    \Carbon\Carbon::parse($scheduledAt)->format('h:i A')
                );

                if (!$whatsappSent) {
                    Log::warning('Booking rescheduled but WhatsApp reschedule message failed to send.', [
                        'booking_id' => $booking->id,
                        'mobile' => $recipientMobile,
                    ]);
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Booking rescheduled successfully',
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
}


