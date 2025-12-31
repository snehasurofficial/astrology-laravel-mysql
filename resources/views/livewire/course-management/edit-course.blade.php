<div class="nxl-content">

    {{-- ================= PAGE HEADER ================= --}}
    <div class="page-header mb-4 border-bottom pb-3">
        <div class="page-header-left d-flex align-items-center gap-3">
            <div class="page-header-title">
                <h5 class="fw-bold mb-0">
                    {{ $course->title ?: 'Untitled Course' }}
                </h5>
                <small class="text-muted">Course Editor</small>
            </div>

            <ul class="breadcrumb mb-0 small">
                <li class="breadcrumb-item">
                    <a href="/" class="text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('courses.index') }}" class="text-decoration-none">Courses</a>
                </li>
                <li class="breadcrumb-item active">Edit</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto d-flex align-items-center gap-2">
            <a href="{{ route('public.courses.show', $course) }}"
               target="_blank"
               class="btn btn-light border">
                <i class="feather-eye me-1"></i> Preview
            </a>

            <button wire:click.prevent="openPublishModal({{ $course->id }})"
                    class="btn btn-{{ $course->status === 'published' ? 'success' : 'warning' }}">
                <i class="feather-upload me-1"></i>
                {{ ucfirst($course->status) }}
            </button>

            <a href="{{ route('courses.index') }}"
               class="btn btn-outline-primary">
                Back
            </a>
        </div>
    </div>

    {{-- ================= MAIN CONTENT ================= --}}
    <div class="main-content">
        <div class="row gx-4">

            {{-- ================= LEFT PANEL ================= --}}
            <div class="col-lg-3">

                {{-- Course Summary --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">

                        <div class="position-relative mb-3">
                            <img src="{{ $course->cover_url ?? 'https://via.placeholder.com/260x140?text=Course+Cover' }}"
                                 class="img-fluid rounded w-100"
                                 alt="Course cover">

                            <button class="btn btn-sm btn-dark position-absolute bottom-0 end-0 m-2"
                                    onclick="document.getElementById('cover-upload').click()">
                                <i class="feather-edit"></i>
                            </button>
                        </div>


                           <input type="file"
                               wire:model="cover"
                               id="cover-upload"
                               accept="image/*"
                               hidden>
                           @error('cover')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                           @enderror

                        @if($cover)
                            <div class="border rounded p-2 mb-3">
                                <img src="{{ $cover->temporaryUrl() }}"
                                     class="img-fluid rounded mb-1"
                                     style="max-height:120px">
                                <small class="text-muted d-block">
                                    New cover selected
                                </small>
                            </div>
                        @endif

                        <h6 class="fw-semibold mb-0">
                            {{ $course->title }}
                        </h6>
                        <small class="text-muted d-block mb-3">
                            Instructor: {{ $course->instructor?->name ?? '—' }}
                        </small>

                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary"
                                    wire:click.prevent="openPreviewModal({{ $course->id }})">
                                Quick Preview
                            </button>
                            <a href="{{ route('public.courses.show', $course) }}"
                               target="_blank"
                               class="btn btn-outline-secondary">
                                Public Page
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Course Overview --}}
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3">Course Overview</h6>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Price</span>
                            <strong>₹{{ number_format($course->price, 2) }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Lessons</span>
                            <strong>{{ $course->lessons->count() }}</strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Status</span>
                            <span class="badge bg-{{ $course->status === 'published' ? 'success' : 'secondary' }}">
                                {{ ucfirst($course->status) }}
                            </span>
                        </div>

                        @if($course->status !== 'published')
                            <div class="alert alert-warning small mt-3 mb-0">
                                Complete all sections before publishing.
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- ================= RIGHT PANEL ================= --}}
            <div class="col-lg-9">

                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        {{-- Tabs --}}
                        <ul class="nav nav-tabs nav-tabs-bordered mb-4">
                            @foreach(['details','curriculum','pricing','settings'] as $tab)
                                <li class="nav-item">
                                    <a class="nav-link {{ $activeTab === $tab ? 'active fw-semibold' : '' }}"
                                       wire:click.prevent="setTab('{{ $tab }}')">
                                        {{ ucfirst($tab) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        {{-- ================= DETAILS TAB ================= --}}
                        @if($activeTab === 'details')
                        <form wire:submit.prevent="save">

                            <div class="row mb-3">
                                <label class="col-md-2 col-form-label fw-semibold">Category</label>
                                <div class="col-md-10">
                                    <select class="form-select" wire:model.defer="course_category_id">
                                        <option value="">Select category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('course_category_id')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-2 col-form-label fw-semibold">Title</label>
                                <div class="col-md-10">
                                     <input type="text"
                                         class="form-control form-control-lg"
                                         wire:model.defer="title">
                                     @error('title')
                                         <div class="text-danger small mt-1">{{ $message }}</div>
                                     @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-2 col-form-label fw-semibold">Summary</label>
                                <div class="col-md-10">
                                    <textarea class="form-control"
                                              rows="5"
                                              wire:model.defer="summary"></textarea>
                                    @error('summary')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        Short description shown on course listing
                                    </small>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label class="col-md-2 col-form-label fw-semibold">Price</label>
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                             <input type="number"
                                                 class="form-control"
                                                 wire:model.defer="price">
                                             @error('price')
                                              <div class="text-danger small mt-1">{{ $message }}</div>
                                             @enderror
                                    </div>
                                </div>

                                <label class="col-md-2 col-form-label fw-semibold">Status</label>
                                <div class="col-md-4">
                                    <select class="form-select"
                                            wire:model.defer="status">
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                    </select>
                                    @error('status')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Sticky Save --}}
                            <div class="position-sticky bottom-0 bg-white pt-3 border-top text-end">
                                <button type="submit"
                                        class="btn btn-primary px-5"
                                        wire:loading.attr="disabled">
                                    <i class="feather-save me-1"></i>
                                    Save Changes
                                </button>
                            </div>

                        </form>
                        @endif

                        {{-- ================= CURRICULUM TAB ================= --}}
                        @if($activeTab === 'curriculum')
                            <h6 class="fw-semibold mb-1">Curriculum Builder</h6>
                            <p class="text-muted mb-3">
                                Drag & reorder lessons. Add videos and quizzes.
                            </p>

                            <livewire:course-management.lessons.list-lessons
                                :course="$course"
                                :key="'lessons-'.$course->id" />
                        @endif

                        {{-- ================= PRICING TAB ================= --}}
                        @if($activeTab === 'pricing')
                            <h6 class="fw-semibold mb-2">Pricing & Monetization</h6>
                            <p class="text-muted mb-4">
                                Set pricing, discounts and tax rules.
                            </p>

                            <div class="row">
                                <label class="col-md-3 col-form-label fw-semibold">Base Price</label>
                                <div class="col-md-3">
                                    <input type="number"
                                           class="form-control"
                                           wire:model.defer="price">
                                </div>
                            </div>
                        @endif

                        {{-- ================= SETTINGS TAB ================= --}}
                        @if($activeTab === 'settings')
                            <h6 class="fw-semibold mb-2">Access Control</h6>
                            <p class="text-muted mb-4">
                                Control who can access this course.
                            </p>

                            <div class="row">
                                <label class="col-md-3 col-form-label fw-semibold">Access</label>
                                <div class="col-md-9">
                                    <select class="form-select">
                                        <option>Open</option>
                                        <option>Enrolled only</option>
                                    </select>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- ================= PUBLISH MODAL ================= --}}
