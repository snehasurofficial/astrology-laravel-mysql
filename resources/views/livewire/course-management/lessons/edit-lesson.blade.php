<div>
    <form wire:submit.prevent="save">
        <div>
            <input type="text" wire:model.defer="title">
            @error('title') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <select wire:model="type">
                <option value="vimeo">Vimeo</option>
                <option value="text">Text</option>
                <option value="file">File</option>
            </select>
        </div>

        <div wire:if="$type == 'vimeo'">
            <input type="text" wire:model.defer="vimeo_id">
            @error('vimeo_id') <span>{{ $message }}</span> @enderror
        </div>

        <div wire:if="$type == 'text'">
            <textarea wire:model.defer="content"></textarea>
            @error('content') <span>{{ $message }}</span> @enderror
        </div>

        <button type="submit">Save</button>
    </form>
</div>