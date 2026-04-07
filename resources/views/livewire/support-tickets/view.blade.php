<div class="nxl-content">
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
        $order = ($ticket->model_type === \App\Models\Order::class)
            ? $ticket->order
            : null;

        $history = $history ?? collect();
        $adminUpdates = $adminUpdates ?? collect();
        $attachments = $attachments ?? collect();
        $selectedItems = $selectedItems ?? collect();
    @endphp

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Ticket Summary</h6>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Ticket ID:</strong> #{{ $ticket->id }}</p>
                            <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
                            <p><strong>Category:</strong> {{ ucfirst($ticket->category ?? '-') }}</p>
                            <p><strong>Reason:</strong> {{ $ticket->reason ?: '-' }}</p>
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
                            <p><strong>Customer:</strong> {{ $ticket->user?->full_name ?: trim(($ticket->user?->first_name ?? '') . ' ' . ($ticket->user?->last_name ?? '')) ?: '-' }}</p>
                            <p><strong>Email:</strong> {{ $ticket->user?->email ?? '-' }}</p>
                            <p><strong>Assigned To:</strong> {{ $ticket->assignedAdmin?->full_name ?: $ticket->assignedAdmin?->first_name ?: 'Not Assigned' }}</p>
                        </div>
                    </div>

                    @if($ticket->description)
                        <hr>
                        <p><strong>Issue Description:</strong></p>
                        <p class="text-muted">{{ $ticket->description }}</p>
                    @endif
                </div>
            </div>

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

            @if($selectedItems->isNotEmpty())
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Selected Order Items</h6>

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
                                @foreach($selectedItems as $index => $item)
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

            @if($attachments->isNotEmpty())
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Attachments</h6>

                    <div class="row g-3">
                        @foreach($attachments as $attachment)
                            <div class="col-md-6">
                                <div class="border rounded p-3 d-flex justify-content-between align-items-center">
                                    <div class="me-3">
                                        <div class="fw-semibold text-break">{{ $attachment->file_name }}</div>
                                        <div class="small text-muted">{{ strtoupper($attachment->mime_type ?? 'file') }}</div>
                                    </div>
                                    <a href="{{ $attachment->getUrl() }}" target="_blank" class="btn btn-sm btn-light">View</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Admin Activity</h6>

                    <ul class="list-group">
                        @forelse($adminUpdates->reverse() as $update)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <strong>{{ str_replace('_', ' ', $update['status'] ?? 'updated') }}</strong>
                                    @if(!empty($update['remark']))
                                        <div class="text-muted mt-1">{{ $update['remark'] }}</div>
                                    @endif
                                </div>
                                <small class="text-muted text-nowrap">{{ $update['updated_at'] ?? '-' }}</small>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item text-center">No admin updates yet</li>
                        @endforelse
                    </ul>
                </div>
            </div>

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

            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">Manage Ticket</h6>

                    <label class="form-label">Assign To</label>
                    <select class="form-control mb-3" wire:model="assigned_to">
                        <option value="">Unassigned</option>
                        @foreach($admins as $admin)
                            <option value="{{ $admin->id }}">{{ $admin->full_name ?: trim($admin->first_name . ' ' . $admin->last_name) ?: $admin->email }}</option>
                        @endforeach
                    </select>

                    @error('assigned_to')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    <label class="form-label">Status</label>
                    <select class="form-control mb-2" wire:model="newStatus">
                        <option value="open">Open</option>
                        <option value="under_review">Under Review</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="closed">Closed</option>
                    </select>

                    @error('newStatus')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    <textarea
                        class="form-control mb-2"
                        rows="4"
                        placeholder="Internal remark (optional)"
                        wire:model="remark"></textarea>

                    @error('remark')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    <div class="small text-muted mb-3">
                        Approved at: {{ $ticket->approved_at?->format('d M Y, h:i A') ?? 'Not approved' }}<br>
                        Closed at: {{ $ticket->closed_at?->format('d M Y, h:i A') ?? 'Not closed' }}
                    </div>

                    <button class="btn btn-primary w-100" wire:click="updateStatus">
                        Update Ticket
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
