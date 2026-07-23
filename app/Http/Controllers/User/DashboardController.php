<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display user dashboard with comprehensive data
     */
    public function index()
    {
        // Summary stats for the dashboard
        $stats = [
            'countries' => \App\Models\Country::active()->count(),
            'ports'     => \App\Models\Port::count(),
        ];

        // Top 10 highest-risk countries
        $topRisk = \App\Models\RiskScore::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('risk_scores')->groupBy('country_id');
            })
            ->orderByDesc('total_score')
            ->limit(10)
            ->get();

        // All countries with risk scores for map
        $countriesData = \App\Models\RiskScore::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('risk_scores')->groupBy('country_id');
            })
            ->get()
            ->filter(function($risk) {
                return $risk->country && $risk->country->latitude && $risk->country->longitude;
            })
            ->map(function($risk) {
                return [
                    'name' => $risk->country->name,
                    'lat' => $risk->country->latitude,
                    'lng' => $risk->country->longitude,
                    'risk_score' => $risk->total_score,
                    'risk_level' => $risk->risk_level,
                    'country_id' => $risk->country->id,
                    'iso2' => $risk->country->iso2,
                    'flag_url' => $risk->country->flag_url,
                    'region' => $risk->country->region ?? 'Unknown',
                    'currency' => $risk->country->currency ? $risk->country->currency->code : 'USD',
                ];
            })
            ->values();

        // Top 10 country IDs for marker interaction control
        $top10CountryIds = $topRisk->pluck('country.id')->filter()->toArray();

        // Build risk breakdown data for JavaScript (iso2 → scores)
        $riskBreakdownData = \App\Models\RiskScore::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('risk_scores')->groupBy('country_id');
            })
            ->get()
            ->filter(function($risk) {
                return $risk->country && $risk->country->iso2;
            })
            ->mapWithKeys(function($risk) {
                return [
                    $risk->country->iso2 => [
                        'weather' => (float) ($risk->weather_score ?? 0),
                        'economy' => (float) ($risk->economy_score ?? 0),
                        'inflation' => (float) ($risk->inflation_score ?? 0),
                        'currency' => (float) ($risk->currency_score ?? 0),
                        'disaster' => (float) ($risk->disaster_score ?? 0),
                        'port' => (float) ($risk->port_score ?? 0),
                        'total' => (float) ($risk->total_score ?? 0),
                    ]
                ];
            })
            ->toArray();

        // Latest disaster records per country
        $disasterData = \App\Models\DisasterRecord::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('disaster_records')->groupBy('country_id');
            })
            ->where('occurred_at', '>=', now()->subDays(30))
            ->get()
            ->mapWithKeys(function($disaster) {
                return [
                    $disaster->country_id => [
                        'magnitude' => $disaster->magnitude ?? 0,
                        'tsunami' => $disaster->tsunami ?? false,
                        'place' => $disaster->place ?? 'Unknown',
                        'occurred_at' => $disaster->occurred_at?->diffForHumans() ?? 'Unknown',
                    ]
                ];
            })
            ->toArray();

        // Latest weather records per country
        $weatherData = \App\Models\WeatherRecord::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('weather_records')->groupBy('country_id');
            })
            ->get()
            ->mapWithKeys(function($weather) {
                return [
                    $weather->country_id => [
                        'temperature' => $weather->temperature ?? null,
                        'weather_status' => $weather->weather_status ?? 'Unknown',
                        'wind_speed' => $weather->wind_speed ?? null,
                        'humidity' => $weather->humidity ?? null,
                        'rainfall' => $weather->rainfall ?? null,
                        'pressure' => $weather->pressure ?? null,
                        'recorded_at' => $weather->recorded_at?->diffForHumans() ?? 'Never',
                    ]
                ];
            })
            ->toArray();

        return view('user.dashboard.index', compact(
            'stats', 'topRisk', 'countriesData', 'top10CountryIds', 
            'riskBreakdownData', 'disasterData', 'weatherData'
        ));
    }
}
