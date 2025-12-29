<?php

namespace App\Livewire\Settings;

use App\Models\Plan;
use App\Traits\WithSweetAlert;
use Livewire\Component;
use Livewire\WithPagination;

class PlanList extends Component
{
    use WithPagination, WithSweetAlert;

    public $search = '';
    public $viewMode = 'card';
    public $showModal = false;
    public $selectedPlan;

    protected $queryString = ['search', 'viewMode'];
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    //  Quick View Plan
    public function view($id)
    {
        $this->selectedPlan = Plan::find($id);

        if ($this->selectedPlan) {
            $this->showModal = true;
        }
    }

    //  Edit Plan
    public function edit($id)
    {
        return redirect()->route('plans.edit', ['id' => $id]);
    }

    //  Delete Confirmation
    public function confirmDelete($id)
    {
        $this->dispatch('showDeleteConfirm', $id);
    }

    //  Delete Record
    public function delete($id)
    {
        $plan = Plan::find($id);

        if (!$plan) {
            session()->flash('error', 'Plan not found!');
            return;
        }

        $plan->delete();
        $this->toast('Success!', 'Plan deleted successfully!', 'success');
    }

    //  Toggle View Mode
    public function changeView($mode)
    {
        $this->viewMode = $mode;
        $this->dispatch('viewModeChanged', $mode);
    }

    //  Close modal
    public function closeModal()
    {
        $this->showModal = false;
    }

    public function render()
    {
        $plans = Plan::query()
            ->when($this->search, fn($q) => $q->where('plan_name', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(9);

        return view('livewire.settings.plan-list', compact('plans'));
    }
}
