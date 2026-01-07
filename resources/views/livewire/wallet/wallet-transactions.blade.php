<div class="nxl-content">
    <!-- PAGE HEADER -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Transaction History</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('wallet.dashboard') }}">Wallet</a></li>
                <li class="breadcrumb-item">Transactions</li>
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
        <div class="row">
            <div class="col-12">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <h5 class="fw-bold mb-0">All Transactions</h5>
                    </div>
                    <div class="card-body p-0">
                        <!-- Filters -->
                        <div class="p-3 border-bottom bg-light">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" 
                                           wire:model.live.debounce.300ms="searchTerm" 
                                           class="form-control" 
                                           placeholder="Search transactions...">
                                </div>
                                <div class="col-md-4">
                                    <select wire:model.live="filterType" class="form-select">
                                        <option value="all">All Types</option>
                                        <option value="recharge">Recharge</option>
                                        <option value="booking_payment">Booking Payment</option>
                                        <option value="order_payment">Order Payment</option>
                                        <option value="course_payment">Course Payment</option>
                                        <option value="refund">Refund</option>
                                        <option value="bonus">Bonus</option>
                                        <option value="admin_adjustment">Admin Adjustment</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select wire:model.live="filterTransactionType" class="form-select">
                                        <option value="all">All Transactions</option>
                                        <option value="credit">Credits Only</option>
                                        <option value="debit">Debits Only</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Transactions List -->
                        <div class="transaction-list">
                            @forelse($transactions as $transaction)
                                <div class="d-flex align-items-start p-3 border-bottom" 
                                     wire:key="transaction-{{ $transaction->id }}">
                                    <div class="avatar-text avatar-lg bg-soft-{{ $transaction->color }} text-{{ $transaction->color }} me-3">
                                        <i class="feather-{{ $transaction->icon }}"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-start justify-content-between mb-2">
                                            <div>
                                                <h6 class="fw-bold mb-1">{{ ucwords(str_replace('_', ' ', $transaction->type)) }}</h6>
                                                <p class="text-muted mb-2 fs-13">{{ $transaction->description }}</p>
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="fs-12 text-muted">
                                                        <i class="feather-clock me-1" style="font-size: 10px;"></i>
                                                        {{ $transaction->created_at->format('M d, Y h:i A') }}
                                                    </span>
                                                    @if($transaction->payment_reference)
                                                        <span class="fs-12 text-muted">
                                                            <i class="feather-hash me-1" style="font-size: 10px;"></i>
                                                            {{ $transaction->payment_reference }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <h5 class="fw-bold mb-1 text-{{ $transaction->isCredit() ? 'success' : 'danger' }}">
                                                    {{ $transaction->formatted_amount }}
                                                </h5>
                                                <span class="badge badge-phoenix badge-phoenix-{{ $transaction->color }}">
                                                    {{ ucfirst($transaction->transaction_type) }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <!-- Balance Info -->
                                        <div class="d-flex align-items-center gap-3 mt-2">
                                            <small class="text-muted">
                                                Balance: ₹{{ number_format($transaction->balance_before, 2) }}
                                            </small>
                                            <i class="feather-arrow-right fs-10 text-muted"></i>
                                            <small class="fw-semibold text-{{ $transaction->isCredit() ? 'success' : 'danger' }}">
                                                ₹{{ number_format($transaction->balance_after, 2) }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-5 text-center">
                                    <div class="avatar-text avatar-xl bg-soft-primary text-primary mx-auto mb-4">
                                        <i class="feather-search"></i>
                                    </div>
                                    <h5 class="fw-bold mb-2">No Transactions Found</h5>
                                    <p class="text-muted mb-0">Try adjusting your filters or search term</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Pagination -->
                        @if($transactions->hasPages())
                            <div class="p-3 border-top">
                                {{ $transactions->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
