<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Bookings</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Bookings</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                    <input type="text" class="form-control" placeholder="Search bookings..." wire:model.debounce.500ms="search" style="width:220px;">
                    <select class="form-control" wire:model="filterStatus">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="page-header-right ms-auto">
            <a href="{{ route('bookings.create')}}" wire:navigate class="btn btn-primary">
                <i class="feather-plus me-2"></i>
               Create Booking
            </a>
        </div>
    </div>
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Astrologer</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Scheduled At</th>
                                        <th>Duration</th>
                                        <th>Rate</th>
                                        <th>Created At</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bookings as $booking)
                                    <tr>
                                        <td>{{ $booking->name }}</td>
                                        <td>{{ $booking->phone }}</td>
                                        <td>{{ $booking->email }}</td>
                                        <td>{{ $booking->astrologer->name ?? '-' }}</td>
                                        <td>{{ ucfirst($booking->type) }}</td>
                                        <td><span class="badge bg-info">{{ ucfirst($booking->status) }}</span></td>
                                        <td>{{ $booking->scheduled_at }}</td>
                                        <td>{{ $booking->duration }} min</td>
                                        <td>{{ $booking->rate }}</td>
                                        <td>{{ $booking->created_at }}</td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-info" wire:click="preview({{ $booking->id }})">Preview</button>
                                            <a href="{{ route('bookings.view', $booking->id) }}" class="btn btn-sm btn-primary">View</a>
                                            <button type="button" class="btn btn-sm btn-danger" wire:click="deleteBooking({{ $booking->id }})" onclick="if(!confirm('Are you sure you want to delete this booking?')) return false;">Delete</button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="10" class="text-center">No bookings found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $bookings->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('modals')
@if($showPreviewModal && $previewBooking)
<div class="modal fade show" tabindex="-1" style="display:block; background:rgba(0,0,0,0.5);" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Booking Preview</h5>
                <button type="button" class="btn-close" wire:click="closePreviewModal"></button>
            </div>
            <div class="modal-body">
                <dl class="row">
                    <dt class="col-sm-4">Customer</dt>
                    <dd class="col-sm-8">{{ $previewBooking->name }}</dd>
                    <dt class="col-sm-4">Phone</dt>
                    <dd class="col-sm-8">{{ $previewBooking->phone }}</dd>
                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $previewBooking->email }}</dd>
                    <dt class="col-sm-4">Astrologer</dt>
                    <dd class="col-sm-8">{{ $previewBooking->astrologer->name ?? '-' }}</dd>
                    <dt class="col-sm-4">Type</dt>
                    <dd class="col-sm-8">{{ ucfirst($previewBooking->type) }}</dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">{{ ucfirst($previewBooking->status) }}</dd>
                    <dt class="col-sm-4">Scheduled At</dt>
                    <dd class="col-sm-8">{{ $previewBooking->scheduled_at }}</dd>
                    <dt class="col-sm-4">Duration</dt>
                    <dd class="col-sm-8">{{ $previewBooking->duration }} min</dd>
                    <dt class="col-sm-4">Rate</dt>
                    <dd class="col-sm-8">{{ $previewBooking->rate }}</dd>
                    <dt class="col-sm-4">Notes</dt>
                    <dd class="col-sm-8">{{ $previewBooking->notes }}</dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" wire:click="closePreviewModal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif
@endpush

