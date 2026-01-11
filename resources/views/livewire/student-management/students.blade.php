<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Students</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" wire:navigate>Home</a></li>
                <li class="breadcrumb-item">Students</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex d-md-none">
                    <a href="javascript:void(0)" class="page-header-right-close-toggle">
                        <i class="feather-arrow-left me-2"></i>
                        <span>Back</span>
                    </a>
                </div>

                <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                    <input type="text" class="form-control" placeholder="Search students..." wire:model.live="search" style="width:220px;">

                    <div class="btn-group">
                        <button type="button" class="btn btn-light" data-bs-toggle="dropdown">
                            Filters <i class="feather-filter ms-1"></i>
                        </button>
                        <div class="dropdown-menu p-3 dropdown-menu-end" style="min-width:260px;">
                            <div class="mb-2">
                                <label class="form-label mb-1">Course</label>
                                <select class="form-control" wire:model.live="filterCourseId">
                                    <option value="">All Courses</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label mb-1">Enrollment Status</label>
                                <select class="form-control" wire:model.live="filterEnrollmentStatus">
                                    <option value="">All</option>
                                    <option value="active">Active</option>
                                    <option value="completed">Completed</option>
                                    <option value="suspended">Suspended</option>
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label mb-1">Account Status</label>
                                <select class="form-control" wire:model.live="filterStatus">
                                    <option value="all">All</option>
                                    <option value="Y">Active</option>
                                    <option value="N">Inactive</option>
                                </select>
                            </div>

                            <div class="mt-2">
                                <label class="form-label mb-1">Per page</label>
                                <select class="form-control" wire:model.live="perPage">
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
                                        <th style="cursor:pointer" wire:click="sortBy('first_name')">
                                            Student
                                            @if($sortField==='first_name') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th style="cursor:pointer" wire:click="sortBy('email')">
                                            Email
                                            @if($sortField==='email') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th>Phone</th>
                                        <th>Enrollments</th>
                                        <th style="cursor:pointer" wire:click="sortBy('created_at')">
                                            Joined
                                            @if($sortField==='created_at') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th style="cursor:pointer" wire:click="sortBy('status')">
                                            Status
                                            @if($sortField==='status') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse ($students as $student)
                                    <tr>
                                        <td>
                                            <a href="{{ route('students.show', $student) }}" wire:navigate class="hstack gap-3">
                                                <div class="avatar-text avatar-md bg-soft-primary text-primary">
                                                    {{ strtoupper(substr($student->first_name ?? 'S', 0, 1)) }}{{ strtoupper(substr($student->last_name ?? 'T', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <span class="text-truncate-1-line">{{ $student->full_name }}</span>
                                                    <div class="fs-12 text-muted">{{ $student->country?->name ?? '' }}</div>
                                                </div>
                                            </a>
                                        </td>
                                        <td>{{ $student->email }}</td>
                                        <td>{{ $student->mobile_no ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-soft-info text-info">
                                                {{ $student->enrollments_count ?? 0 }} enrollments
                                            </span>
                                        </td>
                                        <td>{{ optional($student->created_at)->format('Y-m-d') }}</td>
                                        <td>
                                            @if($student->status === 'Y')
                                                <span class="badge bg-soft-success text-success">Active</span>
                                            @else
                                                <span class="badge bg-soft-danger text-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="hstack gap-2 justify-content-end">
                                                <a href="{{ route('students.show', $student) }}" wire:navigate
                                                   class="avatar-text avatar-md" data-bs-toggle="tooltip" title="View">
                                                    <i class="feather-eye"></i>
                                                </a>
                                                @can('edit students')
                                                <a href="{{ route('students.edit', $student) }}" wire:navigate
                                                   class="avatar-text avatar-md" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="feather-edit"></i>
                                                </a>
                                                @endcan
                                                @can('delete students')
                                                <a href="javascript:void(0);" wire:click="confirmDelete({{ $student->id }})"
                                                   class="avatar-text avatar-md" data-bs-toggle="tooltip" title="Delete">
                                                    <i class="feather-trash-2"></i>
                                                </a>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">No students found</div>
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($students->hasPages())
                        <div class="card-footer">
                            {{ $students->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
