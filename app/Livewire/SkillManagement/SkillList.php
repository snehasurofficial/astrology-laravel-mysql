<?php

namespace App\Livewire\SkillManagement;

use Livewire\Component;
use App\Models\Skill;
use App\Traits\WithSweetAlert;
use Livewire\WithPagination;

class SkillList extends Component
{
    use WithPagination;
    use WithSweetAlert;

    public $search = '';
    public $status = '';
    public $confirmingDelete = false;
    public $deleteId;

    protected $listeners = ['skillUpdated' => '$refresh'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->confirmingDelete = true;
        $this->deleteId = $id;
    }

    public function deleteSkill()
    {
        Skill::findOrFail($this->deleteId)->delete();
        $this->confirmingDelete = false;
        $this->deleteId = null;
        $this->toast('Success', 'Skill deleted successfully.', 'success');
    }

    public function toggleStatus($id)
    {
        $skill = Skill::findOrFail($id);
        $skill->status = !$skill->status;
        $skill->save();
        $this->toast('Success', 'Skill status updated.', 'success');
    }

    public function render()
    {
        $skills = Skill::when($this->search, function($q) {
                $q->where('name', 'like', '%'.$this->search.'%');
            })
            ->when($this->status !== '', function($q) {
                $q->where('status', $this->status);
            })
            ->ordered()
            ->paginate(10);

        return view('livewire.skill-management.skill-list', compact('skills'));
    }
}
