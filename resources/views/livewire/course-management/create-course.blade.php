<div class="nxl-content">

    <!-- Page header -->
    <div class="page-header mb-4">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="fw-bold mb-1">Create Course</h5>
            </div>
            <ul class="breadcrumb mb-0 ms-2">
                <li class="breadcrumb-item">
                    <a href="/" class="text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('courses.index') }}" class="text-decoration-none">Courses</a>
                </li>
                <li class="breadcrumb-item active">Create</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto">
            <a href="{{ route('courses.index') }}"
               wire:navigate
               class="btn btn-outline-primary d-flex align-items-center gap-2">
                <i class="feather-list"></i>
                <span>View My Courses</span>
            </a>
        </div>
    </div>

    <!-- Main content -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-8 mx-auto">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <form wire:submit.prevent="save">

                            <!-- Category -->
                            <div class="row mb-4">
                                <label class="col-lg-4 col-form-label fw-semibold">
                                    Category <span class="text-danger">*</span>
                                </label>
                                <div class="col-lg-8">
                                    <select class="form-select" wire:model.defer="course_category_id">
                                        <option value="">Select category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('course_category_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Title -->
                            <div class="row mb-4">
                                <label class="col-lg-4 col-form-label fw-semibold">
                                    Title <span class="text-danger">*</span>
                                </label>
                                <div class="col-lg-8">
                                    <input type="text"
                                           class="form-control"
                                           wire:model.defer="title"
                                           placeholder="Enter course title">
                                    @error('title')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Difficulty Level -->
                            <div class="row mb-4">
                                <label class="col-lg-4 col-form-label fw-semibold">
                                    Difficulty Level <span class="text-danger">*</span>
                                </label>
                                <div class="col-lg-8">
                                    <select class="form-select" wire:model.defer="difficulty_level">
                                        <option value="">Select level</option>
                                        @foreach($difficultyLevels as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('difficulty_level')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex justify-content-end pt-3 border-top gap-2">
                                <a href="{{ route('courses.index') }}"
                                   wire:navigate
                                   class="btn btn-light">
                                    Cancel
                                </a>

                                <button type="submit"
                                        class="btn btn-primary"
                                        wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="save">
                                        <i class="feather-check me-1"></i>
                                        Create Course
                                    </span>
                                    <span wire:loading wire:target="save">
                                        <span class="spinner-border spinner-border-sm me-1"></span>
                                        Saving...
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

@push('scripts')
<script src="{{ asset('js/course-image-upload.js') }}"></script>
@endpush
