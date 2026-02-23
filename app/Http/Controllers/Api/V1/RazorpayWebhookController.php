<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;
use Razorpay\Api\Api;
use Symfony\Component\HttpFoundation\Response;

class RazorpayWebhookController extends Controller
{
    /**
     * Handle Razorpay webhook events
     *
     * @param Request $request
     * @return Response
     */
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');
        $webhookSecret = config('services.razorpay.webhook_secret');

        // Verify signature
        if (!$this->verifySignature($payload, $signature, $webhookSecret)) {
            Log::warning('Razorpay webhook signature verification failed', ['payload' => $payload]);
            return response()->json(['status' => false, 'message' => 'Invalid signature'], 400);
        }

        $event = $request->input('event');
        $data = $request->input('payload');

        try {
            switch ($event) {
                case 'payment.captured':
                    $this->handlePaymentCaptured($data);
                    break;
                case 'payment.failed':
                    $this->handlePaymentFailed($data);
                    break;
                // Add more event types as needed
                default:
                    Log::info('Unhandled Razorpay webhook event', ['event' => $event]);
            }
        } catch (\Throwable $e) {
            Log::error('Razorpay webhook processing error', ['error' => $e->getMessage(), 'event' => $event]);
            return response()->json(['status' => false, 'message' => 'Webhook processing error'], 500);
        }

        return response()->json(['status' => true, 'message' => 'Webhook processed']);
    }

    /**
     * Verify Razorpay webhook signature
     */
    protected function verifySignature($payload, $signature, $secret)
    {
        $expected = hash_hmac('sha256', $payload, $secret);
        return hash_equals($expected, $signature);
    }

    /**
     * Handle payment.captured event
     */
    protected function handlePaymentCaptured($data)
    {
        $paymentEntity = $data['payment']['entity'] ?? [];
        $razorpayPaymentId = $paymentEntity['id'] ?? null;
        $razorpayOrderId = $paymentEntity['order_id'] ?? null;
        $amount = $paymentEntity['amount'] / 100;

        if (!$razorpayOrderId) {
            Log::warning('Razorpay payment.captured missing order_id', ['data' => $data]);
            return;
        }

        DB::transaction(function () use ($razorpayOrderId, $razorpayPaymentId, $amount) {
            $payment = Payment::where('razorpay_order_id', $razorpayOrderId)->first();
            if ($payment) {
                $payment->status = 'succeeded';
                $payment->razorpay_payment_id = $razorpayPaymentId;
                $payment->amount = $amount;
                $payment->save();
                $order = Order::where('id', $payment->order_id)->first();
                if ($order) {
                    $order->payment_status = 'paid';
                    $order->order_status = 'paid';
                    $order->save();
                }
            } else {
                Log::warning('Razorpay payment.captured: Payment not found', ['razorpay_order_id' => $razorpayOrderId]);
            }
        });
    }

    /**
     * Handle payment.failed event
     */
    protected function handlePaymentFailed($data)
    {
        $paymentEntity = $data['payment']['entity'] ?? [];
        $razorpayPaymentId = $paymentEntity['id'] ?? null;
        $razorpayOrderId = $paymentEntity['order_id'] ?? null;

        if (!$razorpayOrderId) {
            Log::warning('Razorpay payment.failed missing order_id', ['data' => $data]);
            return;
        }

        DB::transaction(function () use ($razorpayOrderId, $razorpayPaymentId) {
            $payment = Payment::where('razorpay_order_id', $razorpayOrderId)->first();
            if ($payment) {
                $payment->status = 'failed';
                $payment->razorpay_payment_id = $razorpayPaymentId;
                $payment->save();
                $order = Order::where('id', $payment->order_id)->first();
                if ($order) {
                    $order->payment_status = 'failed';
                    $order->order_status = 'failed';
                    $order->save();
                }
            } else {
                Log::warning('Razorpay payment.failed: Payment not found', ['razorpay_order_id' => $razorpayOrderId]);
            }
        });
    }
}
