<div class="nxl-content">
    <!-- PAGE HEADER -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">My Refund Requests</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Refunds</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="feather-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold mb-0">Refund History</h5>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <!-- Filters -->
                        <div class="p-3 border-bottom bg-light">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <select wire:model.live="filterStatus" class="form-select">
                                        <option value="all">All Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="completed">Completed</option>
                                        <option value="rejected">Rejected</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Refunds List -->
                        <div class="refunds-list">
                            @forelse($refunds as $refund)
                                <div class="d-flex align-items-start p-3 border-bottom" wire:key="refund-{{ $refund->id }}">
                                    <div class="avatar-text avatar-lg bg-soft-{{ $refund->status_color }} text-{{ $refund->status_color }} me-3">
                                        <i class="feather-rotate-ccw"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-start justify-content-between mb-2">
                                            <div>
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <h6 class="fw-bold mb-0">{{ $refund->refund_number }}</h6>
                                                    <span class="badge badge-phoenix badge-phoenix-{{ $refund->status_color }}">
                                                        {{ ucfirst($refund->status) }}
                                                    </span>
                                                </div>
                                                <p class="text-muted mb-2 fs-13">{{ $refund->reason }}</p>
                                                @if($refund->user_notes)
                                                    <p class="fs-12 text-muted mb-0">
                                                        <i class="feather-message-circle me-1"></i>{{ $refund->user_notes }}
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="text-end">
                                                <h5 class="fw-bold text-success mb-1">₹{{ number_format($refund->refund_amount, 2) }}</h5>
                                                <small class="text-muted">of ₹{{ number_format($refund->original_amount, 2) }}</small>
                                            </div>
                                        </div>
                                        
                                        <div class="row g-2 mt-2">
                                            <div class="col-auto">
                                                <small class="text-muted">
                                                    <i class="feather-calendar me-1" style="font-size: 10px;"></i>
                                                    Requested: {{ $refund->requested_at->format('M d, Y') }}
                                                </small>
                                            </div>
                                            <div class="col-auto">
                                                <small class="text-muted">
                                                    <i class="feather-credit-card me-1" style="font-size: 10px;"></i>
                                                    Method: {{ $refund->method_label }}
                                                </small>
                                            </div>
                                            @if($refund->processed_at)
                                                <div class="col-auto">
                                                    <small class="text-muted">
                                                        <i class="feather-check me-1" style="font-size: 10px;"></i>
                                                        Processed: {{ $refund->processed_at->format('M d, Y') }}
                                                    </small>
                                                </div>
                                            @endif
                                        </div>

                                        @if($refund->admin_notes)
                                            <div class="alert alert-soft-{{ $refund->status_color }} mt-3 mb-0">
                                                <small>
                                                    <i class="feather-info me-1"></i>
                                                    <strong>Admin Note:</strong> {{ $refund->admin_notes }}
                                                </small>
                                            </div>
                                        @endif

                                        @if($refund->isPending())
                                            <div class="mt-3">
                                                <button wire:click="cancelRefund({{ $refund->id }})" 
                                                        wire:confirm="Are you sure you want to cancel this refund request?"
                                                        class="btn btn-sm btn-light text-danger">
                                                    <i class="feather-x me-1"></i>Cancel Request
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="p-5 text-center">
                                    <div class="avatar-text avatar-xl bg-soft-primary text-primary mx-auto mb-4">
                                        <i class="feather-rotate-ccw"></i>
                                    </div>
                                    <h5 class="fw-bold mb-2">No Refund Requests</h5>
                                    <p class="text-muted mb-0">You haven't requested any refunds yet</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Pagination -->
                        @if($refunds->hasPages())
                            <div class="p-3 border-top">
                                {{ $refunds->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
