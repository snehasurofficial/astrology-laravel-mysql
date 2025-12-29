<?php

namespace App\Livewire\Settings;

use App\Traits\WithSweetAlert;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionManager extends Component
{
    use WithSweetAlert;
    public $roles;
    public $permissions;
    public $selectedRoleId;
    public $selectedPermissions = [];

    public function mount()
    {
        $this->roles = Role::all();
        $this->permissions = Permission::all();
    }

    public function updatedSelectedRoleId($roleId)
    {
        $role = Role::find($roleId);
        $this->selectedPermissions = $role ? $role->permissions->pluck('id')->toArray() : [];
    }

    public function updateRolePermissions()
    {
        $role = Role::findOrFail($this->selectedRoleId);
        $role->syncPermissions($this->selectedPermissions);

        $this->toast('Success!', 'Permissions updated successfully!', 'success');
    }
    public function render()
    {
        return view('livewire.settings.role-permission-manager');
    }
}
