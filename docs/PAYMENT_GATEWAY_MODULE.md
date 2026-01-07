# Payment Gateway Configuration Module

This module provides a comprehensive payment gateway management system for the Astrology Laravel application. It allows administrators to configure and manage multiple payment gateways from the admin panel.

## Features

✅ **Multi-Gateway Support**: PayPal, Stripe, Razorpay, PhonePe, Paytm, Instamojo, CCAvenue, PayU, and Cashfree  
✅ **Secure Credential Storage**: All API keys and secrets are encrypted in the database  
✅ **Sandbox & Production Modes**: Easy switching between test and live environments  
✅ **Currency Management**: Configure default and supported currencies per gateway  
✅ **Dynamic Activation**: Enable/disable gateways on the fly  
✅ **User-Friendly Interface**: Livewire-powered settings page with modal configuration  

## Supported Payment Gateways

### International Gateways
- **PayPal** - Global payment processor supporting 100+ currencies
- **Stripe** - Modern payment platform for credit/debit cards worldwide

### Indian Gateways
- **Razorpay** - Popular Indian payment gateway (UPI, Cards, Net Banking, Wallets)
- **PhonePe** - UPI and digital payments platform
- **Paytm** - Leading Indian payment and financial services company
- **Instamojo** - Simple payment gateway for Indian businesses
- **CCAvenue** - Pioneer payment gateway with 200+ payment options
- **PayU** - Fast and secure payment gateway for India
- **Cashfree** - Modern payment gateway with instant settlements  

## Installation & Setup

### 1. Run Migration

```bash
php artisan migrate
```

This creates the `payment_gateways` table.

### 2. Seed Default Gateways (Optional)

```bash
php artisan db:seed --class=PaymentGatewaySeeder
```

This initializes PayPal, Stripe, and Razorpay with default configurations (using environment variables if available).

### 3. Access the Settings Page

Navigate to: `/settings/payment-gateways`

Or use the route name:
```php
route('settings.payment-gateways')
```

## Configuration

### PayPal Setup

