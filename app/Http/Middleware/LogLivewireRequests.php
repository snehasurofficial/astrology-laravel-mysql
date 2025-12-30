<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LogLivewireRequests
{
    public function handle(Request $request, Closure $next)
    {
        try {
            $path = $request->path();
            if (strpos($path, 'livewire/message') !== false) {
                $payload = [
                    'time' => now()->toDateTimeString(),
                    'method' => $request->method(),
                    'path' => $request->path(),
                    'ip' => $request->ip(),
                    'headers' => array_intersect_key($request->headers->all(), array_flip(['x-csrf-token','x-xsrf-token','x-requested-with','referer'])),
                    'body' => $request->all(),
                ];

                $line = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
                file_put_contents(storage_path('logs/livewire-debug.log'), $line, FILE_APPEND | LOCK_EX);
            }
        } catch (\Throwable $e) {
            // ignore logging failures
        }

        return $next($request);
    }
}
