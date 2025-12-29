<?php

namespace App\Models;

use Spatie\MailTemplates\Models\MailTemplate as BaseMailTemplate;


class MailTemplate extends BaseMailTemplate
{
    protected $fillable = [
        'name',
        'subject',
        'html_template',
        'text_template',
        'available_variables',
    ];

    protected $casts = [
        'available_variables' => 'array',
    ];

}
