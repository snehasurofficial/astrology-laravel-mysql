<div class="nxl-content">
    <!-- [ page-header ] start (keep your header as-is) -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Products</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Products</li>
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
                    <input type="text" class="form-control" placeholder="Search Products..."
                           wire:model.live="search" style="width:220px;">

                    <!-- Filters dropdown -->
                    {{-- <div class="btn-group">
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
                    </div> --}}

                    <a href="{{ route('product.create') }}" wire:navigate class="btn btn-primary">
                        <i class="feather-plus me-2"></i>
                        <span>Create Product</span>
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
                                        <th>Sl.no</th>
                                        <th style="width:200px;">Title</th>
                                        <th>Origin</th>
                                        <th style="cursor:pointer" wire:click="sortBy('price')">
                                            Price
                                            @if($sortField === 'price')
                                                <small>({{ $sortDirection }})</small>
                                            @endif
                                        </th>
                                        <th>Stock</th>
                                        <th>Image</th>
                                        <th>Visibility</th>
                                        <th>Featured</th>
                                        <th>Show on Home</th>
                                        <th style="cursor:pointer" wire:click="sortBy('created_at')">
                                            Created At
                                            @if($sortField === 'created_at')
                                                <small>({{ $sortDirection }})</small>
                                            @endif
                                        </th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($products as $index => $product)
                                    <tr class="single-item">

                                        <!-- Sl.no -->
                                        <td>{{ $products->firstItem() + $index }}</td>

                                        <!-- Title -->
                                        <td class="fw-semibold text-truncate" style="max-width:200px;">
                                            {{ $product->name }}
                                        </td>

                                        <td>{{ $product->originCountry?->name ?? '—' }}</td>


                                        <!-- Price -->
                                        <td>₹ {{ number_format($product->total_price ?? 0, 2) }}</td>

                                        <!-- Stock -->
                                        <td>
                                            <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                                {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                            </span>
                                        </td>

                                        <!-- Image -->
                                        <td>
                                            <img src="{{ $product->getFirstMediaUrl('product_image') ?: asset('assets/images/no-image.png') }}"
                                                width="40" height="40" class="rounded">
                                        </td>

                                        <!-- Visibility -->

                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox"
                                                    id="visibleSwitch{{ $product->id }}"
                                                    wire:change="toggleStatus({{ $product->id }}, $event.target.checked ? 1 : 0, 'is_visible')"
                                                    @checked($product->is_visible)>
                                                <label class="form-check-label" for="visibleSwitch{{ $product->id }}">
                                                    {{ $product->is_visible ? 'Show' : 'Hide' }}
                                                </label>
                                            </div>
                                        </td>

                                        <!-- Featured -->

                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox"
                                                    id="featuredSwitch{{ $product->id }}"
                                                    wire:change="toggleStatus({{ $product->id }}, $event.target.checked ? 1 : 0, 'is_featured')"
                                                    @checked($product->is_featured)>
                                                <label class="form-check-label" for="featuredSwitch{{ $product->id }}">
                                                    {{ $product->is_featured ? 'Yes' : 'No' }}
                                                </label>
                                            </div>
                                        </td>

                                        <!-- Show on Home -->

                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox"
                                                    id="homeSwitch{{ $product->id }}"
                                                    wire:change="toggleStatus({{ $product->id }}, $event.target.checked ? 1 : 0, 'is_home')"
                                                    @checked($product->is_home)>
                                                <label class="form-check-label" for="homeSwitch{{ $product->id }}">
                                                    {{ $product->is_home ? 'Yes' : 'No' }}
                                                </label>
                                            </div>
                                        </td>

                                        <!-- Created At -->
                                        <td>{{ optional($product->created_at)->format('d M, Y') }}</td>

                                        <!-- Action -->
                                        <td class="text-end">
                                            <div class="hstack gap-2 justify-content-end">

                                                <!-- <a href="#"
                                                class="avatar-text avatar-md">
                                                    <i class="feather feather-eye"></i>
                                                </a> -->

                                                <a href="{{route('product.edit', $product->id)}}" wire:navigate
                                                class="avatar-text avatar-md">
                                                    <i class="feather feather-edit-3"></i>
                                                </a>

                                                <a href="javascript:void(0)"
                                                wire:click.prevent="delete({{ $product->id }})"
                                                class="avatar-text avatar-md text-danger">
                                                <i class="feather feather-trash-2"></i>
                                                </a>
                                            </div>
                                        </td>

                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="11" class="text-center py-4">No products found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div>
                                {{ $products->links(data: ['scrollTo' => false]) }}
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
                    Are you sure you want to delete <strong></strong> selected customers?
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
