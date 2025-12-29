<div>
    <h4>Add lesson</h4>

    <form wire:submit.prevent="save">
        <div>
            <label>Title</label>
            <input type="text" wire:model.defer="title">
            @error('title') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Type</label>
            <select wire:model="type">
                <option value="vimeo">Vimeo</option>
                <option value="text">Text</option>
                <option value="file">File</option>
            </select>
        </div>

        <div wire:if="$type == 'vimeo'">
            <label>Vimeo ID</label>
            <input type="text" wire:model.defer="vimeo_id">
            @error('vimeo_id') <span>{{ $message }}</span> @enderror

            <div class="mt-2">
                <livewire:course-management.lessons.vimeo-uploader :key="'uploader-'.$course->id" />
            </div>
        </div>

        <div wire:if="$type == 'text'">
            <label>Content</label>
            <textarea wire:model.defer="content"></textarea>
            @error('content') <span>{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Add</button>
    </form>

    <script>
        window.addEventListener('lessons-reordered', function () {
            if (window.Livewire) {
                Livewire.emit('lessonsReordered');
            }
        });

        window.addEventListener('lesson-added', function (e) {
            if (e && e.detail && e.detail.message) {
                // fallback: simple console message or replace with your toast handler
                console.info(e.detail.message);
            }
        });
    </script>

</div>