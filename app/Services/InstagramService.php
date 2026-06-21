<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class InstagramService
{
    protected string $token;
    protected string $apiBase = 'https://graph.instagram.com';

    public function __construct()
    {
        $this->token = config('services.instagram.token', '');
    }

    public function getPosts(int $limit = 12): array
    {
        if (empty($this->token)) {
            return [];
        }

        return Cache::remember('instagram_posts', 3600, function () use ($limit) {
            $response = Http::withOptions(['verify' => false])
                ->get("{$this->apiBase}/me/media", [
                    'fields'       => 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp',
                    'limit'        => $limit,
                    'access_token' => $this->token,
                ]);

            if ($response->successful()) {
                $data = $response->json()['data'] ?? [];
                // Return only VIDEO posts
                return array_values(array_filter($data, fn($p) =>
                    ($p['media_type'] ?? '') === 'VIDEO'
                ));
            }

            return [];
        });
    }
}
