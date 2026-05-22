<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGateway;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

class PaymentService
{
    protected $razorpayKey;
    protected $razorpaySecret;
    protected $razorpayWebhookSecret;

    public function __construct()
    {
        $gateway = PaymentGateway::active()->byName('razorpay')->first();
        if ($gateway) {
            $this->razorpayKey = $gateway->getCredential('key_id') ?: config('services.razorpay.key');
            $this->razorpaySecret = $gateway->getCredential('key_secret') ?: config('services.razorpay.secret');
            $this->razorpayWebhookSecret = $gateway->getCredential('webhook_secret') ?: config('services.razorpay.webhook_secret');
        } else {
            $this->razorpayKey = config('services.razorpay.key');
            $this->razorpaySecret = config('services.razorpay.secret');
            $this->razorpayWebhookSecret = config('services.razorpay.webhook_secret');
        }
    }

    /**
     * Create Razorpay order
     */
    public function createRazorpayOrder(array $data)
    {
        $order = Order::findOrFail($data['order_id']);
        $api = new Api($this->razorpayKey, $this->razorpaySecret);
        $razorpayOrder = $api->order->create([
            'receipt' => $order->order_number,
            'amount' => $data['amount'] * 100, // Razorpay expects paise
            'currency' => $data['currency'],
            'payment_capture' => 1,
        ]);
        // Store razorpay_order_id in payment table
        $payment = Payment::where('order_id', $order->id)->first();
        $payment->razorpay_order_id = $razorpayOrder['id'];
        $payment->save();
        return [
            'razorpay_order_id' => $razorpayOrder['id'],
            'amount' => $razorpayOrder['amount'],
            'currency' => $razorpayOrder['currency'],
        ];
    }

    /**
     * Create Razorpay order for Booking
     */
    public function createRazorpayBookingOrder(array $data)
    {
        $booking = \App\Models\Booking::findOrFail($data['order_id']);
        $api = new Api($this->razorpayKey, $this->razorpaySecret);
        $razorpayOrder = $api->order->create([
            'receipt' => 'booking_' . $booking->id,
            'amount' => $data['amount'] * 100, // Razorpay expects paise
            'currency' => $data['currency'],
            'payment_capture' => 1,
        ]);
        // Optionally store razorpay_order_id in booking or related table
        $booking->razorpay_order_id = $razorpayOrder['id'];
        $booking->save();
        return [
            'razorpay_order_id' => $razorpayOrder['id'],
            'amount' => $razorpayOrder['amount'],
            'currency' => $razorpayOrder['currency'],
        ];
    }

    /**
     * Verify Razorpay payment signature
     */
    public function verifyRazorpayPayment(array $data)
    {
        $order = Order::findOrFail($data['order_id']);
        $payment = Payment::where('order_id', $order->id)->firstOrFail();
        $api = new Api($this->razorpayKey, $this->razorpaySecret);
        $attributes = [
            'razorpay_order_id' => $data['razorpay_order_id'],
            'razorpay_payment_id' => $data['razorpay_payment_id'],
            'razorpay_signature' => $data['razorpay_signature'],
        ];
        try {
            $api->utility->verifyPaymentSignature($attributes);
            // Update payment and order status
            DB::transaction(function () use ($payment, $order, $data) {
                $payment->status = 'paid';
                $payment->razorpay_payment_id = $data['razorpay_payment_id'];
                $payment->save();
                $order->payment_status = 'paid';
                $order->order_status = 'paid';
                $order->save();
            });
            return ['order_id' => $order->id, 'status' => 'paid'];
        } catch (Exception $e) {
            Log::error('Razorpay signature verification failed', ['error' => $e->getMessage()]);
            $payment->status = 'failed';
            $payment->save();
            $order->payment_status = 'failed';
            $order->order_status = 'failed';
            $order->save();
            throw new Exception('Payment verification failed.');
        }
    }


    /**
     * Verify Razorpay payment signature for Booking
     */
    public function verifyRazorpayBookingPayment(array $data)
    {
        $booking = \App\Models\Booking::findOrFail($data['order_id']);
        $api = new Api($this->razorpayKey, $this->razorpaySecret);
        $attributes = [
            'razorpay_order_id' => $data['razorpay_order_id'],
            'razorpay_payment_id' => $data['razorpay_payment_id'],
            'razorpay_signature' => $data['razorpay_signature'],
        ];
        try {
            $api->utility->verifyPaymentSignature($attributes);
            // Update booking status
            DB::transaction(function () use ($booking, $data) {
                $booking->status = 'confirmed';
               // $booking->rate = $data['amount'];
                $booking->razorpay_payment_id = $data['razorpay_payment_id'];
                $booking->save();
            });
            return ['booking_id' => $booking->id, 'status' => 'paid'];
        } catch (Exception $e) {
            Log::error('Razorpay booking signature verification failed', ['error' => $e->getMessage()]);
            $booking->status = 'failed';
            $booking->save();
            throw new Exception('Payment verification failed.');
        }
    }
}
