<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;

class PlaceSearchService
{
    private const ENDPOINT = 'https://nominatim.openstreetmap.org/search';

    /** @return array{status: 'ok'|'rate_limited'|'unavailable', results: array<int, array{label: string, latitude: float, longitude: float}>} */
    public function search(string $query): array
    {
        $query = trim($query);
        $cacheKey = 'osm.place-search.'.hash('sha256', mb_strtolower($query));

        if (Cache::has($cacheKey)) {
            return ['status' => 'ok', 'results' => Cache::get($cacheKey, [])];
        }

        $limiterKey = 'nominatim-public-global';
        if (RateLimiter::tooManyAttempts($limiterKey, 1)) {
            return ['status' => 'rate_limited', 'results' => []];
        }

        // The public Nominatim service allows at most one request per second per application.
        RateLimiter::hit($limiterKey, 1);

        try {
            $response = Http::acceptJson()
                ->withUserAgent(config('app.name').' place-search ('.config('app.url').')')
                ->connectTimeout(5)
                ->timeout(10)
                ->get(self::ENDPOINT, [
                    'q' => $query,
                    'format' => 'jsonv2',
                    'countrycodes' => 'id',
                    'limit' => 5,
                    'addressdetails' => 0,
                ]);

            if (! $response->successful() || ! is_array($response->json())) {
                return ['status' => 'unavailable', 'results' => []];
            }

            $results = collect($response->json())
                ->filter(fn (mixed $place): bool => is_array($place)
                    && is_numeric($place['lat'] ?? null)
                    && is_numeric($place['lon'] ?? null)
                    && filled($place['display_name'] ?? null))
                ->map(fn (array $place): array => [
                    'label' => trim((string) $place['display_name']),
                    'latitude' => (float) $place['lat'],
                    'longitude' => (float) $place['lon'],
                ])
                ->values()
                ->all();

            Cache::put($cacheKey, $results, now()->addDays(7));

            return ['status' => 'ok', 'results' => $results];
        } catch (\Throwable) {
            return ['status' => 'unavailable', 'results' => []];
        }
    }
}