<div class="modal fade"
     id="previewModal"
     tabindex="-1"
     aria-hidden="true"
     data-bs-backdrop="static"
     data-bs-keyboard="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content preview-modal-content">

            {{-- Header --}}
            <div class="modal-header px-4 py-3">
                <div>
                    <h5 class="modal-title fw-semibold mb-0">
                        Course Preview
                    </h5>
                    <small class="text-muted">
                        Public-facing preview
                    </small>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            {{-- Body --}}
            <div class="modal-body px-4 py-4">

                {{-- Course Info --}}
                <div class="mb-4">
                    <h4 class="fw-bold mb-1">
                        {{ $course->title }}
                    </h4>

                    @if($course->summary)
                        <p class="text-muted mb-0">
                            {{ $course->summary }}
                        </p>
                    @endif
                </div>

                <hr class="my-4">

                {{-- Lessons --}}
                <div>
                    <h6 class="fw-semibold mb-3">
                        Lessons
                    </h6>

                    <div class="d-flex flex-column gap-2">

                        @foreach($course->lessons as $lesson)
                            <div class="lesson-preview-row d-flex align-items-center justify-content-between px-3 py-2">

                                {{-- Lesson Info --}}
                                <div class="d-flex align-items-center gap-3">
                                    <span class="text-muted small">
                                        {{ $lesson->position }}.
                                    </span>

                                    <div>
                                        <div class="fw-medium">
                                            {{ $lesson->title }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ ucfirst($lesson->type) }} lesson
                                        </div>
                                    </div>
                                </div>

                                {{-- Action --}}
                                @if($lesson->vimeo_id)
                                    <a href="https://player.vimeo.com/video/{{ $lesson->vimeo_id }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        Watch
                                    </a>
                                @endif

                            </div>
                        @endforeach

                    </div>
                </div>

            </div>

            {{-- Footer --}}
            <div class="modal-footer px-4 py-3">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>

    {{-- Livewire hooks for modals --}}
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('open-publish-modal', () => {
                const modal = new bootstrap.Modal(document.getElementById('publishModal'));
                modal.show();
            });
            Livewire.on('close-publish-modal', () => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('publishModal'));
                if (modal) modal.hide();
            });
            Livewire.on('open-preview-modal', () => {
                const modal = new bootstrap.Modal(document.getElementById('previewModal'));
                modal.show();
            });
        });
    </script>

