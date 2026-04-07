<div class="nxl-content">
    <div class="page-header mb-4">
        <div class="page-header-left">
            <h5 class="m-b-10">Astrologer Abuse Report Details</h5>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('astrologer-abuse-reports.index') }}" wire:navigate>Abuse Reports</a></li>
                <li class="breadcrumb-item active">Report #{{ $report->id }}</li>
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Report Summary</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Report ID:</strong> #{{ $report->id }}</p>
                            <p><strong>Appointment ID:</strong> #{{ $report->appointment_id }}</p>
                            <p><strong>Reason:</strong> {{ $report->reason }}</p>
                            <p>
                                <strong>Status:</strong>
                                <span class="badge bg-info text-uppercase">{{ str($report->status)->replace('_', ' ') }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Reported At:</strong> {{ $report->reported_at?->format('d M Y, h:i A') ?? '-' }}</p>
                            <p><strong>Appointment Status:</strong> {{ ucfirst($report->appointment_status ?: ($appointment?->status ?? '-')) }}</p>
                            <p><strong>Customer Code:</strong> {{ $report->customer_user_code ?: ($customer?->user_code ?? '-') }}</p>
                            <p><strong>Resolved At:</strong> {{ $report->resolved_at?->format('d M Y, h:i A') ?? '-' }}</p>
                        </div>
                    </div>

                    <hr>
                    <p><strong>Details:</strong></p>
                    <p class="text-muted mb-0">{{ $report->details }}</p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Admin Resolution</h6>

                    <p><strong>Resolved By:</strong> {{ $resolver?->full_name ?: trim(($resolver?->first_name ?? '') . ' ' . ($resolver?->last_name ?? '')) ?: '-' }}</p>
                    <p><strong>Admin Notes:</strong></p>
                    <p class="text-muted mb-0">{{ $report->admin_notes ?: 'No admin notes added yet.' }}</p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Customer Information</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Name:</strong> {{ $report->customer_name ?: ($customer?->full_name ?? '-') }}</p>
                            <p><strong>Email:</strong> {{ $report->customer_email ?: ($customer?->email ?? '-') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Phone:</strong> {{ $report->customer_phone ?: ($customer?->mobile_no ?? '-') }}</p>
                            <p><strong>User Code:</strong> {{ $report->customer_user_code ?: ($customer?->user_code ?? '-') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Appointment Information</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Booking:</strong> <a href="{{ route('bookings.view', $report->appointment_id) }}" wire:navigate>#{{ $report->appointment_id }}</a></p>
                            <p><strong>Consultation Type:</strong> {{ ucfirst($appointment?->consultation_type ?? '-') }}</p>
                            <p><strong>Scheduled At:</strong> {{ $appointment?->scheduled_at ? \Carbon\Carbon::parse($appointment->scheduled_at)->format('d M Y, h:i A') : '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Booking Status:</strong> {{ ucfirst($appointment?->status ?? '-') }}</p>
                            <p><strong>Customer Name on Booking:</strong> {{ $appointment?->name ?? ($report->customer_name ?: '-') }}</p>
                            <p><strong>Payment Method:</strong> {{ strtoupper($appointment?->payment_method ?? '-') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Astrologer Information</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Name:</strong> {{ $report->astrologer_name ?: ($astrologer?->name ?? '-') }}</p>
                            <p><strong>Profile:</strong>
                                @if($astrologer)
                                    <a href="{{ route('astrologers.show', $astrologer->id) }}" wire:navigate>{{ $astrologer->display_name ?: $astrologer->name }}</a>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Email:</strong> {{ $astrologer?->user?->email ?? '-' }}</p>
                            <p><strong>KYC Status:</strong> {{ ucfirst($astrologer?->kyc_status ?? '-') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">Manage Report</h6>

                    <label class="form-label">Status</label>
                    <select class="form-control mb-2" wire:model="newStatus">
                        @foreach($statusOptions as $status)
                            <option value="{{ $status }}">{{ str($status)->replace('_', ' ')->title() }}</option>
                        @endforeach
                    </select>

                    @error('newStatus')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    <label class="form-label">Admin Notes</label>
                    <textarea class="form-control mb-2" rows="5" wire:model="adminNotes" placeholder="Add internal notes or resolution comments"></textarea>

                    @error('adminNotes')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    <div class="small text-muted mb-3">
                        Created at: {{ $report->created_at?->format('d M Y, h:i A') ?? '-' }}<br>
                        Updated at: {{ $report->updated_at?->format('d M Y, h:i A') ?? '-' }}<br>
                        Resolved by: {{ $resolver?->full_name ?: trim(($resolver?->first_name ?? '') . ' ' . ($resolver?->last_name ?? '')) ?: 'Not resolved' }}
                    </div>

                    <button class="btn btn-primary w-100" wire:click="updateStatus">Update Status</button>
                </div>
            </div>
        </div>
    </div>
</div>
