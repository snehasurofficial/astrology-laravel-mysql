<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Support Tickets</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./" wire:navigate>Home</a></li>
                <li class="breadcrumb-item">Support Tickets</li>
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
                    <input type="text" class="form-control" placeholder="Search ticket, customer, order..."
                        wire:model.live="search" style="width: 260px;">

                    <div class="btn-group">
                        <button type="button" class="btn btn-light" data-bs-toggle="dropdown">
                            Filters <i class="feather-filter ms-1"></i>
                        </button>
                        <div class="dropdown-menu p-3 dropdown-menu-end" style="min-width:240px;">
                            <div class="mb-2">
                                <label class="form-label mb-1">Status</label>
                                <select class="form-control" wire:model="filterStatus">
                                    <option value="all">All</option>
                                    <option value="open">Open</option>
                                    <option value="under_review">Under Review</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                    <option value="closed">Closed</option>
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label mb-1">Category</label>
                                <select class="form-control" wire:model="filterCategory">
                                    <option value="all">All</option>
                                    @foreach($ticketCategories as $category)
                                        <option value="{{ $category }}">{{ str($category)->replace('_', ' ')->title() }}</option>
                                    @endforeach
                                </select>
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
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                <th>Sl No</th>
                                <th style="cursor:pointer" wire:click="sortBy('id')">Ticket ID</th>
                                <th>Customer</th>
                                <th>Order No</th>
                                <th style="cursor:pointer" wire:click="sortBy('category')">Category</th>
                                <th style="cursor:pointer" wire:click="sortBy('subject')">Subject</th>
                                <th style="cursor:pointer" wire:click="sortBy('status')">Status</th>
                                <th>Assigned</th>
                                <th style="cursor:pointer" wire:click="sortBy('created_at')">Created</th>
                                <th style="cursor:pointer" wire:click="sortBy('updated_at')">Updated</th>
                                <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tickets as $index => $ticket)
                                    <tr>
                                        <td>{{ $tickets->firstItem() + $index }}</td>
                                        <td>#{{ $ticket->id }}</td>

                                        <td>
                                            <div class="fw-semibold">{{ $ticket->user?->full_name ?: trim(($ticket->user?->first_name ?? '') . ' ' . ($ticket->user?->last_name ?? '')) ?: 'Unknown User' }}</div>
                                            <div class="small text-muted">{{ $ticket->user?->email ?? 'No email' }}</div>
                                        </td>

                                        <td>
                                            @if($ticket->model_type === \App\Models\Order::class)
                                                <a href="{{ route('admin.orders.view', $ticket->order?->id) }}" wire:navigate>{{ $ticket->order?->order_number ?? 'Order #' . $ticket->model_id }}</a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge bg-info-subtle text-info text-uppercase">
                                                {{ str_replace('_', ' ', $ticket->category) }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="fw-semibold">{{ $ticket->subject }}</div>
                                            @if($ticket->reason)
                                                <div class="small text-muted">{{ $ticket->reason }}</div>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge {{ match($ticket->status) {
                                                'open' => 'bg-warning-subtle text-warning',
                                                'under_review' => 'bg-primary-subtle text-primary',
                                                'approved' => 'bg-success-subtle text-success',
                                                'rejected' => 'bg-danger-subtle text-danger',
                                                'closed' => 'bg-dark-subtle text-dark',
                                                default => 'bg-secondary-subtle text-secondary',
                                            } }} text-uppercase">
                                                {{ str_replace('_', ' ', $ticket->status) }}
                                            </span>
                                        </td>

                                        <td>{{ $ticket->assignedAdmin?->full_name ?: $ticket->assignedAdmin?->first_name ?: 'Unassigned' }}</td>

                                        <td>{{ $ticket->created_at?->format('d M Y, h:i A') }}</td>

                                        <td>{{ $ticket->updated_at->diffForHumans() }}</td>

                                        <td class="text-end">
                                            <div class="hstack gap-2 justify-content-end">
                                                <a href="{{ route('support.tickets.view', $ticket->id) }}" wire:navigate class="avatar-text avatar-md">
                                                    <i class="feather feather-eye"></i>
                                                </a>
                                                <a href="javascript:void(0)" wire:click.prevent="confirmDelete({{ $ticket->id }})" class="avatar-text avatar-md">
                                                    <i class="feather feather-trash-2"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            No support tickets found.
                                        </td>
                                    </tr>
                                    @endforelse
                                    </tbody>
                            </table>
                        </div>

                        <!-- Bulk actions bar -->
                        <div class="d-flex align-items-center justify-content-between p-3">
                            <div>
                                <small class="text-muted">{{ $tickets->total() }} results</small>
                            </div>

                            <div>
                                {{ $tickets->links() }}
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
                    Are you sure you want to delete this support ticket? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" wire:click="delete" data-bs-dismiss="modal">Yes, delete</button>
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
</script>
@endpush
