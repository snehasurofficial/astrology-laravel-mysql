<div class="nxl-content">
    <!-- [ page-header ] start (keep your header as-is) -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Ratti Carat</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Ratti Carat</li>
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
                    {{-- <input type="text" class="form-control" placeholder="Search customers..."
                           wire:model.live="search" style="width:220px;"> --}}

                    <!-- Filters dropdown -->
                    {{-- <div class="btn-group">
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
                    </div> --}}

                    {{-- <a href="{{route('ratti.carat.create')}}" wire:navigate class="btn btn-primary d-none">
                        <i class="feather-plus me-2"></i>
                        <span>Add New Ratti Carat</span>
                    </a> --}}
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
                                        <th style="cursor:pointer" >ID
                                            @if($sortField==='id') <small>({{ $id }})</small> @endif
                                        </th>
                                        <th >Ratti</th>
                                        <th>Carat</th>
                                        {{-- <th>Price</th> --}}
                                        <th>Created By</th>
                                        <th>Updated By</th>
                                        <th>Created At</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($data as $row)
                                    <tr class="single-item">
                                        <td>{{ $row->id }}</td>
                                        <td>{{ $row->ratti }}</td>
                                        <td>{{ $row->carat }}</td>
                                        {{-- <td>{{$row->amount}}</td> --}}
                                        <td>
                                            {{$row->created_by_name?->first_name}}
                                            {{$row->created_by_name?->last_name}}
                                        </td>
                                        <td>
                                            {{$row->updated_by_name?->first_name}}
                                            {{$row->updated_by_name?->last_name}}
                                        </td>
                                        <td>{{ optional($row->created_at)->format('d M, Y, h:i A') }}</td>
                                        <td>
                                            <div class="hstack gap-2 justify-content-end">
                                                <a href="{{ route('ratti.carat.edit', $row->id) }}" wire:navigate class="avatar-text avatar-md">
                                                    <i class="feather feather-edit-3"></i>
                                                </a>
                                                <a href="javascript:void(0)" wire:click.prevent="delete({{ $row->id }})" class="avatar-text avatar-md">
                                                    <i class="feather feather-trash-2"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">No Data found.</td>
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

@push('scripts')
<script>

</script>
@endpush
