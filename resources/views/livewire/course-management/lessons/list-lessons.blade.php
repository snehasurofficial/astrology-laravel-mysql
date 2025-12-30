<div>
    <h3>Lessons</h3>

    <div>
        <livewire:course-management.lessons.create-lesson :course="$course" :key="$course->id" />
    </div>

    <div id="lessons-wrapper">
        @foreach($topics as $topic)
            <div class="mb-3">
                <h5 class="fw-bold">{{ $topic->title }}</h5>
                @if($topic->description)
                    <p class="text-muted small">{{ $topic->description }}</p>
                @endif
                <ul class="list-group">
                    @foreach($topic->lessons as $lesson)
                        <li class="list-group-item d-flex justify-content-between align-items-center" data-id="{{ $lesson->id }}">
                            <div>
                                <i class="feather-menu me-2" style="cursor:grab"></i>
                                <strong>{{ $lesson->position }}.</strong> {{ $lesson->title }} <small class="text-muted">({{ $lesson->type }})</small>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <a href="#" wire:click.prevent="delete({{ $lesson->id }})" class="text-danger">Delete</a>
                                <livewire:course-management.lessons.edit-lesson :lesson="$lesson" :key="'lesson-'.$lesson->id" />
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
        @if($untopicedLessons->count())
            <div class="mb-3">
                <h5 class="fw-bold">Other Lessons</h5>
                <ul class="list-group">
                    @foreach($untopicedLessons as $lesson)
                        <li class="list-group-item d-flex justify-content-between align-items-center" data-id="{{ $lesson->id }}">
                            <div>
                                <i class="feather-menu me-2" style="cursor:grab"></i>
                                <strong>{{ $lesson->position }}.</strong> {{ $lesson->title }} <small class="text-muted">({{ $lesson->type }})</small>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <a href="#" wire:click.prevent="delete({{ $lesson->id }})" class="text-danger">Delete</a>
                                <livewire:course-management.lessons.edit-lesson :lesson="$lesson" :key="'lesson-'.$lesson->id" />
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.getElementById('lessons-list');
            if (!el) return;

            const sortable = Sortable.create(el, {
                handle: '.feather-menu',
                animation: 150,
                onEnd: function (evt) {
                    const order = Array.from(el.querySelectorAll('li')).map(li => li.dataset.id);

                    fetch("{{ route('instructor.courses.lessons.reorder', ['course' => $course->id]) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ order })
                    }).then(res => res.json()).then(data => {
                        if (data.status === 'ok') {
                            Livewire.emit('lessonsReordered');
                        }
                    }).catch(err => console.error(err));
                }
            });
        });
    </script>
</div>
