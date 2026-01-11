<div>
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Payment Gateway Settings</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Settings</a></li>
                <li class="breadcrumb-item">Payment Gateways</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex gap-2 align-items-center">
                    <button wire:click="initializeDefaultGateways" class="btn btn-icon btn-light-brand" 
                            wire:loading.attr="disabled">
                        <i class="feather-refresh-cw" wire:loading.class="spinner-border spinner-border-sm"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">
            <div class="col-12">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <div class="avatar-text avatar-sm bg-primary text-white me-3">
                                <i class="feather-credit-card"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Payment Gateway Configuration</h5>
                                <span class="fs-12 text-muted">Manage your payment processing integrations</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($gateways->isEmpty())
                            <div class="text-center py-5">
                                <div class="avatar-text avatar-xl bg-soft-primary text-primary mx-auto mb-3">
                                    <i class="feather-credit-card"></i>
                                </div>
                                <h5>No Payment Gateways Configured</h5>
                                <p class="text-muted">Click the refresh button to initialize default gateways.</p>
                            </div>
                        @else
                            <div class="row g-4">
                                @foreach($gateways as $gateway)
                                    <div class="col-xl-4 col-md-6">
                                        <div class="card border {{ $gateway->is_active ? 'border-success' : 'border-dashed' }} h-100">
                                            <div class="card-body">
                                                <!-- Header -->
                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="avatar-text avatar-md bg-soft-{{ $gateway->is_active ? 'success' : 'secondary' }} text-{{ $gateway->is_active ? 'success' : 'secondary' }}">
                                                            <i class="feather-credit-card"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="fw-bold mb-0">{{ $gateway->display_name }}</h6>
                                                            <span class="fs-11 text-muted text-uppercase">{{ $gateway->gateway_name }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" 
                                                               wire:click="toggleStatus({{ $gateway->id }})"
                                                               {{ $gateway->is_active ? 'checked' : '' }}
                                                               id="gateway-{{ $gateway->id }}">
                                                    </div>
                                                </div>

                                                <!-- Description -->
                                                <p class="fs-13 text-muted mb-3">{{ $gateway->description }}</p>

                                                <!-- Status Badges -->
                                                <div class="d-flex gap-2 mb-3 flex-wrap">
                                                    <span class="badge bg-soft-{{ $gateway->is_active ? 'success' : 'secondary' }} text-{{ $gateway->is_active ? 'success' : 'secondary' }}">
                                                        <i class="feather-{{ $gateway->is_active ? 'check-circle' : 'circle' }} me-1"></i>
                                                        {{ $gateway->is_active ? 'Active' : 'Inactive' }}
                                                    </span>
                                                    <span class="badge bg-soft-{{ $gateway->is_sandbox ? 'warning' : 'info' }} text-{{ $gateway->is_sandbox ? 'warning' : 'info' }}">
                                                        <i class="feather-{{ $gateway->is_sandbox ? 'alert-circle' : 'shield' }} me-1"></i>
                                                        {{ $gateway->is_sandbox ? 'Sandbox' : 'Production' }}
                                                    </span>
                                                </div>

                                                <!-- Currency Info -->
                                                <div class="mb-3">
                                                    <p class="fs-12 text-muted mb-1">Default Currency</p>
                                                    <span class="badge bg-soft-primary text-primary">{{ $gateway->currency }}</span>
                                                </div>

                                                <!-- Supported Currencies -->
                                                @if($gateway->supported_currencies)
                                                    <div class="mb-3">
                                                        <p class="fs-12 text-muted mb-1">Supported Currencies</p>
                                                        <div class="d-flex gap-1 flex-wrap">
                                                            @foreach($gateway->supported_currencies as $curr)
                                                                <span class="badge bg-soft-info text-info fs-10">{{ $curr }}</span>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif

                                                <!-- Actions -->
                                                <div class="d-flex gap-2 mt-3">
                                                    <button wire:click="edit({{ $gateway->id }})" 
                                                            class="btn btn-sm btn-light-brand flex-fill">
                                                        <i class="feather-settings me-1"></i>Configure
                                                    </button>
                                                    <button wire:click="testConnection({{ $gateway->id }})" 
                                                            class="btn btn-sm btn-outline-primary">
                                                        <i class="feather-zap"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Information Cards -->
        <div class="row mt-4">
            <div class="col-xl-4 col-md-6">
                <div class="card bg-soft-primary border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <div class="avatar-text avatar-md bg-primary text-white">
                                <i class="feather-shield"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Secure Configuration</h6>
                                <p class="fs-12 text-muted mb-0">All credentials are encrypted and stored securely in the database.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="card bg-soft-warning border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <div class="avatar-text avatar-md bg-warning text-white">
                                <i class="feather-alert-triangle"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Testing Mode</h6>
                                <p class="fs-12 text-muted mb-0">Use sandbox mode to test payments before going live.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="card bg-soft-info border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <div class="avatar-text avatar-md bg-info text-white">
                                <i class="feather-book"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Documentation</h6>
                                <p class="fs-12 text-muted mb-0">Refer to provider documentation for API credentials.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Configuration Modal -->
    @if($showModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="feather-settings me-2"></i>
                            Configure {{ $displayName }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="save">
                            <!-- Basic Settings -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="fw-bold mb-3">
                                        <i class="feather-sliders me-2 text-primary"></i>Basic Settings
                                    </h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Display Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" wire:model="displayName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Default Currency <span class="text-danger">*</span></label>
                                    <select class="form-select" wire:model="currency">
                                        <option value="INR">INR - Indian Rupee</option>
                                        <option value="USD">USD - US Dollar</option>
                                        <option value="EUR">EUR - Euro</option>
                                        <option value="GBP">GBP - British Pound</option>
                                        <option value="AUD">AUD - Australian Dollar</option>
                                        <option value="CAD">CAD - Canadian Dollar</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" wire:model="isActive" id="isActive">
                                        <label class="form-check-label" for="isActive">
                                            Enable Gateway
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" wire:model="isSandbox" id="isSandbox">
                                        <label class="form-check-label" for="isSandbox">
                                            Sandbox Mode (Testing)
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" wire:model="description" rows="2"></textarea>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Gateway-specific credentials -->
                            @if($gatewayName === 'paypal')
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h6 class="fw-bold mb-3">
                                            <i class="feather-key me-2 text-warning"></i>PayPal API Credentials
                                        </h6>
                                        <div class="alert alert-info fs-13">
                                            <i class="feather-info me-2"></i>
                                            Get your credentials from <a href="https://developer.paypal.com/" target="_blank" class="alert-link">PayPal Developer Dashboard</a>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Client ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" wire:model="paypalClientId" placeholder="Enter PayPal Client ID">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Client Secret <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" wire:model="paypalSecret" placeholder="Enter PayPal Client Secret">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Webhook ID</label>
                                        <input type="text" class="form-control" wire:model="paypalWebhookId" placeholder="Enter Webhook ID (Optional)">
                                        <small class="text-muted">Used for webhook signature verification</small>
                                    </div>
                                </div>
                            @elseif($gatewayName === 'stripe')
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h6 class="fw-bold mb-3">
                                            <i class="feather-key me-2 text-primary"></i>Stripe API Credentials
                                        </h6>
                                        <div class="alert alert-info fs-13">
                                            <i class="feather-info me-2"></i>
                                            Get your credentials from <a href="https://dashboard.stripe.com/apikeys" target="_blank" class="alert-link">Stripe Dashboard</a>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Publishable Key <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" wire:model="stripePublishableKey" placeholder="pk_test_...">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Secret Key <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" wire:model="stripeSecretKey" placeholder="sk_test_...">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Webhook Secret</label>
                                        <input type="password" class="form-control" wire:model="stripeWebhookSecret" placeholder="whsec_...">
                                        <small class="text-muted">Used for webhook signature verification</small>
                                    </div>
                                </div>
                            @elseif($gatewayName === 'razorpay')
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h6 class="fw-bold mb-3">
                                            <i class="feather-key me-2 text-info"></i>Razorpay API Credentials
                                        </h6>
                                        <div class="alert alert-info fs-13">
                                            <i class="feather-info me-2"></i>
                                            Get your credentials from <a href="https://dashboard.razorpay.com/app/keys" target="_blank" class="alert-link">Razorpay Dashboard</a>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Key ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" wire:model="razorpayKeyId" placeholder="rzp_test_...">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Key Secret <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" wire:model="razorpayKeySecret" placeholder="Enter Razorpay Key Secret">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Webhook Secret</label>
                                        <input type="password" class="form-control" wire:model="razorpayWebhookSecret" placeholder="Enter Webhook Secret">
                                        <small class="text-muted">Used for webhook signature verification</small>
                                    </div>
                                </div>
                            @elseif($gatewayName === 'phonepe')
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h6 class="fw-bold mb-3">
                                            <i class="feather-key me-2 text-success"></i>PhonePe API Credentials
                                        </h6>
                                        <div class="alert alert-info fs-13">
                                            <i class="feather-info me-2"></i>
                                            Get your credentials from <a href="https://business.phonepe.com/" target="_blank" class="alert-link">PhonePe Business Dashboard</a>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Merchant ID</label>
                                        <input type="text" class="form-control" wire:model="phonepeMerchantId" placeholder="Enter PhonePe Merchant ID">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">API Key</label>
                                        <input type="password" class="form-control" wire:model="phonepeApiKey" placeholder="Enter API Key">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Salt Key</label>
                                        <input type="password" class="form-control" wire:model="phonepeSaltKey" placeholder="Enter Salt Key">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Salt Index</label>
                                        <input type="text" class="form-control" wire:model="phonepeSaltIndex" placeholder="Enter Salt Index">
                                    </div>
                                </div>
                            @elseif($gatewayName === 'paytm')
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h6 class="fw-bold mb-3">
                                            <i class="feather-key me-2 text-primary"></i>Paytm API Credentials
                                        </h6>
                                        <div class="alert alert-info fs-13">
                                            <i class="feather-info me-2"></i>
                                            Get your credentials from <a href="https://dashboard.paytm.com/" target="_blank" class="alert-link">Paytm Dashboard</a>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Merchant ID</label>
                                        <input type="text" class="form-control" wire:model="paytmMerchantId" placeholder="Enter Merchant ID">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Merchant Key</label>
                                        <input type="password" class="form-control" wire:model="paytmMerchantKey" placeholder="Enter Merchant Key">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Website</label>
                                        <input type="text" class="form-control" wire:model="paytmWebsite" placeholder="WEBSTAGING or WEBPROD">
                                        <small class="text-muted">Use WEBSTAGING for sandbox, WEBPROD for production</small>
                                    </div>
                                </div>
                            @elseif($gatewayName === 'instamojo')
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h6 class="fw-bold mb-3">
                                            <i class="feather-key me-2 text-warning"></i>Instamojo API Credentials
                                        </h6>
                                        <div class="alert alert-info fs-13">
                                            <i class="feather-info me-2"></i>
                                            Get your credentials from <a href="https://www.instamojo.com/developers/" target="_blank" class="alert-link">Instamojo Dashboard</a>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">API Key</label>
                                        <input type="password" class="form-control" wire:model="instamojoApiKey" placeholder="Enter API Key">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Auth Token</label>
                                        <input type="password" class="form-control" wire:model="instamojoAuthToken" placeholder="Enter Auth Token">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Private Salt</label>
                                        <input type="password" class="form-control" wire:model="instamojoSalt" placeholder="Enter Private Salt">
                                    </div>
                                </div>
                            @elseif($gatewayName === 'ccavenue')
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h6 class="fw-bold mb-3">
                                            <i class="feather-key me-2 text-danger"></i>CCAvenue API Credentials
                                        </h6>
                                        <div class="alert alert-info fs-13">
                                            <i class="feather-info me-2"></i>
                                            Get your credentials from <a href="https://dashboard.ccavenue.com/" target="_blank" class="alert-link">CCAvenue Dashboard</a>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Merchant ID</label>
                                        <input type="text" class="form-control" wire:model="ccavenueMerchantId" placeholder="Enter Merchant ID">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Access Code</label>
                                        <input type="text" class="form-control" wire:model="ccavenueAccessCode" placeholder="Enter Access Code">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Working Key</label>
                                        <input type="password" class="form-control" wire:model="ccavenueWorkingKey" placeholder="Enter Working Key">
                                    </div>
                                </div>
                            @elseif($gatewayName === 'payubiz')
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h6 class="fw-bold mb-3">
                                            <i class="feather-key me-2 text-success"></i>PayU API Credentials
                                        </h6>
                                        <div class="alert alert-info fs-13">
                                            <i class="feather-info me-2"></i>
                                            Get your credentials from <a href="https://dashboard.payu.in/" target="_blank" class="alert-link">PayU Dashboard</a>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Merchant Key</label>
                                        <input type="text" class="form-control" wire:model="payuMerchantKey" placeholder="Enter Merchant Key">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Merchant Salt</label>
                                        <input type="password" class="form-control" wire:model="payuMerchantSalt" placeholder="Enter Merchant Salt">
                                    </div>
                                </div>
                            @elseif($gatewayName === 'cashfree')
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h6 class="fw-bold mb-3">
                                            <i class="feather-key me-2 text-info"></i>Cashfree API Credentials
                                        </h6>
                                        <div class="alert alert-info fs-13">
                                            <i class="feather-info me-2"></i>
                                            Get your credentials from <a href="https://merchant.cashfree.com/" target="_blank" class="alert-link">Cashfree Dashboard</a>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">App ID</label>
                                        <input type="text" class="form-control" wire:model="cashfreeAppId" placeholder="Enter App ID">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Secret Key</label>
                                        <input type="password" class="form-control" wire:model="cashfreeSecretKey" placeholder="Enter Secret Key">
                                    </div>
                                </div>
                            @elseif($gatewayName === 'atom')
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h6 class="fw-bold mb-3">
                                            <i class="feather-key me-2 text-secondary"></i>Atom API Credentials
                                        </h6>
                                        <div class="alert alert-info fs-13">
                                            <i class="feather-info me-2"></i>
                                            Get your credentials from your Atom merchant portal.
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Merchant ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" wire:model="atomMerchantId" placeholder="Enter Merchant ID">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" wire:model="atomProductId" placeholder="Enter Product ID">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Login <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" wire:model="atomLogin" placeholder="Enter Login">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" wire:model="atomPassword" placeholder="Enter Password">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Request Hash Key</label>
                                        <input type="password" class="form-control" wire:model="atomRequestHashKey" placeholder="Enter Request Hash Key (Optional)">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Response Hash Key</label>
                                        <input type="password" class="form-control" wire:model="atomResponseHashKey" placeholder="Enter Response Hash Key (Optional)">
                                    </div>
                                </div>
                            @endif
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">
                            <i class="feather-x me-2"></i>Cancel
                        </button>
                        <button type="button" class="btn btn-primary" wire:click="save" wire:loading.attr="disabled">
                            <span wire:loading.remove>
                                <i class="feather-save me-2"></i>Save Configuration
                            </span>
                            <span wire:loading>
                                <span class="spinner-border spinner-border-sm me-2"></span>Saving...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Alert Handler -->
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('show-alert', (data) => {
                const type = data[0].type || 'info';
                const message = data[0].message || 'Action completed';
                
                const icon = {
                    'success': 'success',
                    'error': 'error',
                    'warning': 'warning',
                    'info': 'info'
                };

                Swal.fire({
                    icon: icon[type],
                    title: message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                });
            });
        });
    </script>
</div>
