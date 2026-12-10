<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use SimpleXMLElement;
use Throwable;

class BmkgWeatherService
{
    private const FORECAST_URL = 'https://api.bmkg.go.id/publik/prakiraan-cuaca';

    private const ALERT_FEED_URL = 'https://www.bmkg.go.id/alerts/nowcast';

    private const TOURISM_LOCATIONS = [
        [
            'slug' => 'kota-tua',
            'name' => 'Kota Tua',
            'locality' => 'Pinangsia · Taman Sari',
            'adm4' => '31.73.03.1008',
        ],
        [
            'slug' => 'monas',
            'name' => 'Monas · Gambir',
            'locality' => 'Gambir · Jakarta Pusat',
            'adm4' => '31.71.01.1001',
        ],
        [
            'slug' => 'senayan-gbk',
            'name' => 'Senayan · GBK',
            'locality' => 'Senayan · Kebayoran Baru',
            'adm4' => '31.74.07.1006',
        ],
        [
            'slug' => 'blok-m',
            'name' => 'Blok M · Taman Literasi',
            'locality' => 'Melawai · Kebayoran Baru',
            'adm4' => '31.74.07.1001',
        ],
    ];

    /**
     * @return array{
     *     areas: array<int, array<string, mixed>>,
     *     warnings: array{available: bool, items: array<int, array<string, string>>, updated_at: ?string, checked_at: string},
     *     source_url: string
     * }
     */
    public function forTourismAreas(string $locale = 'id'): array
    {
        $locale = $locale === 'en' ? 'en' : 'id';

        return [
            'areas' => $this->forecastsForTourismAreas(),
            'warnings' => $this->activeJakartaWarnings($locale),
            'source_url' => 'https://data.bmkg.go.id/prakiraan-cuaca/',
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function forecastsForTourismAreas(): array
    {
        $areasBySlug = [];
        $pending = [];

        foreach (self::TOURISM_LOCATIONS as $location) {
            $freshKey = 'bmkg.forecast.v1.'.$location['adm4'];
            $cached = Cache::get($freshKey);

            if (is_array($cached)) {
                $areasBySlug[$location['slug']] = $cached + ['stale' => false];

                continue;
            }

            $area = $this->staleForecast($location);
            if (Cache::get('bmkg.forecast.failed.v1.'.$location['adm4'])) {
                $areasBySlug[$location['slug']] = $area;

                continue;
            }

            $pending[$location['slug']] = $location;
        }

        if ($pending !== []) {
            try {
                $responses = Http::pool(function (Pool $pool) use ($pending): array {
                    $requests = [];
                    foreach ($pending as $slug => $location) {
                        $requests[$slug] = $pool->as($slug)
                            ->connectTimeout(3)
                            ->timeout(8)
                            ->acceptJson()
                            ->get(self::FORECAST_URL, ['adm4' => $location['adm4']]);
                    }

                    return $requests;
                });
            } catch (Throwable $exception) {
                Log::notice('BMKG forecast request failed.', ['exception' => $exception::class]);
                $responses = [];
            }

            foreach ($pending as $slug => $location) {
                $response = $responses[$slug] ?? null;
                $payload = $response instanceof Response && $response->successful() ? $response->json() : null;
                $forecast = is_array($payload) ? $this->normalizeForecast($payload, $location) : null;

                if ($forecast !== null) {
                    Cache::put('bmkg.forecast.v1.'.$location['adm4'], $forecast, now()->addMinutes(60));
                    Cache::put('bmkg.forecast.stale.v1.'.$location['adm4'], $forecast, now()->addDay());
                    Cache::forget('bmkg.forecast.failed.v1.'.$location['adm4']);
                    $areasBySlug[$slug] = $forecast + ['stale' => false];

                    continue;
                }

                Cache::put('bmkg.forecast.failed.v1.'.$location['adm4'], true, now()->addMinutes(3));
                Log::notice('BMKG forecast is temporarily unavailable.', ['adm4' => $location['adm4']]);
                $areasBySlug[$slug] = $this->staleForecast($location);
            }
        }

        return array_values(array_map(
            fn (array $location): array => $areasBySlug[$location['slug']] ?? $this->unavailableForecast($location),
            self::TOURISM_LOCATIONS
        ));
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  array{name: string, locality: string, slug: string, adm4: string}  $location
     * @return array<string, mixed>|null
     */
    private function normalizeForecast(array $payload, array $location): ?array
    {
        $rows = [];
        $collectRows = function (mixed $value) use (&$collectRows, &$rows): void {
            if (! is_array($value)) {
                return;
            }

            if (isset($value['local_datetime'], $value['weather_desc'])) {
                $rows[] = $value;

                return;
            }

            foreach ($value as $child) {
                $collectRows($child);
            }
        };
        $collectRows($payload['data'] ?? []);

        $slots = collect($rows)->map(function (array $row): ?array {
            try {
                $time = CarbonImmutable::parse((string) $row['local_datetime'], 'Asia/Jakarta');
            } catch (Throwable) {
                return null;
            }

            return [
                'timestamp' => $time->toIso8601String(),
                'time' => $time->format('H:i'),
                'condition' => (string) ($row['weather_desc'] ?? 'Belum tersedia'),
                'condition_en' => (string) ($row['weather_desc_en'] ?? $row['weather_desc'] ?? 'Unavailable'),
                'temperature' => is_numeric($row['t'] ?? null) ? (int) round((float) $row['t']) : null,
                'humidity' => is_numeric($row['hu'] ?? null) ? (int) $row['hu'] : null,
                'wind_speed' => is_numeric($row['ws'] ?? null) ? (int) round((float) $row['ws']) : null,
            ];
        })->filter()->sortBy('timestamp')->values();

        if ($slots->isEmpty()) {
            return null;
        }

        $now = now('Asia/Jakarta');
        $upcoming = $slots->filter(fn (array $slot): bool => CarbonImmutable::parse($slot['timestamp'])->greaterThanOrEqualTo($now));
        if ($upcoming->isEmpty()) {
            $upcoming = $slots;
        }
        $upcoming = $upcoming->take(4)->values();
        $current = $upcoming->first();
        $analysisDate = data_get($rows, '0.analysis_date');

        try {
            $analysisAt = $analysisDate
                ? CarbonImmutable::parse((string) $analysisDate, 'UTC')->setTimezone('Asia/Jakarta')->format('d M Y, H:i').' WIB'
                : null;
        } catch (Throwable) {
            $analysisAt = null;
        }

        $condition = mb_strtolower($current['condition']);
        $recommendation = match (true) {
            str_contains($condition, 'petir') || str_contains($condition, 'hujan lebat') || str_contains($condition, 'badai') => 'severe',
            str_contains($condition, 'hujan') => 'rain',
            ($current['temperature'] ?? 0) >= 33 => 'hot',
            default => 'normal',
        };

        return [
            'available' => true,
            'slug' => $location['slug'],
            'name' => $location['name'],
            'locality' => $location['locality'],
            'forecast' => $current,
            'upcoming' => $upcoming->all(),
            'recommendation' => $recommendation,
            'analysis_at' => $analysisAt,
            'checked_at' => now('Asia/Jakarta')->format('d M Y, H:i').' WIB',
        ];
    }

    /**
     * @param  array{name: string, locality: string, slug: string, adm4: string}  $location
     * @return array<string, mixed>
     */
    private function staleForecast(array $location): array
    {
        $cached = Cache::get('bmkg.forecast.stale.v1.'.$location['adm4']);

        if (is_array($cached)) {
            return $cached + ['stale' => true];
        }

        return $this->unavailableForecast($location);
    }

    /**
     * @param  array{name: string, locality: string, slug: string, adm4: string}  $location
     * @return array<string, mixed>
     */
    private function unavailableForecast(array $location): array
    {
        return [
            'available' => false,
            'stale' => false,
            'slug' => $location['slug'],
            'name' => $location['name'],
            'locality' => $location['locality'],
            'forecast' => null,
            'upcoming' => [],
            'recommendation' => null,
            'analysis_at' => null,
            'checked_at' => now('Asia/Jakarta')->format('d M Y, H:i').' WIB',
        ];
    }

    /**
     * @return array{available: bool, items: array<int, array<string, string>>, updated_at: ?string, checked_at: string}
     */
    private function activeJakartaWarnings(string $locale): array
    {
        return Cache::remember('bmkg.alerts.jakarta.v1.'.$locale, now()->addMinutes(5), function () use ($locale): array {
            $checkedAt = now('Asia/Jakarta')->format('d M Y, H:i').' WIB';

            try {
                $response = Http::connectTimeout(3)
                    ->timeout(8)
                    ->get(self::ALERT_FEED_URL.'/'.$locale);

                if (! $response->successful()) {
                    return ['available' => false, 'items' => [], 'updated_at' => null, 'checked_at' => $checkedAt];
                }

                $feed = simplexml_load_string($response->body(), SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
                if ($feed === false) {
                    return ['available' => false, 'items' => [], 'updated_at' => null, 'checked_at' => $checkedAt];
                }

                $items = [];
                foreach ($feed->channel->item ?? [] as $item) {
                    $title = trim((string) $item->title);
                    $description = trim(preg_replace('/\s+/u', ' ', (string) $item->description) ?? '');
                    if (! str_contains(mb_strtolower($title), 'jakarta') && ! str_contains(mb_strtolower($description), 'jakarta')) {
                        continue;
                    }

                    $link = trim((string) $item->link);
                    if (parse_url($link, PHP_URL_HOST) !== 'www.bmkg.go.id') {
                        continue;
                    }

                    $items[] = [
                        'title' => $title,
                        'description' => Str::limit($description, 320),
                        'link' => $link,
                        'published_at' => $this->formatFeedDate((string) $item->pubDate),
                    ];
                }

                return [
                    'available' => true,
                    'items' => array_slice($items, 0, 3),
                    'updated_at' => $this->formatFeedDate((string) ($feed->channel->lastBuildDate ?? '')),
                    'checked_at' => $checkedAt,
                ];
            } catch (Throwable $exception) {
                Log::notice('BMKG warning feed request failed.', ['exception' => $exception::class]);

                return ['available' => false, 'items' => [], 'updated_at' => null, 'checked_at' => $checkedAt];
            }
        });
    }

    private function formatFeedDate(string $date): string
    {
        try {
            return CarbonImmutable::parse($date)->setTimezone('Asia/Jakarta')->format('d M Y, H:i').' WIB';
        } catch (Throwable) {
            return 'Waktu tidak tersedia';
        }
    }
}
