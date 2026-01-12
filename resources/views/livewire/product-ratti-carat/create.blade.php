<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Create Ratti Carat</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('ratti.carat') }}" wire:navigate>Ratti Carat List</a>
                </li>
                <li class="breadcrumb-item">Create Ratti Carat</li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-4">

                        <form wire:submit.prevent="save">

                            <div class="row g-3">

                                <!-- Customer Email -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Ratti <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control"
                                        wire:model="ratti"
                                        placeholder="Enter Ratti">
                                    @error('ratti') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Carat <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control"
                                        wire:model="carat"
                                        placeholder="Enter carat">
                                    @error('carat') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                                <!-- Delivered Through -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Select Category<span class="text-danger">*</span></label>
                                    <select class="form-select" wire:model="category_id">
                                        <option value="">Select</option>
                                        @foreach($categories as $row)
                                        <option value="{{$row->id}}">{{$row->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                               <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Price <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control"
                                        wire:model="amount"
                                        placeholder="Enter carat">
                                    @error('amount') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>
                                

                                
                            </div>

                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Submit</button>
                                <a href="{{ route('ratti.carat') }}" wire:navigate class="btn btn-danger px-4">Cancel</a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Include once per page/component --}}
{!! $this->tinyMceHelpers() !!}
