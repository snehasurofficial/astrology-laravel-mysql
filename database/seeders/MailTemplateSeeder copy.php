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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f5ef; font-family:Georgia, 'Times New Roman', serif; color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:linear-gradient(180deg, #eef6ef 0%, #f7f4ed 100%); margin:0; padding:32px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="640" cellspacing="0" cellpadding="0" style="width:640px; max-width:640px; background:#ffffff; border-radius:24px; overflow:hidden; box-shadow:0 20px 52px rgba(30, 41, 59, 0.10);">
                    <tr>
                        <td style="background:linear-gradient(135deg, #234e52 0%, #2c7a7b 52%, #d4a373 100%); padding:42px 44px 30px 44px; color:#ffffff;">
                            <div style="font-size:12px; letter-spacing:2px; text-transform:uppercase; opacity:0.92; margin-bottom:14px;">{{ company }}</div>
                            <div style="font-size:34px; line-height:1.2; font-weight:700; margin-bottom:12px;">Welcome, {{ name }}</div>
                            <div style="font-size:16px; line-height:1.8; max-width:470px; opacity:0.96;">Your account details have been registered successfully and your journey with {{ company }} starts here.</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 44px 18px 44px;">
                            <div style="font-size:16px; line-height:1.9; color:#374151; margin-bottom:24px;">
                                We are glad to have you with us. Your registered email is <strong style="color:#111827;">{{ email }}</strong>.
                            </div>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:22px; border:1px solid #d9e6de; border-radius:18px; background:#f8fcf9;">
                                <tr>
                                    <td style="padding:22px 24px;">
                                        <div style="font-size:12px; letter-spacing:1.5px; text-transform:uppercase; color:#2f6f68; margin-bottom:10px;">Quick Details</div>
                                        <div style="font-size:15px; line-height:1.9; color:#4b5563;">Phone: {{ phone }}</div>
                                        <div style="font-size:15px; line-height:1.9; color:#4b5563;">Address: {{ address }}</div>
                                        <div style="font-size:15px; line-height:1.9; color:#4b5563;">Date: {{ date }}</div>
                                    </td>
                                </tr>
                            </table>
                            <div style="margin-bottom:28px;">
                                <a href="{{ link }}" style="display:inline-block; background:#234e52; color:#ffffff; text-decoration:none; padding:14px 24px; border-radius:999px; font-size:14px; font-weight:700; letter-spacing:0.4px;">Open Your Account</a>
                            </div>
                            <div style="font-size:14px; line-height:1.9; color:#6b7280;">If the button above does not work, use this link: {{ link }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 44px 36px 44px;">
                            <div style="height:1px; background:#e8ece7; margin-bottom:18px;"></div>
                            <div style="font-size:13px; line-height:1.8; color:#6b7280;">This is an automated welcome email from {{ company }}.</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
            'text_template' => 'Hello {{ name }}, welcome to {{ company }}. Your registered email is {{ email }}. Phone: {{ phone }}. Address: {{ address }}. Login link: {{ link }}. Date: {{ date }}.',
            'available_variables' => ["name","email","phone","company","address","date","otp","link"],
        ]);

        MailTemplate::updateOrCreate(['name' => 'otp-email'], [
            'subject' => 'Your One-Time Password - {{ company }}',
            'html_template' => <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>One-Time Password</title>
</head>
<body style="margin:0; padding:0; background-color:#f5f2ea; font-family:Georgia, 'Times New Roman', serif; color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:linear-gradient(180deg, #fff7ed 0%, #f5f2ea 100%); margin:0; padding:32px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="620" cellspacing="0" cellpadding="0" style="width:620px; max-width:620px; background:#ffffff; border-radius:24px; overflow:hidden; box-shadow:0 18px 48px rgba(120, 53, 15, 0.10);">
                    <tr>
                        <td style="background:linear-gradient(135deg, #7c2d12 0%, #c2410c 58%, #f59e0b 100%); padding:38px 40px 28px 40px; color:#ffffff; text-align:center;">
                            <div style="font-size:12px; letter-spacing:2px; text-transform:uppercase; opacity:0.92; margin-bottom:14px;">{{ company }}</div>
                            <div style="font-size:32px; line-height:1.2; font-weight:700; margin-bottom:10px;">Verification Code</div>
                            <div style="font-size:15px; line-height:1.8; opacity:0.96;">Use the one-time password below to continue your secure sign-in or verification process.</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:34px 40px 18px 40px; text-align:center;">
                            <div style="font-size:18px; line-height:1.8; margin-bottom:16px; text-align:left;">Hi {{ name }},</div>
                            <div style="font-size:15px; line-height:1.9; color:#4b5563; margin-bottom:22px; text-align:left;">Your one-time password for {{ company }} is:</div>
                            <div style="display:inline-block; min-width:220px; padding:18px 26px; border-radius:20px; background:#fff7ed; border:1px solid #fed7aa; font-size:34px; line-height:1; letter-spacing:10px; font-weight:700; color:#9a3412; margin-bottom:22px;">
                                {{ otp }}
                            </div>
                            <div style="font-size:14px; line-height:1.9; color:#6b7280; margin-bottom:18px; text-align:left;">This code is valid till {{ date }}. Do not share it with anyone.</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 40px 34px 40px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #f3e1cf; border-radius:16px; background:#fffdfa;">
                                <tr>
                                    <td style="padding:18px 20px; font-size:13px; line-height:1.8; color:#6b7280;">
                                        If you did not request this code, you can ignore this email safely.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
            'text_template' => 'Hi {{ name }}, your OTP for {{ company }} is {{ otp }}. It is valid till {{ date }}. Do not share this code with anyone.',
            'available_variables' => ["name","otp","date","company"],
        ]);

        MailTemplate::updateOrCreate(['name' => 'astrologer-kyc-approved'], [
            'subject' => 'Your astrologer profile has been approved',
            'html_template' => <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Approved</title>
</head>
<body style="margin:0; padding:0; background-color:#f4efe6; font-family:Georgia, 'Times New Roman', serif; color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:linear-gradient(180deg, #f4efe6 0%, #fbf8f2 100%); margin:0; padding:32px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="640" cellspacing="0" cellpadding="0" style="width:640px; max-width:640px; background:#ffffff; border-radius:24px; overflow:hidden; box-shadow:0 18px 50px rgba(61, 44, 24, 0.12);">
                    <tr>
                        <td style="padding:0; background:linear-gradient(135deg, #1f6f5f 0%, #2f8f74 55%, #d9b66b 100%);">
                            <div style="padding:40px 44px 28px 44px; color:#ffffff;">
                                <div style="font-size:12px; letter-spacing:2px; text-transform:uppercase; opacity:0.9; margin-bottom:14px;">{{ app_name }}</div>
                                <div style="font-size:34px; line-height:1.2; font-weight:700; margin:0 0 12px 0;">Profile Approved</div>
                                <div style="font-size:16px; line-height:1.7; max-width:460px; opacity:0.95;">Your astrologer verification has been completed successfully and your profile is now active.</div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 44px 20px 44px;">
                            <div style="font-size:18px; line-height:1.8; margin-bottom:18px;">Hi {{ recipient_name }},</div>
                            <div style="font-size:16px; line-height:1.9; color:#374151; margin-bottom:24px;">
                                Your astrologer profile for <strong style="color:#111827;">{{ astrologer_name }}</strong> has been approved. You can now continue with onboarding and use {{ app_name }} as an approved astrologer.
                            </div>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:28px; border:1px solid #e8dcc6; border-radius:18px; background:#fffaf1;">
                                <tr>
                                    <td style="padding:22px 24px;">
                                        <div style="font-size:12px; letter-spacing:1.6px; text-transform:uppercase; color:#8a6a2f; margin-bottom:10px;">Review Summary</div>
                                        <div style="font-size:24px; line-height:1.4; color:#14532d; font-weight:700; margin-bottom:8px;">Approved</div>
                                        <div style="font-size:14px; line-height:1.8; color:#4b5563;">Reviewed on {{ reviewed_at }}</div>
                                    </td>
                                </tr>
                            </table>
                            <div style="font-size:15px; line-height:1.9; color:#4b5563; margin-bottom:8px;">
                                Keep your profile information current so your account remains ready for customer bookings and internal review at any time.
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 44px 38px 44px;">
                            <div style="height:1px; background:#efe4d1; margin-bottom:18px;"></div>
                            <div style="font-size:13px; line-height:1.8; color:#6b7280;">
                                This is an automated message from {{ app_name }}. If you need further assistance, please contact your administrator.
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
            'text_template' => 'Hi {{ recipient_name }}, your astrologer profile for {{ astrologer_name }} has been approved. Your verification is complete and your profile is now active on {{ app_name }}. Reviewed on: {{ reviewed_at }}.',
            'available_variables' => ['recipient_name', 'astrologer_name', 'reviewed_at', 'app_name'],
        ]);

        MailTemplate::updateOrCreate(['name' => 'astrologer-kyc-rejected'], [
            'subject' => 'Changes required for your astrologer profile',
            'html_template' => <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Changes Required</title>
</head>
<body style="margin:0; padding:0; background-color:#f7f1ea; font-family:Georgia, 'Times New Roman', serif; color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:radial-gradient(circle at top, #fff4e6 0%, #f7f1ea 42%, #f4ede3 100%); margin:0; padding:32px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="640" cellspacing="0" cellpadding="0" style="width:640px; max-width:640px; background:#ffffff; border-radius:24px; overflow:hidden; box-shadow:0 18px 50px rgba(94, 52, 25, 0.14);">
                    <tr>
                        <td style="padding:0; background:linear-gradient(135deg, #7c2d12 0%, #b45309 52%, #f1c27d 100%);">
                            <div style="padding:40px 44px 28px 44px; color:#ffffff;">
                                <div style="font-size:12px; letter-spacing:2px; text-transform:uppercase; opacity:0.9; margin-bottom:14px;">{{ app_name }}</div>
                                <div style="font-size:34px; line-height:1.2; font-weight:700; margin:0 0 12px 0;">Profile Update Required</div>
                                <div style="font-size:16px; line-height:1.7; max-width:470px; opacity:0.96;">A few profile details still need attention before we can complete your astrologer approval.</div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 44px 10px 44px;">
                            <div style="font-size:18px; line-height:1.8; margin-bottom:18px;">Hi {{ recipient_name }},</div>
                            <div style="font-size:16px; line-height:1.9; color:#374151; margin-bottom:24px;">
                                Your astrologer profile for <strong style="color:#111827;">{{ astrologer_name }}</strong> has been reviewed, and a few updates are required before approval can be completed.
                            </div>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:18px; border:1px solid #f0d6b6; border-radius:18px; background:#fff7ed;">
                                <tr>
                                    <td style="padding:22px 24px;">
                                        <div style="font-size:12px; letter-spacing:1.6px; text-transform:uppercase; color:#9a3412; margin-bottom:10px;">Fields To Review</div>
                                        <div style="font-size:16px; line-height:1.9; color:#7c2d12; font-weight:600;">{{ issue_fields }}</div>
                                    </td>
                                </tr>
                            </table>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:24px; border:1px solid #ead7f7; border-radius:18px; background:#fcf7ff;">
                                <tr>
                                    <td style="padding:22px 24px;">
                                        <div style="font-size:12px; letter-spacing:1.6px; text-transform:uppercase; color:#7c3aed; margin-bottom:10px;">Admin Note</div>
                                        <div style="font-size:15px; line-height:1.9; color:#4b5563;">{{ moderation_note }}</div>
                                    </td>
                                </tr>
                            </table>
                            <div style="font-size:15px; line-height:1.9; color:#4b5563; margin-bottom:16px;">
                                Please update the requested details and submit your profile again. Once the changes are made, our team can continue the review process.
                            </div>
                            <div style="display:inline-block; padding:10px 18px; border-radius:999px; background:#fff1dd; color:#9a3412; font-size:13px; font-weight:700; letter-spacing:0.5px; margin-bottom:24px;">
                                Reviewed on {{ reviewed_at }}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 44px 38px 44px;">
                            <div style="height:1px; background:#efe4d1; margin-bottom:18px;"></div>
                            <div style="font-size:13px; line-height:1.8; color:#6b7280;">
                                This is an automated message from {{ app_name }}. If anything in this review is unclear, please contact your administrator before resubmitting.
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
            'text_template' => 'Hi {{ recipient_name }}, your astrologer profile for {{ astrologer_name }} requires updates before approval. Fields to review: {{ issue_fields }}. Admin note: {{ moderation_note }}. Reviewed on: {{ reviewed_at }}. Please update the requested details and submit again on {{ app_name }}.',
            'available_variables' => ['recipient_name', 'astrologer_name', 'issue_fields', 'moderation_note', 'reviewed_at', 'app_name'],
        ]);
    }
}
