<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">{{ $course->title ?: 'Untitled Course' }}</h5>
                <small class="text-muted">Edit Course</small>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
                <li class="breadcrumb-item">Edit</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <a href="{{ route('public.courses.show', $course) }}" target="_blank" class="btn btn-outline-secondary me-2">
                    <i class="feather-eye me-1"></i> Preview
                </a>
                <button wire:click.prevent="openPublishModal({{ $course->id }})" class="btn btn-{{ $course->status == 'published' ? 'success' : 'warning' }} me-2">
                    {{ ucfirst($course->status) }}
                </button>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">Back to list</a>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="row gx-4">
            <!-- Left sidebar -->
            <div class="col-lg-3">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <img src="{{ $course->cover_url ?? 'https://via.placeholder.com/220x120?text=Course+Cover' }}" class="img-fluid rounded mb-3" alt="Course cover">

                            <div class="mb-2">
                                <input type="file" wire:model="cover" accept="image/*" id="cover-upload" style="display:none">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('cover-upload').click()">Change Cover</button>
                                @if($cover)
                                    <div class="mt-2">
                                        <img src="{{ $cover->temporaryUrl() }}" alt="preview" class="img-fluid rounded mb-1" style="max-height:120px;">
                                        <div class="small text-muted">New cover selected: {{ $cover->getClientOriginalName() }}</div>
                                    </div>
                                @endif
                                @error('cover') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>

                        </div>
                        <h6 class="mb-1">{{ $course->title }}</h6>
                        <div class="mb-2"><small class="text-muted">Instructor: {{ $course->instructor?->name ?? '—' }}</small></div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary" wire:click.prevent="openPreviewModal({{ $course->id }})">Quick Preview</button>
                            <a href="{{ route('public.courses.show', $course) }}" target="_blank" class="btn btn-outline-secondary">Public Page</a>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="mb-3">Quick Info</h6>
                        <p class="mb-1"><strong>Price:</strong> ₹{{ number_format($course->price, 2) }}</p>
                        <p class="mb-1"><strong>Lessons:</strong> {{ $course->lessons->count() }}</p>
                        <p class="mb-0"><strong>Status:</strong> <span class="badge bg-{{ $course->status == 'published' ? 'success' : 'secondary' }}">{{ ucfirst($course->status) }}</span></p>
                    </div>
                </div>
            </div>

            <!-- Right content -->
            <div class="col-lg-9">
                <div class="card border-top-0">
                    <div class="card-body">
                        <ul class="nav nav-tabs mb-3">
                            <li class="nav-item"><a href="#" class="nav-link {{ $activeTab == 'details' ? 'active' : '' }}" wire:click.prevent="setTab('details')">Details</a></li>
                            <li class="nav-item"><a href="#" class="nav-link {{ $activeTab == 'curriculum' ? 'active' : '' }}" wire:click.prevent="setTab('curriculum')">Curriculum</a></li>
                            <li class="nav-item"><a href="#" class="nav-link {{ $activeTab == 'pricing' ? 'active' : '' }}" wire:click.prevent="setTab('pricing')">Pricing</a></li>
                            <li class="nav-item"><a href="#" class="nav-link {{ $activeTab == 'settings' ? 'active' : '' }}" wire:click.prevent="setTab('settings')">Settings</a></li>
                        </ul>

                        <div>
                            {{-- DETAILS TAB --}}
                            @if($activeTab == 'details')
                            <form wire:submit.prevent="save">
                                <div class="row mb-3">
                                    <label class="col-md-2 col-form-label fw-semibold">Title</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" wire:model.defer="title">
                                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-md-2 col-form-label fw-semibold">Summary</label>
                                    <div class="col-md-10">
                                        <textarea class="form-control" wire:model.defer="summary" rows="4"></textarea>
                                        @error('summary') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-md-2 col-form-label fw-semibold">Price (INR)</label>
                                    <div class="col-md-4">
                                        <input type="number" step="0.01" class="form-control" wire:model.defer="price">
                                        @error('price') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <label class="col-md-2 col-form-label fw-semibold">Status</label>
                                    <div class="col-md-4">
                                        <select class="form-select" wire:model.defer="status">
                                            <option value="draft">Draft</option>
                                            <option value="published">Published</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                                        Save course
                                    </button>
                                </div>
                            </form>
                            @endif

                            {{-- MODALS --}}

                            <div class="modal fade" id="publishModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Publish course?</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to publish this course? Students will be able to access it.</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="button" class="btn btn-primary" wire:click="publish">Yes, publish</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Course Preview</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <h5>{{ $course->title }}</h5>
                                            <p>{{ $course->summary }}</p>

                                            <hr>

                                            <h6>Lessons</h6>
                                            <ul>
                                                @foreach($course->lessons as $lesson)
                                                    <li>{{ $lesson->title }} @if($lesson->vimeo_id) — <a href="https://player.vimeo.com/video/{{ $lesson->vimeo_id }}" target="_blank">Vimeo</a> @endif</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    window.addEventListener('open-publish-modal', function () {
                                        var modal = new bootstrap.Modal(document.getElementById('publishModal'));
                                        modal.show();
                                    });

                                    window.addEventListener('close-publish-modal', function () {
                                        var modalEl = document.getElementById('publishModal');
                                        var modal = bootstrap.Modal.getInstance(modalEl);
                                        if (modal) modal.hide();
                                    });

                                    window.addEventListener('open-preview-modal', function () {
                                        var modal = new bootstrap.Modal(document.getElementById('previewModal'));
                                        modal.show();
                                    });
                                });
                            </script>

                            {{-- CURRICULUM TAB --}}
                            @if($activeTab == 'curriculum')
                                <div class="mb-3">
                                    <h6>Lessons & Sections</h6>
                                    <p class="text-muted small">Manage course curriculum (drag to reorder).</p>
                                    <livewire:course-management.lessons.list-lessons :course="$course" :key="'lessons-'.$course->id" />
                                </div>
                            @endif

                            {{-- PRICING TAB --}}
                            @if($activeTab == 'pricing')
                                <div>
                                    <h6>Pricing</h6>
                                    <p class="text-muted">Set course price, coupons, and tax settings.</p>
                                    {{-- Placeholder: extend with coupon integration --}}
                                    <div class="row">
                                        <label class="col-md-3 col-form-label">Base Price</label>
                                        <div class="col-md-3">
                                            <input type="number" class="form-control" wire:model.defer="price">
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- SETTINGS TAB --}}
                            @if($activeTab == 'settings')
                                <div>
                                    <h6>Settings</h6>
                                    <p class="text-muted">Configure access, video restrictions, and metadata.</p>
                                    <div class="row mb-3">
                                        <label class="col-md-3 col-form-label">Access</label>
                                        <div class="col-md-9">
                                            <select class="form-select">
                                                <option>Open</option>
                                                <option>Enrolled only</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>