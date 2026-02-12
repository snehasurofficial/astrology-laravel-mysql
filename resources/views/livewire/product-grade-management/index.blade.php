
<div class="nxl-content">
    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Product Grades</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Product Grades</li>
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
                    <form wire:submit.prevent="save" class="d-flex gap-2">
                        <input type="text" class="form-control" placeholder="Add new grade" wire:model.defer="name" style="width:180px;">
                        <button class="btn btn-primary" type="submit">Add</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <!-- [ Main Content ] start -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th style="width: 120px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($grades as $grade)
                                    <tr>
                                        <td>
                                            @if($editId === $grade->id)
                                                <form wire:submit.prevent="update" class="d-flex gap-2">
                                                    <input type="text" class="form-control form-control-sm" wire:model.defer="editName">
                                                    <button class="btn btn-success btn-sm" type="submit">Save</button>
                                                    <button class="btn btn-secondary btn-sm" type="button" wire:click="$set('editId', null)">Cancel</button>
                                                </form>
                                                @error('editName') <div class="text-danger small">{{ $message }}</div> @enderror
                                            @else
                                                {{ $grade->name }}
                                            @endif
                                        </td>
                                        <td>
                                            <div class="hstack gap-2 justify-content-end">
                                                @if($editId !== $grade->id)
                                                    <a href="javascript:void(0)" wire:click.prevent="edit({{ $grade->id }})" class="avatar-text avatar-md">
                                                        <i class="feather feather-edit-3"></i>
                                                    </a>
                                                    <a href="javascript:void(0)" wire:click.prevent="confirmDelete({{ $grade->id }})" class="avatar-text avatar-md">
                                                        <i class="feather feather-trash-2"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4">No grades found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
