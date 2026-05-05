<?php

namespace App\Services;

use DateTimeImmutable;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;
use RuntimeException;

class VideoSdkService
{
    public function diagnostics(): array
    {
        $apiKey = (string) config('services.videosdk.api_key');
        $secret = (string) config('services.videosdk.secret');

        return [
            'base_url' => (string) config('services.videosdk.base_url'),
            'timeout' => (int) config('services.videosdk.timeout', 15),
            'api_key_present' => $apiKey !== '',
            'secret_present' => $secret !== '',
            'api_key_masked' => $this->maskValue($apiKey),
            'secret_masked' => $this->maskValue($secret),
        ];
    }

    public function testManagementAuth(): array
    {
        $response = $this->http()->post('/rooms', []);

        return [
            'successful' => $response->successful(),
            'status' => $response->status(),
            'body' => $response->json() ?: $response->body(),
        ];
    }

    public function preflightStatus(): array
    {
        try {
            $response = $this->http()->get('/rooms/validate/credential-check');
        } catch (RuntimeException $exception) {
            return [
                'ok' => false,
                'level' => 'danger',
                'message' => $exception->getMessage(),
            ];
        } catch (\Throwable $exception) {
            report($exception);

            return [
                'ok' => false,
                'level' => 'warning',
                'message' => 'VideoSDK could not be verified right now. Check network access and try again.',
            ];
        }

        if ($response->status() === 401) {
            return [
                'ok' => false,
                'level' => 'danger',
                'message' => 'VideoSDK credentials are invalid. Update VIDEOSDK_API_KEY and VIDEOSDK_SECRET before creating a live class.',
            ];
        }

        return [
            'ok' => true,
            'level' => 'success',
            'message' => 'VideoSDK credentials were accepted by the API.',
            'status' => $response->status(),
            'body' => Arr::wrap($response->json() ?: $response->body()),
        ];
    }

    public function createMeeting(): string
    {
        $response = $this->http()
            ->post('/rooms', []);

        if (! $response->successful()) {
            Log::error('VideoSDK create meeting failed.', [
                'status' => $response->status(),
                'body' => $response->json() ?: $response->body(),
            ]);

            throw new RuntimeException('Unable to create VideoSDK meeting.');
        }

        $meetingId = (string) ($response->json('roomId') ?? $response->json('data.roomId'));

        if ($meetingId === '') {
            Log::error('VideoSDK create meeting response missing roomId.', [
                'body' => $response->json() ?: $response->body(),
            ]);

            throw new RuntimeException('VideoSDK meeting response did not contain a room id.');
        }

        return $meetingId;
    }

    public function generateToken(string $meetingId, int $userId, string $role): string
    {
        $issuedAt = now()->timestamp;
        $expiresAt = now()->addHours(8)->timestamp;

        $payload = [
            'apikey' => $this->apiKey(),
            'permissions' => $role === 'host'
                ? ['allow_join', 'allow_mod']
                : ['allow_join'],
            'version' => 2,
            'roles' => ['rtc'],
            'roomId' => $meetingId,
            'participantId' => (string) $userId,
            'iat' => $issuedAt,
            'exp' => $expiresAt,
            'jti' => sprintf('%s-%s-%s', $userId, $role, $issuedAt),
        ];

        return $this->encodeJwt($payload, $this->secret());
    }

    public function endMeeting(string $meetingId): void
    {
        $response = $this->http()->post('/rooms/deactivate', [
            'roomId' => $meetingId,
        ]);

        if (! $response->successful()) {
            Log::error('VideoSDK end meeting failed.', [
                'meeting_id' => $meetingId,
                'status' => $response->status(),
                'body' => $response->json() ?: $response->body(),
            ]);

            throw new RuntimeException('Unable to end VideoSDK meeting.');
        }
    }

    public function getMeeting(string $meetingId): array
    {
        $response = $this->http()->get('/rooms/' . $meetingId);

        if (! $response->successful()) {
            Log::warning('VideoSDK get meeting failed.', [
                'meeting_id' => $meetingId,
                'status' => $response->status(),
                'body' => $response->json() ?: $response->body(),
            ]);

            throw new RuntimeException('Unable to fetch VideoSDK meeting details.');
        }

        return $response->json() ?: [];
    }

    public function recordingUrlForMeeting(string $meetingId): ?string
    {
        $payload = $this->getMeeting($meetingId);

        foreach ([
            'recording_url',
            'recordingUrl',
            'playback_url',
            'playbackUrl',
            'data.recording_url',
            'data.recordingUrl',
            'data.playback_url',
            'data.playbackUrl',
            'data.recordings.0.file_url',
            'data.recordings.0.fileUrl',
            'data.recordings.0.url',
            'data.recordings.0.playback_url',
            'data.recordings.0.playbackUrl',
            'data.room.recording_url',
            'data.room.recordingUrl',
            'data.room.playback_url',
            'data.room.playbackUrl',
        ] as $path) {
            $value = Arr::get($payload, $path);

            if (is_string($value) && $value !== '') {
                return $value;
            }
        }

        return null;
    }

    protected function http(): PendingRequest
    {
        return Http::baseUrl(rtrim(config('services.videosdk.base_url'), '/').'/v2')
            ->acceptJson()
            ->asJson()
            ->timeout((int) config('services.videosdk.timeout', 15))
            ->withHeaders([
                'Authorization' => $this->managementToken(),
            ]);
    }

    protected function managementToken(): string
    {
        return $this->encodeJwt([
            'apikey' => $this->apiKey(),
            'permissions' => ['allow_join', 'allow_mod'],
            'iat' => now()->timestamp,
            'exp' => now()->addMinutes(10)->timestamp,
        ], $this->secret());
    }

    protected function apiKey(): string
    {
        $apiKey = (string) config('services.videosdk.api_key');

        if ($apiKey === '') {
            throw new RuntimeException('VideoSDK API key is not configured.');
        }

        return $apiKey;
    }

    protected function secret(): string
    {
        $secret = (string) config('services.videosdk.secret');

        if ($secret === '') {
            throw new RuntimeException('VideoSDK secret is not configured.');
        }

        return $secret;
    }

    protected function encodeJwt(array $payload, string $secret): string
    {
        $configuration = Configuration::forSymmetricSigner(
            new Sha256(),
            InMemory::plainText($secret)
        );

        $builder = $configuration->builder();

        if (isset($payload['iat'])) {
            $builder = $builder->issuedAt(new DateTimeImmutable('@' . $payload['iat']));
            unset($payload['iat']);
        }

        if (isset($payload['exp'])) {
            $builder = $builder->expiresAt(new DateTimeImmutable('@' . $payload['exp']));
            unset($payload['exp']);
        }

        if (isset($payload['jti'])) {
            $builder = $builder->identifiedBy((string) $payload['jti']);
            unset($payload['jti']);
        }

        foreach ($payload as $claim => $value) {
            $builder = $builder->withClaim($claim, $value);
        }

        return $builder->getToken($configuration->signer(), $configuration->signingKey())->toString();
    }

    protected function maskValue(string $value): string
    {
        if ($value === '') {
            return '[missing]';
        }

        if (strlen($value) <= 8) {
            return str_repeat('*', strlen($value));
        }

        return substr($value, 0, 4) . str_repeat('*', max(strlen($value) - 8, 4)) . substr($value, -4);
    }
}
