<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Astrologer Abuse Reports</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" wire:navigate>Home</a></li>
                <li class="breadcrumb-item">Abuse Reports</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                <input type="text" class="form-control" placeholder="Search appointment, customer, reason..." wire:model.live="search" style="width: 280px;">

                <div class="btn-group">
                    <button type="button" class="btn btn-light" data-bs-toggle="dropdown">
                        Filters <i class="feather-filter ms-1"></i>
                    </button>
                    <div class="dropdown-menu p-3 dropdown-menu-end" style="min-width:260px;">
                        <div class="mb-2">
                            <label class="form-label mb-1">Status</label>
                            <select class="form-control" wire:model="filterStatus">
                                <option value="all">All</option>
                                @foreach($statusOptions as $status)
                                    <option value="{{ $status }}">{{ str($status)->replace('_', ' ')->title() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-2">
                            <label class="form-label mb-1">Reason</label>
                            <select class="form-control" wire:model="filterReason">
                                <option value="all">All</option>
                                @foreach($reasonOptions as $reason)
                                    <option value="{{ $reason }}">{{ $reason }}</option>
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
                                        <th style="cursor:pointer" wire:click="sortBy('id')">Report ID</th>
                                        <th style="cursor:pointer" wire:click="sortBy('appointment_id')">Appointment</th>
                                        <th>Astrologer</th>
                                        <th>Customer</th>
                                        <th style="cursor:pointer" wire:click="sortBy('reason')">Reason</th>
                                        <th style="cursor:pointer" wire:click="sortBy('status')">Status</th>
                                        <th style="cursor:pointer" wire:click="sortBy('reported_at')">Reported</th>
                                        <th style="cursor:pointer" wire:click="sortBy('updated_at')">Updated</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reports as $index => $report)
                                        <tr>
                                            <td>{{ $reports->firstItem() + $index }}</td>
                                            <td>#{{ $report->id }}</td>
                                            <td>
                                                <div class="fw-semibold">#{{ $report->appointment_id }}</div>
                                                @if($report->appointment)
                                                    <a href="{{ route('bookings.view', $report->appointment_id) }}" wire:navigate class="small text-muted">View booking</a>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $report->astrologer_name ?: ($report->astrologer?->name ?? 'Unknown astrologer') }}</div>
                                                <div class="small text-muted">{{ $report->astrologer?->user?->email ?? 'No email' }}</div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $report->customer_name ?: ($report->customer?->full_name ?? 'Unknown customer') }}</div>
                                                <div class="small text-muted">{{ $report->customer_email ?: ($report->customer?->email ?? 'No email') }}</div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $report->reason }}</div>
                                                <div class="small text-muted text-truncate" style="max-width: 260px;">{{ $report->details }}</div>
                                            </td>
                                            <td>
                                                <span class="badge {{ match($report->status) {
                                                    'submitted' => 'bg-warning-subtle text-warning',
                                                    'under_review' => 'bg-primary-subtle text-primary',
                                                    'resolved' => 'bg-success-subtle text-success',
                                                    'dismissed' => 'bg-secondary-subtle text-secondary',
                                                    default => 'bg-dark-subtle text-dark',
                                                } }} text-uppercase">
                                                    {{ str($report->status)->replace('_', ' ') }}
                                                </span>
                                            </td>
                                            <td>{{ $report->reported_at?->format('d M Y, h:i A') }}</td>
                                            <td>{{ $report->updated_at?->diffForHumans() }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('astrologer-abuse-reports.view', $report->id) }}" wire:navigate class="avatar-text avatar-md">
                                                    <i class="feather feather-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center py-4">No abuse reports found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex align-items-center justify-content-between p-3">
                            <div>
                                <small class="text-muted">{{ $reports->total() }} results</small>
                            </div>
                            <div>
                                {{ $reports->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
