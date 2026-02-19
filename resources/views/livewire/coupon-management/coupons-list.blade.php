<div class="nxl-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center justify-content-between w-100">
            <div>
                <div class="page-header-title">
                    <h5 class="m-b-10">Coupons Management</h5>
                    <small class="text-muted d-block">View, Edit, or Delete Coupons</small>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item active">Coupon List</li>
                </ul>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-search"></i></span>
                    <input type="text" wire:model.live="search" class="form-control" placeholder="Search coupons...">
                </div>
                <a href="{{ route('coupons.create') }}" wire:navigate class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-plus"></i> Add New
                </a>
            </div>
        </div>
    </div>

    <style>
        .card.stretch {
            border-radius: 14px;
            border: 1px solid #eef0f3;
        }

        .table th {
            font-weight: 600;
            color: #334155;
            font-size: 0.875rem;
            white-space: nowrap;
        }

        .badge-active {
            background: #dcfce7;
            color: #166534;
            border-radius: 50px;
            font-size: 0.75rem;
            padding: 0.25rem 0.65rem;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
            border-radius: 50px;
            font-size: 0.75rem;
            padding: 0.25rem 0.65rem;
        }

        .btn-action {
            border: none;
            background: transparent;
            color: #475569;
            padding: 0.35rem;
            border-radius: 6px;
            transition: 0.2s;
        }

        .btn-action:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .coupon-code {
            background: #f1f5f9;
            border-radius: 6px;
            padding: 0.2rem 0.5rem;
            font-family: monospace;
            font-weight: 600;
        }

        .plans-badge {
            background: #f1f5f9;
            color: #0f172a;
            font-size: 0.75rem;
            border-radius: 20px;
            padding: 0.2rem 0.6rem;
            margin-right: 0.25rem;
        }

        .plans-badge i {
            color: #0d6efd;
        }

        .coupon-card {
    background: #fff; /* pure white */
    border: 1px solid #e5e7eb; /* soft neutral border */
    border-radius: 12px;
    padding: 1rem 1rem 0.75rem;
    transition: all 0.25s ease-in-out;
    position: relative;
    box-shadow: none; /* remove any default shadows */
}

.coupon-card:hover {
    transform: translateY(-2px);
    border-color: #d1d5db;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); /* subtle hover shadow only */
}

    </style>

    <!-- Main Content -->
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="text-muted small">
                Showing <strong>{{ $coupons->firstItem() }}</strong> - <strong>{{ $coupons->lastItem() }}</strong> of
                <strong>{{ $coupons->total() }}</strong> coupons
            </div>

            <div class="view-toggle btn-group btn-group-sm">
                <button type="button" class="btn {{ $viewMode === 'table' ? 'active bg-primary text-white' : 'btn-light' }}"
                    wire:click="changeView('table')">
                    <i class="fa-solid fa-list"></i>
                </button>
                <button type="button" class="btn {{ $viewMode === 'card' ? 'active bg-primary text-white' : 'btn-light' }}"
                    wire:click="changeView('card')">
                    <i class="fa-solid fa-border-all"></i>
                </button>
            </div>
        </div>

        <!-- Table View -->
        @if ($viewMode === 'table')
            <div class="card stretch stretch-full">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Discount</th>
                                    <th>Scope</th>
                                    <th>Validity</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($coupons as $index => $coupon)
                                    <tr>
                                        <td>{{ $coupons->firstItem() + $index }}</td>
                                        <td>{{ $coupon->coupon_name }}</td>
                                        <td><span class="coupon-code">{{ $coupon->coupon_code }}</span></td>
                                        <td>
                                            @php
                                                $displayDiscount = null;
                                                if ($coupon->discount_type) {
                                                    $displayDiscount = $coupon->discount_type === 'percentage'
                                                        ? $coupon->discount_value . '%'
                                                        : $coupon->discount_value;
                                                } elseif (!is_null($coupon->discount)) {
                                                    $displayDiscount = $coupon->discount . '%';
                                                }
                                            @endphp
                                            {{ $displayDiscount ?? '-' }}
                                        </td>
                                        <td>
                                            @php
                                                $productCount = method_exists($coupon, 'products') && $coupon->products
                                                    ? $coupon->products->count()
                                                    : 0;
                                                $categoryCount = method_exists($coupon, 'categories') && $coupon->categories
                                                    ? $coupon->categories->count()
                                                    : 0;
                                            @endphp

                                            @if ($productCount || $categoryCount)
                                                @if ($productCount)
                                                    <span class="plans-badge"><i
                                                            class="fa-solid fa-box me-1"></i>{{ $productCount }}
                                                        products</span>
                                                @endif
                                                @if ($categoryCount)
                                                    <span class="plans-badge"><i
                                                            class="fa-solid fa-tags me-1"></i>{{ $categoryCount }}
                                                        categories</span>
                                                @endif
                                            @else
                                                <span class="text-muted small fst-italic">All products & categories</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $start = $coupon->start_date ?? $coupon->valid_from;
                                                $end = $coupon->expiry_date ?? $coupon->valid_to;
                                            @endphp
                                            @if ($start || $end)
                                                {{ $start ? \Carbon\Carbon::parse($start)->format('d M') : 'Now' }} –
                                                {{ $end ? \Carbon\Carbon::parse($end)->format('d M, Y') : 'No expiry' }}
                                            @else
                                                <span class="text-muted">No limit</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $isActive = !is_null($coupon->is_active) ? $coupon->is_active : $coupon->status;
                                            @endphp
                                            @if ($isActive)
                                                <span class="badge-active">
                                                    <i class="fa-solid fa-circle-check me-1"></i> Active
                                                </span>
                                            @else
                                                <span class="badge-inactive">
                                                    <i class="fa-solid fa-circle-xmark me-1"></i> Inactive
                                                </span>
                                            @endif
                                        </td>

                                        {{-- <td>
                                            <div class="form-check form-switch text-center">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       wire:click="toggleStatus({{ $coupon->id }})"
                                                       {{ $coupon->status ? 'checked' : '' }}>
                                            </div>
                                        </td> --}}
                                        <td>{{ $coupon->created_at->format('d M, Y') }}</td>
                                        <td class="text-center">
                                            <button wire:click="edit({{ $coupon->id }})"
                                                class="btn-action text-primary" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <button wire:click="confirmDelete({{ $coupon->id }})"
                                                class="btn-action text-danger" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">
                                            <i class="fa-solid fa-ticket"></i> No coupons found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $coupons->links('pagination::bootstrap-5') }}</div>
                </div>
            </div>
        @endif

        <!-- Card View -->
