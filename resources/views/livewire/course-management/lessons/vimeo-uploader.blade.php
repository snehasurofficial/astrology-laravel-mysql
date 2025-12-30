<div>
    <form wire:submit.prevent="upload">
        <div>
            <input id="videoFileInput" type="file" wire:model="videoFile" accept="video/*">
            @error('videoFile') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mt-2">
            <button type="submit" class="btn btn-sm btn-primary" {{ $uploading ? 'disabled' : '' }}>
                {{ $uploading ? 'Uploading…' : 'Upload to Vimeo' }}
            </button>
        </div>

        <div class="mt-2">
            <small id="fileSizeHint" class="text-muted">Maximum file size: 12 MB.</small>
        </div>
    </form>

    <script>
        const MAX_KB = 12288; // 12 MB in KB
        const MAX_BYTES = MAX_KB * 1024;

        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('videoFileInput');
            const hint = document.getElementById('fileSizeHint');

            if (! input) return;

            input.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (! file) {
                    hint.textContent = 'Maximum file size: 12 MB.';
                    hint.classList.remove('text-danger');
                    return;
                }

                const kb = Math.round(file.size / 1024);
                hint.textContent = `Selected: ${kb} KB — Maximum: 12288 KB (12 MB).`;

                if (file.size > MAX_BYTES) {
                    hint.classList.add('text-danger');
                    // optional: prevent upload button via disabled attribute
                } else {
                    hint.classList.remove('text-danger');
                }
            });
        });

        window.addEventListener('vimeo-uploaded', function (e) {
            if (window.Livewire && e && e.detail && e.detail.id) {
                Livewire.emit('vimeoUploaded', e.detail.id);
            }
        });
    </script>
</div>
