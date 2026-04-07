
<div class="nxl-content">

    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Astrologer KYC Pending List</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('astrologers.list') }}" wire:navigate>Astrologers</a></li>
                <li class="breadcrumb-item">KYC Pending</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto">
            <div class="d-flex align-items-center gap-2">
                <input
                    type="text"
                    wire:model.live="search"
                    class="form-control form-control-sm"
                    placeholder="Search name / language / skill"
                    style="width:220px"
                />

                <select wire:model.live="filterStatus" class="form-select form-select-sm">
                    <option value="">Status</option>
                    <option value="online">Online</option>
                    <option value="offline">Offline</option>
                </select>

                <a href="{{ route('astrologers.list') }}" class="btn btn-light btn-sm" wire:navigate>
                    <i class="feather-list me-1"></i> All Astrologers
                </a>

                <a href="{{ route('astrologers.create') }}" class="btn btn-primary btn-sm" wire:navigate>
                    <i class="feather-plus me-1"></i> Add Astrologer
                </a>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body border-bottom py-3">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <h6 class="mb-1">Pending KYC Verification</h6>
                                <p class="text-muted mb-0">Review astrologers whose KYC status is still pending.</p>
                            </div>
                            <span class="badge bg-warning text-dark px-3 py-2">
                                {{ $astrologers->total() }} Pending
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Experience</th>
                                        <th>Languages</th>
                                        <th>Skills</th>
                                        <th>Rate</th>
                                        <th>KYC</th>
                                        {{-- <th>Status</th> --}}
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($astrologers as $astrologer)
                                        <tr>
                                            <td>
                                                @if($astrologer->getFirstMediaUrl('photo'))
                                                    <img src="{{ $astrologer->getFirstMediaUrl('photo') }}"
                                                         alt="{{ $astrologer->name }}"
                                                         class="rounded-circle"
                                                         style="width: 40px; height: 40px; object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white"
                                                         style="width: 40px; height: 40px; font-size: 1rem; font-weight: 600;">
                                                        {{ strtoupper(substr($astrologer->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="fw-semibold">{{ $astrologer->name }}</td>
                                            <td>{{ $astrologer->experience }} yrs</td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @forelse($astrologer->languages as $language)
                                                        <span class="badge bg-light text-dark border" style="font-size: 0.7rem; padding: 0.25rem 0.5rem; font-weight: 500;">
                                                            {{ $language->name }}
                                                        </span>
                                                    @empty
                                                        <span class="text-muted small">-</span>
                                                    @endforelse
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @forelse($astrologer->skills as $skill)
                                                        <span class="badge bg-info bg-opacity-10 text-white border border-info" style="font-size: 0.7rem; padding: 0.25rem 0.5rem; font-weight: 500;">
                                                            {{ $skill->name }}
                                                        </span>
                                                    @empty
                                                        <span class="text-muted small">-</span>
                                                    @endforelse
                                                </div>
                                            </td>
                                            <td>₹{{ $astrologer->rate }}/min</td>
                                            <td>
                                                <span class="badge bg-warning text-dark">
                                                    Pending
                                                </span>
                                            </td>
                                            {{-- <td>
                                                <span class="badge {{ $astrologer->online_status === 'online' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ ucfirst($astrologer->online_status) }}
                                                </span>
                                            </td> --}}
                                            <td class="text-end">
                                                <div class="d-flex gap-2 justify-content-end">
                                                    <a href="{{ route('astrologers.profile', ['identifier' => $astrologer->slug ?: $astrologer->id]) }}"
                                                       class="btn btn-info btn-sm"
                                                       target="_blank"
                                                       title="Public Profile">
                                                        <i class="feather-user"></i>Review Profile
                                                    </a>
                                                    {{-- <a href="{{ route('astrologers.edit', $astrologer->id) }}"
                                                       class="btn btn-sm btn-light-primary"
                                                       wire:navigate
                                                       title="Edit">
                                                        <i class="feather-edit"></i>
                                                    </a>--}}
                                                                                            <button type="button" class="btn btn-sm btn-danger"
                                                                                                onclick="if(confirm('Delete this astrologer?')) { @this.call('deleteConfirmed', {{ $astrologer->id }}) }">
                                                                                                Delete
                                                                                            </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">
                                                No pending KYC astrologers found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer">
                        {{ $astrologers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
