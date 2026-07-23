<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the public dashboard page (before login)
     */
    public function index()
    {
        // Summary stats for the public dashboard
        $stats = [
            'countries' => \App\Models\Country::active()->count(),
            'ports' => \App\Models\Port::count(),
        ];

        // Top 10 highest-risk countries for display
        $topRisk = \App\Models\RiskScore::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('risk_scores')->groupBy('country_id');
            })
            ->orderByDesc('total_score')
            ->limit(10)
            ->get();

        // All countries with risk scores for map visualization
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
                ];
            })
            ->values();

        // Top 10 country IDs for marker interaction control
        $top10CountryIds = $topRisk->pluck('country.id')->filter()->toArray();

        return view('public.dashboard.index', compact('stats', 'topRisk', 'countriesData', 'top10CountryIds'));
    }
}
