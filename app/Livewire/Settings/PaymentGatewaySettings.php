<?php

namespace App\Livewire\Settings;

use App\Models\PaymentGateway;
use App\Traits\WithSweetAlert;
use Livewire\Component;
use Livewire\Attributes\On;

class PaymentGatewaySettings extends Component
{
    use WithSweetAlert;

    public $gateways = [];
    public $editingGateway = null;
    public $gatewayName = '';
    public $displayName = '';
    public $isActive = false;
    public $isSandbox = true;
    public $description = '';
    public $currency = 'INR';
    public $showModal = false;

    // PayPal credentials
    public $paypalClientId = '';
    public $paypalSecret = '';
    public $paypalWebhookId = '';

    // Stripe credentials
    public $stripePublishableKey = '';
    public $stripeSecretKey = '';
    public $stripeWebhookSecret = '';

    // Razorpay credentials
    public $razorpayKeyId = '';
    public $razorpayKeySecret = '';
    public $razorpayWebhookSecret = '';

    // PhonePe credentials
    public $phonepeMerchantId = '';
    public $phonepeApiKey = '';
    public $phonepeSaltKey = '';
    public $phonepeSaltIndex = '';

    // Paytm credentials
    public $paytmMerchantId = '';
    public $paytmMerchantKey = '';
    public $paytmWebsite = '';

    // Instamojo credentials
    public $instamojoApiKey = '';
    public $instamojoAuthToken = '';
    public $instamojoSalt = '';

    // CCAvenue credentials
    public $ccavenueMerchantId = '';
    public $ccavenueAccessCode = '';
    public $ccavenueWorkingKey = '';

    // PayU credentials
    public $payuMerchantKey = '';
    public $payuMerchantSalt = '';

    // Cashfree credentials
    public $cashfreeAppId = '';
    public $cashfreeSecretKey = '';

    // Atom credentials
    public $atomMerchantId = '';
    public $atomLogin = '';
    public $atomPassword = '';
    public $atomProductId = '';
    public $atomRequestHashKey = '';
    public $atomResponseHashKey = '';

    public $supportedCurrencies = [];

    protected $listeners = ['refreshGateways' => '$refresh'];

    public function mount()
    {
        $this->loadGateways();
        $this->initializeDefaultGateways();
    }

    public function loadGateways()
    {
        $this->gateways = PaymentGateway::orderBy('sort_order')->get();
    }

    /**
     * Initialize default payment gateways if they don't exist
     */
    public function initializeDefaultGateways()
    {
        $defaults = [
            [
                'gateway_name' => 'paypal',
                'display_name' => 'PayPal',
                'description' => 'Accept payments via PayPal',
                'logo_url' => '/assets/images/gateways/paypal.svg',
                'supported_currencies' => ['USD', 'EUR', 'GBP', 'INR', 'AUD', 'CAD'],
                'sort_order' => 1,
            ],
            [
                'gateway_name' => 'stripe',
                'display_name' => 'Stripe',
                'description' => 'Accept credit/debit card payments',
                'logo_url' => '/assets/images/gateways/stripe.svg',
                'supported_currencies' => ['USD', 'EUR', 'GBP', 'INR', 'AUD', 'CAD', 'JPY'],
                'sort_order' => 2,
            ],
            [
                'gateway_name' => 'razorpay',
                'display_name' => 'Razorpay',
                'description' => 'Accept payments via Razorpay (India)',
                'logo_url' => '/assets/images/gateways/razorpay.svg',
                'supported_currencies' => ['INR'],
                'sort_order' => 3,
            ],
            [
                'gateway_name' => 'atom',
                'display_name' => 'Atom',
                'description' => 'Accept payments via Atom (India)',
                'logo_url' => '/assets/images/gateways/atom.svg',
                'supported_currencies' => ['INR'],
                'sort_order' => 10,
            ],
        ];

        foreach ($defaults as $default) {
            PaymentGateway::firstOrCreate(
                ['gateway_name' => $default['gateway_name']],
                $default
            );
        }

        $this->loadGateways();
    }

