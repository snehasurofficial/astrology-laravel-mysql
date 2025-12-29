<?php

namespace App\Services;

use Razorpay\Api\Api;

class RazorpayService
{
    protected Api $api;

    public function __construct()
    {
        $this->api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
    }

    public function createOrder(float $amount, string $currency = 'INR', array $notes = []): array
    {
        $order = $this->api->order->create([
            'amount' => intval($amount * 100),
            'currency' => $currency,
            'payment_capture' => 1,
            'notes' => $notes,
        ]);

        return (array) $order;
    }

    public function fetchPayment(string $paymentId): array
    {
        $payment = $this->api->payment->fetch($paymentId);
        return (array) $payment;
    }
}
