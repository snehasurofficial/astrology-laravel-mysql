<div class="card stretch stretch-full">
    <div class="card-body p-4">
        <h5 class="card-title mb-3">Add Lesson</h5>

        <form id="create-lesson-form-{{ $course->id }}" wire:submit.prevent="save">
            @if (session()->has('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="alert alert-warning" style="white-space:pre-wrap;" wire:ignore>
                <strong>Debug info:</strong>
                <br>
                <span>session('error'): {{ session('error') }}</span>
                <br>
                <span>$errors: {{ json_encode($errors->all()) }}</span>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Topic</label>
                    <select class="form-select mb-2" wire:model="topic_id">
                        <option value="">Select existing topic</option>
                        @foreach($topics as $topic)
                            <option value="{{ $topic->id }}">{{ $topic->title }}</option>
                        @endforeach
                    </select>
                    <div class="mt-2">
                        <label class="form-label fw-semibold">Or create new topic</label>
                        <input type="text" class="form-control mb-1" wire:model.defer="new_topic_title" placeholder="New topic title">
                        <textarea class="form-control" rows="2" wire:model.defer="new_topic_description" placeholder="New topic description (optional)"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Lesson Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" wire:model.defer="title" placeholder="Enter lesson title">
                    @error('title') <p class="text-danger small mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Type</label>
                    <select class="form-select" wire:model="type">
                        <option value="vimeo">Vimeo</option>
                        <option value="text">Text</option>
                        <option value="file">File</option>
                    </select>
                </div>

                <div class="col-12" wire:if="$type == 'vimeo'">
                    <label class="form-label fw-semibold">Vimeo ID</label>
                    <div class="d-flex gap-2 align-items-start">
                        <input type="text" class="form-control" wire:model.defer="vimeo_id" placeholder="e.g. 123456789">
                        <div class="flex-shrink-0">
                            <livewire:course-management.lessons.vimeo-uploader :course="$course" :key="'uploader-'.$course->id" />
                        </div>
                    </div>
                    @error('vimeo_id') <p class="text-danger small mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold mt-3">Uploaded videos (Course)</label>
                    <div class="d-flex flex-column gap-2">
                        @foreach($course->getMedia('vimeo_uploads') as $media)
                            @php $mid = $media->getCustomProperty('vimeo_id'); @endphp
                            @if($mid)
                                <div class="d-flex align-items-center justify-content-between p-2 border rounded">
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ $media->getUrl() }}" target="_blank" class="text-decoration-none">{{ $media->file_name }}</a>
                                        <small class="text-muted">(Vimeo ID: {{ $mid }})</small>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" wire:click="$set('vimeo_id', '{{ $mid }}')">Use</button>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="col-12" wire:if="$type == 'text'">
                    <label class="form-label fw-semibold">Content</label>
                    <textarea class="form-control" rows="4" wire:model.defer="content" placeholder="Lesson content or description"></textarea>
                    @error('content') <p class="text-danger small mt-1">{{ $message }}</p> @enderror
                </div>

            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Add Lesson</button>
            </div>
        </form>

    </div>

    <script>
        (function(){
            const form = document.getElementById('create-lesson-form-{{ $course->id }}');
            if (form) {
                form.addEventListener('submit', function () {
                    console.info('CreateLesson form submitted (client) for course {{ $course->id }}');
                });
            }

            // Livewire hooks (if available) to trace requests
            if (window.Livewire && typeof Livewire.hook === 'function') {
                Livewire.hook('message.sent', (message, component) => {
                    console.info('Livewire message.sent', { message, component });
                });
                Livewire.hook('message.processed', (message, component) => {
                    console.info('Livewire message.processed', { message, component });
                });
            }
        })();

        // Network instrumentation: intercept fetch and XHR to log Livewire requests
        (function(){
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
                            addDebugOutput('fetch -> ' + url + ' payload: ' + (init && init.body ? init.body.toString().slice(0,200) : '[no body]'));
                        }
                    } catch (e) { console.error(e); }
                    return origFetch.apply(this, arguments).then(function(res){
                        try { if (res.url && res.url.includes('/livewire/message')) { addDebugOutput('fetch response -> ' + res.status + ' ' + res.url); } } catch(e){}
                        return res;
                    });
                };
            }

            // Patch XHR
            (function(open){
                XMLHttpRequest.prototype.open = function(method, url) {
                    this._url = url;
                    return open.apply(this, arguments);
                };
            })(XMLHttpRequest.prototype.open);

            (function(send){
                XMLHttpRequest.prototype.send = function(body) {
                    try {
                        if (this._url && this._url.includes('/livewire/message')) {
                            addDebugOutput('XHR -> ' + this._url + ' body: ' + (body ? (body.toString().slice(0,200)) : '[no body]'));
                            this.addEventListener('load', function(){
                                addDebugOutput('XHR response -> ' + this.status + ' ' + this._url);
                            });
                        }
                    } catch(e){ console.error(e); }
                    return send.apply(this, arguments);
                };
            })(XMLHttpRequest.prototype.send);
        })();

        window.addEventListener('lessons-reordered', function () {
            if (window.Livewire) {
                Livewire.emit('lessonsReordered');
            }
        });

        window.addEventListener('lesson-added', function (e) {
            if (e && e.detail && e.detail.message) {
                console.info(e.detail.message);
            }
        });
    </script>

</div>
