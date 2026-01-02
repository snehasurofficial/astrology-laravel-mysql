<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Donation Reports</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" wire:navigate>Dashboard</a></li>
                <li class="breadcrumb-item">Reports</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="content-area-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-muted small">All time</div>
                            <h4 class="mb-0">{{ number_format($totalDonations, 2) }}</h4>
                            <div class="text-muted">Total donated</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-muted small">This month</div>
                            <h4 class="mb-0">{{ number_format($monthToDate, 2) }}</h4>
                            <div class="text-muted">Month to date</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-muted small">Today</div>
                            <h4 class="mb-0">{{ number_format($today, 2) }}</h4>
                            <div class="text-muted">Today</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Top Campaigns</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>Campaign</th>
                                        <th>Donations</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($byCampaign as $row)
                                        <tr>
                                            <td>{{ optional($row->campaign)->name ?? 'General Fund' }}</td>
                                            <td>{{ $row->donations_count }}</td>
                                            <td class="text-end">{{ number_format($row->total_amount, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4 text-muted">No data yet.</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Recent Donations</h6>
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse($recent as $donation)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold">{{ optional($donation->donor)->name ?? 'Anonymous' }}</div>
                                        <div class="text-muted small">{{ optional($donation->campaign)->name ?? 'General Fund' }}</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold">{{ number_format($donation->amount, 2) }}</div>
                                        <div class="text-muted small">{{ optional($donation->created_at)->format('d M') }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item text-center text-muted">No donations yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">Campaign Progress</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Progress</th>
                                <th class="text-end">Goal</th>
                                <th class="text-end">Raised</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($campaignProgress as $campaign)
                                <tr>
                                    <td>{{ $campaign->name }}</td>
                                    <td style="min-width:220px;">
                                        @php
                                            $goal = $campaign->goal_amount ?: 0;
                                            $raised = $campaign->amount_raised ?: 0;
                                            $percent = $goal > 0 ? min(100, round(($raised / $goal) * 100)) : 0;
                                        @endphp
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar" role="progressbar" style="width: {{ $percent }}%;"
                                                 aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <div class="text-muted small">{{ $percent }}%</div>
                                    </td>
                                    <td class="text-end">{{ number_format($campaign->goal_amount, 2) }}</td>
                                    <td class="text-end">{{ number_format($campaign->amount_raised, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No campaigns yet.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
