
<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Booking Details</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('bookings.list') }}">Bookings</a></li>
                <li class="breadcrumb-item">View</li>
            </ul>
        </div>
    </div>
    <div class="main-content">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card stretch stretch-full">
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Customer</dt>
                            <dd class="col-sm-8">{{ $booking->name }}</dd>
                            <dt class="col-sm-4">Phone</dt>
                            <dd class="col-sm-8">{{ $booking->phone }}</dd>
                            <dt class="col-sm-4">Email</dt>
                            <dd class="col-sm-8">{{ $booking->email }}</dd>
                            <dt class="col-sm-4">Astrologer</dt>
                            <dd class="col-sm-8">{{ $booking->astrologer->name ?? '-' }}</dd>
                            <dt class="col-sm-4">Type</dt>
                            <dd class="col-sm-8">{{ ucfirst($booking->type) }}</dd>
                            <dt class="col-sm-4">Status</dt>
                            <dd class="col-sm-8"><span class="badge bg-info">{{ ucfirst($booking->status) }}</span></dd>
                            <dt class="col-sm-4">Scheduled At</dt>
                            <dd class="col-sm-8">{{ $booking->scheduled_at }}</dd>
                            <dt class="col-sm-4">Duration</dt>
                            <dd class="col-sm-8">{{ $booking->duration }} min</dd>
                            <dt class="col-sm-4">Rate</dt>
                            <dd class="col-sm-8">{{ $booking->rate }}</dd>
                            <dt class="col-sm-4">Slot</dt>
                            <dd class="col-sm-8">{{ $booking->slot ? ($booking->slot->start_time . ' - ' . $booking->slot->end_time) : '-' }}</dd>
                            <dt class="col-sm-4">Notes</dt>
                            <dd class="col-sm-8">{{ $booking->notes }}</dd>
                        </dl>
                        <form wire:submit.prevent="updateStatus" class="row g-3 mt-4">
                            <div class="col-md-6">
                                <label class="form-label">Update Status</label>
                                <select wire:model="status" class="form-select nxl-select">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="cancelled">Cancelled</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">Update Status</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

