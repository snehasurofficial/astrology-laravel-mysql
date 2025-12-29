<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PayPalService;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class PayPalWebhookController extends Controller
{
    public function handle(Request $request, PayPalService $paypal)
    {
        $isSandbox = config('services.paypal.mode') === 'sandbox';

        if (!$paypal->verifyWebhook($request, $isSandbox)) {
            Log::warning('PayPal webhook verification failed');
            return response()->json(['status' => 'invalid'], 400);
        }

        $event = $request->event_type;
        $resource = $request->resource;

        Log::info('PayPal Webhook Received', [
            'event' => $event,
            'resource' => $resource
        ]);

        switch ($event) {

            case 'BILLING.SUBSCRIPTION.ACTIVATED':
                $this->activateSubscription($resource);
                break;

            case 'BILLING.SUBSCRIPTION.CANCELLED':
            case 'BILLING.SUBSCRIPTION.SUSPENDED':
                $this->cancelSubscription($resource);
                break;

            case 'PAYMENT.SALE.COMPLETED':
                $this->paymentCompleted($resource);
                break;
        }

        return response()->json(['status' => 'ok']);
    }

    protected function activateSubscription($resource)
    {
        $userId = $resource['custom_id'] ?? null;

        if (!$userId) return;

        Customer::where('user_id', $userId)->update([
            'status' => 'active',
            'paypal_subscription_id' => $resource['id'],
        ]);
    }

    protected function cancelSubscription($resource)
    {
        Customer::where('paypal_subscription_id', $resource['id'])
            ->update(['status' => 'cancelled']);
    }

    protected function paymentCompleted($resource)
    {
        Log::info('Payment completed', [
            'amount' => $resource['amount'] ?? null,
            'subscription' => $resource['billing_agreement_id'] ?? null
        ]);

        // Optional: store transaction in payments table
    }
}
