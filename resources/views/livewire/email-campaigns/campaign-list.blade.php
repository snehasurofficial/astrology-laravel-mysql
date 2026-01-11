<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Email Campaigns</h5>
            </div>
            <ul class="breadcrumb ms-3">
                <li class="breadcrumb-item">Email Campaigns</li>
                <li class="breadcrumb-item">List</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto">
            <a href="{{ route('campaigns.create') }}" wire:navigate class="btn btn-primary">
                <i class="feather-plus me-2"></i>
                New Campaign
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">

                @if(session()->has('success'))
                    <div class="alert alert-success d-flex align-items-start gap-2">
                        <i class="feather-check-circle mt-1"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if(session()->has('error'))
                    <div class="alert alert-danger d-flex align-items-start gap-2">
                        <i class="feather-alert-triangle mt-1"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                <div class="card stretch stretch-full">
                    <div class="card-body p-4">

                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
                            <div>
                                <h6 class="fw-bold mb-1">Track and manage campaigns</h6>
                                <p class="text-muted mb-0">Filter by status and quickly take action from the list.</p>
                            </div>
                            <div class="text-muted small">
                                <span class="badge bg-light text-dark border me-2">
                                    Total: {{ method_exists($campaigns, 'total') ? $campaigns->total() : $campaigns->count() }}
                                </span>
                                <span wire:loading class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                <span wire:loading>Refreshing…</span>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="border rounded-3 p-4 mb-4">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <h6 class="fw-semibold mb-0"><i class="feather-filter me-2"></i>Filters</h6>
                                <small class="text-muted">Search updates as you type</small>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Search</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="feather-search"></i></span>
                                        <input
                                            type="text"
                                            wire:model.live.debounce.300ms="search"
                                            class="form-control"
                                            placeholder="Search campaigns..."
                                        >
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Status</label>
                                    <select wire:model.live="statusFilter" class="form-select">
                                        <option value="">All Statuses</option>
                                        <option value="draft">Draft</option>
                                        <option value="scheduled">Scheduled</option>
                                        <option value="sending">Sending</option>
                                        <option value="sent">Sent</option>
                                        <option value="paused">Paused</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Campaign</th>
                                        <th>Status</th>
                                        <th class="text-end">Recipients</th>
                                        <th class="text-end">Sent</th>
                                        <th class="text-end">Open</th>
                                        <th class="text-end">Click</th>
                                        <th class="text-end">Failed</th>
                                        <th>Schedule</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($campaigns as $campaign)
                                        @php
                                            $statusClass = match($campaign->status) {
                                                'draft' => 'bg-secondary-subtle text-secondary border',
                                                'scheduled' => 'bg-primary-subtle text-primary border',
                                                'sending' => 'bg-warning-subtle text-warning border',
                                                'sent' => 'bg-success-subtle text-success border',
                                                'paused' => 'bg-orange-subtle text-warning border',
                                                default => 'bg-light text-dark border',
                                            };
                                        @endphp
                                        <tr>
                                            <td style="min-width: 260px;">
                                                <div class="fw-semibold">{{ $campaign->name }}</div>
                                                <div class="text-muted small">{{ $campaign->subject }}</div>
                                            </td>

                                            <td>
                                                <span class="badge {{ $statusClass }}">{{ ucfirst($campaign->status) }}</span>
                                            </td>

                                            <td class="text-end">{{ number_format($campaign->total_recipients) }}</td>
                                            <td class="text-end">{{ number_format($campaign->sent_count) }}</td>
                                            <td class="text-end text-success">{{ number_format($campaign->opened_count) }} <span class="text-muted">({{ $campaign->open_rate }}%)</span></td>
                                            <td class="text-end text-primary">{{ number_format($campaign->clicked_count) }} <span class="text-muted">({{ $campaign->click_rate }}%)</span></td>
                                            <td class="text-end text-danger">{{ number_format($campaign->failed_count) }}</td>

                                            <td>
                                                @if($campaign->scheduled_at)
                                                    <div class="text-muted small">Scheduled</div>
                                                    <div class="small">{{ $campaign->scheduled_at->format('M d, Y g:i A') }}</div>
                                                @elseif($campaign->sent_at)
                                                    <div class="text-muted small">Sent</div>
                                                    <div class="small">{{ $campaign->sent_at->format('M d, Y g:i A') }}</div>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>

                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button
                                                        class="btn btn-sm btn-light border"
                                                        type="button"
                                                        data-bs-toggle="dropdown"
                                                        aria-expanded="false"
                                                        title="Actions"
                                                    >
                                                        <i class="feather-more-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('campaigns.show', $campaign->id) }}" wire:navigate>
                                                                <i class="feather-eye me-2"></i>View
                                                            </a>
                                                        </li>

                                                        @if($campaign->status === 'draft')
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('campaigns.edit', $campaign->id) }}" wire:navigate>
                                                                    <i class="feather-edit me-2"></i>Edit
                                                                </a>
                                                            </li>
                                                        @endif

                                                        @if(in_array($campaign->status, ['scheduled', 'sending']))
                                                            <li>
                                                                <button
                                                                    type="button"
                                                                    class="dropdown-item"
                                                                    wire:click="sendCampaign({{ $campaign->id }})"
                                                                    wire:loading.attr="disabled"
                                                                    wire:target="sendCampaign({{ $campaign->id }})"
                                                                >
                                                                    <span wire:loading wire:target="sendCampaign({{ $campaign->id }})" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                                                    <i wire:loading.remove wire:target="sendCampaign({{ $campaign->id }})" class="feather-send me-2"></i>
                                                                    Send Batch
                                                                </button>
                                                            </li>
                                                        @endif

                                                        @if($campaign->status === 'scheduled')
                                                            <li>
                                                                <button
                                                                    type="button"
                                                                    class="dropdown-item"
                                                                    wire:click="pauseCampaign({{ $campaign->id }})"
                                                                    wire:loading.attr="disabled"
                                                                    wire:target="pauseCampaign({{ $campaign->id }})"
                                                                >
                                                                    <span wire:loading wire:target="pauseCampaign({{ $campaign->id }})" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                                                    <i wire:loading.remove wire:target="pauseCampaign({{ $campaign->id }})" class="feather-pause-circle me-2"></i>
                                                                    Pause
                                                                </button>
                                                            </li>
                                                        @endif

                                                        @if($campaign->status === 'paused')
                                                            <li>
                                                                <button
                                                                    type="button"
                                                                    class="dropdown-item"
                                                                    wire:click="resumeCampaign({{ $campaign->id }})"
                                                                    wire:loading.attr="disabled"
                                                                    wire:target="resumeCampaign({{ $campaign->id }})"
                                                                >
                                                                    <span wire:loading wire:target="resumeCampaign({{ $campaign->id }})" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                                                    <i wire:loading.remove wire:target="resumeCampaign({{ $campaign->id }})" class="feather-play-circle me-2"></i>
                                                                    Resume
                                                                </button>
                                                            </li>
                                                        @endif

                                                        @if($campaign->status === 'draft')
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li>
                                                                <button
                                                                    type="button"
                                                                    class="dropdown-item text-danger"
                                                                    wire:click="deleteCampaign({{ $campaign->id }})"
                                                                    wire:confirm="Are you sure?"
                                                                    wire:loading.attr="disabled"
                                                                    wire:target="deleteCampaign({{ $campaign->id }})"
                                                                >
                                                                    <span wire:loading wire:target="deleteCampaign({{ $campaign->id }})" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                                                    <i wire:loading.remove wire:target="deleteCampaign({{ $campaign->id }})" class="feather-trash-2 me-2"></i>
                                                                    Delete
                                                                </button>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="feather-mail d-block mb-2" style="font-size: 24px;"></i>
                                                    No campaigns yet.
                                                    <div class="mt-3">
                                                        <a href="{{ route('campaigns.create') }}" wire:navigate class="btn btn-primary btn-sm">
                                                            <i class="feather-plus me-2"></i>Create Campaign
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($campaigns->hasPages())
                            <div class="d-flex justify-content-end mt-3">
                                {{ $campaigns->links() }}
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
