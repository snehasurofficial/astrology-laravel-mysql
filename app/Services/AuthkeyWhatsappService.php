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

    /**
     * Send a booking confirmation template via WhatsApp using AuthKey API.
     */
    public function sendBookingConfirmation(
        string $mobile,
        string $wid,
        string $customerName,
        string $bookingWith,
        string $serviceName,
        string $appointmentDate,
        string $appointmentTime
    ): bool {
        $baseUrl = config('services.authkey.base_url');
        $token = config('services.authkey.token');
        $type = config('services.authkey.type', 'text');

        if (!$baseUrl || !$token || !$wid) {
            Log::error('AuthKey WhatsApp booking confirmation configuration is missing.');
            return false;
        }

        $payload = [
            'country_code' => 91,
            'mobile' => $mobile,
            'wid' => $wid,
            'type' => $type,
            'bodyValues' => [
                '1' => $customerName,
                '2' => $bookingWith,
                '3' => $serviceName,
                '4' => $appointmentDate,
                '5' => $appointmentTime,
            ],
        ];

        try {
            /** @var \Illuminate\Http\Client\Response $response */
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $token,
                'Content-Type' => 'application/json',
            ])->post($baseUrl, $payload);

            if (!$response->successful()) {
                Log::error('Failed to send WhatsApp booking confirmation via AuthKey', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Exception while sending WhatsApp booking confirmation via AuthKey', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Send a booking rescheduled template via WhatsApp using AuthKey API.
     */
    public function sendBookingRescheduled(
        string $mobile,
        string $wid,
        string $customerName,
        string $bookingWith,
        string $appointmentDate,
        string $appointmentTime
    ): bool {
        $baseUrl = config('services.authkey.base_url');
        $token = config('services.authkey.token');
        $type = config('services.authkey.type', 'text');

        if (!$baseUrl || !$token || !$wid) {
            Log::error('AuthKey WhatsApp booking rescheduled configuration is missing.');
            return false;
        }

        $payload = [
            'country_code' => 91,
            'mobile' => $mobile,
            'wid' => $wid,
            'type' => $type,
            'bodyValues' => [
                '1' => $customerName,
                '2' => $bookingWith,
                '3' => $appointmentDate,
                '4' => $appointmentTime,
            ],
        ];

        try {
            /** @var \Illuminate\Http\Client\Response $response */
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $token,
                'Content-Type' => 'application/json',
            ])->post($baseUrl, $payload);

            if (!$response->successful()) {
                Log::error('Failed to send WhatsApp booking rescheduled message via AuthKey', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Exception while sending WhatsApp booking rescheduled message via AuthKey', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Send a booking cancelled template via WhatsApp using AuthKey API.
     */
    public function sendBookingCancelled(
        string $mobile,
        string $wid,
        string $customerName,
        string $bookingWith,
        string $appointmentDate,
        string $appointmentTime
    ): bool {
        $baseUrl = config('services.authkey.base_url');
        $token = config('services.authkey.token');
        $type = config('services.authkey.type', 'text');

        if (!$baseUrl || !$token || !$wid) {
            Log::error('AuthKey WhatsApp booking cancelled configuration is missing.');
            return false;
        }

        $payload = [
            'country_code' => 91,
            'mobile' => $mobile,
            'wid' => $wid,
            'type' => $type,
            'bodyValues' => [
                '1' => $customerName,
                '2' => $bookingWith,
                '3' => $appointmentDate,
                '4' => $appointmentTime,
            ],
        ];

        try {
            /** @var \Illuminate\Http\Client\Response $response */
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $token,
                'Content-Type' => 'application/json',
            ])->post($baseUrl, $payload);

            if (!$response->successful()) {
                Log::error('Failed to send WhatsApp booking cancelled message via AuthKey', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Exception while sending WhatsApp booking cancelled message via AuthKey', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }





}
