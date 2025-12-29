<div class="p-6 max-w-3xl mx-auto">
    <h2 class="text-xl font-bold mb-4">Role Permission Manager</h2>

    <!-- Select Role -->
    <div class="mb-4">
        <label class="block font-semibold mb-2">Select Role</label>
        <select wire:model="selectedRoleId" class="border rounded p-2 w-full">
            <option value="">-- Choose a Role --</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
            @endforeach
        </select>
    </div>

    <!-- Show permissions only if role is selected -->
    @if($selectedRoleId)
        <div class="mb-4">
            <label class="block font-semibold mb-2">Assign Permissions</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($permissions as $permission)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox"
                               wire:model="selectedPermissions"
                               value="{{ $permission->id }}">
                        <span>{{ ucfirst($permission->name) }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <button wire:click="updateRolePermissions"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update Permissions
        </button>
    @endif

    @if(session()->has('success'))
        <p class="mt-3 text-green-600">{{ session('success') }}</p>
    @endif
</div>
