<?php

namespace App\Services;

use Vimeo\Vimeo;
use Illuminate\Support\Arr;

class VimeoService
{
    protected Vimeo $client;

    public function __construct()
    {
        $clientId = config('services.vimeo.client_id');
        $clientSecret = config('services.vimeo.client_secret');
        $accessToken = config('services.vimeo.access_token');

        if (empty($clientId) || empty($clientSecret) || empty($accessToken)) {
            throw new \RuntimeException('Vimeo credentials not configured. Please set VIMEO_CLIENT_ID, VIMEO_CLIENT_SECRET and VIMEO_ACCESS_TOKEN in your .env');
        }

        $this->client = new Vimeo($clientId, $clientSecret, $accessToken);
    }

    /**
     * Upload a local file to Vimeo and return the uploaded video resource data.
     * Uses the official SDK which handles the resumable upload flow.
     */
    public function uploadVideoFromPath(string $filePath, array $options = []): array
    {
        // $options can include 'name', 'description', 'privacy' => ['view' => 'unlisted'] etc.
        $defaults = [
            'name' => basename($filePath),
            'description' => '',
            'privacy' => ['view' => 'unlisted'],
        ];

        $params = array_merge($defaults, $options);

        try {
            $response = $this->client->upload($filePath, $params, 'me');

            // upload returns the video URI like /videos/{id}
            $videoUri = $response;

            // Fetch full video data
            $res = $this->client->request("{$videoUri}", [], 'GET');

            return Arr::get($res, 'body', []);
        } catch (\Throwable $e) {
            throw new \RuntimeException('Vimeo upload failed: ' . $e->getMessage(), 0, $e);
        }
    }

    public function getVideo(string $vimeoId): array
    {
        $videoUri = "/videos/{$vimeoId}";
        $res = $this->client->request($videoUri, [], 'GET');
        return Arr::get($res, 'body', []);
    }

    /**
     * Return an embeddable player link for the given Vimeo id.
     */
    public function embedLink(string $vimeoId): string
    {
        // Simple embed URL
        return "https://player.vimeo.com/video/{$vimeoId}";
    }

    /**
     * Optionally update privacy or domain restrictions for a video.
     */
    public function updatePrivacy(string $vimeoId, array $privacy): array
    {
        $videoUri = "/videos/{$vimeoId}";
        $res = $this->client->request($videoUri, ['privacy' => $privacy], 'PATCH');
        return Arr::get($res, 'body', []);
    }
}
