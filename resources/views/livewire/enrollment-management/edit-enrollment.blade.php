<div class="nxl-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Edit Enrollment</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('enrollments.index') }}" wire:navigate>Enrollments</a></li>
                <li class="breadcrumb-item">Edit</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('enrollments.index') }}" class="btn btn-light-brand" wire:navigate>
                        <i class="feather-arrow-left me-2"></i>
                        <span>Back to List</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Header -->

    <div class="main-content">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <h5 class="card-title">Edit Enrollment Details</h5>
                    </div>

                    <div class="card-body">
                        <form wire:submit.prevent="update">
                            <div class="row g-4">
                                <!-- Student Selection -->
                                <div class="col-md-12">
                                    <label class="form-label">Student <span class="text-danger">*</span></label>
                                    <select wire:model="user_id" class="form-select @error('user_id') is-invalid @enderror">
                                        <option value="">Select Student</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->full_name }} ({{ $user->email }})</option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Course Selection -->
                                <div class="col-md-12">
                                    <label class="form-label">Course <span class="text-danger">*</span></label>
                                    <select wire:model="course_id" class="form-select @error('course_id') is-invalid @enderror">
                                        <option value="">Select Course</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}">{{ $course->title }} @if($course->category) - {{ $course->category->name }} @endif</option>
                                        @endforeach
                                    </select>
                                    @error('course_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="col-md-6">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select wire:model="status" class="form-select @error('status') is-invalid @enderror">
                                        <option value="active">Active</option>
                                        <option value="completed">Completed</option>
                                        <option value="suspended">Suspended</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Purchased Date -->
                                <div class="col-md-6">
                                    <label class="form-label">Enrollment Date</label>
                                    <input wire:model="purchased_at" type="datetime-local" class="form-control @error('purchased_at') is-invalid @enderror">
                                    @error('purchased_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Info Alert -->
                                <div class="col-12">
                                    <div class="alert alert-soft-warning d-flex align-items-center">
                                        <i class="feather-alert-triangle fs-4 me-3"></i>
                                        <div>
                                            <p class="mb-0 fw-medium">Warning:</p>
                                            <p class="mb-0 fs-12">Changing the student or course may affect the enrollment history and progress tracking.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Enrollment Info -->
                                <div class="col-12">
                                    <div class="card bg-soft-secondary">
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <p class="mb-1 text-muted fs-12">Enrollment ID</p>
                                                    <p class="mb-0 fw-semibold">#{{ $enrollment->id }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="mb-1 text-muted fs-12">Created At</p>
                                                    <p class="mb-0 fw-semibold">{{ $enrollment->created_at->format('M d, Y H:i') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="{{ route('enrollments.index') }}" class="btn btn-light" wire:navigate>Cancel</a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="feather-save me-2"></i>
                                            Update Enrollment
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    @endif

    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error') }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    @endif
</script>
@endpush
