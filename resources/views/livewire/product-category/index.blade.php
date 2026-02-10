<div class="nxl-content">
    <!-- [ page-header ] start (keep your header as-is) -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Category</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Category</li>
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

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="filterNew" wire:model.live="filterNew">
                                <label class="form-check-label" for="filterNew">New (last 30 days)</label>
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

                    @can('Create Category')
                    <a href="{{route('category.create')}}" wire:navigate class="btn btn-primary">
                        <i class="feather-plus me-2"></i>
                        <span>Add New Category</span>
                    @endcan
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
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Image</th>
                                        <th>Visibility</th>
                                        <th>Popular</th>
                                        <th>Special</th>
                                        <th>Show In Home</th>
                                        <th>Show In menu</th>
                                        <th >Create At</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($categories as $row)
                                    <tr class="single-item">
                                        <td>{{ $row->name }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit(strip_tags($row->description), 20) }}</td>
                                        <td>
                                            <a href="#" wire:navigate class="hstack gap-3">
                                                <div class="avatar-image avatar-md">
                                                    @if($row->getFirstMediaUrl('category'))
                                                        <img src="{{ $row->getFirstMediaUrl('category') }}" alt="" class="img-fluid">
                                                    @endif
                                                </div>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="visibleSwitch{{ $row->id }}" wire:change.stop="toggleStatus({{ $row->id }}, $event.target.checked ? 1 : 0, 'is_visible')" {{ $row->is_visible ? 'checked' : '' }}>
                                                <label class="form-check-label" for="visibleSwitch{{ $row->id }}">{{ $row->is_visible ? 'Show' : 'Hide' }}</label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Popular">
                                                <button type="button" class="btn btn-sm btn-outline-success {{ $row->is_popular == 1 ? 'active' : '' }}" wire:click.stop="toggleStatus({{ $row->id }}, 1, 'is_popular')">Yes</button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary {{ $row->is_popular == 0 ? 'active' : '' }}" wire:click.stop="toggleStatus({{ $row->id }}, 0, 'is_popular')">No</button>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Special">
                                                <button type="button" class="btn btn-sm btn-outline-success {{ $row->is_special == 1 ? 'active' : '' }}" wire:click.stop="toggleStatus({{ $row->id }}, 1, 'is_special')">Yes</button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary {{ $row->is_special == 0 ? 'active' : '' }}" wire:click.stop="toggleStatus({{ $row->id }}, 0, 'is_special')">No</button>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Home">
                                                <button type="button" class="btn btn-sm btn-outline-success {{ $row->is_home == 1 ? 'active' : '' }}" wire:click.stop="toggleStatus({{ $row->id }}, 1, 'is_home')">Yes</button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary {{ $row->is_home == 0 ? 'active' : '' }}" wire:click.stop="toggleStatus({{ $row->id }}, 0, 'is_home')">No</button>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Menu">
                                                <button type="button" class="btn btn-sm btn-outline-success {{ $row->is_menu == 1 ? 'active' : '' }}" wire:click.stop="toggleStatus({{ $row->id }}, 1, 'is_menu')">Yes</button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary {{ $row->is_menu == 0 ? 'active' : '' }}" wire:click.stop="toggleStatus({{ $row->id }}, 0, 'is_menu')">No</button>
                                            </div>
                                        </td>
                                        <td>{{ optional($row->created_at)->format('d M, Y, h:i A') }}</td>
                                        <td>
                                            <div class="hstack gap-2 justify-content-end">
                                                @can('Edit Category')
                                                <a href="{{ route('category.edit', $row->id) }}" wire:navigate class="avatar-text avatar-md">
                                                    <i class="feather feather-edit-3"></i>
                                                </a>
                                                @endcan
                                                @can('Delete Category')
                                                <a href="javascript:void(0)" wire:click.prevent="delete({{ $row->id }})" class="avatar-text avatar-md">
                                                    <i class="feather feather-trash-2"></i>
                                                </a>
                                                @endcan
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
                            <div class="p-3">
                                {{ $categories->links(data: ['scrollTo' => false]) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>

</script>
@endpush
