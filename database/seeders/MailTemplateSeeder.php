<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MailTemplate;

class MailTemplateSeeder extends Seeder
{
    public function run()
    {
        MailTemplate::create([
            'name' => 'welcome-email',
            'subject' => 'Welcome, {{ name }}!',
            'html_template' => '<h1>Hello {{ name }}</h1><p>Welcome to {{ company }}. Your registered email is {{ email }}.</p><p>Login link: {{ link }}</p><p>Date: {{ date }}</p>',
            'text_template' => 'Hello {{ name }},\nWelcome to {{ company }}. Email: {{ email }}. Link: {{ link }}. Date: {{ date }}',

            // ✅ FIXED
            'available_variables' => ["name","email","phone","company","address","date","otp","link"],
        ]);

        MailTemplate::create([
            'name' => 'otp-email',
            'subject' => 'Your One-Time Password - {{ company }}',
            'html_template' => '<p>Hi {{ name }},</p><p>Your OTP is: <strong>{{ otp }}</strong></p><p>Valid till: {{ date }}</p>',
            'text_template' => 'Your OTP is: {{ otp }} (valid till {{ date }})',

            // ✅ FIXED
            'available_variables' => ["name","otp","date","company"],
        ]);
    }
}
