<div class="nxl-content">

    <!-- =======================
        Page Header
    ======================== -->
    <div class="page-header mb-4">
        <div class="page-header-left">
            <h5 class="m-b-10">Order Details</h5>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('orders') }}">Orders</a></li>
                <li class="breadcrumb-item active">Order #{{ $order->order_number }}</li>
            </ul>
        </div>
    </div>
<div class="main-content">
        <div class="row">

        <!-- =======================
            LEFT SIDE
        ======================== -->
        <div class="col-lg-8">

            <!-- Order Summary -->
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Order Summary</h6>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                            <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
                            <p><strong>Order Status:</strong>
                                <span class="badge bg-info">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method ?? '-') }}</p>
                            <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
                            <p><strong>Payment Date:</strong>
                                {{ $order->payment_date ? \Carbon\Carbon::parse($order->payment_date)->format('d M Y') : '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =======================
                Order Items
            ======================== -->
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Order Items</h6>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $item->product_name }}</strong><br>
                                            <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                        </td>
                                        <td>₹ {{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>₹ {{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

            <!-- =======================
                Status History
            ======================== -->
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">Order Status History</h6>

                    <ul class="list-group">
                        @forelse($history as $row)
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>{{ ucfirst($row->old_status ?? '—') }}</strong>
                                        →
                                        <strong>{{ ucfirst($row->new_status) }}</strong>
                                    </div>
                                    <small class="text-muted">
                                        {{ $row->created_at->format('d M Y h:i A') }}
                                    </small>
                                </div>

                                <small class="text-muted">
                                    Changed by: {{ ucfirst($row->changed_role) }}
                                </small>

                                @if($row->remark)
                                    <div><em>{{ $row->remark }}</em></div>
                                @endif

                                @if($row->courier_name)
                                    <div>
                                        📦 {{ $row->courier_name }} |
                                        Tracking: {{ $row->tracking_number }}
                                    </div>
                                @endif

                                @if($row->refund_amount)
                                    <div>
                                        💰 Refund: ₹{{ number_format($row->refund_amount, 2) }}
                                        ({{ $row->refund_method }})
                                    </div>
                                @endif

                                @if($row->cancel_reason)
                                    <div>
                                        ❌ Reason: {{ $row->cancel_reason }}
                                    </div>
                                @endif
                            </li>
                        @empty
                            <li class="list-group-item text-center">
                                No status history available
                            </li>
                        @endforelse
                    </ul>

                </div>
            </div>

        </div>

        <!-- =======================
            RIGHT SIDE
        ======================== -->
        <div class="col-lg-4">

            <!-- Amount Summary -->
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Amount Summary</h6>

                    <p>Subtotal: <span class="float-end">₹ {{ number_format($order->price_subtotal, 2) }}</span></p>
                    <p>GST: <span class="float-end">₹ {{ number_format($order->price_gst, 2) }}</span></p>
                    <p>Shipping: <span class="float-end">₹ {{ number_format($order->price_shipping, 2) }}</span></p>
                    <p>Discount: <span class="float-end">₹ {{ number_format($order->discounted_price, 2) }}</span></p>
                    <hr>
                    <h6>Total: <span class="float-end">₹ {{ number_format($order->total_amount, 2) }}</span></h6>
                </div>
            </div>

            <!-- =======================
                Update Status (Admin)
            ======================== -->
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">Manage Order Status</h6>

                    <select class="form-control mb-2" wire:change="onStatusChange($event.target.value)">
                        <option value="">-- Select Status --</option>
                        <option value="pending" @selected($newStatus === 'pending')>Pending</option>
                        <option value="confirmed" @selected($newStatus === 'confirmed')>Confirmed</option>
                        <option value="processing" @selected($newStatus === 'processing')>Processing</option>
                        <option value="shipped" @selected($newStatus === 'shipped')>Shipped</option>
                        <option value="delivered" @selected($newStatus === 'delivered')>Delivered</option>
                        <option value="return" @selected($newStatus === 'return')>Return</option>
                        <option value="cancelled" @selected($newStatus === 'cancelled')>Cancelled</option>
                        <option value="refunded" @selected($newStatus === 'refunded')>Refunded</option>
                    </select>

                    <textarea class="form-control mb-2"
                              placeholder="Remark (optional)"
                              wire:model="remark"></textarea>

                    @if($newStatus === 'shipped')
                        <input class="form-control mb-2"
                               placeholder="Courier Name"
                               wire:model="courier_name">

                        <input class="form-control mb-2"
                               placeholder="Tracking Number"
                               wire:model="tracking_number">
                    @endif

                    @if($newStatus === 'cancelled')
                        <textarea class="form-control mb-2"
                                  placeholder="Cancellation reason"
                                  wire:model="cancel_reason"></textarea>
                    @endif

                    @if($newStatus === 'refunded')
                        <input class="form-control mb-2"
                               placeholder="Refund Amount"
                               wire:model="refund_amount">

                        <input class="form-control mb-2"
                               placeholder="Refund Method"
                               wire:model="refund_method">
                    @endif

                    <button class="btn btn-primary w-100" wire:click="updateStatus">
                        Update Status
                    </button>
                </div>
            </div>

        </div>

    </div>

</div>
</div>
