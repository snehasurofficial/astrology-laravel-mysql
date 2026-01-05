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
                    <div class="card-header bg-white border-bottom">
                        <h6 class="fw-semibold mb-0">Course Details</h6>
                        <small class="text-muted">
                            Provide basic information to create a course
                        </small>
                    </div>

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
                            <!-- Summary -->
                            <div class="row mb-4">
                                <label class="col-lg-4 col-form-label fw-semibold">
                                    Summary
                                </label>
                                <div class="col-lg-8">
                                    <textarea class="form-control"
                                              wire:model.defer="summary"
                                              rows="4"
                                              placeholder="Short description about the course"></textarea>
                                    @error('summary')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>


                            <!-- Price -->
                            <div class="row mb-4">
                                <label class="col-lg-4 col-form-label fw-semibold">
                                    Price (INR)
                                </label>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number"
                                               step="0.01"
                                               class="form-control"
                                               wire:model.defer="price"
                                               placeholder="0.00">
                                    </div>
                                    @error('price')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Maximum Students -->
                            <div class="row mb-4">
                                <label class="col-lg-4 col-form-label fw-semibold">
                                    Maximum Students
                                </label>
                                <div class="col-lg-8">
                                    <input type="number" min="1" class="form-control" wire:model.defer="max_students" placeholder="Unlimited">
                                    @error('max_students')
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

                            <!-- Enrollment Expiration -->
                            <div class="row mb-4">
                                <label class="col-lg-4 col-form-label fw-semibold">
                                    Enrollment Expiration
                                </label>
                                <div class="col-lg-8">
                                    <input type="date" class="form-control" wire:model.defer="enrollment_expiration">
                                    @error('enrollment_expiration')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Public Course -->
                            <div class="row mb-4">
                                <label class="col-lg-4 col-form-label fw-semibold">
                                    Public Course
                                </label>
                                <div class="col-lg-8 d-flex align-items-center gap-2">
                                    <input type="checkbox" wire:model.defer="is_public" id="is_public">
                                    <label for="is_public" class="mb-0">Visible to everyone</label>
                                    @error('is_public')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Q&A Enabled -->
                            <div class="row mb-4">
                                <label class="col-lg-4 col-form-label fw-semibold">
                                    Q&amp;A Enabled
                                </label>
                                <div class="col-lg-8 d-flex align-items-center gap-2">
                                    <input type="checkbox" wire:model.defer="enable_qa" id="enable_qa">
                                    <label for="enable_qa" class="mb-0">Allow students to ask questions</label>
                                    @error('enable_qa')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Total Course Duration -->
                            <div class="row mb-4">
                                <label class="col-lg-4 col-form-label fw-semibold">
                                    Total Course Duration
                                </label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" wire:model.defer="total_duration" placeholder="e.g. 10h 30m">
                                    @error('total_duration')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="row mb-4">
                                <label class="col-lg-4 col-form-label fw-semibold">
                                    Status
                                </label>
                                <div class="col-lg-8">
                                    <select class="form-select" wire:model.defer="status">
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                    </select>
                                    @error('status')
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