{{-- ================= PREVIEW MODAL ================= --}}
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            {{-- Header --}}
            <div class="modal-header bg-light">
                <div>
                    <h5 class="modal-title fw-semibold mb-1" id="previewModalLabel">Course Preview</h5>
                    <small class="text-muted d-block">Public-facing view</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Body --}}
            <div class="modal-body p-4 bg-white">

                {{-- Course Info --}}
                <div class="mb-4">
                    <h4 class="fw-bold mb-2">{{ $course->title }}</h4>
                    @if($course->summary)
                        <p class="text-muted mb-0 lead">
                            {{ $course->summary }}
                        </p>
                    @endif
                </div>

                <hr class="my-4">

                {{-- Lessons --}}
                <div>
                    <h6 class="fw-semibold mb-3 text-primary">Course Curriculum</h6>

                    @if($course->lessons->count() > 0)
                        <ul class="list-unstyled">
                            @foreach($course->lessons as $lesson)
                                <li class="mb-2">
                                    <div class="d-flex align-items-center justify-content-between p-3 border rounded bg-light">

                                        {{-- Lesson Info --}}
                                        <div class="d-flex align-items-start gap-3 flex-grow-1">
                                            <span class="badge bg-secondary text-white">
                                                {{ $lesson->position }}
                                            </span>

                                            <div class="flex-grow-1">
                                                <div class="fw-medium text-dark mb-1">
                                                    {{ $lesson->title }}
                                                </div>
                                                <div class="text-muted small">
                                                    <i class="bi bi-play-circle me-1"></i>
                                                    {{ ucfirst($lesson->type) }} lesson
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Action --}}
                                        @if($lesson->vimeo_id)
                                            <a href="https://player.vimeo.com/video/{{ $lesson->vimeo_id }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn btn-sm btn-primary text-nowrap ms-2">
                                                <i class="bi bi-play-fill me-1"></i>
                                                Watch
                                            </a>
                                        @endif

                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="alert alert-info" role="alert">
                            <i class="bi bi-info-circle me-2"></i>
                            No lessons added yet.
                        </div>
                    @endif
                </div>

            </div>

            {{-- Footer --}}
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>
                    Close
                </button>
            </div>

        </div>
    </div>
</div>

{{-- Add this CSS to fix any blur issues --}}
<style>
    /* Ensure modal displays properly without blur */
    .modal.show {
        display: block !important;
    }

    .modal-backdrop.show {
        opacity: 0.5;
    }

    /* Prevent body scroll when modal is open */
    body.modal-open {
        overflow: hidden;
    }

    /* Ensure modal content is sharp and clear */
    .modal-content {
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
        transform: translateZ(0);
    }

    /* Remove any transition blur */
    .modal.fade .modal-dialog {
        transition: transform 0.2s ease-out;
        transform: translate(0, -25px);
    }

    .modal.show .modal-dialog {
        transform: translate(0, 0);
    }
</style>

{{-- Modal Trigger Button Example --}}
{{-- Place this where you want to trigger the modal --}}
{{--
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#previewModal">
    <i class="bi bi-eye me-1"></i>
    Preview Course
</button>
--}}


</div>
