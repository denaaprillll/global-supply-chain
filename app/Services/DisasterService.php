<?php

namespace App\Services;

use App\Models\Country;
use App\Models\DisasterRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DisasterService
{
    private const API_URL       = 'https://earthquake.usgs.gov/fdsnws/event/1/query';
    private const MIN_MAGNITUDE = 6;
    private const LOOKBACK_DAYS = 30;
    private const LIMIT         = 20;

    /**
     * Sync recent significant earthquake events from the USGS API.
     *
     * @return int Number of records saved.
     */
    public function sync(): int
    {
        $response = Http::timeout(30)->get(self::API_URL, [
            'format'       => 'geojson',
            'starttime'    => now()->subDays(self::LOOKBACK_DAYS)->toDateString(),
            'endtime'      => now()->toDateString(),
            'minmagnitude' => self::MIN_MAGNITUDE,
            'limit'        => self::LIMIT,
            'orderby'      => 'time',
        ]);

        if (! $response->successful()) {
            Log::warning('DisasterService: USGS API returned HTTP ' . $response->status());
            return 0;
        }

        $data = $response->json();

        if (! isset($data['features'])) {
            return 0;
        }

        // Cache all countries with coordinates to avoid N+1 queries.
        $countries = Country::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $count = 0;

        foreach ($data['features'] as $feature) {
            $properties  = $feature['properties'];
            $coordinates = $feature['geometry']['coordinates'];

            $country = $this->findNearestCountry(
                (float) $coordinates[1],
                (float) $coordinates[0],
                $countries
            );

            DisasterRecord::updateOrCreate(
                ['event_id' => $feature['id']],
                [
                    'country_id'  => $country?->id,
                    'place'       => $properties['place'] ?? 'Unknown',
                    'latitude'    => $coordinates[1],
                    'longitude'   => $coordinates[0],
                    'depth'       => $coordinates[2] ?? 0,
                    'magnitude'   => $properties['mag'] ?? 0,
                    'tsunami'     => (bool) ($properties['tsunami'] ?? false),
                    'occurred_at' => Carbon::createFromTimestampMs($properties['time']),
                    'source'      => 'USGS Earthquake API',
                ]
            );

            $count++;
        }

        Log::info("DisasterService: synced {$count} earthquake events.");

        return $count;
    }

    // ─── Private Helpers ─────────────────────────────────────────

    /**
     * @param  \Illuminate\Database\Eloquent\Collection $countries
     */
    private function findNearestCountry(float $latitude, float $longitude, $countries): ?Country
    {
        $nearest     = null;
        $minDistance = PHP_FLOAT_MAX;

        foreach ($countries as $country) {
            $distance = $this->haversine(
                $latitude,
                $longitude,
                (float) $country->latitude,
                (float) $country->longitude
            );

            if ($distance < $minDistance) {
                $minDistance = $distance;
                $nearest     = $country;
            }
        }

        return $nearest;
    }

    private function haversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo   = deg2rad($lat2);
        $lonTo   = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(
            pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)
        ));

        return $earthRadius * $angle;
    }
}
