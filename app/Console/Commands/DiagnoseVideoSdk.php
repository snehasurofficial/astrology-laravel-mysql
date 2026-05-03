<?php

namespace App\Console\Commands;

use App\Services\VideoSdkService;
use Illuminate\Console\Command;
use Throwable;

class DiagnoseVideoSdk extends Command
{
    protected $signature = 'videosdk:diagnose';

    protected $description = 'Inspect loaded VideoSDK configuration and test management-token authentication';

    public function handle(VideoSdkService $videoSdk): int
    {
        $diagnostics = $videoSdk->diagnostics();

        $this->table(['Key', 'Value'], [
            ['base_url', $diagnostics['base_url']],
            ['timeout', (string) $diagnostics['timeout']],
            ['api_key_present', $diagnostics['api_key_present'] ? 'yes' : 'no'],
            ['secret_present', $diagnostics['secret_present'] ? 'yes' : 'no'],
            ['api_key_masked', $diagnostics['api_key_masked']],
            ['secret_masked', $diagnostics['secret_masked']],
        ]);

        try {
            $result = $videoSdk->testManagementAuth();

            $this->newLine();
            $this->info('Management token auth test completed.');
            $this->line('HTTP status: ' . $result['status']);
            $this->line('Successful: ' . ($result['successful'] ? 'yes' : 'no'));
            $this->line('Response: ' . json_encode($result['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            return $result['successful'] ? self::SUCCESS : self::FAILURE;
        } catch (Throwable $exception) {
            $this->newLine();
            $this->error('VideoSDK diagnostic failed before the API call completed.');
            $this->line($exception->getMessage());

            return self::FAILURE;
        }
    }
}