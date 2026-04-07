<?php

namespace App\Livewire\MailTemplates;

use Livewire\Component;
use App\Models\MailTemplate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Services\TemplateMailService;
use App\Traits\WithSweetAlert;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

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
        $renderedTemplate = $this->buildRenderedTemplate();

        $this->renderedHtml = $renderedTemplate['html'] ?? '';
        $this->renderedSubject = $renderedTemplate['subject'] ?? '';
    }

    public function testSend()
    {
        $renderedTemplate = $this->buildRenderedTemplate();

        if (! $renderedTemplate) {
            return;
        }

        try {
            Mail::html($renderedTemplate['html'], function ($message) use ($renderedTemplate) {
                $message->to($this->to)->subject($renderedTemplate['subject']);
            });

            $this->toast('Success!', 'Test email sent to ' . $this->to, 'success');
        } catch (TransportExceptionInterface $exception) {
            Log::error('Mail template test send failed', [
                'template_id' => $this->templateId,
                'to' => $this->to,
                'message' => $exception->getMessage(),
            ]);

            $this->toast('Mail Error', 'SMTP authentication failed. Verify the configured mail username and password, or switch to the log mailer for local testing.', 'error');
        } catch (\Throwable $exception) {
            Log::error('Unexpected mail template test send failure', [
                'template_id' => $this->templateId,
                'to' => $this->to,
                'message' => $exception->getMessage(),
            ]);

            $this->toast('Mail Error', 'Unable to send the test email right now.', 'error');
        }
    }






    public function render()
    {
        return view('livewire.mail-templates.preview');
    }






public function loadSample()
{
    $appName = config('app.name');
    $company = config('app.company', $appName);

    $sample = [
        "name" => "John",
        "company" => $company,
        "app_name" => $appName,
        "tracking_pixel_url" => config('app.email_tracking_pixel_url', ''),
        "email" => config('mail.from.address'),
        "phone" => "+911234567890",
        "address" => config('app.address', ''),
        "date" => now()->format('Y-m-d'),
        "otp" => "123456",
        "link" => config('app.url'),
        "recipient_name" => "John",
        "astrologer_name" => "Astro John",
        "issue_fields" => "Profile Photo, PAN Document",
        "moderation_note" => "Please upload a clearer document and review your profile details.",
        "reviewed_at" => now()->format('d M Y, h:i A'),
    ];

    $this->dataJson = json_encode($sample, JSON_PRETTY_PRINT);

    $this->renderTemplate();
}

    protected function buildRenderedTemplate(): ?array
    {
        $template = MailTemplate::findOrFail($this->templateId);
        $data = json_decode($this->dataJson, true) ?: [];

        return app(TemplateMailService::class)->render($template, $data);
    }




}
