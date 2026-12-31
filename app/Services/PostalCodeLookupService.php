<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class PostalCodeLookupService
{
    private const ENDPOINT = 'https://kodepos.api.hizb.or.id/api/v1/postal-codes/';

    /**
     * @return array<int, array{id: string, village: string, district: string, city: string, province: string}>|null
     */
    public function lookup(string $postalCode): ?array
    {
        if (preg_match('/^\d{5}$/D', $postalCode) !== 1) {
            return null;
        }

        try {
            return Cache::remember('postal-code.lookup.'.$postalCode, now()->addDays(7), function () use ($postalCode): ?array {
                $response = Http::acceptJson()
                    ->connectTimeout(2)
                    ->timeout(5)
                    ->get(self::ENDPOINT.$postalCode);

                if (! $response->successful()) {
                    return null;
                }

                $rows = $response->json('data');

                if (! is_array($rows)) {
                    return null;
                }

                return collect($rows)
                    ->filter(fn (mixed $row): bool => is_array($row)
                        && filled($row['name'] ?? null)
                        && filled($row['district'] ?? null)
                        && filled($row['regency'] ?? null)
                        && filled($row['province'] ?? null))
                    ->map(fn (array $row, int $index): array => [
                        'id' => (string) ($row['id'] ?? $index),
                        'village' => trim((string) $row['name']),
                        'district' => trim((string) $row['district']),
                        'city' => trim((string) $row['regency']),
                        'province' => trim((string) $row['province']),
                    ])
                    ->values()
                    ->all();
            });
        } catch (Throwable) {
            return null;
        }
    }
}
