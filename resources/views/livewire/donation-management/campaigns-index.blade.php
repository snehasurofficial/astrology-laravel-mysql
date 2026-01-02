<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Donation Campaigns</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" wire:navigate>Dashboard</a></li>
                <li class="breadcrumb-item">Campaigns</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="content-area-body">
            <div class="row g-3">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Create Campaign</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" wire:model.defer="name">
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Goal amount</label>
                                <input type="number" step="0.01" class="form-control" wire:model.defer="goal_amount" placeholder="0.00">
                                @error('goal_amount') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" wire:model.defer="status">
                                    <option value="draft">Draft</option>
                                    <option value="active">Active</option>
                                    <option value="closed">Closed</option>
                                </select>
                                @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label">Starts at</label>
                                    <input type="date" class="form-control" wire:model.defer="starts_at">
                                    @error('starts_at') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Ends at</label>
                                    <input type="date" class="form-control" wire:model.defer="ends_at">
                                    @error('ends_at') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" role="switch" id="featuredSwitch" wire:model.defer="is_featured">
                                <label class="form-check-label" for="featuredSwitch">Featured</label>
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="3" wire:model.defer="description"></textarea>
                                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-end">
                            <button class="btn btn-primary" type="button" wire:click="saveCampaign">Save Campaign</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-3">Campaigns</h6>
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th>Goal</th>
                                        <th>Raised</th>
                                        <th>Period</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($campaigns as $campaign)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $campaign->name }}</div>
                                                <div class="text-muted small">{{ $campaign->slug }}</div>
                                            </td>
                                            <td>
                                                <span class="badge
                                                    @if($campaign->status === 'active') bg-soft-success text-success
                                                    @elseif($campaign->status === 'draft') bg-soft-secondary text-secondary
                                                    @else bg-soft-dark text-dark
                                                    @endif">{{ ucfirst($campaign->status) }}</span>
                                            </td>
                                            <td>{{ number_format($campaign->goal_amount, 2) }}</td>
                                            <td>{{ number_format($campaign->amount_raised, 2) }}</td>
                                            <td>
                                                @if($campaign->starts_at || $campaign->ends_at)
                                                    <div class="text-muted small">
                                                        {{ optional($campaign->starts_at)->format('d M Y') ?? '—' }} - {{ optional($campaign->ends_at)->format('d M Y') ?? '—' }}
                                                    </div>
                                                @else
                                                    <span class="text-muted">Open</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if($campaign->status !== 'closed')
                                                    <button class="btn btn-sm btn-outline-secondary" type="button"
                                                            wire:click="closeCampaign({{ $campaign->id }})">
                                                        Close
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No campaigns yet.</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="pt-3">
                                {{ $campaigns->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
