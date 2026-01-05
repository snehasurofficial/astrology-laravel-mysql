<div class="nxl-content">
    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Instructors</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Instructors</li>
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
                    <!-- Search -->
                    <input type="text" class="form-control" placeholder="Search instructors..."
                           wire:model.live="search" style="width:220px;">

                    <!-- Filters dropdown -->
                    <div class="btn-group">
                        <button type="button" class="btn btn-light" data-bs-toggle="dropdown">
                            Filters <i class="feather-filter ms-1"></i>
                        </button>
                        <div class="dropdown-menu p-3 dropdown-menu-end" style="min-width:220px;">
                            <div class="mb-2">
                                <label class="form-label mb-1">Status</label>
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

                    <a href="{{ route('instructors.create') }}" wire:navigate class="btn btn-primary">
                        <i class="feather-plus me-2"></i>
                        <span>Add Instructor</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- [ Main Content ] start -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="instructorList">
                                <thead>
                                    <tr>
                                        <th class="wd-30">
                                            <div class="btn-group mb-1">
                                                <div class="custom-control custom-checkbox ms-1">
                                                    <input type="checkbox" class="custom-control-input" id="checkAllInstructor"
                                                           wire:model.live="selectAll">
                                                    <label class="custom-control-label" for="checkAllInstructor"></label>
                                                </div>
                                            </div>
                                        </th>
                                        <th style="cursor:pointer" wire:click="sortBy('first_name')">Instructor
                                            @if($sortField==='first_name') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th style="cursor:pointer" wire:click="sortBy('email')">Email
                                            @if($sortField==='email') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th>Phone</th>
                                        <th>Courses</th>
                                        <th style="cursor:pointer" wire:click="sortBy('created_at')">Joined
                                            @if($sortField==='created_at') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th style="cursor:pointer" wire:click="sortBy('status')">Status
                                            @if($sortField==='status') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse ($instructors as $instructor)
                                    <tr class="single-item">
                                        <td>
                                            <div class="item-checkbox ms-1">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input checkbox-item"
                                                           id="checkItem{{ $instructor->id }}"
                                                           wire:model.live="selected" value="{{ $instructor->id }}">
                                                    <label class="custom-control-label" for="checkItem{{ $instructor->id }}"></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ route('instructors.show', $instructor) }}" wire:navigate class="hstack gap-3">
                                                <div class="avatar-text avatar-md bg-soft-primary text-primary">
                                                    {{ strtoupper(substr($instructor->first_name, 0, 1)) }}{{ strtoupper(substr($instructor->last_name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <span class="text-truncate-1-line">{{ $instructor->full_name }}</span>
                                                </div>
                                            </a>
                                        </td>
                                        <td>{{ $instructor->email }}</td>
                                        <td>{{ $instructor->mobile_no ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-soft-info text-info">
                                                {{ $instructor->taught_courses_count ?? 0 }} courses
                                            </span>
                                        </td>
                                        <td>{{ $instructor->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            @if($instructor->status === 'Y')
                                                <span class="badge bg-soft-success text-success">Active</span>
                                            @else
                                                <span class="badge bg-soft-danger text-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="hstack gap-2 justify-content-end">
                                                <a href="{{ route('instructors.show', $instructor) }}" wire:navigate
                                                   class="avatar-text avatar-md" data-bs-toggle="tooltip" title="View">
                                                    <i class="feather-eye"></i>
                                                </a>
                                                <a href="{{ route('instructors.edit', $instructor) }}" wire:navigate
                                                   class="avatar-text avatar-md" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="feather-edit"></i>
                                                </a>
                                                <a href="javascript:void(0);" wire:click="confirmDelete({{ $instructor->id }})"
                                                   class="avatar-text avatar-md" data-bs-toggle="tooltip" title="Delete">
                                                    <i class="feather-trash-2"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">No instructors found</div>
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($instructors->hasPages())
                    <div class="card-footer">
                        {{ $instructors->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    @if($confirmingDeleteId)
    <script>
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                @this.call('deleteInstructor');
            } else {
                @this.set('confirmingDeleteId', null);
            }
        });
    </script>
    @endif
</div>
