

<div class="nxl-container">
    <div class="nxl-card">
        <div class="nxl-card-header d-flex justify-content-between align-items-center">
            <h2 class="nxl-card-title">Astrologer Management</h2>
            <div class="nxl-filters d-flex gap-2">
                <input type="text" wire:model.debounce.500ms="search" placeholder="Search by name or language" class="form-control nxl-input" />
                <select wire:model="filterKyc" class="form-select nxl-select">
                    <option value="">KYC Status</option>
                    <option value="approved">Approved</option>
                    <option value="pending">Pending</option>
                    <option value="rejected">Rejected</option>
                </select>
                <select wire:model="filterStatus" class="form-select nxl-select">
                    <option value="">Online Status</option>
                    <option value="online">Online</option>
                    <option value="offline">Offline</option>
                </select>
            </div>
        </div>
        <div class="nxl-card-body">
            <div class="table-responsive">
                <table class="table nxl-table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Experience</th>
                            <th>Languages</th>
                            <th>Rates</th>
                            <th>KYC</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($astrologers as $astrologer)
                        <tr>
                            <td>{{ $astrologer->name }}</td>
                            <td>{{ $astrologer->experience }} yrs</td>
                            <td>{{ $astrologer->languages }}</td>
                            <td>{{ $astrologer->rate }}/min</td>
                            <td><span class="badge bg-info">{{ ucfirst($astrologer->kyc_status) }}</span></td>
                            <td><span class="badge bg-success">{{ ucfirst($astrologer->online_status) }}</span></td>
                            <td>
                                <a href="{{ route('astrologers.edit', $astrologer->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No astrologers found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $astrologers->links() }}
            </div>
        </div>
    </div>
</div>

