<div>
    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form wire:submit.prevent="save">
        <div class="mb-3">
            <label class="form-label fw-semibold">Title</label>
            <input type="text" class="form-control" wire:model.defer="title">
            @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Type</label>
            <select class="form-select" wire:model="type">
                <option value="vimeo">Vimeo</option>
                <option value="text">Text</option>
                <option value="file">File</option>
            </select>
        </div>

        @if($type === 'vimeo')
            <div class="mb-3">
                <label class="form-label fw-semibold">Vimeo ID</label>
                <input type="text" class="form-control" wire:model.defer="vimeo_id">
                @error('vimeo_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        @endif

        @if($type === 'text')
            <div class="mb-3">
                <label class="form-label fw-semibold">Content</label>
                <textarea class="form-control" wire:model.defer="content"></textarea>
                @error('content') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        @endif

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
