<div class="nxl-content">
    <!-- PAGE HEADER -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">My Wallet</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Wallet</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="d-flex gap-2">
                <button wire:click="refreshBalance" class="btn btn-light-brand">
                    <i class="feather-refresh-cw me-2"></i>
                    <span>Refresh</span>
                </button>
                <a href="{{ route('wallet.recharge') }}" class="btn btn-primary" wire:navigate>
                    <i class="feather-plus me-2"></i>
                    <span>Add Money</span>
                </a>
            </div>
        </div>
    </div>

    <div class="main-content">
        <!-- WALLET BALANCE CARD -->
        <div class="row">
            <div class="col-xxl-4 col-md-6">
                <div class="card stretch stretch-full" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body text-white">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <p class="text-white-50 mb-1 fs-12 fw-medium">Available Balance</p>
                                <h2 class="fw-bolder mb-0">₹{{ number_format($balance, 2) }}</h2>
                            </div>
                            <div class="avatar-text avatar-xl bg-white bg-opacity-20 text-white">
                                <i class="feather-credit-card"></i>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('wallet.recharge') }}" class="btn btn-light btn-sm flex-fill" wire:navigate>
                                <i class="feather-arrow-down me-1"></i> Add Money
                            </a>
                            <a href="{{ route('wallet.transactions') }}" class="btn btn-outline-light btn-sm flex-fill" wire:navigate>
                                <i class="feather-list me-1"></i> History
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATISTICS CARDS -->
            <div class="col-xxl-8 col-md-6">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="avatar-text avatar-md bg-soft-success text-success mb-3">
                                    <i class="feather-arrow-down-left"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-1 fw-medium fs-13">Total Recharges</p>
                                    <h4 class="fw-bold mb-0">₹{{ number_format($statistics['total_recharges'], 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="avatar-text avatar-md bg-soft-warning text-warning mb-3">
                                    <i class="feather-arrow-up-right"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-1 fw-medium fs-13">Total Spent</p>
                                    <h4 class="fw-bold mb-0">₹{{ number_format($statistics['total_spent'], 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="avatar-text avatar-md bg-soft-info text-info mb-3">
                                    <i class="feather-activity"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-1 fw-medium fs-13">Transactions</p>
                                    <h4 class="fw-bold mb-0">{{ $statistics['transaction_count'] }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RECENT TRANSACTIONS -->
        <div class="row">
            <div class="col-12">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold mb-0">Recent Transactions</h5>
                            <a href="{{ route('wallet.transactions') }}" class="btn btn-sm btn-light-brand" wire:navigate>
                                View All <i class="feather-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @if($recentTransactions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <tbody>
                                        @foreach($recentTransactions as $transaction)
                                            <tr>
                                                <td style="width: 60px;">
                                                    <div class="avatar-text avatar-md bg-soft-{{ $transaction->color }} text-{{ $transaction->color }}">
                                                        <i class="feather-{{ $transaction->icon }}"></i>
                                                    </div>
                                                </td>
                                                <td>
                                                    <h6 class="fw-bold mb-1">{{ ucwords(str_replace('_', ' ', $transaction->type)) }}</h6>
                                                    <p class="fs-12 text-muted mb-0">{{ $transaction->description }}</p>
                                                </td>
                                                <td class="text-end" style="width: 200px;">
                                                    <h6 class="fw-bold mb-1 text-{{ $transaction->isCredit() ? 'success' : 'danger' }}">
                                                        {{ $transaction->formatted_amount }}
                                                    </h6>
                                                    <p class="fs-11 text-muted mb-0">{{ $transaction->created_at->format('M d, Y h:i A') }}</p>
                                                </td>
                                                <td style="width: 100px;">
                                                    <span class="badge badge-phoenix badge-phoenix-{{ $transaction->color }}">
                                                        {{ ucfirst($transaction->transaction_type) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-5 text-center">
                                <div class="avatar-text avatar-xl bg-soft-primary text-primary mx-auto mb-4">
                                    <i class="feather-activity"></i>
                                </div>
                                <h5 class="fw-bold mb-2">No Transactions Yet</h5>
                                <p class="text-muted mb-4">Start by adding money to your wallet</p>
                                <a href="{{ route('wallet.recharge') }}" class="btn btn-primary" wire:navigate>
                                    <i class="feather-plus me-2"></i>Add Money Now
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- INFO SECTION -->
        <div class="row">
            <div class="col-12">
                <div class="card stretch stretch-full">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">How to use your wallet?</h5>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="avatar-text avatar-md bg-soft-primary text-primary">
                                        <i class="feather-arrow-down"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Add Money</h6>
                                        <p class="fs-12 text-muted mb-0">Recharge your wallet using any payment method</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="avatar-text avatar-md bg-soft-success text-success">
                                        <i class="feather-shopping-bag"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Quick Checkout</h6>
                                        <p class="fs-12 text-muted mb-0">Use wallet balance for instant payments</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="avatar-text avatar-md bg-soft-info text-info">
                                        <i class="feather-shield"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">100% Safe</h6>
                                        <p class="fs-12 text-muted mb-0">Your money is secured with us</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
