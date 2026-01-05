<div class="card stretch stretch-full">
    <div class="card-body p-4">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-0">Add Lesson</h5>
                <small class="text-muted">Create and organize lesson content</small>
            </div>
        </div>


        <form id="create-lesson-form-{{ $course->id }}" wire:submit.prevent="save">

            <div class="row g-4">
                @if(isset($topic) && $topic)
                    <input type="hidden" wire:model="topic_id" value="{{ $topic->id }}" />
                @else
                    {{-- Topic Selection/Creation UI for global add lesson only --}}
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <label class="form-label fw-semibold">
                                Topic
                                <small class="text-muted">(optional)</small>
                            </label>
                            <select class="form-select mb-3" wire:model="topic_id">
                                <option value="">Select existing topic</option>
                                @foreach ($topics as $topic)
                                    <option value="{{ $topic->id }}">{{ $topic->title }}</option>
                                @endforeach
                            </select>
                            @error('topic_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <div class="border-top pt-3">
                                <label class="form-label fw-semibold">
                                    Or create new topic
                                </label>
                                <input type="text" class="form-control mb-2" wire:model.defer="new_topic_title" placeholder="New topic title">
                                @error('new_topic_title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                <textarea class="form-control" rows="2" wire:model.defer="new_topic_description" placeholder="Topic description (optional)"></textarea>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Lesson Title --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Lesson Title <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control form-control-lg" wire:model.defer="title"
                        placeholder="Enter lesson title">
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Type --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Lesson Type</label>
                    <select class="form-select" wire:model.live="type">
                        <option value="vimeo">Video (Vimeo)</option>
                        <option value="text">Text / Article</option>
                        <option value="file">File / Resource</option>
                    </select>
                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>



                {{-- Dynamic Lesson Type Fields --}}
                @switch($type)
                    @case('vimeo')
                        <div class="col-12">
                            <div class="border rounded p-3 bg-light">
                                <label class="form-label fw-semibold">Vimeo Video URL</label>
                                <input type="text" class="form-control" wire:model.defer="vimeo_id"
                                    placeholder="Enter Vimeo URL (e.g. https://vimeo.com/123456789)">
                                @error('vimeo_id')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        @break
                    @case('file')
                        <div class="col-12">
                            <div class="border rounded p-3 bg-light">
                                <label class="form-label fw-semibold">File Upload (not implemented)</label>
                                <input type="file" class="form-control" disabled>
                                <small class="text-muted">File upload coming soon.</small>
                            </div>
                        </div>
                        @break
                    @case('text')
                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                Lesson Content
                            </label>
                            <textarea class="form-control" rows="5" wire:model.defer="content"
                                placeholder="Write lesson content or notes here"></textarea>
                            @error('content')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        @break
                @endswitch

            </div>

            {{-- Actions --}}
            <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-5" wire:loading.attr="disabled">
                    <span wire:loading.remove>
                        <i class="feather-plus me-1"></i>
                        Add Lesson
                    </span>
                    <span wire:loading>
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        Saving...
                    </span>
                </button>
            </div>

        </form>

    </div>


    <script>
        (function() {
            const form = document.getElementById('create-lesson-form-{{ $course->id }}');
            if (form) {
                form.addEventListener('submit', function() {
                    console.info('CreateLesson form submitted (client) for course {{ $course->id }}');
                });
            }

            // Livewire hooks (if available) to trace requests
            if (window.Livewire && typeof Livewire.hook === 'function') {
                Livewire.hook('message.sent', (message, component) => {
                    console.info('Livewire message.sent', {
                        message,
                        component
                    });
                });
                Livewire.hook('message.processed', (message, component) => {
                    console.info('Livewire message.processed', {
                        message,
                        component
                    });
                });
            }
        })();

        // Network instrumentation: intercept fetch and XHR to log Livewire requests
        (function() {
            function addDebugOutput(msg) {
                console.info(msg);
                let el = document.getElementById('create-lesson-debug-{{ $course->id }}');
                if (!el) {
                    el = document.createElement('pre');
                    el.id = 'create-lesson-debug-{{ $course->id }}';
                    el.style.maxHeight = '200px';
                    el.style.overflow = 'auto';
                    el.style.background = '#f8f9fa';
                    el.style.padding = '8px';
                    el.style.border = '1px solid #e9ecef';
                    el.style.marginTop = '8px';
                    const container = document.getElementById('create-lesson-form-{{ $course->id }}');
                    if (container) container.parentNode.insertBefore(el, container.nextSibling);
                }
                el.textContent = (new Date()).toLocaleTimeString() + ' - ' + msg + "\n" + el.textContent;
            }

            // Patch fetch
            if (window.fetch) {
                const origFetch = window.fetch;
                window.fetch = function(input, init) {
                    try {
                        const url = (typeof input === 'string') ? input : (input && input.url);
                        if (url && url.includes('/livewire/message')) {
                            addDebugOutput('fetch -> ' + url + ' payload: ' + (init && init.body ? init.body
                                .toString().slice(0, 200) : '[no body]'));
                        }
                    } catch (e) {
                        console.error(e);
                    }
                    return origFetch.apply(this, arguments).then(function(res) {
                        try {
                            if (res.url && res.url.includes('/livewire/message')) {
                                addDebugOutput('fetch response -> ' + res.status + ' ' + res.url);
                            }
                        } catch (e) {}
                        return res;
                    });
                };
            }

            // Patch XHR
            (function(open) {
                XMLHttpRequest.prototype.open = function(method, url) {
                    this._url = url;
                    return open.apply(this, arguments);
                };
            })(XMLHttpRequest.prototype.open);

            (function(send) {
                XMLHttpRequest.prototype.send = function(body) {
                    try {
                        if (this._url && this._url.includes('/livewire/message')) {
                            addDebugOutput('XHR -> ' + this._url + ' body: ' + (body ? (body.toString().slice(0,
                                200)) : '[no body]'));
                            this.addEventListener('load', function() {
                                addDebugOutput('XHR response -> ' + this.status + ' ' + this._url);
                            });
                        }
                    } catch (e) {
                        console.error(e);
                    }
                    return send.apply(this, arguments);
                };
            })(XMLHttpRequest.prototype.send);
        })();

        window.addEventListener('lessons-reordered', function() {
            if (window.Livewire) {
                Livewire.emit('lessonsReordered');
            }
        });

        window.addEventListener('lesson-added', function(e) {
            if (e && e.detail && e.detail.message) {
                console.info(e.detail.message);
            }
        });
    </script>

</div>
