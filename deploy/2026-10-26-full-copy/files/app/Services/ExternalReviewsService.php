<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ExternalReviewsService
{
    public function googleReviews(): array
    {
        $placeId = Setting::get('google', 'place_id', '');
        $apiKey = Setting::get('google', 'reviews_api_key', Setting::get('google', 'api_key', ''));

        if (! $placeId || ! $apiKey) {
            return [];
        }

        return Cache::remember('google_reviews_' . $placeId, now()->addHours(6), function () use ($placeId, $apiKey) {
            try {
                $response = Http::timeout(8)->get('https://maps.googleapis.com/maps/api/place/details/json', [
                    'place_id' => $placeId,
                    'fields' => 'name,rating,user_ratings_total,reviews',
                    'reviews_sort' => 'most_relevant',
                    'key' => $apiKey,
                ]);

                if ($response->failed()) {
                    return [];
                }

                $result = $response->json('result') ?? [];
                $reviews = collect($result['reviews'] ?? [])
                    ->map(fn ($r) => [
                        'author' => $r['author_name'] ?? 'Anonymous',
                        'rating' => $r['rating'] ?? 0,
                        'text' => $r['text'] ?? '',
                        'relative' => $r['relative_time_description'] ?? '',
                    ])
                    ->take(6)
                    ->values()
                    ->toArray();

                return [
                    'rating' => $result['rating'] ?? null,
                    'total' => $result['user_ratings_total'] ?? 0,
                    'reviews' => $reviews,
                ];
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    public function trustpilotConfig(): array
    {
        return [
            'business_unit_id' => Setting::get('trustpilot', 'business_unit_id', ''),
            'template_id' => Setting::get('trustpilot', 'template_id', '53aa8912dec7e10d38f59f36'),
            'locale' => Setting::get('trustpilot', 'locale', 'en-GB'),
            'profile_url' => Setting::get('trustpilot', 'profile_url', ''),
        ];
    }

    public function trustpilotReviews(): array
    {
        $businessUnitId = Setting::get('trustpilot', 'business_unit_id', '');
        $apiKey = Setting::get('trustpilot', 'api_key', '');

        if (! $businessUnitId || ! $apiKey) {
            return [];
        }

        return Cache::remember('trustpilot_reviews_' . $businessUnitId, now()->addHours(6), function () use ($businessUnitId, $apiKey) {
            try {
                $response = Http::timeout(8)->get(
                    "https://api.trustpilot.com/v1/business-units/{$businessUnitId}/reviews",
                    [
                        'apikey' => $apiKey,
                        'perPage' => 6,
                        'language' => Setting::get('trustpilot', 'locale', 'en-GB'),
                        'orderBy' => 'createdat.desc',
                    ]
                );

                if ($response->failed()) {
                    return [];
                }

                $reviews = collect($response->json('reviews') ?? [])
                    ->map(fn ($r) => [
                        'author' => data_get($r, 'consumer.displayName') ?: 'Anonymous',
                        'rating' => (int) ($r['rating'] ?? 0),
                        'text' => $r['text'] ?: $r['title'] ?? '',
                        'relative' => isset($r['createdAt']) ? \Carbon\Carbon::parse($r['createdAt'])->diffForHumans() : '',
                    ])
                    ->filter(fn ($r) => $r['text'] !== '')
                    ->take(6)
                    ->values()
                    ->toArray();

                $summary = $this->trustpilotRatingSummary($businessUnitId, $apiKey);

                return [
                    'rating' => $summary['trustScore'] ?? null,
                    'total' => $summary['total'] ?? 0,
                    'reviews' => $reviews,
                    'profile_url' => Setting::get('trustpilot', 'profile_url', ''),
                ];
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    protected function trustpilotRatingSummary(string $businessUnitId, string $apiKey): array
    {
        try {
            $response = Http::timeout(8)->get(
                "https://api.trustpilot.com/v1/business-units/{$businessUnitId}/rating_summary",
                ['apikey' => $apiKey]
            );

            if ($response->failed()) {
                return [];
            }

            return [
                'trustScore' => $response->json('trustScore'),
                'total' => data_get($response->json(), 'numberOfReviews.total', 0),
            ];
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function enabled(): bool
    {
        $googleConfigured = (bool) Setting::get('google', 'place_id', '');
        $trustpilotConfigured = (bool) Setting::get('trustpilot', 'business_unit_id', '');
        return $googleConfigured || $trustpilotConfigured;
    }
}
