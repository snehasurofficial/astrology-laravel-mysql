<div class="nxl-content">
    <style>
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        /* Modal Fix for Livewire */
        .modal-backdrop.show {
            opacity: .5 !important;
        }
    </style>

    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">
                    <i class="fas fa-users-cog text-primary"></i> Role Management
                </h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Roles</li>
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
                    <div class="dropdown filter-dropdown">
                        <a class="btn btn-md btn-light-brand"
                            data-bs-toggle="dropdown"
                            data-bs-offset="0, 10"
                            data-bs-auto-close="outside">
                            <i class="feather-filter me-2"></i>
                            <span>Filter</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="dropdown-item">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="Role" checked="checked">
                                    <label class="custom-control-label c-pointer" for="Role">Role</label>
                                </div>
                            </div>
                            <div class="dropdown-item">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="Team" checked="checked">
                                    <label class="custom-control-label c-pointer" for="Team">Team</label>
                                </div>
                            </div>
                            <div class="dropdown-item">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="Email" checked="checked">
                                    <label class="custom-control-label c-pointer" for="Email">Email</label>
                                </div>
                            </div>
                            <div class="dropdown-item">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="Member" checked="checked">
                                    <label class="custom-control-label c-pointer" for="Member">Member</label>
                                </div>
                            </div>
                            <div class="dropdown-item">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="Recommendation" checked="checked">
                                    <label class="custom-control-label c-pointer" for="Recommendation">Recommendation</label>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a href="javascript:void(0);" class="dropdown-item">
                                <i class="feather-plus me-3"></i>
                                <span>Create New</span>
                            </a>
                            <a href="javascript:void(0);" class="dropdown-item">
                                <i class="feather-filter me-3"></i>
                                <span>Manage Filter</span>
                            </a>
                        </div>
                    </div>

                    <a href="javascript:void(0);" class="btn btn-md btn-primary">
                        <i class="feather-plus me-2"></i>
                        <span>Add widget</span>
                    </a>
                </div>
            </div>

            <div class="d-md-none d-flex align-items-center">
                <a href="javascript:void(0)" class="page-header-right-open-toggle">
                    <i class="feather-align-right fs-20"></i>
                </a>
            </div>
        </div>
    </div>
    <!-- [ page-header ] end -->

    <!-- [ Main Content ] start -->
    <div class="main-content">
        <div class="row">

            <!-- Add Role Form -->
            <div class="card mb-4 shadow-sm fade-in">
                <div class="card-body">
                    <h5 class="card-title mb-4">
                        <i class="fas fa-plus-circle text-primary"></i>
                        Add New Role
                    </h5>

                    <form wire:submit.prevent="createRole">
                        <div class="d-flex gap-3">
                            <div class="flex-grow-1">
                                <input type="text"
                                    wire:model="roleName"
                                    class="form-control"
                                    placeholder="Enter role name (e.g., Administrator, Editor, Viewer)">
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i> Add Role
                            </button>
                        </div>

                        @error('roleName')
                        <div class="text-danger mt-2">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                        @enderror
                    </form>
                </div>
            </div>

            <!-- Roles Table -->
            <div class="card shadow-sm mb-4 fade-in">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user-tag me-2"></i> Role</th>
                                <th><i class="fas fa-cogs me-2"></i> Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($roles as $role)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="role-icon"><i class="fas fa-user"></i></div>
                                        <div>
                                            <div class="fw-semibold">{{ $role->name }}</div>
                                            <!-- <small class="text-muted">System Role</small> -->
                                        </div>
                                    </div>
                                </td>

                                <td class="text-end">
                                    <div class="action-buttons text-end">
                                        <a href="{{ route('permissions.asign', $role->id) }}" wire:navigate 
                                            class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-tasks me-1"></i> Assign Permission
    </a>
                                        <button wire:click="editRole({{ $role->id }})"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </button>

                                        <button onclick="confirmDeletion({{ $role->id }})"
                                            class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash-alt me-1"></i> Delete
                                        </button>

                                    </div>
                                </td>
                            </tr>

                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    <div class="py-4">
                                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                        <div class="h5">No roles found</div>
                                        <p class="mb-0">Create your first role using the form above.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </div>
    <!-- [ Main Content ] end -->

    <!-- ✅ EDIT ROLE MODAL -->
    <div class="modal fade @if($showEditModal) show d-block @endif"
        tabindex="-1"
        style="@if($showEditModal) display:block; background:rgba(0,0,0,0.4); @else display:none; @endif">

        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Role</h5>
                    <button type="button" class="btn-close"
                        wire:click="$set('showEditModal', false)"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Role Name</label>
                    <input type="text" wire:model="editName" class="form-control">
                    @error('editName')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary"
                        wire:click="$set('showEditModal', false)">Cancel</button>

                    <button class="btn btn-primary"
                        wire:click="updateRole">
                        Update
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- SweetAlert Delete Confirmation -->
<script>
    function confirmDeletion(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This role will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it',
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('delete-role', {
                    id: id
                }); // ✅ FIXED
            }
        });
    }
</script>