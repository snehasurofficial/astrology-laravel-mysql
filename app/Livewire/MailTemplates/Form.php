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
    public $email_title = '';
    public $email_intro = '';
    public $email_badge = '';
    public $email_footer = '';
    public bool $use_wrapper = true;
    public $tracking_pixel_url = '';
    public $html_template = '';
    public $text_template = '';
    public $available_variables = [];

    protected $rules = [
        'name'          => 'required|string|max:255',
        'subject'       => 'nullable|string|max:500',
        'email_title'   => 'nullable|string|max:255',
        'email_intro'   => 'nullable|string|max:1000',
        'email_badge'   => 'nullable|string|max:255',
        'email_footer'  => 'nullable|string|max:1000',
        'use_wrapper'   => 'boolean',
        'tracking_pixel_url' => 'nullable|string|max:2000',
        'html_template' => 'nullable|string',
        'text_template' => 'nullable|string',
        'available_variables.*' => 'nullable|string|max:100'
    ];

    public function mount($id = null)
    {
        if ($id) {
            $template = MailTemplate::findOrFail($id);
            $templateDefinition = app(\App\Services\TemplateMailService::class)
                ->splitTemplateDefinition($template->html_template);

            $this->templateId          = $template->id;
            $this->name                = $template->name;
            $this->subject             = $template->subject;
            $this->email_title         = $templateDefinition['meta']['email_title'] ?? '';
            $this->email_intro         = $templateDefinition['meta']['email_intro'] ?? '';
            $this->email_badge         = $templateDefinition['meta']['email_badge'] ?? '';
            $this->email_footer        = $templateDefinition['meta']['email_footer'] ?? '';
            $this->use_wrapper         = (bool) ($templateDefinition['meta']['use_wrapper'] ?? true);
            $this->tracking_pixel_url  = $templateDefinition['meta']['tracking_pixel_url'] ?? '';
            $this->html_template       = $templateDefinition['html'];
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
            'html_template'       => app(\App\Services\TemplateMailService::class)->composeTemplateDefinition(
                $this->html_template,
                [
                    'email_title' => $this->email_title,
                    'email_intro' => $this->email_intro,
                    'email_badge' => $this->email_badge,
                    'email_footer' => $this->email_footer,
                    'use_wrapper' => $this->use_wrapper,
                    'tracking_pixel_url' => $this->tracking_pixel_url,
                ]
            ),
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
