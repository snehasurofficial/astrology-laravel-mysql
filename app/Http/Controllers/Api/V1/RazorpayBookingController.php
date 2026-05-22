<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Services\PaymentService;
use App\Services\AuthkeyWhatsappService;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RazorpayBookingController extends Controller
{
    /**
     * Create a booking after successful Razorpay payment
     */
    // public function createBookingAfterPayment(Request $request, PaymentService $paymentService)
    // {
    //     $request->validate([
    //         'booking_id' => 'required|integer',
    //         'razorpay_order_id' => 'required|string',
    //         'razorpay_payment_id' => 'required|string',
    //         'razorpay_signature' => 'required|string',
    //     ]);

    //     DB::beginTransaction();
    //     try {
    //         // Verify payment using Booking-specific method
    //         $paymentService->verifyRazorpayBookingPayment([
    //             'order_id' => $request->booking_id,
    //             'razorpay_order_id' => $request->razorpay_order_id,
    //             'razorpay_payment_id' => $request->razorpay_payment_id,
    //             'razorpay_signature' => $request->razorpay_signature,
    //         ]);

    //         // Find the booking by id
    //         $booking = Booking::find($request->booking_id);
    //         if (!$booking) {
    //             DB::rollBack();
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => 'Booking not found.'
    //             ], 404);
    //         }
    //         $booking->status = 'confirmed';
    //         $booking->save();

    //         DB::commit();
    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Booking created and payment verified successfully.',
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
    public function createBookingAfterPayment(
                Request $request,
                PaymentService $paymentService,
                AuthkeyWhatsappService $whatsappService
        )
    {
        $request->validate([
            'booking_id' => 'required|integer',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
                        'whatsapp_wid' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Verify payment using Booking-specific method
            $paymentService->verifyRazorpayBookingPayment([
                'order_id' => $request->booking_id,
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);

            // Find the booking by id
            $booking = Booking::with(['user', 'astrologer'])->find($request->booking_id);
            if (!$booking) {
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => 'Booking not found.'
                ], 404);
            }
            $booking->status = 'confirmed';
            $booking->save();

            DB::commit();

            $whatsAppWid = '29304';
            $recipientMobile = preg_replace('/\D+/', '', (string) ($booking->phone ?: $booking->user?->mobile_no ?: ''));

            if ($whatsAppWid && $recipientMobile !== '') {
                $scheduledAt = $booking->scheduled_at ? Carbon::parse($booking->scheduled_at) : null;
                $customerName = $booking->name ?: ($booking->user?->full_name ?: 'Customer');
                $bookingWith = $booking->astrologer?->name ?: 'Astrologer';
                $serviceName = ucfirst((string) $booking->consultation_type) . ' consultation';
                $appointmentDate = $scheduledAt ? $scheduledAt->format('d-m-Y') : '';
                $appointmentTime = $scheduledAt ? $scheduledAt->format('h:i A') : '';

                $whatsappSent = $whatsappService->sendBookingConfirmation(
                    $recipientMobile,
                    $whatsAppWid,
                    $customerName,
                    $bookingWith,
                    $serviceName,
                    $appointmentDate,
                    $appointmentTime
                );

                if (!$whatsappSent) {
                    Log::warning('Booking confirmed but WhatsApp confirmation failed to send.', [
                        'booking_id' => $booking->id,
                        'mobile' => $recipientMobile,
                    ]);
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Booking created and payment verified successfully.',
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
     * Create Razorpay order for booking
     */
    public function createRazorpayOrder(Request $request, PaymentService $paymentService)
    {
        $request->validate([
            'booking_id' => 'required|integer|min:1',
            'amount' => 'required|numeric',
            'currency' => 'required|string',
        ]);
        if ($request->booking_id <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid booking_id. Please create a booking first.'
            ], 422);
        }
        try {
            // Debug: log booking lookup
            $booking = Booking::find($request->booking_id);
            Log::info('Booking lookup in createRazorpayOrder', [
                'booking_id' => $request->booking_id,
                'booking' => $booking
            ]);
            if (!$booking) {
                return response()->json([
                    'status' => false,
                    'message' => 'Booking not found. Please try again or contact support.'
                ], 404);
            }
            $orderData = [
                'order_id' => $request->booking_id,
                'amount' => $request->amount,
                'currency' => $request->currency,
            ];
            $razorpayOrder = $paymentService->createRazorpayBookingOrder($orderData);
            return response()->json([
                'status' => true,
                'data' => $razorpayOrder
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Razorpay create order: Booking not found', [
                'booking_id' => $request->booking_id,
                'request' => $request->all()
            ]);
            return response()->json([
                'status' => false,
                'message' => 'Booking not found. Please try again or contact support.'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify Razorpay payment for booking
     */
    public function verifyRazorpayPayment(Request $request, PaymentService $paymentService)
    {
        $request->validate([
            'booking_id' => 'required|integer|min:1',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);
        if ($request->booking_id <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid booking_id. Please create a booking first.'
            ], 422);
        }
        try {
            // Log booking lookup for debugging
            Log::info('Booking lookup in verifyRazorpayPayment', [
                'booking_id' => $request->booking_id,
                'booking' => Booking::find($request->booking_id)
            ]);

            $result = $paymentService->verifyRazorpayBookingPayment([
                'order_id' => $request->booking_id,
              //  'amount' => $request->amount,
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);
            return response()->json([
                'status' => true,
                'message' => 'Payment verified successfully.',
                'data' => $result
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Razorpay verify payment: Booking not found', [
                'booking_id' => $request->booking_id,
                'request' => $request->all()
            ]);
            return response()->json([
                'status' => false,
                'message' => 'Booking not found. Please try again or contact support.'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Razorpay verify payment: Exception', [
                'booking_id' => $request->booking_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }



}
