<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AuthkeyWhatsappService
{
    /**
     * Send an OTP via WhatsApp using AuthKey API.
     */
    public function sendOtp(string $countryCode, string $mobile, string $otp): bool
    {
        $baseUrl = config('services.authkey.base_url');
        $token = config('services.authkey.token');
        $wid = config('services.authkey.wid');
        $type = config('services.authkey.type', 'text');

        if (!$baseUrl || !$token || !$wid) {
            Log::error('AuthKey WhatsApp configuration is missing.');
            return false;
        }

        $payload = [
            'country_code' => $countryCode,
            'mobile' => $mobile,
            'wid' => $wid,
            'type' => $type,
            'bodyValues' => [
                '1' => $otp,
            ],
        ];

        try {
            /** @var \Illuminate\Http\Client\Response $response */
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $token,
                'Content-Type' => 'application/json',
            ])->post($baseUrl, $payload);

            if (!$response->successful()) {
                Log::error('Failed to send WhatsApp OTP via AuthKey', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Exception while sending WhatsApp OTP via AuthKey', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
