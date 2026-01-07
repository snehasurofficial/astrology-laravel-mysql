<div class="nxl-content">
    <!-- PAGE HEADER -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Add Money to Wallet</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('wallet.dashboard') }}">Wallet</a></li>
                <li class="breadcrumb-item">Recharge</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <a href="{{ route('wallet.dashboard') }}" class="btn btn-light" wire:navigate>
                <i class="feather-arrow-left me-2"></i>
                <span>Back to Wallet</span>
            </a>
        </div>
    </div>

    <div class="main-content">
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="feather-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-xxl-6 col-xl-8">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <h5 class="fw-bold mb-0">Recharge Your Wallet</h5>
                    </div>
                    <div class="card-body">
                        <!-- Current Balance -->
                        <div class="alert alert-soft-primary mb-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="fw-bold mb-1">Current Balance</h6>
                                    <p class="fs-12 text-muted mb-0">Available in your wallet</p>
                                </div>
                                <h4 class="fw-bolder mb-0">₹{{ number_format($balance, 2) }}</h4>
                            </div>
                        </div>

                        <form wire:submit.prevent="processRecharge">
                            <!-- Amount Input -->
                            <div class="mb-4">
                                <label class="form-label">Enter Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" 
                                           wire:model="amount" 
                                           class="form-control @error('amount') is-invalid @enderror" 
                                           placeholder="Enter amount"
                                           step="0.01"
                                           min="10"
                                           max="100000">
                                </div>
                                @error('amount')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Quick Amount Buttons -->
                            <div class="mb-4">
                                <label class="form-label">Quick Select</label>
                                <div class="d-flex gap-2 flex-wrap">
                                    @foreach([100, 500, 1000, 2000, 5000] as $quickAmt)
                                        <button type="button" 
                                                wire:click="quickAmount({{ $quickAmt }})" 
                                                class="btn btn-sm {{ $amount == $quickAmt ? 'btn-primary' : 'btn-light' }}">
                                            ₹{{ number_format($quickAmt) }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Payment Gateway Selection -->
                            <div class="mb-4">
                                <label class="form-label">Select Payment Method <span class="text-danger">*</span></label>
                                @if($gateways->count() > 0)
                                    <div class="row g-3">
                                        @foreach($gateways as $gateway)
                                            <div class="col-md-6">
                                                <div class="form-check custom-radio-check">
                                                    <input type="radio" 
                                                           wire:model="selectedGateway" 
                                                           class="form-check-input" 
                                                           id="gateway-{{ $gateway->id }}" 
                                                           value="{{ $gateway->id }}">
                                                    <label class="form-check-label w-100" for="gateway-{{ $gateway->id }}">
                                                        <div class="card mb-0 {{ $selectedGateway == $gateway->id ? 'border-primary' : '' }}">
                                                            <div class="card-body p-3">
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <div>
                                                                        <h6 class="fw-bold mb-1">{{ $gateway->display_name }}</h6>
                                                                        <p class="fs-11 text-muted mb-0">{{ $gateway->gateway_name }}</p>
                                                                    </div>
                                                                    @if($gateway->is_sandbox)
                                                                        <span class="badge bg-soft-warning text-warning">Test</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('selectedGateway')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                @else
                                    <div class="alert alert-warning">
                                        <i class="feather-alert-triangle me-2"></i>
                                        No payment gateways available. Please contact administrator.
                                    </div>
                                @endif
                            </div>

                            <!-- Summary -->
                            @if($amount)
                                <div class="alert alert-soft-success mb-4">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="fw-semibold">Recharge Amount:</span>
                                        <span class="fw-bold">₹{{ number_format($amount, 2) }}</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="fw-semibold">Current Balance:</span>
                                        <span>₹{{ number_format($balance, 2) }}</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="fw-bold text-success">New Balance:</span>
                                        <span class="fw-bold text-success">₹{{ number_format($balance + $amount, 2) }}</span>
                                    </div>
                                </div>
                            @endif

                            <!-- Submit Button -->
                            <div class="d-flex gap-2">
                                <button type="submit" 
                                        class="btn btn-primary flex-fill"
                                        wire:loading.attr="disabled"
                                        @if($gateways->count() === 0) disabled @endif>
                                    <span wire:loading.remove>
                                        <i class="feather-credit-card me-2"></i>Proceed to Pay
                                    </span>
                                    <span wire:loading>
                                        <i class="feather-loader me-2"></i>Processing...
                                    </span>
                                </button>
                                <a href="{{ route('wallet.dashboard') }}" class="btn btn-light" wire:navigate>
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="feather-info text-primary me-2"></i>Important Information
                        </h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="feather-check text-success me-2"></i>
                                <span class="fs-13">Minimum recharge amount is ₹10</span>
                            </li>
                            <li class="mb-2">
                                <i class="feather-check text-success me-2"></i>
                                <span class="fs-13">Maximum recharge amount is ₹1,00,000</span>
                            </li>
                            <li class="mb-2">
                                <i class="feather-check text-success me-2"></i>
                                <span class="fs-13">Wallet balance is instantly credited</span>
                            </li>
                            <li class="mb-0">
                                <i class="feather-check text-success me-2"></i>
                                <span class="fs-13">All transactions are 100% secure</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
