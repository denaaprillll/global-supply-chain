<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Show the public landing page (before login)
     */
    public function index()
    {
        // Summary stats for the public landing page
        $stats = [
            'countries' => \App\Models\Country::active()->count(),
            'high_risk' => \App\Models\RiskScore::whereIn('id', function ($q) {
                    $q->selectRaw('MAX(id)')->from('risk_scores')->groupBy('country_id');
                })
                ->where('risk_level', 'High')
                ->orWhere('risk_level', 'Critical')
                ->count(),
            'ports' => \App\Models\Port::count(),
            'api_active' => 7, // Jumlah API sources yang aktif
            'news_today' => \App\Models\News::whereDate('published_at', today())->count(),
        ];

        // Top 10 highest-risk countries for display
        $topRiskCountries = \App\Models\RiskScore::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('risk_scores')->groupBy('country_id');
            })
            ->orderByDesc('total_score')
            ->limit(10)
            ->get();

        // All countries with risk scores for map visualization
        $countriesMapData = \App\Models\RiskScore::with('country')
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
                ];
            })
            ->values();

        return view('user.landing', compact('stats', 'topRiskCountries', 'countriesMapData'));
    }
}
