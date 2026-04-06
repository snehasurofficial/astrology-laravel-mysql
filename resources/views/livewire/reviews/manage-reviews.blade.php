<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Reviews</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item">Reviews</li>
                <li class="breadcrumb-item">Manage</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-semibold mb-2">Pending</div>
                        <div class="fs-3 fw-bold">{{ $stats['pending'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-semibold mb-2">Approved</div>
                        <div class="fs-3 fw-bold text-success">{{ $stats['approved'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-semibold mb-2">Rejected</div>
                        <div class="fs-3 fw-bold text-danger">{{ $stats['rejected'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if (session()->has('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center">
                    <div>
                        <h5 class="mb-1">Manage Reviews</h5>
                        <p class="text-muted small mb-0">Review, approve, or reject submitted reviews.</p>
                    </div>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <select wire:model.live="statusFilter" class="form-select form-select-sm">
                            <option value="all">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            class="form-control form-control-sm"
                            placeholder="Search title, comment, or reviewer"
                        >
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Reviewer</th>
                                <th>Reviewable</th>
                                <th>Rating</th>
                                <th>Title / Comment</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reviews as $review)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">
                                            {{ trim(($review->user->first_name ?? '') . ' ' . ($review->user->last_name ?? '')) ?: 'Unknown User' }}
                                        </div>
                                        <div class="text-muted small">{{ $review->user->email ?? 'No email' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ class_basename($review->reviewable_type) }}</div>
                                        <div class="text-muted small">
                                            {{ data_get($review->reviewable, 'name') ?: data_get($review->reviewable, 'title') ?: 'N/A' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning text-dark">{{ $review->rating }}/5</span>
                                    </td>
                                    <td style="max-width: 360px;">
                                        <div class="fw-semibold text-dark">{{ $review->title ?: 'Untitled review' }}</div>
                                        <div class="text-muted small">{{ \Illuminate\Support\Str::limit($review->comment, 100) }}</div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $review->status === 'approved' ? 'bg-success' : ($review->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                            {{ ucfirst($review->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>{{ $review->created_at?->format('d M Y') }}</div>
                                        <div class="text-muted small">{{ $review->created_at?->format('h:i A') }}</div>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-primary" wire:click="selectReview({{ $review->id }})">
                                            Review
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">No reviews found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white">
                {{ $reviews->links() }}
            </div>
        </div>

        @if($showModal && $selectedReview)
            <div class="modal fade show d-block" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-modal="true" role="dialog" style="background: rgba(0, 0, 0, 0.5);">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-white">
                            <div>
                                <h5 class="modal-title mb-1">Review Moderation</h5>
                                <p class="text-muted small mb-0">Approve or reject this review with an optional admin response.</p>
                            </div>
                            <button type="button" class="btn-close" wire:click="closeModal"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="border rounded-3 bg-white p-4 mb-3">
                                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-3">
                                    <div>
                                        <h6 class="mb-1">{{ $selectedReview->title ?: 'Untitled review' }}</h6>
                                        <div class="text-muted small">
                                            By {{ trim(($selectedReview->user->first_name ?? '') . ' ' . ($selectedReview->user->last_name ?? '')) ?: 'Unknown User' }}
                                            on {{ class_basename($selectedReview->reviewable_type) }}
                                        </div>
                                    </div>
                                    <span class="badge bg-warning text-dark">{{ $selectedReview->rating }}/5</span>
                                </div>
                                <p class="mb-0 text-dark">{{ $selectedReview->comment }}</p>
                            </div>

                            <div class="border rounded-3 bg-white p-4">
                                <label class="form-label small text-muted text-uppercase fw-semibold">Admin Response</label>
                                <textarea
                                    wire:model.defer="adminResponse"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Add an optional response for approval, or required feedback for rejection."
                                ></textarea>
                                @error('adminResponse')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer bg-white">
                            <button type="button" class="btn btn-light" wire:click="closeModal">Cancel</button>
                            <button type="button" class="btn btn-success" wire:click="approve">Approve</button>
                            <button type="button" class="btn btn-danger" wire:click="reject">Reject</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
