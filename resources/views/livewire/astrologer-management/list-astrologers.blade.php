<div class="nxl-content">

    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Astrologer Management</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item">Astrologers</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto">
            <div class="d-flex align-items-center gap-2">

                <!-- Search -->
                <input type="text" wire:model.live="search" class="form-control form-control-sm"
                    placeholder="Search name / language / skill" style="width:220px" />

                <!-- KYC Filter -->
                <select wire:model.live="filterKyc" class="form-select form-select-sm">
                    <option value="">KYC</option>
                    <option value="approved">Approved</option>
                    <option value="pending">Pending</option>
                    <option value="rejected">Rejected</option>
                </select>

                <!-- Status Filter -->
                <select wire:model.live="filterStatus" class="form-select form-select-sm">
                    <option value="">Status</option>
                    <option value="online">Online</option>
                    <option value="offline">Offline</option>
                </select>

                <a href="{{ route('astrologers.kyc-pending') }}" class="btn btn-light-warning btn-sm" wire:navigate>
                    <i class="feather-clock me-1"></i> KYC Pending
                </a>

                <a href="{{ route('astrologers.kyc-approved') }}" class="btn btn-light-success btn-sm" wire:navigate>
                    <i class="feather-check-circle me-1"></i> KYC Approved
                </a>

                <a href="{{ route('astrologers.kyc-rejected') }}" class="btn btn-light-danger btn-sm" wire:navigate>
                    <i class="feather-x-circle me-1"></i> KYC Rejected
                </a>

                <!-- Add Button -->
                <a href="{{ route('astrologers.create') }}" class="btn btn-primary btn-sm" wire:navigate>
                    <i class="feather-plus me-1"></i> Add Astrologer
                </a>
            </div>
        </div>
    </div>
    <!-- [ page-header ] end -->
    <!-- [ Main Content ] start -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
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
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($astrologers as $astrologer)
                                        <tr>
                                            <td>
                                                @if($astrologer->getFirstMediaUrl('photo'))
                                                    <img src="{{ $astrologer->getFirstMediaUrl('photo') }}"
                                                        alt="{{ $astrologer->name }}" class="rounded-circle"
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
                                                        <span class="badge bg-light text-dark border"
                                                            style="font-size: 0.7rem; padding: 0.25rem 0.5rem; font-weight: 500;">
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
                                                        <span class="badge bg-info bg-opacity-10 text-white border border-info"
                                                            style="font-size: 0.7rem; padding: 0.25rem 0.5rem; font-weight: 500;">
                                                            {{ $skill->name }}
                                                        </span>
                                                    @empty
                                                        <span class="text-muted small">-</span>
                                                    @endforelse
                                                </div>
                                            </td>
                                            <td>₹{{ $astrologer->rate }}/min</td>

                                            <td>
                                                <span class="badge
                                                                                                @if($astrologer->kyc_status === 'approved') bg-success
                                                                                                @elseif($astrologer->kyc_status === 'pending') bg-warning
                                                                                                @else bg-danger
                                                                                                @endif">
                                                    {{ ucfirst($astrologer->kyc_status) }}
                                                </span>
                                            </td>

                                            <td>
                                                <span
                                                    class="badge {{ $astrologer->online_status === 'online' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ ucfirst($astrologer->online_status) }}
                                                </span>
                                            </td>

                                            <td class="text-end">
                                                <div class="d-flex gap-2 justify-content-end">
                                                    <a href="{{ route('astrologers.show', $astrologer->id) }}"
                                                        class="btn btn-sm btn-light-info" wire:navigate title="View">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                    <a href="{{ route('astrologers.edit', $astrologer->id) }}"
                                                        class="btn btn-sm btn-light-primary" title="Edit">
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                    {{-- <a href="{{ route('astrologers.profile', $astrologer->slug) }}"
                                                        class="btn btn-sm btn-light-success" target="_blank"
                                                        title="Public Profile">
                                                        <i class="feather-user"></i>
                                                    </a> --}}
                                                    {{-- <button type="button"
                                                        wire:click="confirmDelete({{ $astrologer->id }})"
                                                        class="btn btn-sm btn-light-danger" title="Delete">
                                                        <i class="feather-trash-2"></i>
                                                    </button> --}}
                                                   <button
    type="button"
    class="btn btn-sm btn-danger"
    onclick="if(confirm('Delete this astrologer?')) { @this.call('deleteConfirmed', {{ $astrologer->id }}) }">
    Delete
</button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">
                                                No astrologers found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- Pagination -->
                    <div class="card-footer">
                        {{ $astrologers->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->

</div>
<!-- Create page replaces modal; no modal markup needed here. -->

<script>
function confirmDelete(astrologerId) {
            Swal.fire({
                title: 'Delete this astrologer?',
                text: 'This astrologer and all related data will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it',
            }).then((result) => {
                if (result.isConfirmed) {
                 Livewire.dispatch('deleteConfirmed', {
                    id: itemId
                }); // Dispatch Livewire event

                }
            });

}
</script>
