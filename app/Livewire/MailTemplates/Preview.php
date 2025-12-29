<?php

namespace App\Livewire\MailTemplates;

use Livewire\Component;
use App\Models\MailTemplate;
use Illuminate\Support\Facades\Mail;
use App\Mail\GenericTemplateMail;
use App\Traits\WithSweetAlert;

class Preview extends Component
{
    use WithSweetAlert;
    public $templateId;
    public $dataJson = '{}';
    public $to;
    public $renderedHtml;
    public $renderedSubject;

    public function mount($id)
    {
        $this->templateId = $id;
        $this->to = config('mail.from.address');
    }

    public function renderTemplate()
    {
        $t = MailTemplate::findOrFail($this->templateId);
        $data = json_decode($this->dataJson, true) ?: [];

        $html = $t->html_template;
        $subject = $t->subject;

        foreach ($data as $k => $v) {
            $html = str_replace(['{{ '.$k.' }}','{{'.$k.'}}','{'.$k.'}'], $v, $html);
            $subject = str_replace(['{{ '.$k.' }}','{{'.$k.'}}','{'.$k.'}'], $v, $subject);
        }

        $this->renderedHtml = $html;
        $this->renderedSubject = $subject;
    }

    public function testSend()
{
    $t = MailTemplate::findOrFail($this->templateId);

    $data = json_decode($this->dataJson, true) ?: [];

    $html = $t->html_template;
    $subject = $t->subject;

    foreach ($data as $k => $v) {
        $html = str_replace(['{{ '.$k.' }}','{{'.$k.'}}'], $v, $html);
        $subject = str_replace(['{{ '.$k.' }}','{{'.$k.'}}'], $v, $subject);
    }

    Mail::html($html, function ($message) use ($subject) {
        $message->to($this->to)->subject($subject);
    });

    $this->toast('Success!', 'Test email sent to '.$this->to, 'success');

}






    public function render()
    {
        return view('livewire.mail-templates.preview');
    }






public function loadSample()
{
    $sample = [
        "name" => "John",
        "company" => "Acme",
        "email" => "john@example.com",
        "phone" => "+911234567890",
        "address" => "Delhi",
        "date" => now()->format('Y-m-d'),
        "otp" => "123456",
        "link" => "https://app.example.com"
    ];

    $this->dataJson = json_encode($sample, JSON_PRETTY_PRINT);

    $this->renderTemplate();
}




}
