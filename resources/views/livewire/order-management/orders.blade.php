<div class="nxl-content">
    <!-- [ page-header ] start (keep your header as-is) -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Orders</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Orders</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex d-md-none">
                    <a href="javascript:void(0)" class="page-header-right-close-toggle">
                        <i class="feather-arrow-left me-2"></i>
                        <span>Back</span>
                    </a>
                </div>

                <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                    <!-- Search -->
                    <input type="text" class="form-control" placeholder="Search Orders..."
                           wire:model.live="search" style="width:220px;">

                    <!-- Filters dropdown -->
                    <div class="btn-group">
                        <button type="button" class="btn btn-light" data-bs-toggle="dropdown">
                            Filters <i class="feather-filter ms-1"></i>
                        </button>
                        <div class="dropdown-menu p-3 dropdown-menu-end" style="min-width:220px;">
                            <div class="mb-2">
                                <label class="form-label mb-1">Status</label>
                                <select class="form-control" wire:model="filterStatus">
                                    <option value="all">All</option>
                                    <option value="Y">Active</option>
                                    <option value="N">Inactive</option>
                                </select>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="filterNew" wire:model="filterNew">
                                <label class="form-check-label" for="filterNew">New (last 30 days)</label>
                            </div>

                            <div class="mt-2">
                                <label class="form-label mb-1">Per page</label>
                                <select class="form-control" wire:model="perPage">
                                    <option>10</option>
                                    <option>25</option>
                                    <option>50</option>
                                    <option>100</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- [ Main Content ] start -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                        <table class="table table-hover" id="customerList">
                            <thead>
                                <tr>
                                    <th>Sl.no</th>
                                    <th>Order Date</th>
                                    <th>Order Number</th>
                                    <th>Subtotal</th>
                                    <th>GST</th>
                                    <th>Shipping</th>
                                    <th>Discount</th>
                                    <th>Total Amount</th>
                                    <th>Payment Method</th>
                                    <th>Payment Status</th>
                                    <th>Order Status</th>
                                    <th>Payment Date</th>
                                    <th style="cursor:pointer" wire:click="sortBy('created_at')">
                                        Created
                                        @if($sortField === 'created_at')
                                            <small>({{ $sortDirection }})</small>
                                        @endif
                                    </th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                                <tbody>
                                @forelse($orders as $index => $order)
                                <tr>

                                    <!-- Sl -->
                                    <td>{{ $orders->firstItem() + $index }}</td>

                                    <!-- Order Date -->
                                    <td>{{ $order->created_at->format('d M Y') }}</td>

                                    <!-- Order Number -->
                                    <td class="fw-semibold">{{ $order->order_number }}</td>

                                    <!-- Subtotal -->
                                    <td>₹ {{ number_format($order->price_subtotal, 2) }}</td>

                                    <!-- GST -->
                                    <td>₹ {{ number_format($order->price_gst, 2) }}</td>

                                    <!-- Shipping -->
                                    <td>₹ {{ number_format($order->price_shipping, 2) }}</td>

                                    <!-- Discount -->
                                    <td>₹ {{ number_format($order->discounted_price, 2) }}</td>

                                    <!-- Total -->
                                    <td class="fw-bold">
                                        ₹ {{ number_format($order->total_amount, 2) }}
                                    </td>

                                    <!-- Payment Method -->
                                    <td>{{ strtoupper($order->payment_method ?? '-') }}</td>

                                    <!-- Payment Status -->
                                    <td>
                                        <select class="form-control form-control-sm"
                                            wire:change="toggleStatus({{ $order->id }}, $event.target.value, 'payment_status')">
                                            <option value="pending" @selected($order->payment_status === 'pending')>Pending</option>
                                            <option value="success" @selected($order->payment_status === 'success')>Success</option>
                                            <option value="failed" @selected($order->payment_status === 'failed')>Failed</option>
                                        </select>
                                    </td>

                                    <!-- Order Status -->
                                    <td>
                                        <select class="form-control form-control-sm"
                                            wire:change="toggleStatus({{ $order->id }}, $event.target.value, 'order_status')">
                                            <option value="pending" @selected($order->order_status === 'pending')>Pending</option>
                                            <option value="confirmed" @selected($order->order_status === 'confirmed')>Confirmed</option>
                                            <option value="processing" @selected($order->order_status === 'processing')>Processing</option>
                                            <option value="shipped" @selected($order->order_status === 'shipped')>Shipped</option>
                                            <option value="delivered" @selected($order->order_status === 'delivered')>Delivered</option>
                                            <option value="cancelled" @selected($order->order_status === 'cancelled')>Cancelled</option>
                                            <option value="refunded" @selected($order->order_status === 'refunded')>Refunded</option>
                                        </select>
                                    </td>

                                    <!-- Payment Date -->
                                    <td>
                                        {{ $order->payment_date
                                            ? \Carbon\Carbon::parse($order->payment_date)->format('d M Y')
                                            : '-' }}
                                    </td>

                                    <!-- Created -->
                                    <td>{{ $order->created_at->diffForHumans() }}</td>

                                    <!-- Action -->
                                    <td class="text-end">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="{{ route('admin.orders.view', $order->id) }}" wire:navigate
                                            class="avatar-text avatar-md">
                                                <i class="feather feather-eye"></i>
                                            </a>

                                            <a href="javascript:void(0)"
                                            wire:click.prevent="confirmDelete({{ $order->id }})"
                                            class="avatar-text avatar-md">
                                                <i class="feather feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="14" class="text-center py-4">
                                        No orders found.
                                    </td>
                                </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Bulk actions bar -->
                        <div class="d-flex align-items-center justify-content-between p-3">
                            <div class="d-flex align-items-center gap-2">
                                <div>
                                    <small class="text-muted">{{ $orders->total() }} results</small>
                                </div>
                            </div>

                            <div>
                                {{ $orders->links() }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal (single) -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this customer? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" wire:click="delete" data-bs-dismiss="modal">Yes, delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Delete Modal -->
    <div class="modal fade" id="bulkDeleteModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Confirm Bulk Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong></strong> selected customers?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" wire:click="performBulkAction" data-bs-dismiss="modal">Yes, delete</button>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    window.addEventListener('open-delete-modal', () => {
        var myModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        myModal.show();
    });

    window.addEventListener('open-bulk-delete-modal', () => {
        var myModal = new bootstrap.Modal(document.getElementById('bulkDeleteModal'));
        myModal.show();
    });

    window.addEventListener('notify', event => {
        // Basic toast — you may replace with your preferred toast
        const {type, message} = event.detail;
        alert(message); // replace with a nicer toast if you want
    });
</script>
@endpush