1. Go to [PayPal Developer Dashboard](https://developer.paypal.com/)
2. Create a REST API app
3. Copy your **Client ID** and **Secret**
4. Configure webhook URL (optional): `https://yourdomain.com/api/paypal/webhook`
5. Enter credentials in the Payment Gateway Settings page

### Stripe Setup

1. Go to [Stripe Dashboard](https://dashboard.stripe.com/apikeys)
2. Copy your **Publishable Key** and **Secret Key**
3. Configure webhook endpoint (optional): `https://yourdomain.com/api/stripe/webhook`
4. Enter credentials in the Payment Gateway Settings page

### Razorpay Setup

1. Go to [Razorpay Dashboard](https://dashboard.razorpay.com/app/keys)
2. Copy your **Key ID** and **Key Secret**
3. Configure webhook URL (optional): `https://yourdomain.com/api/razorpay/webhook`
4. Enter credentials in the Payment Gateway Settings page

### PhonePe Setup

1. Go to [PhonePe Business Dashboard](https://business.phonepe.com/)
2. Get your **Merchant ID**, **API Key**, **Salt Key**, and **Salt Index**
3. Configure redirect URLs for payment success/failure
4. Enter credentials in the Payment Gateway Settings page

### Paytm Setup

1. Go to [Paytm Dashboard](https://dashboard.paytm.com/)
2. Get your **Merchant ID**, **Merchant Key**, and **Website** parameter
3. Use WEBSTAGING for sandbox, WEBPROD for production
4. Enter credentials in the Payment Gateway Settings page

### Instamojo Setup

1. Go to [Instamojo Developers](https://www.instamojo.com/developers/)
2. Get your **API Key**, **Auth Token**, and **Private Salt**
3. Configure webhook URL if needed
4. Enter credentials in the Payment Gateway Settings page

### CCAvenue Setup

1. Go to [CCAvenue Dashboard](https://dashboard.ccavenue.com/)
2. Get your **Merchant ID**, **Access Code**, and **Working Key**
3. Configure redirect and cancel URLs
4. Enter credentials in the Payment Gateway Settings page

### PayU Setup

1. Go to [PayU Dashboard](https://dashboard.payu.in/)
2. Get your **Merchant Key** and **Merchant Salt**
3. Configure success and failure URLs
4. Enter credentials in the Payment Gateway Settings page

### Cashfree Setup

1. Go to [Cashfree Merchant Dashboard](https://merchant.cashfree.com/)
2. Get your **App ID** and **Secret Key**
3. Configure return URL
4. Enter credentials in the Payment Gateway Settings page

## Usage

### Get Active Payment Gateways

```php
use App\Services\PaymentGatewayService;

$service = new PaymentGatewayService();
$gateways = $service->getActiveGateways();
```

### Get Specific Gateway

```php
$paypal = $service->getActiveGateway('paypal');

if ($paypal) {
    $clientId = $paypal->getCredential('client_id');
    $secret = $paypal->getCredential('secret');
}
```

### Check if Gateway is Active

```php
if ($service->isGatewayActive('stripe')) {
    // Process with Stripe
}
```

### Get Gateway Credentials

```php
$credentials = $service->getCredentials('razorpay');
// Returns: ['key_id' => '...', 'key_secret' => '...', ...]
```

### Check Sandbox Mode

```php
if ($service->isSandbox('paypal')) {
    // Use sandbox endpoints
} else {
    // Use production endpoints
}
```

### Get Supported Currencies

```php
$currencies = $service->getSupportedCurrencies('stripe');
// Returns: ['USD', 'EUR', 'GBP', 'INR', ...]
```

### Filter Gateways by Currency

```php
$inrGateways = $service->getGatewaysByCurrency('INR');
// Returns only gateways that support INR
```

## Updating PayPal Service

To make the existing `PayPalService` use database credentials, update it like this:

```php
use App\Services\PaymentGatewayService;

class PayPalService
{
    protected function token()
    {
        $gatewayService = new PaymentGatewayService();
        $paypal = $gatewayService->getActiveGateway('paypal');
        
        if (!$paypal) {
            throw new \Exception('PayPal gateway is not configured or inactive');
        }
        
        $clientId = $paypal->getCredential('client_id');
        $secret = $paypal->getCredential('secret');
        $isSandbox = $paypal->is_sandbox;
        
        $baseUrl = $isSandbox 
            ? 'https://api-m.sandbox.paypal.com'
            : 'https://api-m.paypal.com';
        
        // ... rest of the implementation
    }
}
```

## Database Schema

### payment_gateways table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| gateway_name | string | Unique identifier (paypal, stripe, razorpay) |
| display_name | string | Human-readable name |
| is_active | boolean | Whether the gateway is enabled |
| is_sandbox | boolean | Sandbox/Production mode |
| description | text | Gateway description |
| credentials | json | Encrypted API credentials |
| settings | json | Additional settings |
| currency | string | Default currency code |
| supported_currencies | json | Array of supported currencies |
| logo_url | string | Gateway logo URL |
| sort_order | integer | Display order |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

## Security

- **Encrypted Credentials**: All sensitive data is encrypted using Laravel's encrypted cast
- **Database Storage**: No credentials in `.env` file or config files (except for seeding)
- **Admin Only**: Ensure proper authorization middleware on the settings route

## API Reference

### PaymentGateway Model

```php
// Scopes
PaymentGateway::active()->get();
PaymentGateway::byName('paypal')->first();

// Methods
$gateway->isProduction(); // Check if in production mode
$gateway->getCredential('client_id'); // Get specific credential
$gateway->getSetting('auto_capture'); // Get specific setting
$gateway->supportsCurrency('USD'); // Check currency support
```

### PaymentGatewayService

```php
$service = new PaymentGatewayService();

// Getters
$service->getActiveGateways();
$service->getGateway('paypal');
$service->getActiveGateway('stripe');
$service->isGatewayActive('razorpay');
$service->getCredentials('paypal');
$service->getCredential('paypal', 'client_id');

// Mode checks
$service->isSandbox('stripe');
$service->isProduction('paypal');

// Currency
$service->getCurrency('razorpay');
$service->supportsCurrency('stripe', 'EUR');
$service->getSupportedCurrencies('paypal');
$service->getGatewaysByCurrency('INR');

// Settings
$service->getSettings('stripe');
$service->getSetting('paypal', 'auto_capture');

// Management
$service->toggleGateway('paypal', true);
$service->getPrimaryGateway();
```

## Extending the Module

### Adding a New Gateway

1. Add gateway configuration in the settings UI
2. Add credential fields in the Livewire component
3. Update the modal view with new credential inputs
4. Create a service class for the new gateway (similar to `PayPalService`)

### Custom Settings

You can add custom settings per gateway in the `settings` JSON field:

```php
$gateway->update([
    'settings' => [
        'auto_capture' => true,
        'brand_name' => 'My Store',
        'custom_field' => 'custom_value',
    ]
]);
```

## Troubleshooting

### Gateway Not Showing
- Run migrations: `php artisan migrate`
- Seed defaults: `php artisan db:seed --class=PaymentGatewaySeeder`
- Click refresh button in the UI

### Credentials Not Saving
- Check database encryption key in `.env`
- Ensure `APP_KEY` is set
- Check file permissions on `storage/` directory

### Gateway Test Connection
- Verify credentials are correct
- Check sandbox vs production mode
- Review application logs: `storage/logs/laravel.log`

## Future Enhancements

- [ ] Live connection testing
- [ ] Webhook signature verification helpers
- [ ] Transaction logging
- [ ] Gateway analytics dashboard
- [ ] Additional gateways (PayU, CCAvenue, etc.)
- [ ] Gateway-specific transaction fees configuration

---

**Created by**: GitHub Copilot  
**Version**: 1.0  
**Last Updated**: January 2026
