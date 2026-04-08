<?php

namespace App\Services;

use App\Models\MailTemplate;
use Illuminate\Support\Facades\Log;

class TemplateMailService
{
    public function splitTemplateDefinition(?string $html): array
    {
        $html ??= '';

        if (preg_match('/^\s*<!--mail-template-meta:(\{.*?\})-->\s*/s', $html, $matches)) {
            $meta = json_decode($matches[1], true);

            return [
                'meta' => is_array($meta) ? $meta : [],
                'html' => preg_replace('/^\s*<!--mail-template-meta:(\{.*?\})-->\s*/s', '', $html, 1) ?? $html,
            ];
        }

        return [
            'meta' => [],
            'html' => $html,
        ];
    }

    public function composeTemplateDefinition(string $html, array $meta = []): string
    {
        $html = trim($html);
        $meta = array_filter($meta, fn (mixed $value) => ! ($value === null || $value === ''));

        if ($meta === []) {
            return $html;
        }

        return '<!--mail-template-meta:'
            . json_encode($meta, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            . "-->\n"
            . $html;
    }

    public function render(string|MailTemplate $template, array $data = []): ?array
    {
        $templateModel = $template instanceof MailTemplate
            ? $template
            : MailTemplate::query()->where('name', $template)->first();

        if (! $templateModel) {
            if (is_string($template)) {
                Log::warning('Mail template not found.', ['template_name' => $template]);
            }

            return null;
        }

        $templateDefinition = $this->splitTemplateDefinition($templateModel->html_template ?? '');

        $data = array_merge($this->defaultThemeData(), $data, $templateDefinition['meta']);

        $subject = $this->replaceVariables($templateModel->subject ?? '', $data);
        $html = $this->replaceVariables($templateDefinition['html'], $data);
        $text = $this->replaceVariables($templateModel->text_template ?? '', $data);

        if ($html === '' && $text !== '') {
            $html = nl2br(e($text));
        }

        $useWrapper = filter_var($data['use_wrapper'] ?? true, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
        $useWrapper = $useWrapper ?? true;

        if ($html !== '' && $useWrapper && ! $this->isFullHtmlDocument($html)) {
            $html = $this->wrapHtml($html, $data, $subject);
        }

        if ($html !== '') {
            $html = $this->appendTrackingPixel($html, $data);
        }

        return [
            'subject' => $subject,
            'html' => $html,
            'text' => $text,
        ];
    }

    public function send(string $templateName, string $toEmail, ?string $toName = null, array $data = []): bool
    {
        if (trim($toEmail) === '') {
            return false;
        }

        $renderedTemplate = $this->render($templateName, $data);

        if (! $renderedTemplate) {
            return false;
        }

        try {
            app(BrevoEmailService::class)->sendHtml(
                $toEmail,
                $toName,
                $renderedTemplate['subject'],
                $renderedTemplate['html'],
                $renderedTemplate['text'] ?: null,
            );

            return true;
        } catch (\Throwable $exception) {
            Log::error('Failed to send templated email.', [
                'template_name' => $templateName,
                'to_email' => $toEmail,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    protected function defaultThemeData(): array
    {
        $appName = config('app.name');
        $company = config('app.company', $appName);

        return [
            'app_name' => $appName,
            'company' => $company,
            'address' => (string) config('app.address', ''),
            'email_eyebrow' => $appName,
            'email_logo_url' => (string) config('app.email_logo_url', ''),
            'email_logo_alt' => (string) config('app.email_logo_alt', $company),
            'email_title' => null,
            'email_intro' => null,
            'email_badge' => null,
            'email_footer' => 'This is an automated message from ' . $company . '.',
            'tracking_pixel_url' => (string) config('app.email_tracking_pixel_url', ''),
            'use_wrapper' => true,
            'social_facebook_url' => (string) config('app.email_social_facebook', ''),
            'social_instagram_url' => (string) config('app.email_social_instagram', ''),
            'social_linkedin_url' => (string) config('app.email_social_linkedin', ''),
            'social_youtube_url' => (string) config('app.email_social_youtube', ''),
            'theme_primary' => '#ff9800',
            'theme_secondary' => '#f57c00',
            'theme_accent' => '#ffcc80',
            'theme_background' => '#fff7f0',
            'theme_surface' => '#ffffff',
            'theme_border' => '#ffe0cc',
            'theme_text' => '#4b5563',
            'theme_heading' => '#7c2d12',
            'theme_muted' => '#9a3412',
            'theme_soft' => '#fff3e0',
        ];
    }

    protected function isFullHtmlDocument(string $html): bool
    {
        return (bool) preg_match('/<\s*!doctype|<\s*html\b|<\s*body\b/i', $html);
    }

    protected function wrapHtml(string $bodyContent, array $data, string $subject): string
    {
        $eyebrow = $data['email_eyebrow'] ?: $data['app_name'];
        $title = $this->replaceVariables((string) ($data['email_title'] ?: ($subject !== '' ? $subject : $data['app_name'])), $data);
        $intro = $this->replaceVariables((string) ($data['email_intro'] ?? ''), $data);
        $badge = $this->replaceVariables((string) ($data['email_badge'] ?? ''), $data);
        $footer = $this->replaceVariables((string) ($data['email_footer'] ?? ('This is an automated message from ' . $data['app_name'] . '.')), $data);
        $address = $this->replaceVariables((string) ($data['address'] ?? ''), $data);

        $introBlock = $intro !== ''
            ? '<div style="font-size:14px; line-height:1.7; max-width:480px; opacity:0.94;">' . $intro . '</div>'
            : '';

        $badgeBlock = $badge !== ''
            ? '<div style="margin-top:12px;"><span style="display:inline-block; padding:7px 12px; border-radius:999px; background:rgba(255,255,255,0.16); color:#ffffff; font-size:11px; font-weight:700; letter-spacing:0.5px; text-transform:uppercase;">' . $badge . '</span></div>'
            : '';

        $logoBlock = $this->buildLogoBlock($data);
        $socialLinksBlock = $this->buildSocialLinks($data);
        $addressBlock = $address !== ''
            ? '<div style="font-size:12px; line-height:1.8; color:' . $data['theme_muted'] . '; margin-top:8px;">' . e($address) . '</div>'
            : '';

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
</head>
<body style="margin:0; padding:0; background-color:{$data['theme_background']}; font-family:'Segoe UI', Arial, sans-serif; color:{$data['theme_text']};">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="width:100%; background:radial-gradient(circle at top, #fff8f1 0%, {$data['theme_background']} 48%, #fff3e8 100%); margin:0; padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="680" cellspacing="0" cellpadding="0" style="width:680px; max-width:680px; background:{$data['theme_surface']}; border-radius:28px; overflow:hidden; box-shadow:0 24px 70px rgba(245, 124, 0, 0.18); border:1px solid {$data['theme_border']};">
                    <tr>
                        <td style="padding:0; background:linear-gradient(135deg, {$data['theme_primary']} 0%, {$data['theme_secondary']} 62%, #d96b00 100%); position:relative;">
                            <div style="padding:24px 28px 22px 28px; color:#ffffff; background:linear-gradient(180deg, rgba(255,255,255,0.10) 0%, rgba(255,255,255,0.02) 100%);">
                                {$logoBlock}
                                <div style="font-size:11px; letter-spacing:2.2px; text-transform:uppercase; opacity:0.86; margin-bottom:10px;">{$eyebrow}</div>
                                <div style="font-size:28px; line-height:1.18; font-weight:700; margin-bottom:10px;">{$title}</div>
                                {$introBlock}
                                {$badgeBlock}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:34px 32px 22px 32px; font-size:15px; line-height:1.9; color:{$data['theme_text']}; background:linear-gradient(180deg, #ffffff 0%, #fffdfa 100%);">
                            {$bodyContent}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px 32px 32px; background:#fffdfa;">
                            <div style="height:1px; background:{$data['theme_border']}; margin-bottom:20px;"></div>
                            {$socialLinksBlock}
                            <div style="font-size:13px; line-height:1.9; color:{$data['theme_muted']};">{$footer}</div>
                            {$addressBlock}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }

    protected function buildLogoBlock(array $data): string
    {
        $logoUrl = trim((string) ($data['email_logo_url'] ?? ''));

        if ($logoUrl === '') {
            return '';
        }

        $logoAlt = e((string) ($data['email_logo_alt'] ?? $data['company'] ?? $data['app_name'] ?? 'Logo'));
        $escapedUrl = e($this->resolveAssetUrl($logoUrl));

        return '<div style="margin-bottom:14px; display:inline-block; padding:8px 12px; border-radius:16px; background:#ffffff; box-shadow:0 10px 22px rgba(122, 45, 18, 0.12);"><img src="' . $escapedUrl . '" alt="' . $logoAlt . '" style="max-height:40px; max-width:180px; width:auto; display:block; border:0; object-fit:contain;" /></div>';
    }

    protected function buildSocialLinks(array $data): string
    {
        $socialPlatforms = [
            ['key' => 'social_facebook_url', 'label' => 'Facebook', 'symbol' => 'f'],
            ['key' => 'social_instagram_url', 'label' => 'Instagram', 'symbol' => 'o'],
            ['key' => 'social_linkedin_url', 'label' => 'LinkedIn', 'symbol' => 'in'],
            ['key' => 'social_youtube_url', 'label' => 'YouTube', 'symbol' => '&#9654;'],
        ];

        $links = [];

        foreach ($socialPlatforms as $platform) {
            $url = trim((string) ($data[$platform['key']] ?? ''));

            if ($url === '') {
                continue;
            }

            $links[] = '<a href="' . e($url) . '" aria-label="' . e($platform['label']) . '" style="display:inline-block; text-decoration:none; margin-right:10px;">'
                . '<span style="display:inline-block; padding:7px 12px 7px 7px; border-radius:999px; background:linear-gradient(180deg, #fff7f0 0%, ' . $data['theme_soft'] . ' 100%); border:1px solid ' . $data['theme_border'] . '; box-shadow:0 6px 16px rgba(245, 124, 0, 0.10); white-space:nowrap;">'
                . '<span style="display:inline-block; width:24px; height:24px; border-radius:999px; background:' . $data['theme_secondary'] . '; color:#ffffff; text-align:center; font-size:11px; font-weight:700; line-height:24px; text-transform:uppercase; vertical-align:middle;">' . $platform['symbol'] . '</span>'
                . '<span style="display:inline-block; margin-left:8px; color:' . $data['theme_muted'] . '; font-size:12px; font-weight:700; line-height:24px; vertical-align:middle;">' . e($platform['label']) . '</span>'
                . '</span>'
                . '</a>';
        }

        if ($links === []) {
            return '';
        }

        return '<div style="margin-bottom:18px;">' . implode('', $links) . '</div>';
    }

    protected function appendTrackingPixel(string $html, array $data): string
    {
        $trackingPixelUrl = trim((string) ($data['tracking_pixel_url'] ?? ''));

        if ($trackingPixelUrl === '') {
            return $html;
        }

        $trackingPixel = '<img src="' . e($this->resolveAssetUrl($trackingPixelUrl)) . '" alt="" width="1" height="1" style="display:block; width:1px; height:1px; border:0; opacity:0; overflow:hidden;" />';

        if (stripos($html, '</body>') !== false) {
            return preg_replace('/<\/body>/i', $trackingPixel . '</body>', $html, 1) ?? ($html . $trackingPixel);
        }

        return $html . $trackingPixel;
    }

    protected function resolveAssetUrl(string $value): string
    {
        if (preg_match('/^(https?:)?\/\//i', $value) || str_starts_with($value, 'data:') || str_starts_with($value, 'cid:')) {
            return $value;
        }

        return url(ltrim($value, '/'));
    }

    protected function replaceVariables(string $content, array $data): string
    {
        foreach ($data as $key => $value) {
            $replacement = $this->normalizeValue($value);

            $content = str_replace(
                ['{{ ' . $key . ' }}', '{{' . $key . '}}', '{' . $key . '}'],
                $replacement,
                $content
            );
        }

        return $content;
    }

    protected function normalizeValue(mixed $value): string
    {
        if (is_array($value)) {
            return implode(', ', array_map(fn (mixed $item) => $this->normalizeValue($item), $value));
        }

        if ($value === null) {
            return '';
        }

        return (string) $value;
    }
}
