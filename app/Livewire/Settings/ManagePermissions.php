<?php

namespace App\Livewire\Settings;

use App\Traits\WithSweetAlert;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Livewire\Attributes\On;

class ManagePermissions extends Component
{
    use WithSweetAlert;
    public $permissions;
    public $showModal = false;
    public $modalMode = ''; // create | edit

    public $search = '';

    // CREATE inputs
    public $groupName;
    public $permissionName;

    // EDIT inputs
    public $permissionId;
    public $data = [];

    public function mount()
    {
        $this->loadPermissions();
    }

    public function updatedSearch()
    {
        $this->loadPermissions();
    }

    public function loadPermissions()
    {
        $this->permissions = Permission::where('guard_name', 'web')
            ->when($this->search, function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                    ->orWhere('module', 'like', "%{$this->search}%");
            })
            ->orderBy('module')
            ->orderBy('name')
            ->get();
    }

    public function addPermission()
    {
        $this->resetFields();
        $this->modalMode = 'create';
        $this->showModal = true;
    }

    public function createPermission()
    {
        $this->validate([
            'groupName' => 'required|string|max:255',
            'permissionName' => 'required|string|min:2|unique:permissions,name',
        ]);

        Permission::create([
            'name' => $this->permissionName,
            'module' => $this->groupName,
            'guard_name' => 'web',
        ]);

        $this->toast('Success', 'Permission created successfully.', 'success');

        $this->closeModal();
        $this->loadPermissions();
    }

    public function edit($id)
    {
        $record = Permission::findOrFail($id);

        $this->permissionId = $id;
        $this->data = $record->toArray();
        $this->modalMode = 'edit';
        $this->showModal = true;
    }

    public function update()
    {
        $this->validate([
            'data.name' => 'required|string|min:2|unique:permissions,name,' . $this->permissionId,
            'data.module' => 'required|string|max:255',
        ]);

        $record = Permission::findOrFail($this->permissionId);

        $record->update([
            'name' => $this->data['name'],
            'module' => $this->data['module'],
        ]);

        $this->toast('Success', 'Permission updated successfully.', 'success');

        $this->closeModal();
        $this->loadPermissions();
    }

    // ✅ Livewire v3 event listener
    #[On('deleteItem')]
    public function deleteItem($id)
    {
        $item = Permission::find($id);

        if (!$item) {
            return $this->toast('Error', 'Permission not found.', 'error');
        }

        if ($item->roles()->count() > 0) {
            return $this->toast('Cannot Delete', 'This permission is assigned to roles.', 'error');
        }

        $item->delete();

        $this->toast('Deleted!', 'Permission deleted successfully.', 'success');

        $this->loadPermissions();
    }

    public function closeModal()
    {
        $this->resetFields();
        $this->showModal = false;
    }

    public function resetFields()
    {
        $this->groupName = '';
        $this->permissionName = '';
        $this->permissionId = null;
        $this->data = [];
        $this->modalMode = '';
    }


    public function render()
    {
        return view('livewire.settings.manage-permissions');
    }
}
