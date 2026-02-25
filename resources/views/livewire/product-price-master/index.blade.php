<div class="nxl-content">
    <!-- [ page-header ] start (keep your header as-is) -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Product Price Master</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Product Price Master</li>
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
                    <input type="text" class="form-control" placeholder="Search ..." placeholder="Search..."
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
                                <input class="form-check-input" type="checkbox" id="filterNew"
                                    wire:model.live="filterNew">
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

                    @can('Create Brand')
                        <a href="{{route('brand.create')}}" wire:navigate class="btn btn-primary">
                            <i class="feather-plus me-2"></i>
                            <span>Add New Brand</span>
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <!-- [ Main Content ] start -->
    <div class="main-content">
        <div class="row">

            <div class="card mb-4">
                <div class="card-header">Product Price Master</div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="fw-bold mb-1">Category</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fa fa-sitemap text-primary"></i></span>
                                    <select class="form-select" wire:model.defer="category_id">
                                        <option value="">Select Category</option>
                                        @foreach($this->categories as $cat)
                                            <option value="{{ $cat['id'] }}">{!! $cat['indent'] !!}{{ $cat['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('category_id') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Product Grade</label>
                                <select class="form-control" wire:model.defer="product_grade_id">
                                    <option value="">Select Grade</option>
                                    @foreach($this->grades as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                                @error('product_grade_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-2 mb-3">
                                <label>1 Ratti Price</label>
                                <input type="number" step="0.01" class="form-control" wire:model="ratti_price" placeholder="Enter Ratti Price">
                                @error('ratti_price') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-2 mb-3">
                                <label>1 Carat Price</label>
                                <input type="number" step="0.01" class="form-control" wire:model="carat_price" placeholder="Enter Carat Price">
                                @error('carat_price') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">{{ $editId ? 'Update' : 'Add' }}</button>
                            <button type="button" class="btn btn-secondary" wire:click="resetForm">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-header d-flex justify-content-between align-items-center">
                {{-- <span>Price Master List</span>
                <input type="text" class="form-control w-auto" style="max-width:200px;" placeholder="Search..."
                    wire:model.debounce.500ms="search"> --}}
            </div>
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category</th>
                                        <th>Grade</th>
                                        <th>1 Ratti Price</th>
                                        <th>1 Carat Price</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($priceMasters as $row)
                                        <tr>
                                            <td>{{ $row->id }}</td>
                                            <td>
                                                @if($row->category)
                                                    @php
                                                        $cat = $row->category;
                                                        $names = [];
                                                        while ($cat) {
                                                            array_unshift($names, $cat->name);
                                                            $cat = $cat->parent;
                                                        }
                                                    @endphp
                                                    <span class="d-inline-flex align-items-center flex-wrap gap-1">
                                                        @foreach($names as $i => $name)
                                                            @if($i < count($names) - 1)
                                                                <span class="badge bg-light text-muted fw-normal">{{ $name }}</span>
                                                                <span class="text-secondary small">&#8250;</span>
                                                            @else
                                                                <span class="badge bg-primary text-white fw-semibold">{{ $name }}</span>
                                                            @endif
                                                        @endforeach
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($row->productGrade)
                                                    @php
                                                        $grade = strtoupper($row->productGrade->name);
                                                        $badgeClass = match ($grade) {
                                                            'A' => 'bg-success text-white',
                                                            'B' => 'bg-primary text-white',
                                                            'C' => 'bg-warning text-dark',
                                                            'D' => 'bg-danger text-white',
                                                            default => 'bg-info text-dark',
                                                        };
                                                    @endphp
                                                    <span
                                                        class="badge {{ $badgeClass }} fw-semibold">{{ $row->productGrade->name }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>&#8377; {{ $row->ratti_price }}</td>
                                            <td>&#8377; {{ $row->carat_price }}</td>
                                            <td>
                                                <div class="hstack gap-2 justify-content-end">
                                                    @can('Edit Category')
                                                        <a href="javascript:void(0)" wire:click.prevent="edit({{ $row->id }})"
                                                            class="avatar-text avatar-md">
                                                            <i class="feather feather-edit-3"></i>
                                                        </a>
                                                    @endcan
                                                    @can('Delete Category')
                                                        <a href="javascript:void(0)"
                                                            wire:click.prevent="confirmDelete({{ $row->id }})"
                                                            class="avatar-text avatar-md">
                                                            <i class="feather feather-trash-2"></i>
                                                        </a>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No records found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="p-3">
                                {{ $priceMasters->links(data: ['scrollTo' => false]) }}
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
