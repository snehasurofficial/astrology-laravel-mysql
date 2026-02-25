<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Edit Ratti Carat</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('ratti.carat') }}" wire:navigate>Ratti Carat List</a>
                </li>
                <li class="breadcrumb-item">Edit Ratti Carat</li>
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

                            <div class="row g-3 align-items-end">

                                <!-- Ratti to Carat -->
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Ratti <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                        class="form-control"
                                        wire:model="ratti"
                                        placeholder="Enter Ratti"
                                        step="0.01">
                                    @error('ratti') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                                <div class="col-md-1 text-center fw-bold fs-4">
                                    =
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Carat <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                        class="form-control"
                                        wire:model="caratFromRatti"
                                        placeholder="Carat Value"
                                        step="0.01" readonly>
                                </div>

                                <!-- Carat to Ratti -->
                                <div class="col-md-4 mt-4">
                                    <label class="form-label fw-semibold">
                                        Carat <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                        class="form-control"
                                        wire:model="carat"
                                        placeholder="Enter Carat"
                                        step="0.01">
                                    @error('carat') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                                <div class="col-md-1 text-center fw-bold fs-4 mt-4">
                                    =
                                </div>

                                <div class="col-md-4 mt-4">
                                    <label class="form-label fw-semibold">
                                        Ratti <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                        class="form-control"
                                        wire:model="rattiFromCarat"
                                        placeholder="Ratti Value"
                                        step="0.01" readonly>
                                </div>


                                <!-- Category -->
                                {{-- <div class="col-md-4">
                                    <label class="form-label fw-semibold">

                                    </label>
                                    <select class="form-select" wire:model="category_id">

                                        <option value="1" selected>1 Ratti</option>
                                    </select>
                                    @error('category_id') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div> --}}

                                <!-- Price -->
                                {{-- <div class="col-md-5">
                                    <label class="form-label fw-semibold">
                                        Price <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                        class="form-control"
                                        wire:model="amount"
                                        placeholder="Enter Price">
                                    @error('amount') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div> --}}

                            </div>

                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Update</button>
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
