<div class="nxl-content">
    <!-- [ page-header ] start (keep your header as-is) -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Customers</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Customers</li>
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
                    <input type="text" class="form-control" placeholder="Search customers..."
                           wire:model.debounce.500ms="search" style="width:220px;">

                    <!-- Filters dropdown -->
                    <div class="btn-group">
                        <button type="button" class="btn btn-light" data-bs-toggle="dropdown">
                            Filters <i class="feather-filter ms-1"></i>
                        </button>
                        <div class="dropdown-menu p-3 dropdown-menu-end" style="min-width:220px;">
                            <div class="mb-2">
                                <label class="form-label mb-1">Status</label>
                                <select class="form-control" wire:model="filterStatus">
                                    <option value="all">All</option>
                                    <option value="Y">Active</option>
                                    <option value="N">Inactive</option>
                                </select>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="filterNew" wire:model="filterNew">
                                <label class="form-check-label" for="filterNew">New (last 30 days)</label>
                            </div>

                            <div class="mt-2">
                                <label class="form-label mb-1">Per page</label>
                                <select class="form-control" wire:model="perPage">
                                    <option>10</option>
                                    <option>25</option>
                                    <option>50</option>
                                    <option>100</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('customer.create') }}" wire:navigate class="btn btn-primary">
                        <i class="feather-plus me-2"></i>
                        <span>Create Customer</span>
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
                            <table class="table table-hover" id="customerList">
                                <thead>
                                    <tr>
                                        <th class="wd-30">
                                            <div class="btn-group mb-1">
                                                <div class="custom-control custom-checkbox ms-1">
                                                    <input type="checkbox" class="custom-control-input" id="checkAllCustomer"
                                                           wire:model="selectAll">
                                                    <label class="custom-control-label" for="checkAllCustomer"></label>
                                                </div>
                                            </div>
                                        </th>
                                        <th style="cursor:pointer" wire:click="sortBy('first_name')">Customer
                                            @if($sortField==='first_name') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th style="cursor:pointer" wire:click="sortBy('email')">Email
                                            @if($sortField==='email') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th>Phone</th>
                                        <th style="cursor:pointer" wire:click="sortBy('created_at')">Date
                                            @if($sortField==='created_at') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th style="cursor:pointer" wire:click="sortBy('status')">Status
                                            @if($sortField==='status') <small>({{ $sortDirection }})</small> @endif
                                        </th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($users as $user)
                                    <tr class="single-item">
                                        <td>
                                            <div class="item-checkbox ms-1">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input checkbox"
                                                           id="checkBox_{{ $user->id }}"
                                                           value="{{ $user->id }}"
                                                           wire:model="selected">
                                                    <label class="custom-control-label" for="checkBox_{{ $user->id }}"></label>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <a href="{{ route('customer.show', $user->id) }}" wire:navigate class="hstack gap-3">
                                                <div class="avatar-image avatar-md">
                                                    <img src="/assets/images/avatar/1.png" alt="" class="img-fluid">
                                                </div>
                                                <div>
                                                    <span class="text-truncate-1-line">{{ $user->first_name }} {{ $user->last_name }}</span>
                                                </div>
                                            </a>
                                        </td>

                                        <td><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></td>

                                        <td><a href="tel:{{ $user->mobile_no }}">{{ $user->mobile_no }}</a></td>

                                        <td>{{ optional($user->created_at)->format('Y-m-d, h:i A') }}</td>

                                        <td>
                                            <select class="form-control" wire:change="toggleStatus({{ $user->id }}, $event.target.value)">
                                                <option value="Y" {{ $user->status === 'Y' ? 'selected' : '' }}>Active</option>
                                                <option value="N" {{ $user->status === 'N' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </td>

                                        <td>
                                            <div class="hstack gap-2 justify-content-end">

                                                <a href="{{ route('customer.show', $user->id) }}" wire:navigate class="avatar-text avatar-md">
                                                    <i class="feather feather-eye"></i>
                                                </a>

                                                <a href="{{ route('customer.edit', $user->id) }}" wire:navigate class="avatar-text avatar-md">
                                                    <i class="feather feather-edit-3"></i>
                                                </a>

                                                <div class="dropdown">
                                                    <a href="javascript:void(0)" class="avatar-text avatar-md" data-bs-toggle="dropdown" data-bs-offset="0,21">
                                                        <i class="feather feather-more-horizontal"></i>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0)" wire:click.prevent="confirmDelete({{ $user->id }})">
                                                                <i class="feather feather-trash-2 me-3"></i>
                                                                <span>Delete</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">No customers found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Bulk actions bar -->
                        <div class="d-flex align-items-center justify-content-between p-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Bulk actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" wire:click.prevent="confirmBulkAction('delete')">Delete selected</a></li>
                                        <li><a class="dropdown-item" href="#" wire:click.prevent="confirmBulkAction('set_active')">Set Active</a></li>
                                        <li><a class="dropdown-item" href="#" wire:click.prevent="confirmBulkAction('set_inactive')">Set Inactive</a></li>
                                    </ul>
                                </div>

                                <div>
                                    <small class="text-muted">{{ $users->total() }} results</small>
                                </div>
                            </div>

                            <div>
                                {{ $users->links() }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal (single) -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this customer? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" wire:click="delete" data-bs-dismiss="modal">Yes, delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Delete Modal -->
    <div class="modal fade" id="bulkDeleteModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Confirm Bulk Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong>{{ count($selected) }}</strong> selected customers?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" wire:click="performBulkAction" data-bs-dismiss="modal">Yes, delete</button>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    window.addEventListener('open-delete-modal', () => {
        var myModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        myModal.show();
    });

    window.addEventListener('open-bulk-delete-modal', () => {
        var myModal = new bootstrap.Modal(document.getElementById('bulkDeleteModal'));
        myModal.show();
    });

    window.addEventListener('notify', event => {
        // Basic toast — you may replace with your preferred toast
        const {type, message} = event.detail;
        alert(message); // replace with a nicer toast if you want
    });
</script>
@endpush
