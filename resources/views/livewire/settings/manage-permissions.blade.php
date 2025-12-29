<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10"><i class="fas fa-users-cog text-primary"></i> Permissions Management</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Permissions</li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <div class="row fade-in">
            <div class="col-12">

                <div class="card shadow-sm hover-card">
                    <div class="card-body">

                        <!-- Search + Add Button -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="position-relative">
                                <input type="text" class="form-control search-box ps-5"
                                       wire:model.live="search"
                                       placeholder="Search permissions...">
                                <i class="bi bi-search search-icon"></i>
                            </div>

                            <button class="btn btn-outline-primary btn-sm px-4" wire:click="addPermission">
                                <i class="bi bi-plus-circle me-1"></i> Add New Permission
                            </button>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover table-sticky-header">
                                <thead class="thead-light sticky-header">
                                <tr>
                                    <th>Sl No.</th>
                                    <th>Permission Name</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($permissions->groupBy('module') as $group => $grouped)
                                    <!-- Collapsible Group Header -->
                                    <tr class="module-header collapsible-row"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#module-{{ Str::slug($group ?: 'general') }}"
                                        style="cursor:pointer;">
                                        <td colspan="3" class="fw-bold bg-light py-3">
                                            <i class="bi bi-folder-fill text-primary me-2"></i>
                                            {{ $group ?: 'General' }}
                                            <i class="bi bi-chevron-down float-end rotate-icon"></i>
                                        </td>
                                    </tr>

                                    <!-- Collapsible Body -->
                                    <tbody id="module-{{ Str::slug($group ?: 'general') }}" class="collapse show smooth-collapse">
                                    @foreach ($grouped as $index => $permission)
                                        <tr class="fade-in">
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $permission->name }}</td>
                                            <td class="text-end">

                                                <!-- Edit -->
                                                <a href="javascript:;" wire:click="edit({{ $permission->id }})"
                                                   class="text-info action-icon" data-bs-toggle="tooltip"
                                                   title="Edit Permission">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <!-- Delete -->
                                                <a href="javascript:;" onclick="confirmDeletion({{ $permission->id }})"
                                                   class="text-danger action-icon" data-bs-toggle="tooltip"
                                                   title="Delete Permission">
                                                    <i class="bi bi-trash"></i>
                                                </a>

                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="modal fade show d-block modal-blur" style="background: rgba(0,0,0,.6);" tabindex="-1">
            <div class="modal-dialog modal-animated">
                <div class="modal-content">

                    <div class="modal-header">
                        <h6 class="modal-title">
                            {{ $modalMode === 'edit' ? 'Edit Permission' : 'Create Permission' }}
                        </h6>
                        <button type="button" wire:click="closeModal" class="btn-close"></button>
                    </div>

                    <form wire:submit.prevent="{{ $modalMode === 'edit' ? 'update' : 'createPermission' }}">

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Group Name</label>
                                <input type="text" class="form-control"
                                       wire:model="{{ $modalMode === 'edit' ? 'data.module' : 'groupName' }}"
                                       placeholder="Enter module name...">
                                @error($modalMode === 'edit' ? 'data.module' : 'groupName')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Permission Name</label>
                                <input type="text" class="form-control"
                                       wire:model="{{ $modalMode === 'edit' ? 'data.name' : 'permissionName' }}"
                                       placeholder="Enter permission name...">
                                @error($modalMode === 'edit' ? 'data.name' : 'permissionName')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" wire:click="closeModal" class="btn btn-outline-secondary btn-sm">Close</button>
                            <button type="submit" class="btn btn-outline-primary btn-sm">Save Changes</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    @endif


    <!-- Styles -->
    <style>
        .fade-in { animation: fadeIn .4s ease; }
        @keyframes fadeIn { from { opacity:0;} to { opacity:1;} }
        .hover-card:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,.1); transition:.2s; }
        .search-box { padding-left:2.2rem!important; }
        .search-icon { position:absolute; top:50%; left:10px; transform:translateY(-50%); color:gray; }
        .table-sticky-header thead th { position:sticky; top:0; background:#f8f9fa; z-index:10; }
        .action-icon:hover { transform:scale(1.2); transition:.2s; }
        .smooth-collapse { transition:all .3s ease-in-out; }
        .collapsible-row[aria-expanded="true"] .rotate-icon { transform: rotate(180deg); transition:.3s; }
        .modal-blur { backdrop-filter: blur(3px); }
        .modal-animated { animation: slideDown .3s ease; }
        @keyframes slideDown { from { transform:translateY(-20px); opacity:0;} to { transform:translateY(0); opacity:1;} }
    </style>


    <!-- Tooltip Init -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                new bootstrap.Tooltip(el);
            });
        });
    </script>

    <!-- Delete Confirmation -->
<script>
    function confirmDeletion(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                console.log("Sending deleteItem event to Livewire with ID:", id);
                Livewire.dispatch('deleteItem', { id: id });
            }
        });
    }
</script>

</div>
