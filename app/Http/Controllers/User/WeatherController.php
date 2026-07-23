<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\WeatherRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class WeatherController extends Controller
{
    /**
     * Display weather map
     */
    public function index(): View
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

        return view('user.weather.index', compact(
            'weatherRecords',
            'stats',
            'coveredCount',
            'totalCountries',
            'lastSynced',
            'mapData'
        ));
    }

    /**
     * JSON endpoint for live weather updates
     */
    public function live(): JsonResponse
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

    /**
     * Trigger manual weather sync
     */
    public function sync(): JsonResponse
    {
        try {
            // Get total countries to sync
            $totalCountries = Country::active()
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->count();

            // Dispatch the sync job
            \App\Jobs\SyncWeatherJob::dispatch();

            return response()->json([
                'success' => true,
                'message' => 'Weather sync started',
                'total_countries' => $totalCountries,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to start weather sync: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get sync progress (for real-time updates during sync)
     */
    public function syncProgress(): JsonResponse
    {
        // Check recent log entries for sync progress
        $logFile = storage_path('logs/laravel.log');
        $progress = [
            'is_syncing' => false,
            'progress' => 0,
            'total' => 0,
            'current_country' => null,
            'message' => 'No sync in progress'
        ];

        if (file_exists($logFile)) {
            // Read last 50 lines of log file to check for sync activity
            $lines = array_slice(file($logFile), -50);
            $recentLines = array_slice($lines, -10); // Last 10 lines
            
            foreach ($recentLines as $line) {
                // Look for weather sync log patterns
                if (strpos($line, 'WeatherService: Starting sync for') !== false) {
                    preg_match('/Starting sync for (\d+) countries/', $line, $matches);
                    if ($matches) {
                        $progress['total'] = (int) $matches[1];
                        $progress['is_syncing'] = true;
                        $progress['message'] = 'Sync started';
                    }
                } elseif (strpos($line, 'WeatherService: Processing chunk') !== false) {
                    preg_match('/Processing chunk \d+, countries (\d+)-(\d+)/', $line, $matches);
                    if ($matches) {
                        $progress['progress'] = (int) $matches[2];
                        $progress['is_syncing'] = true;
                        $progress['message'] = 'Processing countries...';
                    }
                } elseif (strpos($line, 'WeatherService: Sync completed') !== false) {
                    preg_match('/Total synced: (\d+) records/', $line, $matches);
                    if ($matches) {
                        $progress['progress'] = $progress['total'];
                        $progress['is_syncing'] = false;
                        $progress['message'] = 'Sync completed successfully';
                    }
                }
            }
        }

        return response()->json($progress);
    }

    /**
     * Build map data for all active countries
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
