<div class="card border-0 shadow-sm" wire:ignore.self>

    {{-- ================= STYLES ================= --}}
    <style>
        .lesson-row {
            transition: background-color .15s ease;
        }
        .lesson-row:hover {
            background-color: #f8f9fa;
        }
        .drag-handle {
            cursor: grab;
        }
        .drag-handle:active {
            cursor: grabbing;
        }
        .sortable-ghost {
            background-color: #e9ecef !important;
            opacity: .8;
        }
    </style>

    {{-- ================= HEADER ================= --}}
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="fw-semibold mb-0">Lessons</h5>
        <small class="text-muted">Drag to reorder. Edit inline.</small>
        @if($course->category)
            <div class="mt-2">
                <span class="badge bg-primary">
                    <i class="feather-tag me-1"></i>
                    {{ $course->category->name }}
                </span>
            </div>
        @endif
    </div>

    <div class="card-body p-0">

        {{-- ================= CREATE LESSON ================= --}}
        <div class="p-4 border-bottom">
            <livewire:course-management.lessons.create-lesson
                :course="$course"
                :key="'create-'.$course->id" />
        </div>

        {{-- ================= LESSONS ================= --}}
        <div id="lessons-wrapper">

            {{-- ================= TOPIC LESSONS ================= --}}
            @foreach($topics as $topic)
                <div class="px-4 pt-4">

                    {{-- Topic Header --}}
                    <div class="mb-2">
                        <h6 class="fw-semibold mb-0">{{ $topic->title }}</h6>
                        @if($topic->description)
                            <small class="text-muted">{{ $topic->description }}</small>
                        @endif
                    </div>

                    {{-- Lesson List --}}
                    <ul class="list-unstyled mb-4"
                        wire:sortable="updateLessonOrder"
                        wire:sortable-group="{{ $topic->id }}">

                        @foreach($topic->lessons as $lesson)
                            <li class="lesson-row d-flex align-items-center gap-3 px-2 py-2 border rounded mb-2"
                                wire:sortable.item="{{ $lesson->id }}"
                                wire:key="lesson-{{ $lesson->id }}">

                                {{-- Drag --}}
                                <span wire:sortable.handle
                                      class="drag-handle text-muted">
                                    <i class="feather-menu"></i>
                                </span>

                                {{-- Position --}}
                                <span class="text-muted small">
                                    {{ $lesson->position }}.
                                </span>

                                {{-- Title --}}
                                <div class="flex-grow-1">
                                    <input type="text"
                                           class="form-control form-control-sm"
                                           wire:model.defer="lessons.{{ $lesson->id }}.title">
                                </div>

                                {{-- Type --}}
                                <div style="width:120px">
                                    <select class="form-select form-select-sm"
                                            wire:model.live="lessons.{{ $lesson->id }}.type">
                                        <option value="vimeo">Vimeo</option>
                                        <option value="text">Text</option>
                                        <option value="file">File</option>
                                    </select>
                                </div>

                                {{-- Vimeo ID --}}
                                @if(($lessons[$lesson->id]['type'] ?? $lesson->type) === 'vimeo')
                                    <div style="width:140px">
                                        <input type="text"
                                               class="form-control form-control-sm"
                                               placeholder="Vimeo ID"
                                               wire:model.defer="lessons.{{ $lesson->id }}.vimeo_id">
                                    </div>
                                @endif

                                {{-- Actions --}}
                                <button class="btn btn-sm btn-primary"
                                        wire:click="updateLesson({{ $lesson->id }})">
                                    Save
                                </button>

                                <button class="btn btn-sm btn-link text-danger"
                                        wire:click.prevent="delete({{ $lesson->id }})">
                                    Delete
                                </button>

                            </li>
                        @endforeach
                    </ul>

                </div>
            @endforeach

            {{-- ================= UNTOPICED LESSONS ================= --}}
            @if($untopicedLessons->count())
                <div class="px-4 pb-4">

                    <h6 class="fw-semibold mb-2">Other Lessons</h6>

                    <ul class="list-unstyled"
                        wire:sortable="updateLessonOrder"
                        wire:sortable-group="none">

                        @foreach($untopicedLessons as $lesson)
                            <li class="lesson-row d-flex align-items-center gap-3 px-2 py-2 border rounded mb-2"
                                wire:sortable.item="{{ $lesson->id }}"
                                wire:key="lesson-{{ $lesson->id }}">

                                <span wire:sortable.handle
                                      class="drag-handle text-muted">
                                    <i class="feather-menu"></i>
                                </span>

                                <span class="text-muted small">
                                    {{ $lesson->position }}.
                                </span>

                                <div class="flex-grow-1">
                                    <input type="text"
                                           class="form-control form-control-sm"
                                           wire:model.defer="lessons.{{ $lesson->id }}.title">
                                </div>

                                <div style="width:120px">
                                    <select class="form-select form-select-sm"
                                            wire:model.live="lessons.{{ $lesson->id }}.type">
                                        <option value="vimeo">Vimeo</option>
                                        <option value="text">Text</option>
                                        <option value="file">File</option>
                                    </select>
                                </div>

                                @if(($lessons[$lesson->id]['type'] ?? $lesson->type) === 'vimeo')
                                    <div style="width:140px">
                                        <input type="text"
                                               class="form-control form-control-sm"
                                               placeholder="Vimeo ID"
                                               wire:model.defer="lessons.{{ $lesson->id }}.vimeo_id">
                                    </div>
                                @endif

                                <button class="btn btn-sm btn-primary"
                                        wire:click="updateLesson({{ $lesson->id }})">
                                    Save
                                </button>

                                <button class="btn btn-sm btn-link text-danger"
                                        wire:click.prevent="delete({{ $lesson->id }})">
                                    Delete
                                </button>

                            </li>
                        @endforeach
                    </ul>

                </div>
            @endif

        </div>
    </div>
</div>
