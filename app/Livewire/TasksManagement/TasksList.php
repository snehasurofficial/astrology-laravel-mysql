<?php

namespace App\Livewire\TasksManagement;

use Livewire\Component;
use App\Models\Task;
use Illuminate\Support\Collection;

class TasksList extends Component
{
    // This will be a Collection keyed by label => Collection(Task)
    public Collection $groupedTasks;
    public $showSidebar = false;
    public $selectedTask = null;
    
    public function mount()
    {
        $this->loadTasks();
    }

   public function loadTasks()
{
    $tasks = Task::orderBy('created_at', 'desc')->get();

    $this->groupedTasks = $tasks->groupBy(function ($task) {

        $date = optional($task->created_at);

        if ($date->isToday()) {
            return 'Today';
        } elseif ($date->isYesterday()) {
            return 'Yesterday';
        } elseif ($date->isValid()) {
            return $date->format('d M, Y');
        }

        return 'No Date';
    })->map(function ($group) {
        return $group->sortByDesc('created_at')->values();
    });
}


    public function deleteTask($id)
    {
        $task = Task::find($id);

        if ($task) {
            $task->delete();
        }

        $this->loadTasks();
    }





    public function viewTask($id)
    {
        $this->selectedTask = Task::find($id);
        $this->showSidebar = true;
    }

    public function closeSidebar()
    {
        $this->showSidebar = false;
    }





    public function render()
    {
        return view('livewire.tasks-management.tasks-list');
    }
}
