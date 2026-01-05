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
                    <img src="{{ $course->cover_url ?? 'https://via.placeholder.com/260x140' }}"
                        class="img-fluid rounded mb-3">
                    <h6 class="fw-semibold">{{ $course->title }}</h6>
                    <small class="text-muted d-block mb-2">
                        {{-- Instructor relationship not defined on Course model --}}
                        <span class="text-muted">No instructor</span>
                    </small>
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
                        <span class="text-muted">Lessons</span>
                        <strong>{{ $course->lessons->count() }}</strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Status</span>
                        <span class="badge bg-secondary">{{ ucfirst($course->status) }}</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= RIGHT PANEL ================= --}}
        <div class="col-lg-9">
            <div class="card shadow-sm">
                <div class="card-body">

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
