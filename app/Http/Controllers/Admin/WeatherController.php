<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WeatherRecord;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function __construct(
        protected WeatherService $weatherService
    ) {}

    public function index(Request $request)
    {
        $query = WeatherRecord::with('country')
            ->whereIn('id', $this->latestWeatherIds())
            ->orderByDesc('storm_risk');

        if ($search = $request->query('search')) {
            $query->whereHas('country', fn ($q) =>
                $q->where('name', 'like', "%{$search}%")
            );
        }

        if ($status = $request->query('status')) {
            $query->where('weather_status', $status);
        }

        $records = $query->paginate(25)->withQueryString();

        $statuses   = WeatherRecord::distinct()->pluck('weather_status')->filter()->sort()->values();
        $lastSynced = WeatherRecord::max('recorded_at');

        return view('admin.weather.index', compact('records', 'statuses', 'lastSynced'));
    }

    public function sync()
    {
        try {
            $count = $this->weatherService->sync();
            return back()->with('success', "Synced weather for {$count} countries.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Sync failed: ' . $e->getMessage());
        }
    }

    // ─── Helpers ─────────────────────────────────────────────────

    private function latestWeatherIds(): array
    {
        return WeatherRecord::selectRaw('MAX(id) as id')
            ->groupBy('country_id')
            ->pluck('id')
            ->toArray();
    }
}
