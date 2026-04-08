<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class BrevoEmailService
{
    public function sendHtml(
        string $toEmail,
        ?string $toName,
        string $subject,
        string $html,
        ?string $text = null
    ): void {
        if (trim($toEmail) === '') {
            throw new RuntimeException('Recipient email address is required.');
        }

        if ($this->shouldUseBrevoApi()) {
            $this->sendViaBrevoApi($toEmail, $toName, $subject, $html, $text);

            return;
        }

        $this->sendViaLaravelMailer($toEmail, $toName, $subject, $html);
    }

    protected function shouldUseBrevoApi(): bool
    {
        return (bool) config('services.brevo.use_api', false)
            && trim((string) config('services.brevo.api_key')) !== '';
    }

    protected function sendViaBrevoApi(
        string $toEmail,
        ?string $toName,
        string $subject,
        string $html,
        ?string $text = null
    ): void {
        $senderEmail = trim((string) config('mail.from.address'));

        if ($senderEmail === '') {
            throw new RuntimeException('MAIL_FROM_ADDRESS is not configured.');
        }

        $sender = ['email' => $senderEmail];
        $senderName = trim((string) config('mail.from.name'));

        if ($senderName !== '') {
            $sender['name'] = $senderName;
        }

        $recipient = ['email' => $toEmail];

        if ($toName !== null && trim($toName) !== '') {
            $recipient['name'] = $toName;
        }

        $payload = [
            'sender' => $sender,
            'to' => [$recipient],
            'subject' => $subject,
            'htmlContent' => $html,
        ];

        if ($text !== null && trim($text) !== '') {
            $payload['textContent'] = $text;
        }

        /** @var Response $response */
        $response = Http::baseUrl(rtrim((string) config('services.brevo.base_url', 'https://api.brevo.com/v3'), '/'))
            ->acceptJson()
            ->asJson()
            ->timeout((int) config('services.brevo.timeout', 15))
            ->withHeader('api-key', (string) config('services.brevo.api_key'))
            ->post('/smtp/email', $payload);

        if ($response->failed()) {
            $message = data_get($response->json(), 'message')
                ?? data_get($response->json(), 'code')
                ?? $response->body()
                ?? 'Brevo API request failed.';

            throw new RuntimeException('Brevo API request failed: ' . $message);
        }
    }

    protected function sendViaLaravelMailer(
        string $toEmail,
        ?string $toName,
        string $subject,
        string $html
    ): void {
        Mail::html($html, function ($message) use ($toEmail, $toName, $subject) {
            $message->to($toEmail, $toName)->subject($subject);
        });
    }
}
