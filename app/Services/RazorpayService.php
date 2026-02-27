<?php

namespace App\Services;

use Razorpay\Api\Api;


use App\Services\PaymentGatewayService;

class RazorpayService
{
    protected Api $api;
    protected $credentials;

    /**
     * Accept credentials array or resolve from PaymentGatewayService (DB)
     */
    public function __construct($credentials = null)
    {
        if (is_null($credentials)) {
            $gatewayService = new PaymentGatewayService();
            $credentials = $gatewayService->getCredentials('razorpay');
        }
        $this->credentials = $credentials;
        $key = $credentials['key'] ?? $credentials['key_id'] ?? null;
        $secret = $credentials['secret'] ?? $credentials['key_secret'] ?? null;
        if (!$key || !$secret) {
            throw new \Exception('Razorpay credentials missing: key or secret');
        }
        $this->api = new Api($key, $secret);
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

    public function capturePayment(string $paymentId, int $amount = null): array
    {
        $payment = $this->api->payment->fetch($paymentId);
        if ($payment->status === 'authorized') {
            $payment = $payment->capture(['amount' => $amount ?? $payment->amount]);
        }
        return (array) $payment;
    }

    /**
     * Handles Razorpay callback: fetches, captures, and returns payment status.
     * Returns [ 'status' => bool, 'payment' => array, 'error' => string|null ]
     */
    public function handleCallback(string $paymentId): array
    {
        try {
            $payment = $this->api->payment->fetch($paymentId);
            if ($payment->status === 'authorized') {
                $payment = $payment->capture(['amount' => $payment->amount]);
            }
            if ($payment->status === 'captured') {
                return [ 'status' => true, 'payment' => (array)$payment, 'error' => null ];
            } else {
                return [ 'status' => false, 'payment' => (array)$payment, 'error' => 'Payment not captured.' ];
            }
        } catch (\Exception $e) {
            return [ 'status' => false, 'payment' => [], 'error' => $e->getMessage() ];
        }
    }
}
