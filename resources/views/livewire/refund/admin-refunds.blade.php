<div class="nxl-content">
    <!-- PAGE HEADER -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Refund Management</h5>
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

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="avatar-text avatar-md bg-soft-warning text-warning mb-3">
                            <i class="feather-clock"></i>
                        </div>
                        <h4 class="fw-bold mb-1">{{ $statistics['total_pending'] }}</h4>
                        <p class="text-muted mb-0 fs-13">Pending Refunds</p>
                        <small class="text-muted">₹{{ number_format($statistics['pending_amount'], 2) }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="avatar-text avatar-md bg-soft-info text-info mb-3">
                            <i class="feather-check"></i>
                        </div>
                        <h4 class="fw-bold mb-1">{{ $statistics['total_approved'] }}</h4>
                        <p class="text-muted mb-0 fs-13">Approved</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="avatar-text avatar-md bg-soft-success text-success mb-3">
                            <i class="feather-check-circle"></i>
                        </div>
                        <h4 class="fw-bold mb-1">{{ $statistics['total_completed'] }}</h4>
                        <p class="text-muted mb-0 fs-13">Completed</p>
                        <small class="text-muted">₹{{ number_format($statistics['completed_amount'], 2) }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="avatar-text avatar-md bg-soft-primary text-primary mb-3">
                            <i class="feather-activity"></i>
                        </div>
                        <h4 class="fw-bold mb-1">{{ number_format($statistics['avg_processing_days'], 1) }}</h4>
                        <p class="text-muted mb-0 fs-13">Avg Processing Days</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Refunds Table -->
        <div class="row">
            <div class="col-12">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <h5 class="fw-bold mb-0">All Refund Requests</h5>
                    </div>
                    <div class="card-body p-0">
                        <!-- Filters -->
                        <div class="p-3 border-bottom bg-light">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" 
                                           wire:model.live.debounce.300ms="searchTerm" 
                                           class="form-control" 
                                           placeholder="Search by refund number, user...">
                                </div>
                                <div class="col-md-4">
                                    <select wire:model.live="filterStatus" class="form-select">
                                        <option value="all">All Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="completed">Completed</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Refunds List -->
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Refund #</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Reason</th>
                                        <th>Requested</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($refunds as $refund)
                                        <tr wire:key="refund-{{ $refund->id }}">
                                            <td>
                                                <span class="fw-semibold">{{ $refund->refund_number }}</span>
                                            </td>
                                            <td>
                                                <div>
                                                    <span class="fw-semibold d-block">{{ $refund->user->full_name ?? $refund->user->email }}</span>
                                                    <small class="text-muted">{{ $refund->user->email }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-success">₹{{ number_format($refund->refund_amount, 2) }}</span>
                                                <br><small class="text-muted">of ₹{{ number_format($refund->original_amount, 2) }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-soft-info text-info">{{ $refund->method_label }}</span>
                                            </td>
                                            <td style="max-width: 200px;">
                                                <span class="text-truncate d-block">{{ $refund->reason }}</span>
                                            </td>
                                            <td>
                                                <small>{{ $refund->requested_at->format('M d, Y') }}</small>
                                                @if($refund->isPending() && $refund->processing_days > 2)
                                                    <br><span class="badge bg-soft-warning text-warning">{{ $refund->processing_days }} days ago</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-phoenix badge-phoenix-{{ $refund->status_color }}">
                                                    {{ ucfirst($refund->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    @if($refund->isPending())
                                                        <button wire:click="openApproveModal({{ $refund->id }})" 
                                                                class="btn btn-sm btn-icon btn-success"
                                                                title="Approve">
                                                            <i class="feather-check"></i>
                                                        </button>
                                                        <button wire:click="openRejectModal({{ $refund->id }})" 
                                                                class="btn btn-sm btn-icon btn-danger"
                                                                title="Reject">
                                                            <i class="feather-x"></i>
                                                        </button>
                                                    @elseif($refund->isApproved())
                                                        <button wire:click="openCompleteModal({{ $refund->id }})" 
                                                                class="btn btn-sm btn-icon btn-primary"
                                                                title="Complete Refund">
                                                            <i class="feather-check-circle"></i>
                                                        </button>
                                                    @endif
                                                    <button wire:click="viewDetails({{ $refund->id }})" 
                                                            class="btn btn-sm btn-icon btn-light"
                                                            title="View Details"
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#refundDetailsModal">
                                                        <i class="feather-eye"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5">
                                                <div class="avatar-text avatar-xl bg-soft-primary text-primary mx-auto mb-3">
                                                    <i class="feather-rotate-ccw"></i>
                                                </div>
                                                <p class="text-muted mb-0">No refund requests found</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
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

    <!-- Approve Modal -->
    @if($showApproveModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Approve Refund</h5>
                        <button type="button" class="btn-close" wire:click="$set('showApproveModal', false)"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to approve refund <strong>{{ $selectedRefund->refund_number }}</strong>?</p>
                        <div class="mb-3">
                            <label class="form-label">Admin Notes (Optional)</label>
                            <textarea wire:model="adminNotes" class="form-control" rows="3" placeholder="Add any notes..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" wire:click="$set('showApproveModal', false)">Cancel</button>
                        <button type="button" class="btn btn-success" wire:click="approveRefund">Approve</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Reject Modal -->
    @if($showRejectModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Reject Refund</h5>
                        <button type="button" class="btn-close" wire:click="$set('showRejectModal', false)"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to reject refund <strong>{{ $selectedRefund->refund_number }}</strong>?</p>
                        <div class="mb-3">
                            <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea wire:model="rejectReason" class="form-control @error('rejectReason') is-invalid @enderror" rows="3" placeholder="Explain why this refund is being rejected..."></textarea>
                            @error('rejectReason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" wire:click="$set('showRejectModal', false)">Cancel</button>
                        <button type="button" class="btn btn-danger" wire:click="rejectRefund">Reject</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Complete Modal -->
    @if($showCompleteModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Complete Refund</h5>
                        <button type="button" class="btn-close" wire:click="$set('showCompleteModal', false)"></button>
                    </div>
                    <div class="modal-body">
                        <p>Complete refund of <strong>₹{{ number_format($selectedRefund->refund_amount, 2) }}</strong> to customer's wallet?</p>
                        <div class="alert alert-info">
                            <i class="feather-info me-2"></i>
                            The amount will be credited to the user's wallet immediately.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" wire:click="$set('showCompleteModal', false)">Cancel</button>
                        <button type="button" class="btn btn-primary" wire:click="completeRefund">Complete Refund</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Details Modal -->
    @if($selectedRefund && !$showApproveModal && !$showRejectModal && !$showCompleteModal)
        <div class="modal fade" id="refundDetailsModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Refund Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted fs-12">Refund Number</label>
                                <p class="fw-bold">{{ $selectedRefund->refund_number }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted fs-12">Status</label>
                                <p>
                                    <span class="badge badge-phoenix badge-phoenix-{{ $selectedRefund->status_color }}">
                                        {{ ucfirst($selectedRefund->status) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted fs-12">Customer</label>
                                <p class="fw-bold">{{ $selectedRefund->user->full_name ?? $selectedRefund->user->email }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted fs-12">Refund Amount</label>
                                <p class="fw-bold text-success">₹{{ number_format($selectedRefund->refund_amount, 2) }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted fs-12">Reason</label>
                                <p>{{ $selectedRefund->reason }}</p>
                            </div>
                            @if($selectedRefund->user_notes)
                                <div class="col-12">
                                    <label class="form-label text-muted fs-12">Customer Notes</label>
                                    <p>{{ $selectedRefund->user_notes }}</p>
                                </div>
                            @endif
                            @if($selectedRefund->admin_notes)
                                <div class="col-12">
                                    <label class="form-label text-muted fs-12">Admin Notes</label>
                                    <p>{{ $selectedRefund->admin_notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
