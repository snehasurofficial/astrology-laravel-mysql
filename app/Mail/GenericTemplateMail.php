<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class GenericTemplateMail extends Mailable
{
    public $templateName;
    public $dataArr;

    public function __construct($templateName, array $data = [])
    {
        $this->templateName = $templateName;
        $this->dataArr = $data;
    }

    public function build()
    {
        return $this->mailTemplate($this->templateName)
                    ->with($this->dataArr);
    }
}
