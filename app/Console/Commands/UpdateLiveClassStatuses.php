<?php

namespace App\Console\Commands;

use App\Services\LiveClassService;
use Illuminate\Console\Command;

class UpdateLiveClassStatuses extends Command
{
    protected $signature = 'live-classes:sync-status';

    protected $description = 'Update live class statuses based on the scheduled time window';

    public function handle(LiveClassService $liveClasses): int
    {
        $updated = $liveClasses->syncStatuses();

        $this->info("Updated {$updated} live class records.");

        return self::SUCCESS;
    }
}
