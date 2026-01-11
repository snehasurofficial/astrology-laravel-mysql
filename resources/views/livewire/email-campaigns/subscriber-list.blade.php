<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Subscribers</h5>
            </div>
            <ul class="breadcrumb ms-3">
                <li class="breadcrumb-item"><a href="{{ route('campaigns.index') }}" wire:navigate>Email Campaigns</a></li>
                <li class="breadcrumb-item">Subscribers</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">

                @if(session()->has('success'))
                    <div class="alert alert-success d-flex align-items-start gap-2">
                        <i class="feather-check-circle mt-1"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                <div class="card stretch stretch-full">
                    <div class="card-body p-4">

                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
                            <div>
                                <h6 class="fw-bold mb-1">Manage your email audience</h6>
                                <p class="text-muted mb-0">Add subscribers, filter by status, and manage tags.</p>
                            </div>
                            <div class="text-muted small">
                                <span class="badge bg-light text-dark border me-2">
                                    Total: {{ method_exists($subscribers, 'total') ? $subscribers->total() : $subscribers->count() }}
                                </span>
                                <span wire:loading class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                <span wire:loading>Refreshing…</span>
                            </div>
                        </div>

                        <!-- Add Subscriber -->
                        <div class="border rounded-3 p-4 mb-4 bg-light">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <h6 class="fw-semibold mb-0"><i class="feather-user-plus me-2"></i>Add New Subscriber</h6>
                                <small class="text-muted">Use comma-separated tags (e.g. vip, course, newsletter)</small>
                            </div>

                            <form wire:submit="addSubscriber">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="feather-at-sign"></i></span>
                                            <input
                                                type="email"
                                                wire:model="newEmail"
                                                class="form-control"
                                                placeholder="name@example.com"
                                            >
                                        </div>
                                        @error('newEmail') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="feather-user"></i></span>
                                            <input
                                                type="text"
                                                wire:model="newName"
                                                class="form-control"
                                                placeholder="Optional"
                                            >
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Tags</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="feather-hash"></i></span>
                                            <input
                                                type="text"
                                                wire:model="newTags"
                                                class="form-control"
                                                placeholder="vip, newsletter"
                                            >
                                        </div>
                                    </div>

                                    <div class="col-md-2 d-grid">
                                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="addSubscriber">
                                            <span wire:loading wire:target="addSubscriber" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                            <i wire:loading.remove wire:target="addSubscriber" class="feather-plus me-2"></i>
                                            Add
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Filters -->
                        <div class="border rounded-3 p-4 mb-4">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <h6 class="fw-semibold mb-0"><i class="feather-filter me-2"></i>Filters</h6>
                                <small class="text-muted">Search updates as you type</small>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Search</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="feather-search"></i></span>
                                        <input
                                            type="text"
                                            wire:model.live.debounce.300ms="search"
                                            class="form-control"
                                            placeholder="Search by email or name..."
                                        >
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Status</label>
                                    <select wire:model.live="statusFilter" class="form-select">
                                        <option value="">All Statuses</option>
                                        <option value="active">Active</option>
                                        <option value="unsubscribed">Unsubscribed</option>
                                        <option value="bounced">Bounced</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Subscriber</th>
                                        <th>Tags</th>
                                        <th>Status</th>
                                        <th>Subscribed</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($subscribers as $subscriber)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $subscriber->email }}</div>
                                                @if($subscriber->name)
                                                    <div class="text-muted small">{{ $subscriber->name }}</div>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @if($subscriber->tags)
                                                        @foreach($subscriber->tags as $tag)
                                                            <span class="badge bg-primary-subtle text-primary border">{{ $tag }}</span>
                                                        @endforeach
                                                    @else
                                                        <span class="text-muted small">—</span>
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                @php
                                                    $statusClass = match($subscriber->status) {
                                                        'active' => 'bg-success-subtle text-success border',
                                                        'unsubscribed' => 'bg-secondary-subtle text-secondary border',
                                                        default => 'bg-danger-subtle text-danger border',
                                                    };
                                                @endphp
                                                <span class="badge {{ $statusClass }}">{{ ucfirst($subscriber->status) }}</span>
                                            </td>

                                            <td class="text-muted">
                                                {{ $subscriber->subscribed_at ? $subscriber->subscribed_at->format('M d, Y') : '-' }}
                                            </td>

                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button
                                                        class="btn btn-sm btn-light border"
                                                        type="button"
                                                        data-bs-toggle="dropdown"
                                                        aria-expanded="false"
                                                        title="Actions"
                                                    >
                                                        <i class="feather-more-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        @if($subscriber->status === 'active')
                                                            <li>
                                                                <button
                                                                    type="button"
                                                                    wire:click="unsubscribe({{ $subscriber->id }})"
                                                                    class="dropdown-item"
                                                                    wire:loading.attr="disabled"
                                                                    wire:target="unsubscribe({{ $subscriber->id }})"
                                                                >
                                                                    <span wire:loading wire:target="unsubscribe({{ $subscriber->id }})" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                                                    <i wire:loading.remove wire:target="unsubscribe({{ $subscriber->id }})" class="feather-slash me-2"></i>
                                                                    Unsubscribe
                                                                </button>
                                                            </li>
                                                        @else
                                                            <li>
                                                                <button
                                                                    type="button"
                                                                    wire:click="resubscribe({{ $subscriber->id }})"
                                                                    class="dropdown-item"
                                                                    wire:loading.attr="disabled"
                                                                    wire:target="resubscribe({{ $subscriber->id }})"
                                                                >
                                                                    <span wire:loading wire:target="resubscribe({{ $subscriber->id }})" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                                                    <i wire:loading.remove wire:target="resubscribe({{ $subscriber->id }})" class="feather-refresh-cw me-2"></i>
                                                                    Reactivate
                                                                </button>
                                                            </li>
                                                        @endif

                                                        <li><hr class="dropdown-divider"></li>

                                                        <li>
                                                            <button
                                                                type="button"
                                                                wire:click="deleteSubscriber({{ $subscriber->id }})"
                                                                wire:confirm="Are you sure?"
                                                                class="dropdown-item text-danger"
                                                                wire:loading.attr="disabled"
                                                                wire:target="deleteSubscriber({{ $subscriber->id }})"
                                                            >
                                                                <span wire:loading wire:target="deleteSubscriber({{ $subscriber->id }})" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                                                <i wire:loading.remove wire:target="deleteSubscriber({{ $subscriber->id }})" class="feather-trash-2 me-2"></i>
                                                                Delete
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="feather-inbox d-block mb-2" style="font-size: 24px;"></i>
                                                    No subscribers found.
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($subscribers->hasPages())
                            <div class="d-flex justify-content-end mt-3">
                                {{ $subscribers->links() }}
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
