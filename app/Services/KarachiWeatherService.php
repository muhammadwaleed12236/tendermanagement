<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class KarachiWeatherService
{
    public const CACHE_KEY = 'erp_karachi_live_weather_v1';
    public const STALE_CACHE_KEY = 'erp_karachi_live_weather_stale_v1';
    public const CACHE_MINUTES = 8;

    /**
     * Return live current weather for Karachi (Asia/Karachi), cached with graceful fallback.
     *
     * @return array{
     *   temp: string,
     *   temp_c: int,
     *   cond: string,
     *   icon_key: string,
     *   weather_code: int|null,
     *   is_day: bool,
     *   is_live: bool,
     *   source: string,
     *   updated_at: string
     * }
     */
    public function current(bool $forceRefresh = false): array
    {
        if ($forceRefresh) {
            Cache::forget(self::CACHE_KEY);
        }

        $cached = Cache::get(self::CACHE_KEY);
        if (is_array($cached) && !empty($cached['is_live'])) {
            return $cached;
        }

        $live = $this->fetchFromOpenMeteo();
        if ($live !== null) {
            Cache::put(self::CACHE_KEY, $live, now()->addMinutes(self::CACHE_MINUTES));
            Cache::put(self::STALE_CACHE_KEY, $live, now()->addMinutes(90));
            return $live;
        }

        $stale = Cache::get(self::STALE_CACHE_KEY);
        if (is_array($stale) && !empty($stale['temp'])) {
            return array_merge($stale, ['is_live' => false, 'source' => 'cache_fallback']);
        }

        return $this->fallbackByPktHour();
    }

    protected function fetchFromOpenMeteo(): ?array
    {
        $url = 'https://api.open-meteo.com/v1/forecast';
        $query = [
            'latitude' => 24.8607,
            'longitude' => 67.0011,
            'current' => 'temperature_2m,weather_code,is_day',
            'timezone' => 'Asia/Karachi',
        ];

        $response = null;
        try {
            $response = Http::timeout(4)
                ->connectTimeout(2)
                ->acceptJson()
                ->get($url, $query);
        } catch (Throwable) {
            $caBundle = $this->detectCaBundle();
            if ($caBundle !== null) {
                try {
                    $response = Http::withOptions(['verify' => $caBundle])
                        ->timeout(4)
                        ->connectTimeout(2)
                        ->acceptJson()
                        ->get($url, $query);
                } catch (Throwable) {
                    $response = null;
                }
            }
            if ($response === null) {
                try {
                    $response = Http::timeout(4)
                        ->connectTimeout(2)
                        ->acceptJson()
                        ->get('http://api.open-meteo.com/v1/forecast', $query);
                } catch (Throwable) {
                    return null;
                }
            }
        }

        if (!$response || !$response->successful()) {
            return null;
        }

        $json = $response->json();
        $current = $json['current'] ?? null;
        if (!is_array($current) || !array_key_exists('temperature_2m', $current)) {
            return null;
        }

        $tempC = (int) round((float) $current['temperature_2m']);
        $code = isset($current['weather_code']) ? (int) $current['weather_code'] : 0;
        $isDay = isset($current['is_day']) ? ((int) $current['is_day'] === 1) : $this->isDaytimeNow();
        $mapped = $this->mapWmoCondition($code, $isDay);

        return [
            'temp' => $tempC . '°C',
            'temp_c' => $tempC,
            'cond' => $mapped['cond'],
            'icon_key' => $mapped['icon_key'],
            'weather_code' => $code,
            'is_day' => $isDay,
            'is_live' => true,
            'source' => 'open-meteo',
            'updated_at' => (string) ($current['time'] ?? now('Asia/Karachi')->toIso8601String()),
        ];
    }

    protected function detectCaBundle(): ?string
    {
        $openBaseDir = (string) ini_get('open_basedir');
        $candidates = [
            (string) ini_get('curl.cainfo'),
            (string) ini_get('openssl.cafile'),
            PHP_OS_FAMILY === 'Windows' ? 'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt' : '/etc/ssl/certs/ca-certificates.crt',
            PHP_OS_FAMILY === 'Windows' ? 'C:\\xampp\\php\\extras\\ssl\\cacert.pem' : '/etc/pki/tls/certs/ca-bundle.crt',
            base_path('vendor/composer/ca-bundle/res/cacert.pem'),
        ];

        foreach ($candidates as $path) {
            $path = trim($path);
            if ($path === '') {
                continue;
            }
            if ($openBaseDir !== '' && PHP_OS_FAMILY !== 'Windows') {
                $allowed = array_filter(explode(PATH_SEPARATOR, $openBaseDir));
                $inScope = false;
                foreach ($allowed as $dir) {
                    if (str_starts_with($path, rtrim($dir, '/\\') . DIRECTORY_SEPARATOR)) {
                        $inScope = true;
                        break;
                    }
                }
                if (!$inScope) {
                    continue;
                }
            }
            if (@is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * @return array{cond: string, icon_key: string}
     */
    public function mapWmoCondition(int $code, bool $isDay): array
    {
        return match (true) {
            $code === 0 => [
                'cond' => $isDay ? 'Sunny' : 'Clear Night',
                'icon_key' => $isDay ? 'clear_day' : 'clear_night',
            ],
            $code === 1 => [
                'cond' => $isDay ? 'Mainly Clear' : 'Mostly Clear',
                'icon_key' => $isDay ? 'partly_cloudy_day' : 'partly_cloudy_night',
            ],
            $code === 2 => [
                'cond' => 'Partly Cloudy',
                'icon_key' => $isDay ? 'partly_cloudy_day' : 'partly_cloudy_night',
            ],
            $code === 3 => [
                'cond' => 'Cloudy',
                'icon_key' => 'cloudy',
            ],
            in_array($code, [45, 48], true) => [
                'cond' => 'Foggy',
                'icon_key' => 'fog',
            ],
            in_array($code, [51, 53, 55, 56, 57], true) => [
                'cond' => 'Light Drizzle',
                'icon_key' => 'rain',
            ],
            in_array($code, [61, 63, 65, 66, 67, 80, 81, 82], true) => [
                'cond' => 'Rainy',
                'icon_key' => 'rain',
            ],
            in_array($code, [71, 73, 75, 77, 85, 86], true) => [
                'cond' => 'Cold & Windy',
                'icon_key' => 'cloudy',
            ],
            in_array($code, [95, 96, 99], true) => [
                'cond' => 'Thunderstorm',
                'icon_key' => 'thunder',
            ],
            default => [
                'cond' => $isDay ? 'Partly Cloudy' : 'Clear Night',
                'icon_key' => $isDay ? 'partly_cloudy_day' : 'clear_night',
            ],
        };
    }

    public function fallbackByPktHour(): array
    {
        $hour = (int) now('Asia/Karachi')->format('H');
        $isDay = $this->isDaytimeNow();

        $defaults = match (true) {
            $hour >= 5 && $hour < 12 => ['temp_c' => 28, 'cond' => 'Sunny', 'icon_key' => 'clear_day'],
            $hour >= 12 && $hour < 17 => ['temp_c' => 32, 'cond' => 'Partly Cloudy', 'icon_key' => 'partly_cloudy_day'],
            $hour >= 17 && $hour < 21 => ['temp_c' => 26, 'cond' => 'Partly Cloudy', 'icon_key' => 'partly_cloudy_night'],
            default => ['temp_c' => 24, 'cond' => 'Clear Night', 'icon_key' => 'clear_night'],
        };

        return [
            'temp' => $defaults['temp_c'] . '°C',
            'temp_c' => $defaults['temp_c'],
            'cond' => $defaults['cond'],
            'icon_key' => $defaults['icon_key'],
            'weather_code' => null,
            'is_day' => $isDay,
            'is_live' => false,
            'source' => 'pkt_fallback',
            'updated_at' => now('Asia/Karachi')->toIso8601String(),
        ];
    }

    protected function isDaytimeNow(): bool
    {
        $hour = (int) now('Asia/Karachi')->format('H');
        return $hour >= 6 && $hour < 18;
    }
}
