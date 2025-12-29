<?php

namespace App\Livewire\TasksManagement;

use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;
use Livewire\Component;

class CreateTask extends Component
{
    use WithSweetAlert, WithTinyMCE;

    public $customer_email = '';
    public $delivered_through = '';
    public $subject = '';
    public $priority = 'Normal';
    public $html_template = ''; // TinyMCE content
    public $internal_note = '';

    public function submit()
    {
        $this->validate([
            'customer_email' => 'required|email',
            'delivered_through' => 'required',
            'subject' => 'required|min:3',
            'priority' => 'required',
            'html_template' => 'required',
        ]);

        $this->toast('Success!', 'Task created successfully!', 'success');
    }

    public function render()
    {
        return view('livewire.tasks-management.create-task');
    }
}
