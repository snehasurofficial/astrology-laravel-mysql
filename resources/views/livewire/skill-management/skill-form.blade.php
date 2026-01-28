<div>
    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label class="block">Name</label>
            <input type="text" wire:model="name" class="input input-bordered w-full" required />
            @error('name') <span class="text-error">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block">Slug</label>
            <input type="text" wire:model="slug" class="input input-bordered w-full" required />
            @error('slug') <span class="text-error">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block">Status</label>
            <select wire:model="status" class="select select-bordered w-full">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
            @error('status') <span class="text-error">{{ $message }}</span> @enderror
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">{{ $skillId ? 'Update' : 'Create' }} Skill</button>
            <button type="button" wire:click="$emitUp('closeSkillForm')" class="btn">Cancel</button>
        </div>
    </form>
</div>
