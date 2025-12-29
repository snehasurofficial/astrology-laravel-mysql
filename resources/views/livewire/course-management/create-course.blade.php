<div class="nxl-content">
    <!-- Page header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Create Course</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
                <li class="breadcrumb-item">Create</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                    <a href="{{ route('courses.index') }}" wire:navigate class="btn btn-outline-primary">
                        <i class="feather-list me-2"></i>
                        <span>View My Courses</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-top-0">
                    <div class="card-header">
                        <h6 class="mb-0">Course Details</h6>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="save">

                            <div class="row mb-3">
                                <label class="col-lg-4 col-form-label fw-semibold">Title <span class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" wire:model.defer="title" placeholder="Course title">
                                    @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-lg-4 col-form-label fw-semibold">Summary</label>
                                <div class="col-lg-8">
                                    <textarea class="form-control" wire:model.defer="summary" rows="5" placeholder="Short summary or description"></textarea>
                                    @error('summary') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-lg-4 col-form-label fw-semibold">Price (INR)</label>
                                <div class="col-lg-8">
                                    <input type="number" step="0.01" class="form-control" wire:model.defer="price">
                                    @error('price') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-lg-4 col-form-label fw-semibold">Status</label>
                                <div class="col-lg-8">
                                    <select class="form-select" wire:model.defer="status">
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                    </select>
                                    @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <div class="text-end">
                                <a href="{{ route('courses.index') }}" wire:navigate class="btn btn-secondary me-2">Cancel</a>

                                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="save">Create Course</span>
                                    <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm"></span> Saving...</span>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>