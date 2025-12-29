<?php

namespace App\Livewire\Settings;

use App\Traits\WithSweetAlert;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class ManageRoles extends Component
{
    use WithSweetAlert;
    public $roles;
    public $roleName;

    // ✅ Edit Modal properties
    public $editId;
    public $editName;
    public $showEditModal = false;

    protected $listeners = [
        'delete-role' => 'deleteRole',
    ];


    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->roles = Role::orderBy('name')->get();
    }

    /*=========================================
        CREATE ROLE
    =========================================*/
    public function createRole()
    {
        $this->validate([
            'roleName' => 'required|unique:roles,name'
        ]);

        Role::create(['name' => $this->roleName]);

        $this->roleName = '';
        $this->loadData();

        $this->toast('Role created successfully!');
    }

    /*=========================================
        OPEN EDIT MODAL
    =========================================*/
    public function editRole($id)
    {
        $role = Role::findOrFail($id);

        $this->editId = $role->id;
        $this->editName = $role->name;

        $this->showEditModal = true;  // ✅ Show modal in Blade
    }

    /*=========================================
        UPDATE ROLE (Modal)
    =========================================*/
    public function updateRole()
    {
        $this->validate([
            'editName' => 'required|unique:roles,name,' . $this->editId
        ]);

        $role = Role::find($this->editId);

        if ($role) {
            $role->update(['name' => $this->editName]);
            $this->loadData();
        }

        $this->showEditModal = false;  // ✅ Close modal
        $this->toast('Success!', 'Role updated successfully!', 'success');
    }

    /*=========================================
        DELETE ROLE
    =========================================*/
    public function deleteRole($id)
    {
        $role = Role::find($id);

        if ($role) {
            $role->delete();
            $this->loadData();
         $this->toast('Success!', 'Role deleted successfully!', 'success');
        }
    }



    public function render()
    {
        return view('livewire.settings.manage-roles');
    }
}
