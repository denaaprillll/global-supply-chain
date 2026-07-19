<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Port;
use App\Models\WeatherRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class MapController extends Controller
{
    // ─── Weather map ─────────────────────────────────────────────

    public function weather(): View
    {
        // Latest weather record per country
        $latestIds = WeatherRecord::selectRaw('MAX(id) as id')
            ->groupBy('country_id')
            ->pluck('id');

        $weatherRecords = WeatherRecord::with('country')
            ->whereIn('id', $latestIds)
            ->orderByDesc('storm_risk')
            ->get();

        // Stats
        $stats = [
            'storm'    => $weatherRecords->where('storm_risk', '>=', 50)->count(),
            'moderate' => $weatherRecords->whereBetween('storm_risk', [20, 49])->count(),
            'clear'    => $weatherRecords->where('storm_risk', '<', 20)->count(),
        ];

        $coveredCount   = $weatherRecords->count();
        $totalCountries = Country::active()->count();
        $lastSynced     = WeatherRecord::max('recorded_at');
        $lastSynced     = $lastSynced ? \Carbon\Carbon::parse($lastSynced) : null;

        // Build map data: all active countries (even those without weather)
        $mapData = $this->buildMapData($weatherRecords);

        return view('public.weather.index', compact(
            'weatherRecords',
            'stats',
            'coveredCount',
            'totalCountries',
            'lastSynced',
            'mapData'
        ));
    }

    /**
     * JSON endpoint — called by the front-end every 2 minutes to
     * get fresh stats + map data without a full page reload.
     */
    public function weatherLive(): JsonResponse
    {
        $latestIds = WeatherRecord::selectRaw('MAX(id) as id')
            ->groupBy('country_id')
            ->pluck('id');

        $records = WeatherRecord::with('country')
            ->whereIn('id', $latestIds)
            ->get();

        $lastSynced = WeatherRecord::max('recorded_at');

        return response()->json([
            'success'    => true,
            'last_synced' => $lastSynced
                ? \Carbon\Carbon::parse($lastSynced)->diffForHumans()
                : 'never',
            'stats' => [
                'storm'    => $records->where('storm_risk', '>=', 50)->count(),
                'moderate' => $records->whereBetween('storm_risk', [20, 49])->count(),
                'clear'    => $records->where('storm_risk', '<', 20)->count(),
                'total'    => $records->count(),
            ],
            'map_data' => $this->buildMapData($records),
        ]);
    }

    // ─── Port map ─────────────────────────────────────────────────

    /**
     * Renders the port dashboard shell.
     * No port collection is passed — the view fetches data via /api/ports/*.
     */
    public function ports(): View
    {
        $stats = [
            'total'     => Port::count(),
            'open'      => Port::where('status', 'Open')->count(),
            'limited'   => Port::where('status', 'Limited')->count(),
            'congested' => Port::where('status', 'Congested')->count(),
            'closed'    => Port::where('status', 'Closed')->count(),
        ];

        return view('public.ports.index', compact('stats'));
    }

    // ─── Helpers ─────────────────────────────────────────────────

    /**
     * Build the array passed to Leaflet — includes ALL active countries
     * so markers show even for countries without weather data yet.
     */
    private function buildMapData($weatherRecords): array
    {
        // Index weather by country_id for O(1) lookup
        $byCountry = $weatherRecords->keyBy('country_id');

        return Country::active()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['id', 'name', 'latitude', 'longitude'])
            ->map(function ($c) use ($byCountry) {
                $w = $byCountry->get($c->id);

                return [
                    'name'       => $c->name,
                    'lat'        => $c->latitude,
                    'lng'        => $c->longitude,
                    'has_data'   => $w !== null,
                    'storm_risk' => $w?->storm_risk  ?? 0,
                    'temp'       => $w?->temperature ?? null,
                    'wind'       => $w?->wind_speed  ?? null,
                    'rain'       => $w?->rainfall    ?? null,
                    'status'     => $w?->weather_status ?? null,
                    'updated'    => $w?->recorded_at?->diffForHumans() ?? 'No data',
                ];
            })
            ->values()
            ->toArray();
    }
}
