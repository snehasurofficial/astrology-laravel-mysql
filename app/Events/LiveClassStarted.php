<?php

namespace App\Events;

use App\Models\LiveClass;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LiveClassStarted
{
    use Dispatchable, SerializesModels;

    public function __construct(public LiveClass $liveClass)
    {
    }
}
