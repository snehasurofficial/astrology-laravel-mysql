<?php

namespace Database\Seeders;

use App\Models\MailTemplate;
use Illuminate\Database\Seeder;

class MailTemplateSeeder extends Seeder
{
    public function run()
    {
        MailTemplate::updateOrCreate(['name' => 'welcome-email'], [
            'subject' => 'Welcome, {{ name }}!',
            'html_template' => <<<'HTML'
<!--mail-template-meta:{"email_title":"Welcome, {{ name }}!","email_intro":"Your account details have been registered successfully and your journey with {{ company }} starts here.","email_badge":"Account Created","email_footer":"This is an automated welcome email from {{ company }}."}-->
<p class="tm-copy" style="margin:0 0 18px 0; font-size:18px; line-height:1.8; color:#1f2937;">Hi {{ name }},</p>
<p class="tm-copy" style="margin:0 0 20px 0;">We are glad to have you with us. Your account has been registered successfully and your email address is <strong style="color:#1f2937;">{{ email }}</strong>.</p>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" class="email-panel tm-panel" style="margin:0 0 22px 0; border:1px solid #e5e7eb; border-radius:18px; background:#eff0f6;">
    <tr>
        <td style="padding:22px 24px;">
            <div class="tm-heading" style="font-size:12px; letter-spacing:1.5px; text-transform:uppercase; color:#3454d1; margin-bottom:10px; font-weight:700;">Quick Details</div>
            <div class="tm-copy" style="margin-bottom:8px;"><strong>Phone:</strong> {{ phone }}</div>
            <div class="tm-copy" style="margin-bottom:8px;"><strong>Address:</strong> {{ address }}</div>
            <div class="tm-copy"><strong>Date:</strong> {{ date }}</div>
        </td>
    </tr>
</table>
<p class="tm-copy" style="margin:0 0 20px 0;">Use the link below to access your account and continue with {{ company }}.</p>
<p style="margin:0 0 24px 0;"><a href="{{ link }}" class="email-button" style="display:inline-block; background:#3454d1; color:#ffffff; text-decoration:none; padding:14px 24px; border-radius:999px; font-size:14px; font-weight:700;">Open Your Account</a></p>
<p class="tm-meta" style="margin:0; font-size:14px; line-height:1.8; color:#64748b;">If the button above does not work, use this link: {{ link }}</p>
HTML,
            'text_template' => 'Hello {{ name }}, welcome to {{ company }}. Your registered email is {{ email }}. Phone: {{ phone }}. Address: {{ address }}. Login link: {{ link }}. Date: {{ date }}.',
            'available_variables' => ['name', 'email', 'phone', 'company', 'address', 'date', 'otp', 'link'],
        ]);

        MailTemplate::updateOrCreate(['name' => 'otp-email'], [
            'subject' => 'Your One-Time Password - {{ company }}',
            'html_template' => <<<'HTML'
<!--mail-template-meta:{"email_title":"Verification Code","email_intro":"Use this secure OTP to continue","email_badge":"Secure Access","email_footer":"This is an automated security email from {{ company }}.","use_wrapper":false}-->
<div class="tm-fragment" style="padding:20px; font-family:Segoe UI, sans-serif;">
    <div class="tm-card" style="max-width:600px; margin:auto; background:#fff; border-radius:16px; overflow:hidden; border:1px solid #ffe0cc;">
        <div style="padding:25px; text-align:center;">
            <h2 class="tm-title" style="margin:0; color:#f57c00;">Verification Code</h2>
            <p class="tm-subtitle" style="color:#f59c40; font-size:13px; margin:8px 0 0 0;">Secure access to your account</p>
        </div>
        <div style="padding:30px; text-align:center;">
            <p class="tm-copy" style="font-size:16px; margin-top:0;">Hi <strong>{{ name }}</strong>,</p>
            <p class="tm-copy" style="color:#555; margin-bottom:25px;">
                Use the OTP below to continue your verification process.
            </p>
            <div class="tm-otp-box" style="display:inline-block; padding:18px 30px; font-size:32px; letter-spacing:8px; font-weight:bold; color:#f57c00; border:2px dashed #ffcc80; border-radius:12px; background:#fff7f0; margin-bottom:20px;">
                {{ otp }}
            </div>
            <p class="tm-meta" style="font-size:14px; color:#777; margin:0 0 12px 0;">
                Valid till: <strong>{{ date }}</strong>
            </p>
            <p class="tm-help" style="font-size:13px; color:#999; margin:0;">
                Do not share this code with anyone.
            </p>
        </div>

    </div>
</div>
HTML,
            'text_template' => 'Hi {{ name }}, your OTP for {{ company }} is {{ otp }}. It is valid till {{ date }}. Do not share this code with anyone.',
            'available_variables' => ['name', 'otp', 'date', 'company'],
        ]);

        MailTemplate::updateOrCreate(['name' => 'astrologer-kyc-approved'], [
            'subject' => 'Your astrologer profile has been approved',
            'html_template' => <<<'HTML'
<!--mail-template-meta:{"email_title":"Profile Approved","email_intro":"Your profile is now active","email_badge":"Approved","email_footer":"This is an automated message from {{ app_name }}.","use_wrapper":false}-->
<div class="tm-fragment" style="padding:20px; font-family:Segoe UI, sans-serif;">
    <div class="tm-card" style="max-width:600px; margin:auto; background:#fff; border-radius:16px; overflow:hidden; border:1px solid #c8e6c9;">
        <div style="padding:25px; text-align:center;">
            <h2 class="tm-title" style="margin:0; color:#f88300;">Profile Approved</h2>
        </div>
        <div style="padding:30px;">
            <p class="tm-copy" style="font-size:16px;">Hi <strong>{{ recipient_name }}</strong>,</p>
            <p class="tm-copy" style="color:#555;">
                Your astrologer profile <strong>{{ astrologer_name }}</strong> has been successfully approved.
            </p>
            <div class="tm-panel tm-panel-success" style="background:#e8f5e9; border:1px solid #c8e6c9; padding:20px; border-radius:12px; margin:20px 0;">
                <table role="presentation" cellspacing="0" cellpadding="0" style="margin:0 0 6px 0; border-collapse:collapse;">
                    <tr>
                        <td style="padding:0 10px 0 0; vertical-align:middle;">
                            <span class="tm-chip" style="display:inline-block; width:30px; height:30px; border-radius:999px; background:#dff3e5; border:1px solid #b7dfc3; color:#2e7d32; text-align:center; font-size:18px; font-weight:700; line-height:30px;">&#10003;</span>
                        </td>
                        <td style="vertical-align:middle;">
                            <h3 class="tm-heading" style="margin:0; color:#2e7d32; font-size:22px;">Approved</h3>
                        </td>
                    </tr>
                </table>
                <p class="tm-meta" style="margin:5px 0; color:#4caf50;">Reviewed on {{ reviewed_at }}</p>
            </div>
            <p class="tm-copy" style="color:#555;">
                You can now start accepting bookings and using all features.
            </p>
        </div>

    </div>
</div>
HTML,
            'text_template' => 'Hi {{ recipient_name }}, your astrologer profile for {{ astrologer_name }} has been approved. Your verification is complete and your profile is now active on {{ app_name }}. Reviewed on: {{ reviewed_at }}.',
            'available_variables' => ['recipient_name', 'astrologer_name', 'reviewed_at', 'app_name'],
        ]);

        MailTemplate::updateOrCreate(['name' => 'astrologer-kyc-rejected'], [
            'subject' => 'Changes required for your astrologer profile',
            'html_template' => <<<'HTML'
<!--mail-template-meta:{"email_title":"Profile Update Required","email_intro":"Action required to complete verification","email_badge":"Attention Required","email_footer":"This is an automated message from {{ app_name }}.","use_wrapper":false}-->
<div class="tm-fragment" style="padding:20px; font-family:Segoe UI, sans-serif;">
    <div class="tm-card" style="max-width:600px; margin:auto; background:#fff; border-radius:16px; overflow:hidden; border:1px solid #ffe0cc;">
        <div style="padding:25px; text-align:center;">
            <h2 class="tm-title" style="margin:0; color:#f88300;">Action Required</h2>
        </div>
        <div style="padding:30px;">
            <p class="tm-copy" style="font-size:16px; margin:0 0 16px 0;">Hi <strong>{{ recipient_name }}</strong>,</p>
            <p class="tm-copy" style="color:#555; margin:0 0 18px 0;">
                Your astrologer profile <strong>{{ astrologer_name }}</strong> needs some updates before approval.
            </p>
            <div class="tm-panel tm-panel-danger" style="background:#fff3f3; border:1px solid #ffcdd2; padding:20px; border-radius:12px; margin:20px 0 16px 0;">
                <table role="presentation" cellspacing="0" cellpadding="0" style="margin:0 0 8px 0; border-collapse:collapse;">
                    <tr>
                        <td style="padding:0 10px 0 0; vertical-align:middle;">
                            <span class="tm-chip" style="display:inline-block; width:30px; height:30px; border-radius:999px; background:#fde7e7; border:1px solid #ffcdd2; color:#d32f2f; text-align:center; font-size:18px; font-weight:700; line-height:30px;">!</span>
                        </td>
                        <td style="vertical-align:middle;">
                            <h3 class="tm-heading" style="margin:0; color:#d32f2f; font-size:22px;">Issues Found</h3>
                        </td>
                    </tr>
                </table>
                <p class="tm-copy" style="margin:0; color:#555; word-break:break-word;">{{ issue_fields }}</p>
            </div>
            <div class="tm-panel tm-panel-warning" style="background:#fff7f0; border:1px solid #ffe0cc; padding:20px; border-radius:12px; margin:0 0 20px 0;">
                <h4 class="tm-heading" style="margin:0 0 10px 0; color:#f57c00; font-size:18px;">Admin Note</h4>
                <p class="tm-copy" style="margin:0; color:#555; word-break:break-word;">{{ moderation_note }}</p>
            </div>
            <p class="tm-copy" style="color:#555; margin:0 0 12px 0;">
                Please update your details and resubmit your profile.
            </p>
            <p class="tm-meta" style="margin:0; color:#777;">Reviewed on {{ reviewed_at }}</p>
        </div>
    </div>
</div>
HTML,
            'text_template' => 'Hi {{ recipient_name }}, your astrologer profile for {{ astrologer_name }} requires updates before approval. Fields to review: {{ issue_fields }}. Admin note: {{ moderation_note }}. Reviewed on: {{ reviewed_at }}. Please update the requested details and submit again on {{ app_name }}.',
            'available_variables' => ['recipient_name', 'astrologer_name', 'issue_fields', 'moderation_note', 'reviewed_at', 'app_name'],
        ]);
    }
}
