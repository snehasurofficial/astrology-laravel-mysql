<div class="nxl-content">

    {{-- =======================
        PAGE HEADER
    ======================== --}}
    <div class="page-header mb-4">
        <div class="page-header-left">
            <h5 class="m-b-10">Support Ticket Details</h5>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('support.tickets') }}" wire:navigate>Support Tickets</a>
                </li>
                <li class="breadcrumb-item active">
                    Ticket #{{ $ticket->id }}
                </li>
            </ul>
        </div>
    </div>

    @php
        /** Resolve order safely */
        $order = ($ticket->model_type === \App\Models\Order::class)
            ? $ticket->order
            : null;

        /** Ensure history exists */
        $history = $history ?? collect();
    @endphp

    <div class="row">

        {{-- =======================
            LEFT SIDE
        ======================== --}}
        <div class="col-lg-8">

            {{-- Ticket Summary --}}
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Ticket Summary</h6>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Ticket ID:</strong> #{{ $ticket->id }}</p>
                            <p><strong>Category:</strong> {{ ucfirst($ticket->category ?? '-') }}</p>
                            <p>
                                <strong>Status:</strong>
                                <span class="badge bg-info text-uppercase">
                                    {{ str_replace('_', ' ', $ticket->status ?? '-') }}
                                </span>
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p>
                                <strong>Created At:</strong>
                                {{ optional($ticket->created_at)->format('d M Y, h:i A') ?? '-' }}
                            </p>
                            <p><strong>Customer:</strong> {{ $ticket->user?->name ?? '-' }}</p>
                            <p><strong>Assigned To:</strong> {{ $ticket->assignedAdmin?->name ?? 'Not Assigned' }}</p>
                        </div>
                    </div>

                    @if($ticket->description)
                        <hr>
                        <p><strong>Issue Description:</strong></p>
                        <p class="text-muted">{{ $ticket->description }}</p>
                    @endif
                </div>
            </div>

            {{-- Order Summary --}}
            @if($order)
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Order Summary</h6>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Order Number:</strong> <a href="{{route('admin.orders.view', $ticket->order?->id)}}"  wire:navigate> {{ $order->order_number }}</a></p>
                            <p>
                                <strong>Order Date:</strong>
                                {{ optional($order->created_at)->format('d M Y, h:i A') }}
                            </p>
                            <p>
                                <strong>Order Status:</strong>
                                <span class="badge bg-secondary">
                                    {{ ucfirst($order->order_status ?? '-') }}
                                </span>
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method ?? '-') }}</p>
                            <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status ?? '-') }}</p>
                            <p>
                                <strong>Payment Date:</strong>
                                {{ $order->payment_date
                                    ? \Carbon\Carbon::parse($order->payment_date)->format('d M Y')
                                    : '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Products --}}
            @if($order && $order->items?->count())
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Products Related to Issue</h6>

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
                                        <small class="text-muted">
                                            SKU: {{ $item->product?->sku ?? '-' }}
                                        </small>
                                    </td>
                                    <td>₹ {{ number_format($item->price ?? 0, 2) }}</td>
                                    <td>{{ $item->quantity ?? 0 }}</td>
                                    <td>₹ {{ number_format($item->subtotal ?? 0, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            {{-- Ticket History --}}
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Order Status History</h6>

                    <ul class="list-group">
                        @forelse($history as $row)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ ucfirst($row->old_status ?? '—') }}</strong>
                                    →
                                    <strong>{{ ucfirst($row->new_status ?? '-') }}</strong>
                                </div>
                                <small class="text-muted">
                                    {{ optional($row->created_at)->format('d M Y h:i A') }}
                                </small>
                            </div>

                            <small class="text-muted">
                                Changed by: {{ ucfirst($row->changed_role ?? '-') }}
                            </small>

                            @if($row->remark)
                                <div><em>{{ $row->remark }}</em></div>
                            @endif
                        </li>
                        @empty
                        <li class="list-group-item text-center">
                            No ticket history available
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>

        </div>

        {{-- =======================
            RIGHT SIDE
        ======================== --}}
        <div class="col-lg-4">

            @if($order)
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Order Amount Summary</h6>

                    <p>Subtotal <span class="float-end">₹ {{ number_format($order->price_subtotal ?? 0, 2) }}</span></p>
                    <p>GST <span class="float-end">₹ {{ number_format($order->price_gst ?? 0, 2) }}</span></p>
                    <p>Shipping <span class="float-end">₹ {{ number_format($order->price_shipping ?? 0, 2) }}</span></p>
                    <p>Discount <span class="float-end">₹ {{ number_format($order->discounted_price ?? 0, 2) }}</span></p>
                    <hr>
                    <h6>Total <span class="float-end">₹ {{ number_format($order->total_amount ?? 0, 2) }}</span></h6>
                </div>
            </div>
            @endif

            {{-- Manage Ticket --}}
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">Manage Ticket</h6>

                    <select class="form-control mb-2" wire:model="newStatus">
                        <option value="">-- Select Status --</option>
                        <option value="open">Open</option>
                        <option value="under_review">Under Review</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="closed">Closed</option>
                    </select>

                    <textarea
                        class="form-control mb-2"
                        placeholder="Remark (optional)"
                        wire:model="remark"></textarea>

                    <button class="btn btn-primary w-100" wire:click="updateStatus">
                        Update Ticket
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>