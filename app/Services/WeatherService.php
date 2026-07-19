<?php

namespace App\Services;

use App\Models\Country;
use App\Models\WeatherRecord;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    private const API_URL    = 'https://api.open-meteo.com/v1/forecast';

    /**
     * How many countries to fetch in one HTTP pool batch.
     * Open-Meteo is free, no rate limits — 50 concurrent requests is safe.
     */
    private const CHUNK_SIZE = 50;

    private const REQUEST_FIELDS = [
        'temperature_2m',
        'relative_humidity_2m',
        'precipitation',
        'pressure_msl',
        'weather_code',
        'wind_speed_10m',
    ];

    // ─── Public API ───────────────────────────────────────────────

    /**
     * Sync current weather for every active country that has coordinates.
     * Returns the number of records upserted.
     */
    public function sync(): int
    {
        $countries = Country::active()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $total   = 0;
        $failed  = 0;

        foreach ($countries->chunk(self::CHUNK_SIZE) as $chunk) {
            [$saved, $errors] = $this->processChunk($chunk);
            $total  += $saved;
            $failed += $errors;
        }

        Log::info("WeatherService: synced {$total} records, {$failed} failed.");

        return $total;
    }

    /**
     * Sync weather for a single country by ID (used by scheduler
     * for lightweight, targeted refreshes).
     */
    public function syncCountry(Country $country): bool
    {
        try {
            $response = Http::timeout(30)->get(self::API_URL, [
                'latitude'  => $country->latitude,
                'longitude' => $country->longitude,
                'current'   => implode(',', self::REQUEST_FIELDS),
            ]);

            if (! $response->successful()) {
                return false;
            }

            $data = $response->json();

            if (! isset($data['current'])) {
                return false;
            }

            $this->saveWeather($country, $data);

            return true;
        } catch (\Throwable $e) {
            Log::warning("WeatherService::syncCountry failed [{$country->name}]: " . $e->getMessage());

            return false;
        }
    }

    // ─── Private Helpers ─────────────────────────────────────────

    /**
     * Fire a concurrent HTTP pool for the chunk, then persist results.
     *
     * @param  \Illuminate\Support\Collection $chunk
     * @return array{int, int}  [$saved, $errors]
     */
    private function processChunk($chunk): array
    {
        $responses = Http::pool(function ($pool) use ($chunk) {
            $reqs = [];

            foreach ($chunk as $country) {
                $reqs[$country->id] = $pool
                    ->timeout(60)
                    ->get(self::API_URL, [
                        'latitude'  => $country->latitude,
                        'longitude' => $country->longitude,
                        'current'   => implode(',', self::REQUEST_FIELDS),
                    ]);
            }

            return $reqs;
        });

        $saved  = 0;
        $errors = 0;

        foreach ($chunk as $country) {
            try {
                $response = $responses[$country->id] ?? null;

                if ($response === null || $response instanceof \Throwable) {
                    Log::warning("WeatherService: no response for [{$country->name}]");
                    $errors++;
                    continue;
                }

                if (! $response->successful()) {
                    Log::warning("WeatherService: HTTP {$response->status()} for [{$country->name}]");
                    $errors++;
                    continue;
                }

                $data = $response->json();

                if (! isset($data['current'])) {
                    $errors++;
                    continue;
                }

                $this->saveWeather($country, $data);
                $saved++;

            } catch (\Throwable $e) {
                Log::error("WeatherService: exception for [{$country->name}]: " . $e->getMessage());
                $errors++;
            }
        }

        return [$saved, $errors];
    }

    private function saveWeather(Country $country, array $data): void
    {
        $current = $data['current'];

        WeatherRecord::updateOrCreate(
            [
                'country_id'  => $country->id,
                'recorded_at' => $current['time'],
            ],
            [
                'city'                => $country->capital ?? $country->name,
                'timezone'            => $data['timezone'] ?? null,
                'temperature'         => $current['temperature_2m']        ?? null,
                'rainfall'            => $current['precipitation']          ?? null,
                'wind_speed'          => $current['wind_speed_10m']         ?? null,
                'humidity'            => $current['relative_humidity_2m']   ?? null,
                'pressure'            => $current['pressure_msl']           ?? null,
                'weather_code'        => $current['weather_code']           ?? null,
                'storm_risk'          => $this->calculateStormRisk($current),
                'weather_status'      => $this->weatherStatus((int) ($current['weather_code'] ?? 0)),
                'weather_description' => $this->weatherDescription((int) ($current['weather_code'] ?? 0)),
                'source'              => 'Open-Meteo',
            ]
        );
    }

    private function calculateStormRisk(array $current): int
    {
        $risk      = 0;
        $wind      = (float) ($current['wind_speed_10m']  ?? 0);
        $rain      = (float) ($current['precipitation']   ?? 0);
        $code      = (int)   ($current['weather_code']    ?? 0);

        // Wind contribution
        if ($wind >= 60) $risk += 40;
        elseif ($wind >= 40) $risk += 25;
        elseif ($wind >= 20) $risk += 10;

        // Rain contribution
        if ($rain >= 40) $risk += 40;
        elseif ($rain >= 10) $risk += 25;
        elseif ($rain >= 2)  $risk += 10;

        // Thunderstorm code bonus
        if (in_array($code, [95, 96, 99], true)) $risk += 20;

        return min($risk, 100);
    }

    private function weatherStatus(int $code): string
    {
        return match (true) {
            $code === 0                                => 'Clear',
            in_array($code, [1, 2, 3], true)           => 'Cloudy',
            in_array($code, [45, 48], true)             => 'Fog',
            in_array($code, [51, 53, 55, 56, 57], true) => 'Drizzle',
            in_array($code, [61, 63, 65, 66, 67], true) => 'Rain',
            in_array($code, [71, 73, 75, 77], true)     => 'Snow',
            in_array($code, [80, 81, 82], true)         => 'Rain Shower',
            in_array($code, [85, 86], true)             => 'Snow Shower',
            in_array($code, [95, 96, 99], true)         => 'Thunderstorm',
            default                                    => 'Unknown',
        };
    }

    private function weatherDescription(int $code): string
    {
        return match ($code) {
            0  => 'Clear sky',
            1  => 'Mainly clear',
            2  => 'Partly cloudy',
            3  => 'Overcast',
            45 => 'Fog',
            48 => 'Depositing rime fog',
            51 => 'Light drizzle',
            53 => 'Moderate drizzle',
            55 => 'Dense drizzle',
            61 => 'Light rain',
            63 => 'Moderate rain',
            65 => 'Heavy rain',
            71 => 'Light snow',
            73 => 'Moderate snow',
            75 => 'Heavy snow',
            80 => 'Rain showers',
            81 => 'Heavy rain showers',
            82 => 'Violent rain showers',
            85 => 'Snow showers',
            86 => 'Heavy snow showers',
            95 => 'Thunderstorm',
            96 => 'Thunderstorm with hail',
            99 => 'Heavy thunderstorm with hail',
            default => 'Unknown',
        };
    }
}