@if ($viewMode === 'card')
    <div class="row g-4">
        @forelse($coupons as $coupon)
            <div class="col-md-6 col-xl-3">
                <div class="coupon-card shadow-sm h-100 d-flex flex-column justify-content-between">

                    <!-- Header -->
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="fw-semibold text-dark mb-0">{{ $coupon->coupon_name }}</h6>

                            @php
                                $isActive = !is_null($coupon->is_active) ? $coupon->is_active : $coupon->status;
                            @endphp
                            @if ($isActive)
                                <span class="badge-active px-2 py-1">
                                    <i class="fa-solid fa-circle-check me-1"></i> Active
                                </span>
                            @else
                                <span class="badge-inactive px-2 py-1">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> Inactive
                                </span>
                            @endif
                        </div>

                        <!-- Code -->
                        <div class="coupon-code text-center mb-3 py-1">
                            <i class="fa-solid fa-ticket me-1 text-primary"></i>
                            <strong>{{ $coupon->coupon_code }}</strong>
                        </div>

                        <!-- Discount -->
                        <div class="text-muted small mb-2">
                            <i class="fa-solid fa-percent me-1 text-success"></i>
                            @php
                                $displayDiscount = null;
                                if ($coupon->discount_type) {
                                    $displayDiscount = $coupon->discount_type === 'percentage'
                                        ? $coupon->discount_value . '%'
                                        : $coupon->discount_value;
                                } elseif (!is_null($coupon->discount)) {
                                    $displayDiscount = $coupon->discount . '%';
                                }
                            @endphp
                            Discount: <strong class="text-dark">{{ $displayDiscount ?? '-' }}</strong>
                        </div>

                        <!-- Scope -->
                        <div class="mb-2">
                            <i class="fa-solid fa-layer-group me-1 text-info"></i>
                            @php
                                $productCount = method_exists($coupon, 'products') && $coupon->products
                                    ? $coupon->products->count()
                                    : 0;
                                $categoryCount = method_exists($coupon, 'categories') && $coupon->categories
                                    ? $coupon->categories->count()
                                    : 0;
                            @endphp
                            @if ($productCount || $categoryCount)
                                @if ($productCount)
                                    <span class="plans-badge">{{ $productCount }} products</span>
                                @endif
                                @if ($categoryCount)
                                    <span class="plans-badge">{{ $categoryCount }} categories</span>
                                @endif
                            @else
                                <span class="text-muted small fst-italic">All products & categories</span>
                            @endif
                        </div>

                        <!-- Validity -->
                        <div class="text-muted small mb-3">
                            <i class="fa-solid fa-calendar-days me-1 text-warning"></i>
                            @php
                                $start = $coupon->start_date ?? $coupon->valid_from;
                                $end = $coupon->expiry_date ?? $coupon->valid_to;
                            @endphp
                            @if ($start || $end)
                                {{ $start ? \Carbon\Carbon::parse($start)->format('d M') : 'Now' }} –
                                {{ $end ? \Carbon\Carbon::parse($end)->format('d M, Y') : 'No expiry' }}
                            @else
                                <span>No limit</span>
                            @endif
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
                        <small class="text-muted">
                            <i class="fa-solid fa-clock me-1"></i>
                            {{ $coupon->created_at->format('d M, Y') }}
                        </small>
                        <div class="d-flex gap-1">
                            <button wire:click="edit({{ $coupon->id }})" class="btn-action text-primary"
                                title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button wire:click="confirmDelete({{ $coupon->id }})"
                                class="btn-action text-danger" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                <i class="fa-solid fa-ticket fa-lg mb-2"></i>
                <p>No coupons found.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $coupons->links('pagination::bootstrap-5') }}</div>
@endif

    </div>
</div>
