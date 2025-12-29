<div>
    <form wire:submit.prevent="upload">
        <div>
            <input type="file" wire:model="videoFile" accept="video/*">
            @error('videoFile') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <button type="submit" {{ $uploading ? 'disabled' : '' }}>
                {{ $uploading ? 'Uploading…' : 'Upload to Vimeo' }}
            </button>
        </div>

        <div>
            <small>Tip: Large files may take time. For production use consider server-side resumable uploads or direct uploads via signed URLs.</small>
        </div>
    </form>

    <script>
        window.addEventListener('vimeo-uploaded', function (e) {
            if (window.Livewire && e && e.detail && e.detail.id) {
                Livewire.emit('vimeoUploaded', e.detail.id);
            }
        });
    </script>
</div>