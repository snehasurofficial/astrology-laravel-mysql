

<div class="nxl-content">
    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Skills</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Skills</li>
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
                    <button wire:click="$dispatch('open-skill-form', { id: null })" class="btn btn-primary">
                        <i class="feather-plus me-2"></i>
                        <span>Add Skill</span>
                    </button>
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
        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" wire:model.debounce.300ms="search" placeholder="Search skills..." class="form-control" />
            </div>
            <div class="col-md-3">
                <select wire:model="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Slug</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($skills as $skill)
                                        <tr>
                                            <td>{{ $skill->name }}</td>
                                            <td>{{ $skill->slug }}</td>
                                            <td>
                                                <button wire:click="toggleStatus({{ $skill->id }})" class="btn btn-sm {{ $skill->status ? 'btn-success' : 'btn-outline-secondary' }}">
                                                    <i class="feather-{{ $skill->status ? 'check-circle' : 'x-circle' }} me-1"></i>
                                                    {{ $skill->status ? 'Active' : 'Inactive' }}
                                                </button>
                                            </td>
                                            <td class="text-end">
                                                <button wire:click="$dispatch('open-skill-form', { id: {{ $skill->id }} })" class="btn btn-sm btn-info me-1">
                                                    <i class="feather-edit"></i> Edit
                                                </button>
                                                <button wire:click="confirmDelete({{ $skill->id }})" class="btn btn-sm btn-danger">
                                                    <i class="feather-trash-2"></i> Delete
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">No skills found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <div class="d-flex justify-content-center">
                            {{ $skills->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($confirmingDelete)
            <div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,0.3);">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Confirm Delete</h5>
                            <button type="button" class="btn-close" wire:click="$set('confirmingDelete', false)"></button>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to delete this skill?</p>
                        </div>
                        <div class="modal-footer">
                            <button wire:click="deleteSkill" class="btn btn-danger">Yes, Delete</button>
                            <button wire:click="$set('confirmingDelete', false)" class="btn btn-secondary">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-backdrop fade show"></div>
        @endif
    </div>

    <!-- Skill Form Modal -->
    <div x-data="{ show: false }"
         x-on:open-skill-form.window="show = true; $wire.call('openSkillForm', $event.detail)"
         x-on:close-skill-form.window="show = false"
         x-show="show"
         style="display: none;"
         class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,0.3);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <livewire:skill-management.skill-form :wire:key="'skill-form-modal'" />
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    </div>

</div>
