<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">
                    <i class="feather-lock text-primary"></i>
                    Assign Permissions
                </h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a wire:navigate href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a wire:navigate href="{{ route('roles') }}">Roles</a></li>
                <li class="breadcrumb-item active">Permissions</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <a wire:navigate href="{{ route('roles') }}" class="btn btn-primary">
                    <i class="feather-arrow-left me-2"></i>
                    Back to Roles
                </a>
            </div>

            <div class="d-md-none d-flex align-items-center">
                <a href="javascript:void(0)" class="page-header-right-open-toggle">
                    <i class="feather-align-right fs-20"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">

            <div class="col-lg-12">
                <div class="card shadow-sm stretch stretch-full">
                    <div class="card-header ">
                        <h4 class="card-title text-dark">
                            Permissions for Role: <span class="fw-bold">{{ $role->name }}</span>
                        </h4>
                    </div>

                    <div class="card-body">

                        <form wire:submit.prevent="updatePermissions">

                            <div class="row">

                                @foreach ($permissions->groupBy('module') as $groupName => $groupedPermissions)

                                <!-- Group Title -->
                                <div class="col-12 mt-4">
                                    <h5 class="text-primary fw-bold">
                                        <i class="feather-folder"></i> {{ $groupName }}
                                    </h5>
                                    <hr class="mt-2">
                                </div>

                                <!-- Permission Switches -->
                                @foreach ($groupedPermissions as $permission)
                                    <div class="col-xxl-2 col-md-3 col-sm-4 col-6 mt-3">

                                        <div class="form-check form-switch form-switch-success">
                                            <input
                                                type="checkbox"
                                                id="perm{{ $permission->id }}"
                                                class="form-check-input"
                                                wire:model="selectedPermissions"
                                                value="{{ $permission->id }}"
                                            >

                                            <label class="form-check-label" for="perm{{ $permission->id }}">
                                                {{ $permission->name }}
                                            </label>
                                        </div>

                                    </div>
                                @endforeach

                                @endforeach

                            </div>

                            <div class="mt-5">
                                <button type="submit"
                                    class="btn btn-outline-primary px-4">

                                    <span wire:loading wire:target="updatePermissions">
                                        <span class="spinner-border spinner-border-sm"></span> Saving...
                                    </span>

                                    <span wire:loading.remove wire:target="updatePermissions">
                                        Assign Permissions
                                    </span>

                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
