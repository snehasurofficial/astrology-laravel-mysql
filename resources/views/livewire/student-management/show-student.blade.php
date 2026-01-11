<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Student Profile</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('students.index') }}" wire:navigate>Students</a></li>
                <li class="breadcrumb-item">Profile</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            @can('edit students')
                <a href="{{ route('students.edit', $student) }}" wire:navigate class="btn btn-primary">
                    <i class="feather-edit me-2"></i>Edit
                </a>
            @endcan
            @can('delete students')
                <a href="javascript:void(0);" wire:click="confirmDelete" class="btn btn-light">
                    <i class="feather-trash-2 me-2"></i>Delete
                </a>
            @endcan
        </div>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="avatar-text avatar-xxl bg-soft-primary text-primary mb-3 mx-auto">
                            {{ strtoupper(substr($student->first_name ?? 'S', 0, 1)) }}{{ strtoupper(substr($student->last_name ?? 'T', 0, 1)) }}
                        </div>
                        <h5 class="mb-1">{{ $student->full_name }}</h5>
                        <p class="text-muted">Student</p>

                        @if($student->status === 'Y')
                            <span class="badge bg-soft-success text-success">Active</span>
                        @else
                            <span class="badge bg-soft-danger text-danger">Inactive</span>
                        @endif

                        <hr class="my-3">

                        <div class="d-flex justify-content-around">
                            <div>
                                <h4 class="mb-0">{{ $stats['total_enrollments'] }}</h4>
                                <small class="text-muted">Enrollments</small>
                            </div>
                            <div>
                                <h4 class="mb-0">{{ $stats['active'] }}</h4>
                                <small class="text-muted">Active</small>
                            </div>
                            <div>
                                <h4 class="mb-0">{{ $stats['completed'] }}</h4>
                                <small class="text-muted">Completed</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Contact Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted d-block">Email</small>
                            <strong>{{ $student->email }}</strong>
                        </div>
                        @if($student->mobile_no)
                            <div class="mb-3">
                                <small class="text-muted d-block">Phone</small>
                                <strong>{{ $student->mobile_no }}</strong>
                            </div>
                        @endif
                        @if($student->address || $student->city || $student->state || $student->country)
                            <div class="mb-3">
                                <small class="text-muted d-block">Location</small>
                                <strong>
                                    {{ collect([$student->address, $student->city, $student->state, $student->country?->name])->filter()->join(', ') }}
                                </strong>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Enrollments</h6>
                        <a href="{{ route('enrollments.create') }}" class="btn btn-sm btn-primary" wire:navigate>
                            <i class="feather-plus"></i> Add Enrollment
                        </a>
                    </div>
                    <div class="card-body">
                        @if($enrollments->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Course</th>
                                            <th>Category</th>
                                            <th>Status</th>
                                            <th>Enrolled</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($enrollments as $enrollment)
                                            <tr>
                                                <td>
                                                    <div class="fw-semibold">{{ $enrollment->course?->title ?? 'N/A' }}</div>
                                                </td>
                                                <td>{{ $enrollment->course?->category?->name ?? 'N/A' }}</td>
                                                <td>
                                                    @php
                                                        $statusColors = [
                                                            'active' => 'success',
                                                            'completed' => 'info',
                                                            'suspended' => 'danger',
                                                        ];
                                                        $color = $statusColors[$enrollment->status] ?? 'secondary';
                                                    @endphp
                                                    <span class="badge badge-phoenix badge-phoenix-{{ $color }}">
                                                        {{ ucfirst($enrollment->status) }}
                                                    </span>
                                                </td>
                                                <td>{{ $enrollment->purchased_at ? $enrollment->purchased_at->format('M d, Y') : 'N/A' }}</td>
                                                <td class="text-end">
                                                    <a href="{{ route('enrollments.edit', $enrollment->id) }}" class="btn btn-sm btn-light" wire:navigate>
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted text-center py-3">No enrollments found</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
