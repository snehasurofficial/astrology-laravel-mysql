<div class="nxl-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Course Enrollments</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Enrollments</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('enrollments.create') }}" class="btn btn-primary" wire:navigate>
                        <i class="feather-plus me-2"></i>
                        <span>Add Enrollment</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Header -->

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="card-title">All Enrollments</h5>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <!-- Search and Filter -->
                        <div class="px-4 py-3 border-bottom">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <input wire:model.live.debounce.300ms="search" type="text" class="form-control" placeholder="Search by student or course...">
                                </div>
                                <div class="col-md-3">
                                    <select wire:model.live="statusFilter" class="form-select">
                                        <option value="">All Status</option>
                                        <option value="active">Active</option>
                                        <option value="completed">Completed</option>
                                        <option value="suspended">Suspended</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select wire:model.live="perPage" class="form-select">
                                        <option value="10">10 per page</option>
                                        <option value="25">25 per page</option>
                                        <option value="50">50 per page</option>
                                        <option value="100">100 per page</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Enrollments Table -->
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th wire:click="sortByColumn('id')" style="cursor: pointer;">
                                            ID
                                            @if($sortBy === 'id')
                                                <i class="feather-{{ $sortDirection === 'asc' ? 'chevron-up' : 'chevron-down' }}"></i>
                                            @endif
                                        </th>
                                        <th>Student</th>
                                        <th>Course</th>
                                        <th>Status</th>
                                        <th wire:click="sortByColumn('purchased_at')" style="cursor: pointer;">
                                            Enrolled Date
                                            @if($sortBy === 'purchased_at')
                                                <i class="feather-{{ $sortDirection === 'asc' ? 'chevron-up' : 'chevron-down' }}"></i>
                                            @endif
                                        </th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($enrollments as $enrollment)
                                        <tr wire:key="enrollment-{{ $enrollment->id }}">
                                            <td>
                                                <span class="badge bg-soft-secondary text-secondary">#{{ $enrollment->id }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="avatar-text avatar-sm bg-soft-primary text-primary">
                                                        {{ substr($enrollment->user->first_name ?? 'N', 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <p class="fw-semibold mb-0">{{ $enrollment->user->full_name ?? 'N/A' }}</p>
                                                        <span class="fs-12 text-muted">{{ $enrollment->user->email ?? '' }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="fw-medium mb-0">{{ $enrollment->course->title ?? 'N/A' }}</p>
                                                <span class="fs-12 text-muted">{{ $enrollment->course->category->name ?? '' }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'active' => 'success',
                                                        'completed' => 'info',
                                                        'suspended' => 'danger'
                                                    ];
                                                    $color = $statusColors[$enrollment->status] ?? 'secondary';
                                                @endphp
                                                <span class="badge badge-phoenix badge-phoenix-{{ $color }}">
                                                    {{ ucfirst($enrollment->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                {{ $enrollment->purchased_at ? $enrollment->purchased_at->format('M d, Y') : 'N/A' }}
                                            </td>
                                            <td>
                                                <div class="hstack gap-2">
                                                    <a href="{{ route('enrollments.edit', $enrollment->id) }}" class="avatar-text avatar-sm bg-soft-info text-info" wire:navigate data-bs-toggle="tooltip" title="Edit">
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                    
                                                    @if($enrollment->status !== 'completed')
                                                        <button wire:click="updateStatus({{ $enrollment->id }}, 'completed')" class="avatar-text avatar-sm bg-soft-success text-success" data-bs-toggle="tooltip" title="Mark as Completed">
                                                            <i class="feather-check-circle"></i>
                                                        </button>
                                                    @endif

                                                    @if($enrollment->status === 'active')
                                                        <button wire:click="updateStatus({{ $enrollment->id }}, 'suspended')" class="avatar-text avatar-sm bg-soft-warning text-warning" data-bs-toggle="tooltip" title="Suspend">
                                                            <i class="feather-pause-circle"></i>
                                                        </button>
                                                    @elseif($enrollment->status === 'suspended')
                                                        <button wire:click="updateStatus({{ $enrollment->id }}, 'active')" class="avatar-text avatar-sm bg-soft-primary text-primary" data-bs-toggle="tooltip" title="Activate">
                                                            <i class="feather-play-circle"></i>
                                                        </button>
                                                    @endif

                                                    <button wire:click="deleteEnrollment({{ $enrollment->id }})" wire:confirm="Are you sure you want to delete this enrollment?" class="avatar-text avatar-sm bg-soft-danger text-danger" data-bs-toggle="tooltip" title="Delete">
                                                        <i class="feather-trash-2"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="py-4">
                                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary mx-auto mb-3">
                                                        <i class="feather-users"></i>
                                                    </div>
                                                    <p class="text-muted mb-0">No enrollments found</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($enrollments->hasPages())
                            <div class="card-footer">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-muted">
                                        Showing {{ $enrollments->firstItem() }} to {{ $enrollments->lastItem() }} of {{ $enrollments->total() }} enrollments
                                    </div>
                                    <div>
                                        {{ $enrollments->links() }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Flash message display
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    @endif

    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error') }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    @endif
</script>
@endpush
