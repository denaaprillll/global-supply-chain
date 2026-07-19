<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\DisasterRecord;
use App\Models\Port;
use App\Models\RiskScore;
use App\Models\WeatherRecord;
use App\Models\Economy;

class DashboardController extends Controller
{
    public function index()
    {
        $latestRiskIds    = $this->latestRiskScoreIds();
        $latestWeatherIds = $this->latestWeatherIds();

        $stats = [
            'countries'      => Country::active()->count(),
            'high_risk'      => RiskScore::whereIn('risk_level', ['High', 'Critical'])
                                    ->whereIn('id', $latestRiskIds)
                                    ->count(),
            'weather_alerts' => WeatherRecord::where('storm_risk', '>=', 50)
                                    ->whereIn('id', $latestWeatherIds)
                                    ->count(),
            'disasters'      => DisasterRecord::whereDate('occurred_at', '>=', now()->subDays(30))
                                    ->count(),
            'ports'          => Port::count(),
            'economies'      => Economy::selectRaw('MAX(id) as id')->groupBy('country_code')->get()->count(),
        ];

        $topRisk = RiskScore::with('country')
            ->whereIn('id', $latestRiskIds)
            ->orderByDesc('total_score')
            ->limit(10)
            ->get();

        $recentDisasters = DisasterRecord::with('country')
            ->orderByDesc('occurred_at')
            ->limit(5)
            ->get();

        $recentWeather = WeatherRecord::with('country')
            ->orderByDesc('recorded_at')
            ->limit(5)
            ->get();

        $topEconomies = Economy::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('economies')->groupBy('country_code');
            })
            ->orderByDesc('gdp')
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats',
            'topRisk',
            'recentDisasters',
            'recentWeather',
            'topEconomies'
        ));
    }

    // ─── Helpers ─────────────────────────────────────────────────

    /**
     * Return IDs of the latest risk score per country.
     * Returns [0] on empty DB so whereIn() always has a valid list.
     */
    private function latestRiskScoreIds(): array
    {
        $ids = RiskScore::selectRaw('MAX(id) as id')
            ->groupBy('country_id')
            ->pluck('id')
            ->toArray();

        return empty($ids) ? [0] : $ids;
    }

    /**
     * Return IDs of the latest weather record per country.
     * Returns [0] on empty DB so whereIn() always has a valid list.
     */
    private function latestWeatherIds(): array
    {
        $ids = WeatherRecord::selectRaw('MAX(id) as id')
            ->groupBy('country_id')
            ->pluck('id')
            ->toArray();

        return empty($ids) ? [0] : $ids;
    }
}
