<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MailTemplate;

class MailTemplateSeeder extends Seeder
{
    public function run()
    {
        MailTemplate::updateOrCreate(['name' => 'welcome-email'], [
            'subject' => 'Welcome, {{ name }}!',
            'html_template' => <<<HTML
<!--mail-template-meta:{"email_title":"Welcome, {{ name }}!","email_intro":"Your account details have been registered successfully and your journey with {{ company }} starts here.","email_badge":"Account Created","email_footer":"This is an automated welcome email from {{ company }}."}-->
<p style="margin:0 0 18px 0; font-size:18px; line-height:1.8; color:#1f2937;">Hi {{ name }},</p>
<p style="margin:0 0 20px 0;">We are glad to have you with us. Your account has been registered successfully and your email address is <strong style="color:#1f2937;">{{ email }}</strong>.</p>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 22px 0; border:1px solid #e5e7eb; border-radius:18px; background:#eff0f6;">
    <tr>
        <td style="padding:22px 24px;">
            <div style="font-size:12px; letter-spacing:1.5px; text-transform:uppercase; color:#3454d1; margin-bottom:10px; font-weight:700;">Quick Details</div>
            <div style="margin-bottom:8px;"><strong>Phone:</strong> {{ phone }}</div>
            <div style="margin-bottom:8px;"><strong>Address:</strong> {{ address }}</div>
            <div><strong>Date:</strong> {{ date }}</div>
        </td>
    </tr>
</table>
<p style="margin:0 0 20px 0;">Use the link below to access your account and continue with {{ company }}.</p>
<p style="margin:0 0 24px 0;"><a href="{{ link }}" style="display:inline-block; background:#3454d1; color:#ffffff; text-decoration:none; padding:14px 24px; border-radius:999px; font-size:14px; font-weight:700;">Open Your Account</a></p>
<p style="margin:0; font-size:14px; line-height:1.8; color:#64748b;">If the button above does not work, use this link: {{ link }}</p>
HTML,
            'text_template' => 'Hello {{ name }}, welcome to {{ company }}. Your registered email is {{ email }}. Phone: {{ phone }}. Address: {{ address }}. Login link: {{ link }}. Date: {{ date }}.',
            'available_variables' => ["name","email","phone","company","address","date","otp","link"],
        ]);

        MailTemplate::updateOrCreate(['name' => 'otp-email'], [
            'subject' => 'Your One-Time Password - {{ company }}',
            'html_template' => <<<HTML
<!--mail-template-meta:{"email_title":"Verification Code","email_intro":"Use this secure OTP to continue","email_badge":"Secure Access","email_footer":"This is an automated security email from {{ company }}.","use_wrapper":false}-->
<div style="background:#f9fafb; padding:20px; font-family:Segoe UI, sans-serif;">
    <div style="max-width:600px; margin:auto; background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.05);">
        <div style="background:linear-gradient(135deg,#ff9800,#f57c00); padding:25px; text-align:center;">
            <h2 style="margin:0; color:#fff;">Verification Code</h2>
            <p style="color:#ffe0b2; font-size:13px; margin:8px 0 0 0;">Secure access to your account</p>
        </div>
        <div style="padding:30px; text-align:center;">
            <p style="font-size:16px; margin-top:0;">Hi <strong>{{ name }}</strong>,</p>
            <p style="color:#555; margin-bottom:25px;">
                Use the OTP below to continue your verification process.
            </p>
            <div style="display:inline-block; padding:18px 30px; font-size:32px; letter-spacing:8px; font-weight:bold; color:#f57c00; border:2px dashed #ffcc80; border-radius:12px; background:#fff7f0; margin-bottom:20px;">
                {{ otp }}
            </div>
            <p style="font-size:14px; color:#777; margin:0 0 12px 0;">
                Valid till: <strong>{{ date }}</strong>
            </p>
            <p style="font-size:13px; color:#999; margin:0;">
                Do not share this code with anyone.
            </p>
        </div>
        <div style="background:#fff3e0; padding:15px; text-align:center; font-size:12px; color:#92400e;">
            {{ company }} Security System
        </div>
    </div>
</div>
HTML,
            'text_template' => 'Hi {{ name }}, your OTP for {{ company }} is {{ otp }}. It is valid till {{ date }}. Do not share this code with anyone.',
            'available_variables' => ["name","otp","date","company"],
        ]);

        MailTemplate::updateOrCreate(['name' => 'astrologer-kyc-approved'], [
            'subject' => 'Your astrologer profile has been approved',
            'html_template' => <<<HTML
<!--mail-template-meta:{"email_title":"Profile Approved","email_intro":"Your astrologer verification has been completed successfully and your profile is now active.","email_badge":"Approval Complete","email_footer":"This is an automated message from {{ app_name }}. If you need further assistance, please contact your administrator."}-->
<p style="margin:0 0 18px 0; font-size:18px; line-height:1.8; color:#1f2937;">Hi {{ recipient_name }},</p>
<p style="margin:0 0 20px 0;">Your astrologer profile for <strong style="color:#1f2937;">{{ astrologer_name }}</strong> has been approved. You can now continue with onboarding and start using {{ app_name }} as an approved astrologer.</p>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 22px 0; border:1px solid #d9f2e5; border-radius:18px; background:#f3fcf7;">
    <tr>
        <td style="padding:22px 24px;">
            <div style="font-size:12px; letter-spacing:1.5px; text-transform:uppercase; color:#17c666; margin-bottom:10px; font-weight:700;">Review Summary</div>
            <div style="font-size:24px; line-height:1.4; color:#0f5132; font-weight:700; margin-bottom:8px;">Approved</div>
            <div style="color:#64748b;">Reviewed on {{ reviewed_at }}</div>
        </td>
    </tr>
</table>
<p style="margin:0;">Keep your profile information current so your account stays ready for bookings and future review.</p>
HTML,
            'text_template' => 'Hi {{ recipient_name }}, your astrologer profile for {{ astrologer_name }} has been approved. Your verification is complete and your profile is now active on {{ app_name }}. Reviewed on: {{ reviewed_at }}.',
            'available_variables' => ['recipient_name', 'astrologer_name', 'reviewed_at', 'app_name'],
        ]);

        MailTemplate::updateOrCreate(['name' => 'astrologer-kyc-rejected'], [
            'subject' => 'Changes required for your astrologer profile',
            'html_template' => <<<HTML
<!--mail-template-meta:{"email_title":"Profile Update Required","email_intro":"A few profile details still need attention before we can complete your astrologer approval.","email_badge":"Action Needed","email_footer":"This is an automated message from {{ app_name }}. If anything in this review is unclear, please contact your administrator before resubmitting."}-->
<p style="margin:0 0 18px 0; font-size:18px; line-height:1.8; color:#1f2937;">Hi {{ recipient_name }},</p>
<p style="margin:0 0 20px 0;">Your astrologer profile for <strong style="color:#1f2937;">{{ astrologer_name }}</strong> has been reviewed, and a few updates are required before approval can be completed.</p>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 18px 0; border:1px solid #fde0cf; border-radius:18px; background:#fff7f2;">
    <tr>
        <td style="padding:22px 24px;">
            <div style="font-size:12px; letter-spacing:1.5px; text-transform:uppercase; color:#ea4d4d; margin-bottom:10px; font-weight:700;">Fields To Review</div>
            <div style="color:#1f2937; font-weight:600;">{{ issue_fields }}</div>
        </td>
    </tr>
</table>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 20px 0; border:1px solid #e0e7ff; border-radius:18px; background:#f8faff;">
    <tr>
        <td style="padding:22px 24px;">
            <div style="font-size:12px; letter-spacing:1.5px; text-transform:uppercase; color:#3454d1; margin-bottom:10px; font-weight:700;">Admin Note</div>
            <div style="color:#4b5563;">{{ moderation_note }}</div>
        </td>
    </tr>
</table>
<p style="margin:0 0 14px 0;">Please update the requested details and submit your profile again. Once the changes are made, our team can continue the review process.</p>
<p style="margin:0; color:#64748b; font-size:14px;">Reviewed on {{ reviewed_at }}</p>
HTML,
            'text_template' => 'Hi {{ recipient_name }}, your astrologer profile for {{ astrologer_name }} requires updates before approval. Fields to review: {{ issue_fields }}. Admin note: {{ moderation_note }}. Reviewed on: {{ reviewed_at }}. Please update the requested details and submit again on {{ app_name }}.',
            'available_variables' => ['recipient_name', 'astrologer_name', 'issue_fields', 'moderation_note', 'reviewed_at', 'app_name'],
        ]);
    }
}
