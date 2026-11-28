<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SocialFeedService
{
    public function facebookPosts(): array
    {
        $pageId = Setting::get('facebook', 'page_id', '');
        $token = Setting::get('facebook', 'access_token', '');

        if (! $pageId || ! $token) {
            return [];
        }

        return Cache::remember('facebook_posts_' . $pageId, now()->addHours(3), function () use ($pageId, $token) {
            try {
                $response = Http::timeout(8)->get("https://graph.facebook.com/v19.0/{$pageId}/posts", [
                    'fields' => 'id,message,full_picture,created_time,permalink_url',
                    'limit' => 6,
                    'access_token' => $token,
                ]);

                if ($response->failed()) {
                    return [];
                }

                return collect($response->json('data') ?? [])
                    ->filter(fn ($p) => ($p['full_picture'] ?? null) !== null || ($p['message'] ?? null) !== null)
                    ->map(fn ($p) => [
                        'id' => $p['id'] ?? null,
                        'message' => mb_strimwidth((string) preg_replace('/\s+/', ' ', $p['message'] ?? $p['story'] ?? ''), 0, 120, '...'),
                        'image' => $p['full_picture'] ?? null,
                        'time' => isset($p['created_time']) ? Carbon::parse($p['created_time'])->diffForHumans() : '',
                        'url' => $p['permalink_url'] ?? '#',
                    ])
                    ->take(6)
                    ->values()
                    ->toArray();
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    public function instagramPosts(): array
    {
        $igId = Setting::get('instagram', 'business_id', '');
        $token = Setting::get('facebook', 'access_token', '');

        if (! $igId || ! $token) {
            return [];
        }

        return Cache::remember('instagram_posts_' . $igId, now()->addHours(3), function () use ($igId, $token) {
            try {
                $response = Http::timeout(8)->get("https://graph.facebook.com/v19.0/{$igId}/media", [
                    'fields' => 'id,media_url,thumbnail_url,permalink,caption',
                    'limit' => 6,
                    'access_token' => $token,
                ]);

                if ($response->failed()) {
                    return [];
                }

                return collect($response->json('data') ?? [])
                    ->filter(fn ($p) => ($p['media_url'] ?? null) !== null || ($p['thumbnail_url'] ?? null) !== null)
                    ->map(fn ($p) => [
                        'id' => $p['id'] ?? null,
                        'image' => $p['media_url'] ?? $p['thumbnail_url'] ?? null,
                        'caption' => mb_strimwidth((string) preg_replace('/\s+/', ' ', $p['caption'] ?? ''), 0, 120, '...'),
                        'url' => $p['permalink'] ?? '#',
                    ])
                    ->take(6)
                    ->values()
                    ->toArray();
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    public function enabled(): bool
    {
        return (bool) (Setting::get('facebook', 'page_id', '') || Setting::get('instagram', 'business_id', ''));
    }
}
