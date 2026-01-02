<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Donations</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" wire:navigate>Dashboard</a></li>
                <li class="breadcrumb-item">Donations</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                    <a href="{{ route('donations.create') }}" wire:navigate class="btn btn-primary">
                        <i class="feather-plus me-2"></i>
                        <span>Add Donation</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="content-area-body">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" placeholder="Name, email or reference"
                                   wire:model.debounce.500ms="search">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Campaign</label>
                            <select class="form-select" wire:model="campaignId">
                                <option value="">All campaigns</option>
                                @foreach($campaigns as $campaign)
                                    <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" wire:model="status">
                                <option value="">Any</option>
                                <option value="completed">Completed</option>
                                <option value="pending">Pending</option>
                                <option value="failed">Failed</option>
                                <option value="refunded">Refunded</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card stretch stretch-full">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Donor</th>
                                <th>Campaign</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Reference</th>
                                <th>Date</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($donations as $donation)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ optional($donation->donor)->name ?? 'Anonymous' }}</div>
                                        <div class="text-muted small">{{ optional($donation->donor)->email }}</div>
                                    </td>
                                    <td>{{ optional($donation->campaign)->name ?? 'General Fund' }}</td>
                                    <td>
                                        <div class="fw-bold">{{ number_format($donation->amount, 2) }} {{ $donation->currency }}</div>
                                        <div class="text-muted small">{{ $donation->payment_method ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge
                                            @if($donation->status === 'completed') bg-soft-success text-success
                                            @elseif($donation->status === 'pending') bg-soft-warning text-warning
                                            @elseif($donation->status === 'failed') bg-soft-danger text-danger
                                            @else bg-soft-secondary text-secondary
                                            @endif">
                                            {{ ucfirst($donation->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $donation->reference ?? '—' }}</td>
                                    <td>{{ optional($donation->donated_at ?? $donation->created_at)->format('d M Y, H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No donations found.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 border-top">
                        {{ $donations->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
