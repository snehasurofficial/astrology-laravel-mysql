<?php

namespace App\Livewire\TasksManagement;

use App\Traits\WithTinyMCE;
use Livewire\Component;

class TasksDetails extends Component
{
    use WithTinyMCE;
    public $content = '';
    public function render()
    {
        return view('livewire.tasks-management.tasks-details');
    }
}