    public function edit($id)
    {
        $gateway = PaymentGateway::findOrFail($id);
        
        $this->editingGateway = $gateway->id;
        $this->gatewayName = $gateway->gateway_name;
        $this->displayName = $gateway->display_name;
        $this->isActive = $gateway->is_active;
        $this->isSandbox = $gateway->is_sandbox;
        $this->description = $gateway->description ?? '';
        $this->currency = $gateway->currency;
        $this->supportedCurrencies = $gateway->supported_currencies ?? [];

        // Load credentials based on gateway type
        $credentials = $gateway->credentials ?? [];

        switch ($gateway->gateway_name) {
            case 'paypal':
                $this->paypalClientId = $credentials['client_id'] ?? '';
                $this->paypalSecret = $credentials['secret'] ?? '';
                $this->paypalWebhookId = $credentials['webhook_id'] ?? '';
                break;
            case 'stripe':
                $this->stripePublishableKey = $credentials['publishable_key'] ?? '';
                $this->stripeSecretKey = $credentials['secret_key'] ?? '';
                $this->stripeWebhookSecret = $credentials['webhook_secret'] ?? '';
                break;
            case 'razorpay':
                $this->razorpayKeyId = $credentials['key_id'] ?? '';
                $this->razorpayKeySecret = $credentials['key_secret'] ?? '';
                $this->razorpayWebhookSecret = $credentials['webhook_secret'] ?? '';
                break;
            case 'phonepe':
                $this->phonepeMerchantId = $credentials['merchant_id'] ?? '';
                $this->phonepeApiKey = $credentials['api_key'] ?? '';
                $this->phonepeSaltKey = $credentials['salt_key'] ?? '';
                $this->phonepeSaltIndex = $credentials['salt_index'] ?? '';
                break;
            case 'paytm':
                $this->paytmMerchantId = $credentials['merchant_id'] ?? '';
                $this->paytmMerchantKey = $credentials['merchant_key'] ?? '';
                $this->paytmWebsite = $credentials['website'] ?? '';
                break;
            case 'instamojo':
                $this->instamojoApiKey = $credentials['api_key'] ?? '';
                $this->instamojoAuthToken = $credentials['auth_token'] ?? '';
                $this->instamojoSalt = $credentials['salt'] ?? '';
                break;
            case 'ccavenue':
                $this->ccavenueMerchantId = $credentials['merchant_id'] ?? '';
                $this->ccavenueAccessCode = $credentials['access_code'] ?? '';
                $this->ccavenueWorkingKey = $credentials['working_key'] ?? '';
                break;
            case 'payubiz':
                $this->payuMerchantKey = $credentials['merchant_key'] ?? '';
                $this->payuMerchantSalt = $credentials['merchant_salt'] ?? '';
                break;
            case 'cashfree':
                $this->cashfreeAppId = $credentials['app_id'] ?? '';
                $this->cashfreeSecretKey = $credentials['secret_key'] ?? '';
                break;
            case 'atom':
                $this->atomMerchantId = $credentials['merchant_id'] ?? '';
                $this->atomLogin = $credentials['login'] ?? '';
                $this->atomPassword = $credentials['password'] ?? '';
                $this->atomProductId = $credentials['product_id'] ?? '';
                $this->atomRequestHashKey = $credentials['request_hash_key'] ?? '';
                $this->atomResponseHashKey = $credentials['response_hash_key'] ?? '';
                break;
        }

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'displayName' => 'required|string|max:255',
            'currency' => 'required|string|max:3',
        ]);

        $gateway = PaymentGateway::findOrFail($this->editingGateway);

        $credentials = [];

        // Prepare credentials based on gateway type
        switch ($gateway->gateway_name) {
            case 'paypal':
                if (empty($this->paypalClientId) || empty($this->paypalSecret)) {
                    $this->dispatch('show-alert', [
                        'type' => 'error',
                        'message' => 'PayPal Client ID and Secret are required'
                    ]);
                    return;
                }
                $credentials = [
                    'client_id' => $this->paypalClientId,
                    'secret' => $this->paypalSecret,
                    'webhook_id' => $this->paypalWebhookId,
                ];
                break;
            case 'stripe':
                if (empty($this->stripePublishableKey) || empty($this->stripeSecretKey)) {
                    $this->dispatch('show-alert', [
                        'type' => 'error',
                        'message' => 'Stripe Publishable Key and Secret Key are required'
                    ]);
                    return;
                }
                $credentials = [
                    'publishable_key' => $this->stripePublishableKey,
                    'secret_key' => $this->stripeSecretKey,
                    'webhook_secret' => $this->stripeWebhookSecret,
                ];
                break;
            case 'razorpay':
                if (empty($this->razorpayKeyId) || empty($this->razorpayKeySecret)) {
                    $this->dispatch('show-alert', [
                        'type' => 'error',
                        'message' => 'Razorpay Key ID and Key Secret are required'
                    ]);
                    return;
                }
                $credentials = [
                    'key_id' => $this->razorpayKeyId,
                    'key_secret' => $this->razorpayKeySecret,
                    'webhook_secret' => $this->razorpayWebhookSecret,
                ];
                break;
            case 'phonepe':
                $credentials = [
                    'merchant_id' => $this->phonepeMerchantId,
                    'api_key' => $this->phonepeApiKey,
                    'salt_key' => $this->phonepeSaltKey,
                    'salt_index' => $this->phonepeSaltIndex,
                ];
                break;
            case 'paytm':
                $credentials = [
                    'merchant_id' => $this->paytmMerchantId,
                    'merchant_key' => $this->paytmMerchantKey,
                    'website' => $this->paytmWebsite,
                ];
                break;
            case 'instamojo':
                $credentials = [
                    'api_key' => $this->instamojoApiKey,
                    'auth_token' => $this->instamojoAuthToken,
                    'salt' => $this->instamojoSalt,
                ];
                break;
            case 'ccavenue':
                $credentials = [
                    'merchant_id' => $this->ccavenueMerchantId,
                    'access_code' => $this->ccavenueAccessCode,
                    'working_key' => $this->ccavenueWorkingKey,
                ];
                break;
            case 'payubiz':
                $credentials = [
                    'merchant_key' => $this->payuMerchantKey,
                    'merchant_salt' => $this->payuMerchantSalt,
                ];
                break;
            case 'cashfree':
                $credentials = [
                    'app_id' => $this->cashfreeAppId,
                    'secret_key' => $this->cashfreeSecretKey,
                ];
                break;
            case 'atom':
                if (empty($this->atomMerchantId) || empty($this->atomLogin) || empty($this->atomPassword) || empty($this->atomProductId)) {
                    $this->dispatch('show-alert', [
                        'type' => 'error',
                        'message' => 'Atom Merchant ID, Login, Password, and Product ID are required'
                    ]);
                    return;
                }
                $credentials = [
                    'merchant_id' => $this->atomMerchantId,
                    'login' => $this->atomLogin,
                    'password' => $this->atomPassword,
                    'product_id' => $this->atomProductId,
                    'request_hash_key' => $this->atomRequestHashKey,
                    'response_hash_key' => $this->atomResponseHashKey,
                ];
                break;
        }

        $gateway->update([
            'display_name' => $this->displayName,
            'is_active' => $this->isActive,
            'is_sandbox' => $this->isSandbox,
            'description' => $this->description,
            'currency' => $this->currency,
            'credentials' => $credentials,
        ]);

        $this->showModal = false;
        $this->reset(['editingGateway', 'gatewayName', 'displayName', 'isActive', 'isSandbox', 'description', 'currency']);
        $this->resetCredentials();
        $this->loadGateways();

        $this->dispatch('show-alert', [
            'type' => 'success',
            'message' => 'Payment gateway updated successfully!'
        ]);
    }

    public function toggleStatus($id)
    {
        $gateway = PaymentGateway::findOrFail($id);
        $gateway->update(['is_active' => !$gateway->is_active]);
        
        $this->loadGateways();
        
        $this->dispatch('show-alert', [
            'type' => 'success',
            'message' => 'Gateway status updated!'
        ]);
    }

    public function testConnection($id)
    {
        $gateway = PaymentGateway::findOrFail($id);
        
        // Implement test connection logic based on gateway
        // This is a placeholder - actual implementation would test API connection
        
        $this->dispatch('show-alert', [
            'type' => 'info',
            'message' => 'Testing connection to ' . $gateway->display_name . '...'
        ]);
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['editingGateway', 'gatewayName', 'displayName', 'isActive', 'isSandbox', 'description', 'currency']);
        $this->resetCredentials();
    }

    private function resetCredentials()
    {
        $this->paypalClientId = '';
        $this->paypalSecret = '';
        $this->paypalWebhookId = '';
        $this->stripePublishableKey = '';
        $this->stripeSecretKey = '';
        $this->stripeWebhookSecret = '';
        $this->razorpayKeyId = '';
        $this->razorpayKeySecret = '';
        $this->razorpayWebhookSecret = '';
        $this->phonepeMerchantId = '';
        $this->phonepeApiKey = '';
        $this->phonepeSaltKey = '';
        $this->phonepeSaltIndex = '';
        $this->paytmMerchantId = '';
        $this->paytmMerchantKey = '';
        $this->paytmWebsite = '';
        $this->instamojoApiKey = '';
        $this->instamojoAuthToken = '';
        $this->instamojoSalt = '';
        $this->ccavenueMerchantId = '';
        $this->ccavenueAccessCode = '';
        $this->ccavenueWorkingKey = '';
        $this->payuMerchantKey = '';
        $this->payuMerchantSalt = '';
        $this->cashfreeAppId = '';
        $this->cashfreeSecretKey = '';

        $this->atomMerchantId = '';
        $this->atomLogin = '';
        $this->atomPassword = '';
        $this->atomProductId = '';
        $this->atomRequestHashKey = '';
        $this->atomResponseHashKey = '';
    }

    public function render()
    {
        return view('livewire.settings.payment-gateway-settings');
    }
}
