<div class="nxl-content">

    {{-- ================= PAGE STYLES ================= --}}
    <style>
        /* ABSOLUTE FORCE REMOVE BLUR/FILTER/GRAY ON MODAL */
        .modal-backdrop,
        .modal-backdrop.show,
        body.modal-open,
        body.modal-open *:not(.modal):not(.modal *) {
            filter: none !important;
            -webkit-filter: none !important;
            backdrop-filter: none !important;
            opacity: 1 !important;
            grayscale: 0 !important;
        }

        /* FORCE REMOVE BLUR/FILTER ON MODAL */
        .modal-backdrop,
        .modal-backdrop.show,
        body.modal-open {
            filter: none !important;
            -webkit-filter: none !important;
            backdrop-filter: none !important;
        }

        body.modal-open {
            overflow: hidden !important;
        }

        .course-builder {
            background: #f8f9fb;
            padding: 16px;
            border-radius: 8px;
        }

        .topic-card {
            background: #fff;
            border: 1px solid #e4e6ef;
            border-radius: 6px;
            overflow: hidden;
        }

        .topic-header {
            padding: 12px 16px;
            background: #f5f7fa;
            border-bottom: 1px solid #e4e6ef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        .topic-body {
            padding: 12px 16px;
        }

        .lesson-row {
            background: #fff;
            border: 1px solid #e4e6ef;
            border-radius: 5px;
            padding: 8px 12px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .icon-btn {
            background: transparent;
            border: none;
            color: #6c757d;
        }

        .icon-btn:hover {
            color: #000;
        }

        .add-items {
            display: flex;
            gap: 8px;
            padding-top: 10px;
            margin-top: 10px;
            border-top: 1px dashed #ddd;
        }

        /* MODAL FIX */
        .modal-backdrop.show {
            opacity: 0.5 !important;
            backdrop-filter: none !important;
        }

        .modal {
            z-index: 1060 !important;
        }

        .modal-content {
            box-shadow: 0 0 32px rgba(0, 0, 0, 0.18) !important;
            border-radius: 10px !important;
        }
    </style>

    {{-- ================= PAGE HEADER ================= --}}
    <div class="page-header mb-4 border-bottom pb-3 d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <h5 class="fw-bold mb-0">{{ $course->title ?: 'Untitled Course' }}</h5>
            <small class="text-muted">Course Editor</small>

            <nav aria-label="breadcrumb" class="mt-1">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('public.courses.show', $course) }}" target="_blank" class="btn btn-outline-secondary">
                <i class="feather-eye me-1"></i> Preview
            </a>

            <span class="btn btn-warning disabled">
                {{ ucfirst($course->status) }}
            </span>

            <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">Back</a>
        </div>
    </div>
  <div class="main-content">
    {{-- ================= MAIN CONTENT ================= --}}
    <div class="row g-4">

        {{-- ================= LEFT PANEL ================= --}}
        <div class="col-lg-3">

            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <div id="course-image-dropzone" class="border rounded p-2 mb-3 bg-light position-relative" style="cursor:pointer; min-height: 140px;">
                        <input type="file" id="course-image-input" class="d-none" accept="image/*" wire:model="cover">
                        <div class="position-absolute top-50 start-50 translate-middle w-100" style="z-index:2;" wire:loading wire:target="cover">
                            <div class="placeholder-glow">
                                <div class="bg-secondary bg-opacity-25 rounded w-100" style="height:120px;"></div>
                            </div>
                        </div>
                        <img id="course-image-preview" class="img-fluid rounded mb-2 @if(!$course->cover_url) d-none @endif" style="max-height:120px; max-width:100%; object-fit:contain; z-index:1;" src="{{ $course->cover_url ?? '' }}" />
                        <div id="upload-placeholder" class="text-muted position-absolute top-50 start-50 translate-middle w-100 @if($course->cover_url) d-none @endif" style="pointer-events:none; z-index:3;">
                            <i class="feather-image" style="font-size:2rem;"></i><br>
                            <span>Drag & drop or click to upload</span>
                        </div>
                        @error('cover')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const dropZone = document.getElementById('course-image-dropzone');
                            const fileInput = document.getElementById('course-image-input');
                            const preview = document.getElementById('course-image-preview');
                            const placeholder = document.getElementById('upload-placeholder');
                            if (!dropZone || !fileInput || !preview) return;
                            dropZone.addEventListener('click', () => fileInput.click());
                            dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('dragover'); });
                            dropZone.addEventListener('dragleave', (e) => { e.preventDefault(); dropZone.classList.remove('dragover'); });
                            dropZone.addEventListener('drop', (e) => {
                                e.preventDefault(); dropZone.classList.remove('dragover');
                                if (e.dataTransfer.files.length) {
                                    fileInput.files = e.dataTransfer.files;
                                    fileInput.dispatchEvent(new Event('change'));
                                }
                            });
                            fileInput.addEventListener('change', (e) => {
                                if (fileInput.files && fileInput.files[0]) {
                                    const reader = new FileReader();
                                    reader.onload = (ev) => {
                                        preview.src = ev.target.result;
                                        preview.classList.remove('d-none');
                                        if (placeholder) placeholder.classList.add('d-none');
                                    };
                                    reader.readAsDataURL(fileInput.files[0]);
                                }
                            });
                        });
                        </script>
                    </div>
                    <h6 class="fw-semibold">{{ $course->title }}</h6>
                    
                    @if(!empty($instructor_ids))
                        <div class="mb-3">
                            <small class="text-muted d-block mb-2">
                                <i class="feather-users me-1"></i> Instructors ({{ count($instructor_ids) }})
                            </small>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($instructor_ids as $instructorId)
                                    @php
                                        $instructor = $instructors->firstWhere('id', $instructorId);
                                    @endphp
                                    @if($instructor)
                                        <div class="d-flex align-items-center bg-light rounded px-2 py-1">
                                            <div class="avatar-text avatar-sm bg-soft-primary text-primary me-2" style="width: 24px; height: 24px; font-size: 10px; line-height: 24px; border-radius: 50%; text-align: center;">
                                                {{ strtoupper(substr($instructor->first_name, 0, 1)) }}{{ strtoupper(substr($instructor->last_name, 0, 1)) }}
                                            </div>
                                            <small class="text-dark">{{ $instructor->full_name }}</small>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @else
                        <small class="text-muted d-block mb-3">
                            <i class="feather-user-x me-1"></i> No instructors assigned
                        </small>
                    @endif
                    
                    <button class="btn btn-outline-primary btn-sm w-100">Quick Preview</button>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Course Overview</h6>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Price</span>
                        <strong>₹{{ number_format($course->price, 2) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Topics</span>
                        <strong>{{ $course->topics->count() }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Lessons</span>
                        <strong>{{ $course->lessons->count() }}</strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Status</span>
                        <span class="badge {{ $course->status === 'published' ? 'bg-success' : 'bg-warning' }}">{{ ucfirst($course->status) }}</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= RIGHT PANEL ================= --}}
        <div class="col-lg-9">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <ul class="nav nav-tabs mb-4" id="editCourseTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link @if($activeTab==='form') active @endif" wire:click="$set('activeTab', 'form')" type="button" role="tab">Course Form</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link @if($activeTab==='instructors') active @endif" wire:click="$set('activeTab', 'instructors')" type="button" role="tab">Instructors</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link @if($activeTab==='builder') active @endif" wire:click="$set('activeTab', 'builder')" type="button" role="tab">Course Builder</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="editCourseTabsContent">
                        <div class="tab-pane fade @if($activeTab==='form') show active @endif" id="formTabPane" role="tabpanel">


                            <form wire:submit.prevent="save">
                                {{-- ...existing form fields (copy from above, unchanged)... --}}
                                <div class="row mb-4">
                                    <label class="col-lg-4 col-form-label fw-semibold">Category <span class="text-danger">*</span></label>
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
                                <div class="row mb-4">
                                    <label class="col-lg-4 col-form-label fw-semibold">Title <span class="text-danger">*</span></label>
                                    <div class="col-lg-8">
                                        <input type="text" class="form-control" wire:model.defer="title" placeholder="Enter course title">
                                        @error('title')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label class="col-lg-4 col-form-label fw-semibold">Summary</label>
                                    <div class="col-lg-8">
                                        <div x-data
                                            wire:ignore
                                            x-init="initTinyMCE($wire, 'summary-editor', 'summary')">
                                            <textarea id="summary-editor">{!! $summary !!}</textarea>
                                        </div>
                                        @error('summary')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label class="col-lg-4 col-form-label fw-semibold">Price (INR)</label>
                                    <div class="col-lg-8">
                                        <div class="input-group">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" step="0.01" class="form-control" wire:model.defer="price" placeholder="0.00">
                                        </div>
                                        @error('price')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label class="col-lg-4 col-form-label fw-semibold">Maximum Students</label>
                                    <div class="col-lg-8">
                                        <input type="number" min="1" class="form-control" wire:model.defer="max_students" placeholder="Unlimited">
                                        @error('max_students')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label class="col-lg-4 col-form-label fw-semibold">Difficulty Level <span class="text-danger">*</span></label>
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
                                <div class="row mb-4">
                                    <label class="col-lg-4 col-form-label fw-semibold">Enrollment Expiration (Days)</label>
                                    <div class="col-lg-8">
                                        <input type="number" min="1" class="form-control" wire:model.defer="enrollment_expiration" placeholder="Number of days">
                                        @error('enrollment_expiration')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                        <small class="text-muted">Number of days after enrollment before access expires (leave empty for no expiration)</small>
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label class="col-lg-4 col-form-label fw-semibold">Public Course</label>
                                    <div class="col-lg-8 d-flex align-items-center gap-2">
                                        <input type="checkbox" wire:model.defer="is_public" id="is_public">
                                        <label for="is_public" class="mb-0">Visible to everyone</label>
                                        @error('is_public')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label class="col-lg-4 col-form-label fw-semibold">Q&amp;A Enabled</label>
                                    <div class="col-lg-8 d-flex align-items-center gap-2">
                                        <input type="checkbox" wire:model.defer="enable_qa" id="enable_qa">
                                        <label for="enable_qa" class="mb-0">Allow students to ask questions</label>
                                        @error('enable_qa')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label class="col-lg-4 col-form-label fw-semibold">Total Course Duration</label>
                                    <div class="col-lg-8">
                                        <input type="text" class="form-control" wire:model.defer="total_duration" placeholder="e.g. 10h 30m">
                                        @error('total_duration')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label class="col-lg-4 col-form-label fw-semibold">Status</label>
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
                                <div class="d-flex justify-content-end pt-3 border-top gap-2">
                                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="save">
                                            <i class="feather-check me-1"></i>
                                            Save Changes
                                        </span>
                                        <span wire:loading wire:target="save">
                                            <span class="spinner-border spinner-border-sm me-1"></span>
                                            Saving...
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Instructors Tab -->
                        <div class="tab-pane fade @if($activeTab==='instructors') show active @endif" id="instructorsTabPane" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="border rounded p-4" style="min-height: 300px; background: #f8f9fa;">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="fw-semibold mb-0">Course Instructors</h6>
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editInstructorModal" wire:click="openInstructorModal">
                                                <i class="feather-user-plus me-2"></i>Add Instructor
                                            </button>
                                        </div>
                                        
                                        @if(!empty($instructor_ids))
                                            <div class="row g-3">
                                                @foreach($instructor_ids as $instructorId)
                                                    @php
                                                        $instructor = $instructors->firstWhere('id', $instructorId);
                                                    @endphp
                                                    @if($instructor)
                                                    <div class="col-md-6">
                                                        <div class="d-flex align-items-center border rounded p-3 bg-white h-100">
                                                            <div class="avatar-text avatar-lg bg-soft-primary text-primary me-3">
                                                                {{ strtoupper(substr($instructor->first_name, 0, 1)) }}{{ strtoupper(substr($instructor->last_name, 0, 1)) }}
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1">{{ $instructor->full_name }}</h6>
                                                                <small class="text-muted d-block">{{ $instructor->email }}</small>
                                                                @if($instructor->user_code)
                                                                <span class="badge bg-soft-primary text-primary mt-1">{{ $instructor->user_code }}</span>
                                                                @endif
                                                            </div>
                                                            <button type="button" class="btn btn-sm btn-outline-danger ms-2" wire:click="removeInstructor({{ $instructorId }})">
                                                                <i class="feather-x"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-center text-muted py-5">
                                                <i class="feather-users" style="font-size: 3rem; opacity: 0.3;"></i>
                                                <p class="mb-0 mt-3">No instructors assigned to this course</p>
                                                <small class="text-muted">Click "Add Instructor" to assign instructors</small>
                                            </div>
                                        @endif
                                        
                                        @error('instructor_ids')
                                            <div class="alert alert-danger mt-3" role="alert">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Add Instructor Modal -->
                        <div class="modal fade" id="editInstructorModal" tabindex="-1" wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Select Instructors</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="list-group">
                                            @foreach($instructors as $instructor)
                                                <label class="list-group-item list-group-item-action d-flex align-items-center" style="cursor: pointer;">
                                                    <input class="form-check-input me-3" type="checkbox" value="{{ $instructor->id }}" 
                                                           wire:model.defer="selectedInstructors" 
                                                           id="edit_instructor_{{ $instructor->id }}">
                                                    <div class="avatar-text avatar-md bg-soft-primary text-primary me-3">
                                                        {{ strtoupper(substr($instructor->first_name, 0, 1)) }}{{ strtoupper(substr($instructor->last_name, 0, 1)) }}
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-0">{{ $instructor->full_name }}</h6>
                                                        <small class="text-muted">{{ $instructor->email }}</small>
                                                    </div>
                                                    @if(in_array($instructor->id, $instructor_ids))
                                                        <span class="badge bg-success">Already Added</span>
                                                    @endif
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="button" class="btn btn-primary" wire:click="addSelectedInstructors">
                                            <i class="feather-plus me-1"></i> Save
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            document.addEventListener('livewire:init', () => {
                                Livewire.on('close-instructor-modal', () => {
                                    const modal = bootstrap.Modal.getInstance(document.getElementById('editInstructorModal'));
                                    if (modal) modal.hide();
                                });
                            });
                        </script>
                        
                        <div class="tab-pane fade @if($activeTab==='builder') show active @endif" id="builderTabPane" role="tabpanel">
                            <div class="course-builder">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold mb-0">Course Builder</h5>
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#addTopicModal">
                                        <i class="feather-plus me-1"></i> Add Topic
                                    </button>
                                </div>
                        @foreach ($course->topics as $topic)
                            <div class="topic-card mb-3">
                                <div class="topic-header" data-bs-toggle="collapse"
                                    data-bs-target="#topic-{{ $topic->id }}">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="feather-menu"></i>
                                        <strong>{{ $topic->title }}</strong>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <button class="icon-btn" data-bs-toggle="modal" data-bs-target="#editTopicModal-{{ $topic->id }}"><i class="feather-edit"></i></button>
                                        <button class="icon-btn text-danger" onclick="confirmDeletion({{ $topic->id }})" ><i class="feather-trash"></i></button>
                                        <i class="feather-chevron-down"></i>
                                    </div>
                                </div>
                                <div class="collapse show" id="topic-{{ $topic->id }}">
                                    <div class="topic-body">
                                        @foreach ($topic->lessons as $lesson)
                                            <div class="lesson-row">
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="feather-menu"></i>
                                                    <span>{{ $lesson->title }}</span>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <button class="icon-btn" data-bs-toggle="modal"
                                                        data-bs-target="#editLessonModal-{{ $lesson->id }}"><i
                                                            class="feather-edit"></i></button>
                                                    <button class="icon-btn text-danger" onclick="confirmLessonDeletion({{ $lesson->id }})"><i class="feather-trash"></i></button>
                                                </div>
                                            </div>
                                        @endforeach
                                        <div class="add-items">
                                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#addLessonModal-{{ $topic->id }}">
                                                <i class="feather-plus"></i> Lesson
                                            </button>
                                            <button class="btn btn-outline-secondary btn-sm">Quiz</button>
                                            <button class="btn btn-outline-secondary btn-sm">Assignment</button>
                                            <button class="btn btn-outline-info btn-sm ms-auto">Import Quiz</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>

    </div>
    {{-- ================= MODALS (BOTTOM ONLY) ================= --}}

    <div class="modal fade" id="addTopicModal" wire:ignore.self tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-semibold">Add Topic</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <livewire:course-management.topics.create-topic :course="$course" :key="'create-topic-' . $course->id" />
                </div>
            </div>
        </div>
    </div>

    @foreach ($course->topics as $topic)
        <div class="modal fade" id="addLessonModal-{{ $topic->id }}" wire:ignore.self tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title fw-semibold">Add Lesson – {{ $topic->title }}</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <livewire:course-management.lessons.create-lesson :course="$course" :topic="$topic"
                            :key="'create-lesson-' . $course->id . '-' . $topic->id" />
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editTopicModal-{{ $topic->id }}" wire:ignore.self tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title fw-semibold">Edit Topic – {{ $topic->title }}</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <livewire:course-management.topics.edit-topic :course="$course" :topic="$topic" :key="'edit-topic-' . $topic->id" />
                    </div>
                </div>
            </div>
        </div>
        @foreach ($topic->lessons as $lesson)
            <div class="modal fade" id="editLessonModal-{{ $lesson->id }}" wire:ignore.self tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title fw-semibold">Edit Lesson – {{ $lesson->title }}</h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <livewire:course-management.lessons.edit-lesson :course="$course" :topic="$topic"
                                :lesson="$lesson" :key="'edit-lesson-' . $lesson->id" />
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach
  </div>
</div>

@push('scripts')
<script src="{{ asset('js/course-image-upload.js') }}"></script>
@endpush

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('close-modal', ({ modalId }) => {
            const modalEl = document.getElementById(modalId);
            if (!modalEl) return;
            const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            modal.hide();
        });

        // Livewire.on('topic-delete-confirm', (data) => {
        //     Swal.fire({
        //         title: 'Delete Topic?',
        //         text: 'Are you sure you want to delete this topic?',
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonText: 'Yes, delete it!',
        //         cancelButtonText: 'Cancel',
        //         reverseButtons: true
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             Livewire.dispatch('deleteTopicConfirmed', { topicId: data.topicId });
        //         }
        //     });
        // });
    });



    function confirmDeletion(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('deleteTopicConfirmed', { id: id });
            }
        });
    }

    function confirmLessonDeletion(id) {
        Swal.fire({
            title: 'Delete Lesson?',
            text: "Are you sure you want to delete this lesson? This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('deleteLessonConfirmed', { id: id });
            }
        });
    }


</script>

{{-- Include TinyMCE helpers --}}
{!! $this->tinyMceHelpers() !!}
