<?php

namespace App\Livewire\MailTemplates;

use Livewire\Component;
use App\Models\MailTemplate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Services\BrevoEmailService;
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
        $this->to = Auth::user()?->email ?? '';
    }

    public function renderTemplate()
    {
        $renderedTemplate = $this->buildRenderedTemplate();

        $this->renderedHtml = $renderedTemplate['html'] ?? '';
        $this->renderedSubject = $renderedTemplate['subject'] ?? '';
    }

    public function testSend()
    {
        $this->validate([
            'to' => ['required', 'email:rfc'],
        ]);

        if ($this->isConfiguredSenderAddress($this->to)) {
            $this->toast('Recipient Needed', 'Enter a real inbox address for the test email. The configured MAIL_FROM_ADDRESS is the sender address, not the destination inbox.', 'warning');

            return;
        }

        $renderedTemplate = $this->buildRenderedTemplate();

        if (! $renderedTemplate) {
            return;
        }

        try {
            app(BrevoEmailService::class)->sendHtml(
                $this->to,
                null,
                $renderedTemplate['subject'],
                $renderedTemplate['html'],
                $renderedTemplate['text'] ?? null,
            );

            $this->toast('Success!', 'The email request was accepted for ' . $this->to . '. If it does not arrive, check the spam folder and Brevo activity logs.', 'success');
        } catch (TransportExceptionInterface $exception) {
            Log::error('Mail template test send failed', [
                'template_id' => $this->templateId,
                'to' => $this->to,
                'message' => $exception->getMessage(),
            ]);

            $this->toast('Mail Error', $this->resolveMailErrorMessage($exception), 'error');
        } catch (\Throwable $exception) {
            Log::error('Unexpected mail template test send failure', [
                'template_id' => $this->templateId,
                'to' => $this->to,
                'message' => $exception->getMessage(),
            ]);

            $this->toast('Mail Error', $this->resolveMailErrorMessage($exception), 'error');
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

    protected function isConfiguredSenderAddress(string $email): bool
    {
        $configuredFrom = strtolower(trim((string) config('mail.from.address')));

        return $configuredFrom !== '' && strtolower(trim($email)) === $configuredFrom;
    }

    protected function resolveMailErrorMessage(\Throwable $exception): string
    {
        $message = $exception->getMessage();

        if (str_contains($message, 'The "tls" scheme is not supported')) {
            return 'The SMTP encryption setting is invalid for this mailer. Use MAIL_ENCRYPTION=tls on port 587 or MAIL_ENCRYPTION=ssl on port 465, then clear the config cache.';
        }

        if (str_contains($message, 'SmtpClientAuthentication is disabled for the Mailbox')) {
            return 'Microsoft 365 rejected the login because SMTP AUTH is disabled for this mailbox. Enable authenticated SMTP for the mailbox or switch to the log mailer for local testing.';
        }

        if (str_contains($message, 'Expected response code "235" but got code "535"')) {
            return 'SMTP authentication failed. Verify the configured mail username and password, or switch to the log mailer for local testing.';
        }

        if (str_contains($message, 'Connection could not be established with host')) {
            return 'The SMTP server could not be reached. Verify the mail host, port, encryption, and firewall settings.';
        }

        if (str_contains(strtolower($message), 'brevo api request failed')) {
            return 'Brevo rejected the email API request. Verify BREVO_API_KEY, the sender setup in Brevo, and the response in Brevo transactional logs.';
        }

        return 'Unable to send the test email right now. Check the mail configuration and server response in the application log.';
    }




}
