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

        if ($html !== '' && ! $useWrapper && ! $this->isFullHtmlDocument($html)) {
            $html = $this->wrapStandaloneHtml($html, $data, $subject);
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
            ? '<div class="email-intro" style="font-size:12px; line-height:1.55; max-width:420px; opacity:0.92; margin-top:4px;">' . $intro . '</div>'
            : '';

        $badgeBlock = $badge !== ''
            ? '<span class="email-badge" style="display:inline-block; padding:6px 10px; border-radius:999px; background:rgba(255,255,255,0.16); color:#ffffff; font-size:10px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase;">' . $badge . '</span>'
            : '';

        $logoBlock = $this->buildLogoBlock($data);
        $socialLinksBlock = $this->buildSocialLinks($data);
        $addressBlock = $address !== ''
            ? '<div class="email-address" style="font-size:12px; line-height:1.8; color:' . $data['theme_muted'] . '; margin-top:8px;">' . e($address) . '</div>'
            : '';
        $documentStyles = $this->buildEmailDocumentStyles($data);

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>{$title}</title>
    {$documentStyles}
</head>
<body class="email-page" style="margin:0; padding:0; background-color:{$data['theme_background']}; font-family:'Segoe UI', Arial, sans-serif; color:{$data['theme_text']};">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" class="email-shell" style="width:100%; background:radial-gradient(circle at top, #fff8f1 0%, {$data['theme_background']} 48%, #fff3e8 100%); margin:0; padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" class="email-card" style="width:100%; max-width:680px; background:{$data['theme_surface']}; border-radius:28px; overflow:hidden; box-shadow:0 24px 70px rgba(245, 124, 0, 0.18); border:1px solid {$data['theme_border']};">
                    <tr>
                        <td class="email-header" style="padding:0; background:linear-gradient(135deg, {$data['theme_primary']} 0%, {$data['theme_secondary']} 62%, #d96b00 100%); position:relative;">
                            <div class="email-header-inner" style="padding:16px 22px; color:#ffffff; background:linear-gradient(180deg, rgba(255,255,255,0.10) 0%, rgba(255,255,255,0.02) 100%);">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="width:100%; border-collapse:collapse;">
                                    <tr>
                                        <td class="email-header-main" style="vertical-align:middle; padding:0 12px 0 0;">
                                            <table role="presentation" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                                                <tr>
                                                    <td class="email-header-logo-cell" style="vertical-align:middle; padding-right:12px;">
                                                        {$logoBlock}
                                                    </td>
                                                    <td style="vertical-align:middle;">
                                                        <div class="email-title" style="font-size:20px; line-height:1.2; font-weight:700; margin:0; color:#ffffff;">{$title}</div>
                                                        {$introBlock}
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td class="email-header-aside" align="right" style="vertical-align:top; white-space:nowrap;">
                                            {$badgeBlock}
                                            <div class="email-eyebrow" style="font-size:10px; letter-spacing:0.08em; text-transform:uppercase; opacity:0.82; margin-top:6px;">{$eyebrow}</div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="email-body" style="padding:34px 32px 22px 32px; font-size:15px; line-height:1.9; color:{$data['theme_text']}; background:linear-gradient(180deg, #ffffff 0%, #fffdfa 100%);">
                            {$bodyContent}
                        </td>
                    </tr>
                    <tr>
                        <td class="email-footer" style="padding:0 32px 32px 32px; background:#fffdfa;">
                            <div class="email-divider" style="height:1px; background:{$data['theme_border']}; margin-bottom:20px;"></div>
                            {$socialLinksBlock}
                            <div class="email-footer-copy" style="font-size:13px; line-height:1.9; color:{$data['theme_muted']};">{$footer}</div>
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

    protected function wrapStandaloneHtml(string $bodyContent, array $data, string $subject): string
    {
        $title = $this->replaceVariables((string) ($data['email_title'] ?: ($subject !== '' ? $subject : $data['app_name'])), $data);
        $documentStyles = $this->buildEmailDocumentStyles($data);

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>{$title}</title>
    {$documentStyles}
</head>
<body class="email-page email-page--standalone" style="margin:0; padding:0; background-color:#f8fafc; font-family:'Segoe UI', Arial, sans-serif; color:#4b5563;">
    <div class="email-fragment-shell" style="margin:0; padding:0;">
        {$bodyContent}
    </div>
</body>
</html>
HTML;
    }

    protected function buildEmailDocumentStyles(array $data): string
    {
        return <<<HTML
<style>
    :root {
        color-scheme: light dark;
        supported-color-schemes: light dark;
    }

    body,
    .email-page {
        background: {$data['theme_background']} !important;
        color: {$data['theme_text']} !important;
    }

    .email-shell,
    .email-fragment-shell,
    .tm-fragment {
        background: {$data['theme_background']} !important;
        color: {$data['theme_text']} !important;
    }

    .email-card,
    .tm-card {
        background: {$data['theme_surface']} !important;
        border-color: {$data['theme_border']} !important;
    }

    .email-header {
        background: linear-gradient(135deg, {$data['theme_primary']} 0%, {$data['theme_secondary']} 62%, #d96b00 100%) !important;
    }

    .email-header-inner {
        color: #ffffff !important;
    }

    .email-title,
    .tm-title {
        color: {$data['theme_heading']} !important;
    }

    .email-header .email-title,
    .email-header .email-eyebrow,
    .email-header .email-intro,
    .email-header .email-badge {
        color: #ffffff !important;
    }

    .email-body,
    .email-footer,
    .email-footer-copy,
    .email-address,
    .tm-copy,
    .tm-meta,
    .tm-help,
    .tm-subtitle {
        color: {$data['theme_text']} !important;
    }

    .tm-heading {
        color: {$data['theme_heading']} !important;
    }

    .email-divider {
        background: {$data['theme_border']} !important;
    }

    .email-logo-wrap {
        background: #ffffff !important;
    }

    .email-panel,
    .tm-panel {
        background: {$data['theme_soft']} !important;
        border-color: {$data['theme_border']} !important;
    }

    .tm-panel-danger {
        background: #fff3f3 !important;
        border-color: #ffcdd2 !important;
    }

    .tm-panel-warning {
        background: #fff7f0 !important;
        border-color: #ffe0cc !important;
    }

    .tm-panel-success {
        background: #e8f5e9 !important;
        border-color: #c8e6c9 !important;
    }

    .email-button,
    .email-social-icon,
    .tm-chip {
        background: {$data['theme_secondary']} !important;
        color: #ffffff !important;
        border-color: {$data['theme_secondary']} !important;
    }

    .email-social-pill {
        background: linear-gradient(180deg, #fff7f0 0%, {$data['theme_soft']} 100%) !important;
        border-color: {$data['theme_border']} !important;
    }

    .email-social-label {
        color: {$data['theme_muted']} !important;
    }

    .email-intro {
        color: rgba(255, 255, 255, 0.94) !important;
    }

    .email-intro {
        font-size: 14px;
        line-height: 1.7;
        max-width: 480px;
        opacity: 0.94;
    }

    .email-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    @media only screen and (max-width: 640px) {
        .email-shell {
            padding: 16px 8px !important;
        }

        .email-card {
            border-radius: 18px !important;
        }

        .email-header-inner,
        .email-body,
        .email-footer {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }

        .email-body {
            padding-top: 24px !important;
            padding-bottom: 18px !important;
        }

        .email-footer {
            padding-top: 0 !important;
            padding-bottom: 24px !important;
        }

        .email-header-main,
        .email-header-aside {
            display: block !important;
            width: 100% !important;
            text-align: left !important;
        }

        .email-header-aside {
            padding-top: 10px !important;
            white-space: normal !important;
        }

        .email-header-logo-cell {
            padding-right: 10px !important;
        }

        .email-title {
            font-size: 18px !important;
        }

        .email-intro {
            font-size: 12px !important;
            line-height: 1.5 !important;
        }
    }

    .tm-otp-box {
        background: #fff7f0 !important;
        border-color: {$data['theme_accent']} !important;
        color: {$data['theme_secondary']} !important;
    }

    @media (prefers-color-scheme: light) {
        body,
        .email-page,
        .email-shell,
        .email-fragment-shell,
        .tm-fragment {
            background: {$data['theme_background']} !important;
            color: {$data['theme_text']} !important;
        }

        .email-card,
        .tm-card {
            background: {$data['theme_surface']} !important;
            border-color: {$data['theme_border']} !important;
            box-shadow: 0 24px 70px rgba(245, 124, 0, 0.18) !important;
        }

        .email-body,
        .email-footer,
        .email-footer-copy,
        .email-address,
        .tm-copy,
        .tm-meta,
        .tm-help,
        .tm-subtitle {
            color: {$data['theme_text']} !important;
        }

        .email-title,
        .tm-title,
        .tm-heading {
            color: {$data['theme_heading']} !important;
        }

        .email-panel,
        .tm-panel {
            background: {$data['theme_soft']} !important;
            border-color: {$data['theme_border']} !important;
        }

        .tm-panel-danger {
            background: #fff3f3 !important;
            border-color: #ffcdd2 !important;
        }

        .tm-panel-warning {
            background: #fff7f0 !important;
            border-color: #ffe0cc !important;
        }

        .tm-panel-success {
            background: #e8f5e9 !important;
            border-color: #c8e6c9 !important;
        }

        .tm-otp-box {
            background: #fff7f0 !important;
            border-color: {$data['theme_accent']} !important;
            color: {$data['theme_secondary']} !important;
        }
    }

    @media (prefers-color-scheme: dark) {
        body,
        .email-page,
        .email-shell,
        .email-fragment-shell,
        .tm-fragment {
            background: #0f172a !important;
            color: #e5e7eb !important;
        }

        .email-card,
        .tm-card {
            background: #111827 !important;
            border-color: #334155 !important;
            box-shadow: none !important;
        }

        .email-body,
        .email-footer,
        .email-footer-copy,
        .email-address,
        .email-intro,
        .tm-copy,
        .tm-meta,
        .tm-help,
        .tm-subtitle,
        .tm-copy p,
        .tm-copy span,
        .tm-copy strong,
        .tm-copy td,
        .tm-copy div {
            color: #dbe4f0 !important;
        }

        .email-title,
        .email-body h1,
        .email-body h2,
        .email-body h3,
        .email-body h4,
        .tm-title,
        .tm-heading {
            color: #f8fafc !important;
        }

        .email-divider {
            background: #334155 !important;
        }

        .email-logo-wrap {
            background: #f8fafc !important;
            box-shadow: none !important;
        }

        .email-social-pill {
            background: #172033 !important;
            border-color: #334155 !important;
            box-shadow: none !important;
        }

        .email-social-label {
            color: #dbe4f0 !important;
        }

        .email-social-icon,
        .email-button,
        .tm-chip {
            background: #fb923c !important;
            border-color: #fdba74 !important;
            color: #111827 !important;
        }

        .email-badge {
            background: rgba(251, 146, 60, 0.18) !important;
            color: #fed7aa !important;
        }

        .email-panel,
        .tm-panel {
            background: #172033 !important;
            border-color: #334155 !important;
        }

        .tm-panel-danger {
            background: #2b161b !important;
            border-color: #7f1d1d !important;
        }

        .tm-panel-warning {
            background: #2a2116 !important;
            border-color: #9a3412 !important;
        }

        .tm-panel-success {
            background: #12261b !important;
            border-color: #166534 !important;
        }

        .tm-otp-box {
            background: #2a2116 !important;
            border-color: #fb923c !important;
            color: #fdba74 !important;
        }

        .email-body a,
        .tm-copy a,
        .tm-meta a,
        .tm-help a {
            color: #fdba74 !important;
        }
    }

    [data-ogsc] .email-page,
    [data-ogsc] .email-shell,
    [data-ogsc] .email-fragment-shell,
    [data-ogsc] .tm-fragment,
    [data-ogsc] .email-card,
    [data-ogsc] .tm-card,
    [data-ogsc] .email-body,
    [data-ogsc] .email-footer,
    [data-ogsc] .email-footer-copy,
    [data-ogsc] .email-address,
    [data-ogsc] .email-intro,
    [data-ogsc] .tm-copy,
    [data-ogsc] .tm-meta,
    [data-ogsc] .tm-help,
    [data-ogsc] .tm-subtitle,
    [data-ogsc] .email-social-label,
    [data-ogsc] .email-title,
    [data-ogsc] .email-body h1,
    [data-ogsc] .email-body h2,
    [data-ogsc] .email-body h3,
    [data-ogsc] .email-body h4,
    [data-ogsc] .tm-title,
    [data-ogsc] .tm-heading,
    [data-ogsc] .email-divider,
    [data-ogsc] .email-logo-wrap,
    [data-ogsc] .email-social-pill,
    [data-ogsc] .email-social-icon,
    [data-ogsc] .email-button,
    [data-ogsc] .tm-chip,
    [data-ogsc] .email-badge,
    [data-ogsc] .email-panel,
    [data-ogsc] .tm-panel,
    [data-ogsc] .tm-panel-danger,
    [data-ogsc] .tm-panel-warning,
    [data-ogsc] .tm-panel-success,
    [data-ogsc] .tm-otp-box {
        color: inherit;
    }

    [data-ogsc] .email-page,
    [data-ogsc] .email-shell,
    [data-ogsc] .email-fragment-shell,
    [data-ogsc] .tm-fragment {
        background: #0f172a !important;
    }

    [data-ogsc] .email-card,
    [data-ogsc] .tm-card,
    [data-ogsc] .email-panel,
    [data-ogsc] .tm-panel {
        background: #111827 !important;
        border-color: #334155 !important;
    }

    [data-ogsc] .tm-panel-danger {
        background: #2b161b !important;
        border-color: #7f1d1d !important;
    }

    [data-ogsc] .tm-panel-warning {
        background: #2a2116 !important;
        border-color: #9a3412 !important;
    }

    [data-ogsc] .tm-panel-success {
        background: #12261b !important;
        border-color: #166534 !important;
    }

    [data-ogsc] .tm-otp-box,
    [data-ogsc] .email-social-icon,
    [data-ogsc] .email-button,
    [data-ogsc] .tm-chip {
        background: #fb923c !important;
        border-color: #fdba74 !important;
        color: #111827 !important;
    }

    [data-ogsc] .email-badge {
        background: rgba(251, 146, 60, 0.18) !important;
        color: #fed7aa !important;
    }

    [data-ogsc] .email-title,
    [data-ogsc] .email-body h1,
    [data-ogsc] .email-body h2,
    [data-ogsc] .email-body h3,
    [data-ogsc] .email-body h4,
    [data-ogsc] .tm-title,
    [data-ogsc] .tm-heading {
        color: #f8fafc !important;
    }

    [data-ogsc] .email-body,
    [data-ogsc] .email-footer,
    [data-ogsc] .email-footer-copy,
    [data-ogsc] .email-address,
    [data-ogsc] .email-intro,
    [data-ogsc] .tm-copy,
    [data-ogsc] .tm-meta,
    [data-ogsc] .tm-help,
    [data-ogsc] .tm-subtitle,
    [data-ogsc] .email-social-label {
        color: #dbe4f0 !important;
    }

    [data-ogsc] .email-divider {
        background: #334155 !important;
    }

    [data-ogsc] .email-logo-wrap,
    [data-ogsc] .email-social-pill {
        background: #172033 !important;
        border-color: #334155 !important;
        box-shadow: none !important;
    }

    [data-ogsc] .email-body a,
    [data-ogsc] .tm-copy a,
    [data-ogsc] .tm-meta a,
    [data-ogsc] .tm-help a {
        color: #fdba74 !important;
    }
</style>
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

        return '<div class="email-logo-wrap" style="margin-bottom:0; display:inline-block; padding:8px 12px; border-radius:16px; background:#ffffff; box-shadow:0 10px 22px rgba(122, 45, 18, 0.12);"><img src="' . $escapedUrl . '" alt="' . $logoAlt . '" style="max-height:40px; max-width:180px; width:auto; display:block; border:0; object-fit:contain;" /></div>';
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

            $links[] = '<a href="' . e($url) . '" aria-label="' . e($platform['label']) . '" class="email-social-link" style="display:inline-block; text-decoration:none; margin-right:10px;">'
                . '<span class="email-social-pill" style="display:inline-block; padding:7px 12px 7px 7px; border-radius:999px; background:linear-gradient(180deg, #fff7f0 0%, ' . $data['theme_soft'] . ' 100%); border:1px solid ' . $data['theme_border'] . '; box-shadow:0 6px 16px rgba(245, 124, 0, 0.10); white-space:nowrap;">'
                . '<span class="email-social-icon" style="display:inline-block; width:24px; height:24px; border-radius:999px; background:' . $data['theme_secondary'] . '; color:#ffffff; text-align:center; font-size:11px; font-weight:700; line-height:24px; text-transform:uppercase; vertical-align:middle;">' . $platform['symbol'] . '</span>'
                . '<span class="email-social-label" style="display:inline-block; margin-left:8px; color:' . $data['theme_muted'] . '; font-size:12px; font-weight:700; line-height:24px; vertical-align:middle;">' . e($platform['label']) . '</span>'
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
