<?php

namespace App\Livewire\MailTemplates;

use Livewire\Component;
use App\Models\MailTemplate;
use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;

class Form extends Component
{
    use WithSweetAlert, WithTinyMCE;
    public $templateId;
    public $name = '';
    public $subject = '';
    public $html_template = '';
    public $text_template = '';
    public $available_variables = [];

    protected $rules = [
        'name'          => 'required|string|max:255',
        'subject'       => 'nullable|string|max:500',
        'html_template' => 'nullable|string',
        'text_template' => 'nullable|string',
        'available_variables.*' => 'nullable|string|max:100'
    ];

    public function mount($id = null)
    {
        if ($id) {
            $template = MailTemplate::findOrFail($id);

            $this->templateId          = $template->id;
            $this->name                = $template->name;
            $this->subject             = $template->subject;
            $this->html_template       = $template->html_template;
            $this->text_template       = $template->text_template;
            $this->available_variables = $template->available_variables ?: [''];
        } else {
            $this->available_variables = [''];
        }
    }

    public function addVariable()
    {
        $this->available_variables[] = '';
    }

    public function removeVariable($index)
    {
        unset($this->available_variables[$index]);
        $this->available_variables = array_values($this->available_variables);
    }

    public function save()
    {
        $this->validate();

        // Clean & sanitize variable names
        $vars = array_filter(array_map(function ($v) {
            return trim(strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', $v)));
        }, $this->available_variables));

        $data = [
            'name'                => $this->name,
            'subject'             => $this->subject,
            'html_template'       => $this->html_template,
            'text_template'       => $this->text_template,
            'available_variables' => array_values($vars),
        ];

        MailTemplate::updateOrCreate(['id' => $this->templateId], $data);

        $this->dispatch('templateSaved'); // Livewire v3 style

        $this->toast('Success!', 'Template saved successfully.', 'success');

        return redirect()->route('mail-templates.index');
    }



    public function render()
    {
        return view('livewire.mail-templates.form');
    }
}
