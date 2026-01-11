<?php

namespace Database\Seeders;

use App\Models\PaymentGateway;
use Illuminate\Database\Seeder;

class PaymentGatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gateways = [
            [
                'gateway_name' => 'paypal',
                'display_name' => 'PayPal',
                'is_active' => false,
                'is_sandbox' => true,
                'description' => 'Accept payments via PayPal. Supports multiple currencies and international transactions.',
                'credentials' => env('PAYPAL_CLIENT_ID') ? [
                    'client_id' => env('PAYPAL_CLIENT_ID'),
                    'secret' => env('PAYPAL_SECRET'),
                    'webhook_id' => env('PAYPAL_WEBHOOK_ID', ''),
                ] : null,
                'settings' => [
                    'auto_capture' => true,
                    'brand_name' => config('app.name'),
                ],
                'currency' => 'USD',
                'supported_currencies' => ['USD', 'EUR', 'GBP', 'INR', 'AUD', 'CAD', 'JPY', 'SGD'],
                'logo_url' => '/assets/images/gateways/paypal.svg',
                'sort_order' => 1,
            ],
            [
                'gateway_name' => 'stripe',
                'display_name' => 'Stripe',
                'is_active' => false,
                'is_sandbox' => true,
                'description' => 'Accept credit and debit card payments securely with Stripe.',
                'credentials' => env('STRIPE_SECRET_KEY') ? [
                    'publishable_key' => env('STRIPE_PUBLISHABLE_KEY'),
                    'secret_key' => env('STRIPE_SECRET_KEY'),
                    'webhook_secret' => env('STRIPE_WEBHOOK_SECRET', ''),
                ] : null,
                'settings' => [
                    'capture_method' => 'automatic',
                    'statement_descriptor' => config('app.name'),
                ],
                'currency' => 'USD',
                'supported_currencies' => ['USD', 'EUR', 'GBP', 'INR', 'AUD', 'CAD', 'JPY', 'SGD', 'CHF'],
                'logo_url' => '/assets/images/gateways/stripe.svg',
                'sort_order' => 2,
            ],
            [
                'gateway_name' => 'razorpay',
                'display_name' => 'Razorpay',
                'is_active' => false,
                'is_sandbox' => true,
                'description' => 'Accept payments from Indian customers via UPI, Cards, Net Banking, and Wallets.',
                'credentials' => env('RAZORPAY_KEY_ID') ? [
                    'key_id' => env('RAZORPAY_KEY_ID'),
                    'key_secret' => env('RAZORPAY_KEY_SECRET'),
                    'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', ''),
                ] : null,
                'settings' => [
                    'theme_color' => '#3399cc',
                    'display_name' => config('app.name'),
                ],
                'currency' => 'INR',
                'supported_currencies' => ['INR'],
                'logo_url' => '/assets/images/gateways/razorpay.svg',
                'sort_order' => 3,
            ],
            [
                'gateway_name' => 'phonepe',
                'display_name' => 'PhonePe',
                'is_active' => false,
                'is_sandbox' => true,
                'description' => 'Accept UPI, cards, and wallet payments through PhonePe Payment Gateway.',
                'credentials' => null,
                'settings' => [
                    'merchant_id' => '',
                ],
                'currency' => 'INR',
                'supported_currencies' => ['INR'],
                'logo_url' => '/assets/images/gateways/phonepe.svg',
                'sort_order' => 4,
            ],
            [
                'gateway_name' => 'paytm',
                'display_name' => 'Paytm',
                'is_active' => false,
                'is_sandbox' => true,
                'description' => 'One of India\'s leading payment gateways. Accept all payment methods.',
                'credentials' => null,
                'settings' => [
                    'industry_type' => 'Retail',
                    'channel_id' => 'WEB',
                ],
                'currency' => 'INR',
                'supported_currencies' => ['INR'],
                'logo_url' => '/assets/images/gateways/paytm.svg',
                'sort_order' => 5,
            ],
            [
                'gateway_name' => 'instamojo',
                'display_name' => 'Instamojo',
                'is_active' => false,
                'is_sandbox' => true,
                'description' => 'Simple payment gateway for Indian businesses. Accept payments instantly.',
                'credentials' => null,
                'settings' => [
                    'webhook_url' => '',
                ],
                'currency' => 'INR',
                'supported_currencies' => ['INR'],
                'logo_url' => '/assets/images/gateways/instamojo.svg',
                'sort_order' => 6,
            ],
            [
                'gateway_name' => 'ccavenue',
                'display_name' => 'CCAvenue',
                'is_active' => false,
                'is_sandbox' => true,
                'description' => 'India\'s pioneering payment gateway supporting 200+ payment options.',
                'credentials' => null,
                'settings' => [
                    'redirect_url' => '',
                    'cancel_url' => '',
                ],
                'currency' => 'INR',
                'supported_currencies' => ['INR', 'USD', 'EUR', 'GBP'],
                'logo_url' => '/assets/images/gateways/ccavenue.svg',
                'sort_order' => 7,
            ],
            [
                'gateway_name' => 'payubiz',
                'display_name' => 'PayU',
                'is_active' => false,
                'is_sandbox' => true,
                'description' => 'Fast and secure online payments for Indian businesses.',
                'credentials' => null,
                'settings' => [
                    'success_url' => '',
                    'failure_url' => '',
                ],
                'currency' => 'INR',
                'supported_currencies' => ['INR'],
                'logo_url' => '/assets/images/gateways/payu.svg',
                'sort_order' => 8,
            ],
            [
                'gateway_name' => 'cashfree',
                'display_name' => 'Cashfree',
                'is_active' => false,
                'is_sandbox' => true,
                'description' => 'Modern payment gateway with instant settlements and smart routing.',
                'credentials' => null,
                'settings' => [
                    'return_url' => '',
                ],
                'currency' => 'INR',
                'supported_currencies' => ['INR'],
                'logo_url' => '/assets/images/gateways/cashfree.svg',
                'sort_order' => 9,
            ],
            [
                'gateway_name' => 'atom',
                'display_name' => 'Atom',
                'is_active' => false,
                'is_sandbox' => true,
                'description' => 'Accept payments via Atom (India).',
                'credentials' => env('ATOM_MERCHANT_ID') ? [
                    'merchant_id' => env('ATOM_MERCHANT_ID'),
                    'login' => env('ATOM_LOGIN', ''),
                    'password' => env('ATOM_PASSWORD', ''),
                    'product_id' => env('ATOM_PRODUCT_ID', ''),
                    'request_hash_key' => env('ATOM_REQUEST_HASH_KEY', ''),
                    'response_hash_key' => env('ATOM_RESPONSE_HASH_KEY', ''),
                ] : null,
                'settings' => [
                    'return_url' => '',
                ],
                'currency' => 'INR',
                'supported_currencies' => ['INR'],
                'logo_url' => '/assets/images/gateways/atom.svg',
                'sort_order' => 10,
            ],
        ];

        foreach ($gateways as $gateway) {
            PaymentGateway::updateOrCreate(
                ['gateway_name' => $gateway['gateway_name']],
                $gateway
            );
        }
    }
}
