<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Plan;
use Symfony\Component\HttpFoundation\Request;

class PayPalService
{
    protected function token($isSandbox = false)
    {
        $clientId = $isSandbox
            ? config('services.paypal.sandbox_client_id')
            : config('services.paypal.client_id');

        $secret = $isSandbox
            ? config('services.paypal.sandbox_secret')
            : config('services.paypal.secret');

        $baseUrl = $isSandbox
            ? config('services.paypal.sandbox_base_url')
            : config('services.paypal.base_url');

        $response = Http::withBasicAuth($clientId, $secret)
            ->asForm()
            ->post($baseUrl . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials'
            ]);

        // 👇 Add error handling
        if (!$response->successful()) {
            \Log::error('PayPal Token Error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'is_sandbox' => $isSandbox
            ]);
            throw new \Exception('Failed to get PayPal access token: ' . $response->body());
        }

        if (!isset($response['access_token'])) {
            \Log::error('PayPal Token Response Missing access_token', [
                'response' => $response->json()
            ]);
            throw new \Exception('PayPal response missing access_token');
        }

        return $response['access_token'];
    }

public function createSubscription(string $paypalPlanId, int $userId, bool $isSandbox = false)
    {
        $token = $this->token($isSandbox);
        $baseUrl = $isSandbox
            ? config('services.paypal.sandbox_base_url')
            : config('services.paypal.base_url');

        $response = Http::withToken($token)
            ->post($baseUrl . '/v1/billing/subscriptions', [
                'plan_id' => $paypalPlanId,
                'custom_id' => (string) $userId,
                'application_context' => [
                    'brand_name' => config('app.name'),
                    'user_action' => 'SUBSCRIBE_NOW',
                    'return_url' => route('paypal.success'),
                    'cancel_url' => route('paypal.cancel'),
                ]
            ]);

        if (!$response->successful()) {
            \Log::error('PayPal Subscription Creation Error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'plan_id' => $paypalPlanId,
                'user_id' => $userId
            ]);
            throw new \Exception('PayPal Subscription Creation Failed: ' . $response->body());
        }

        return $response->json();
    }
    /**
     * Create PayPal Product
     */
    public function createProduct(Plan $plan, bool $isSandbox = false)
    {
        $token = $this->token($isSandbox);
        $baseUrl = $isSandbox
            ? config('services.paypal.sandbox_base_url')
            : config('services.paypal.base_url');

        $response = Http::withToken($token)
            ->post($baseUrl . '/v1/catalogs/products', [
                'name' => $plan->plan_name,
                'description' => $plan->plan_description ?? 'Subscription Product',
                'type' => 'SERVICE',
                'category' => 'SOFTWARE',
            ]);

        if (!$response->successful()) {
            \Log::error('PayPal Product Creation Error', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
            throw new \Exception('PayPal Product Creation Failed: ' . $response->body());
        }

        return $response->json()['id'];
    }

    /**
     * Create PayPal Billing Plan
     */
    public function createPlan(Plan $plan, bool $isSandbox = false)
    {
        $token = $this->token($isSandbox);
        $baseUrl = $isSandbox
            ? config('services.paypal.sandbox_base_url')
            : config('services.paypal.base_url');

        // Create product first
        $productId = $this->createProduct($plan, $isSandbox);

        // Determine billing frequency
        $intervalUnit = $this->getIntervalUnit($plan->plan_validity);
        $intervalCount = $this->getIntervalCount($plan->plan_validity);

        $response = Http::withToken($token)
            ->post($baseUrl . '/v1/billing/plans', [
                'product_id' => $productId,
                'name' => $plan->plan_name,
                'description' => $plan->plan_description ?? 'Subscription Plan',
                'status' => 'ACTIVE',
                'billing_cycles' => [
                    [
                        'frequency' => [
                            'interval_unit' => $intervalUnit,
                            'interval_count' => $intervalCount,
                        ],
                        'tenure_type' => 'REGULAR',
                        'sequence' => 1,
                        'total_cycles' => 0, // Infinite billing
                        'pricing_scheme' => [
                            'fixed_price' => [
                                'value' => number_format($plan->plan_sale_price, 2, '.', ''),
                                'currency_code' => config('services.paypal.currency', 'USD'),
                            ],
                        ],
                    ],
                ],
                'payment_preferences' => [
                    'auto_bill_outstanding' => true,
                    'setup_fee_failure_action' => 'CONTINUE',
                    'payment_failure_threshold' => 3,
                ],
            ]);

        if (!$response->successful()) {
            \Log::error('PayPal Plan Creation Error', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
            throw new \Exception('PayPal Plan Creation Failed: ' . $response->body());
        }

        return $response->json()['id'];
    }

    /**
     * Get interval unit based on plan validity (in days)
     */
    private function getIntervalUnit(int $validityDays): string
    {
        if ($validityDays >= 365) {
            return 'YEAR';
        } elseif ($validityDays >= 30) {
            return 'MONTH';
        } elseif ($validityDays >= 7) {
            return 'WEEK';
        }

        return 'DAY';
    }

    /**
     * Get interval count based on plan validity
     */
    private function getIntervalCount(int $validityDays): int
    {
        if ($validityDays >= 365) {
            return (int) round($validityDays / 365);
        } elseif ($validityDays >= 30) {
            return (int) round($validityDays / 30);
        } elseif ($validityDays >= 7) {
            return (int) round($validityDays / 7);
        }

        return $validityDays;
    }


    public function verifyWebhook(Request $request, bool $isSandbox = false): bool
{
    $token = $this->token($isSandbox);

    $baseUrl = $isSandbox
        ? config('services.paypal.sandbox_base_url')
        : config('services.paypal.base_url');

    $webhookId = $isSandbox
        ? env('PAYPAL_SANDBOX_WEBHOOK_ID')
        : env('PAYPAL_LIVE_WEBHOOK_ID');

    $response = Http::withToken($token)->post(
        $baseUrl . '/v1/notifications/verify-webhook-signature',
        [
            'auth_algo'         => $request->header('PAYPAL-AUTH-ALGO'),
            'cert_url'          => $request->header('PAYPAL-CERT-URL'),
            'transmission_id'   => $request->header('PAYPAL-TRANSMISSION-ID'),
            'transmission_sig'  => $request->header('PAYPAL-TRANSMISSION-SIG'),
            'transmission_time' => $request->header('PAYPAL-TRANSMISSION-TIME'),
            'webhook_id'        => $webhookId,
            'webhook_event'     => $request->all(),
        ]
    );

    return ($response['verification_status'] ?? '') === 'SUCCESS';
}

}
