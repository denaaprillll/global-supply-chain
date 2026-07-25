<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VisualizeController extends Controller
{
    /**
     * Display data visualizations
     */
    public function index()
    {
        // 1. Dashboard Summary Counts
        $totalCountries = \App\Models\Country::count();
        $totalPorts = \App\Models\Port::count();
        $totalWeatherRecords = \App\Models\WeatherRecord::count();
        $totalEconomyRecords = \App\Models\Economy::count();
        $totalExchangeRates = \App\Models\ExchangeRate::count();
        $totalNewsArticles = \App\Models\News::count();
        $totalRiskScores = \App\Models\RiskScore::count();

        // 2. Global Risk Map Coords (active countries with latest risk score)
        $mapData = \App\Models\Country::with('latestRiskScore')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($c) {
                return [
                    'name' => $c->name,
                    'lat' => (float) $c->latitude,
                    'lng' => (float) $c->longitude,
                    'score' => $c->latestRiskScore ? (float) $c->latestRiskScore->total_score : null,
                    'level' => $c->latestRiskScore ? $c->latestRiskScore->risk_level : 'No Data',
                    'flag' => $c->flag_url ?: ''
                ];
            });

        // 3 & 4. Top Highest and Lowest Risk Countries
        $topHighestRisk = \App\Models\Country::with('latestRiskScore')
            ->whereHas('latestRiskScore')
            ->get()
            ->sortByDesc('latestRiskScore.total_score')
            ->take(10);

        $topLowestRisk = \App\Models\Country::with('latestRiskScore')
            ->whereHas('latestRiskScore')
            ->get()
            ->sortBy('latestRiskScore.total_score')
            ->take(10);

        // 5. Weather Analytics (Latest records for top 10 countries by storm risk)
        $weatherData = \App\Models\WeatherRecord::with('country')
            ->whereIn('id', function($q) {
                $q->selectRaw('MAX(id)')->from('weather_records')->groupBy('country_id');
            })
            ->orderByDesc('storm_risk')
            ->limit(10)
            ->get();

        // 6. Economy Analytics (GDP, inflation, growth for top 10 countries by GDP)
        $economyData = \App\Models\Economy::with('country')
            ->whereIn('id', function($q) {
                $q->selectRaw('MAX(id)')->from('economies')->groupBy('country_code');
            })
            ->orderByDesc('gdp')
            ->limit(10)
            ->get();

        // 7. Currency Analytics (Exchange rates targeting USD)
        $currencyData = \App\Models\ExchangeRate::with('baseCurrency')
            ->whereIn('id', function($q) {
                $q->selectRaw('MAX(id)')->from('exchange_rates')->groupBy('base_currency_id');
            })
            ->orderBy('exchange_rate')
            ->limit(10)
            ->get();

        // 8. Port Analytics (Top 10 countries by port counts)
        $portData = \App\Models\Port::selectRaw('country_id, count(*) as total')
            ->groupBy('country_id')
            ->orderByDesc('total')
            ->with('country')
            ->limit(10)
            ->get();

        // 9. News Analytics (Distribution counts per category)
        $newsData = \App\Models\News::selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        // 10. Risk Composition (Overall average risk elements across DB)
        $riskComposition = \App\Models\RiskScore::selectRaw('
            AVG(weather_score) as weather,
            AVG(economy_score) as economy,
            AVG(port_score) as port,
            AVG(political_score) as political,
            AVG(inflation_score) as inflation,
            AVG(currency_score) as currency,
            AVG(disaster_score) as disaster,
            AVG(supply_chain_score) as supply_chain
        ')->first();

        return view('user.visualize.index', compact(
            'totalCountries',
            'totalPorts',
            'totalWeatherRecords',
            'totalEconomyRecords',
            'totalExchangeRates',
            'totalNewsArticles',
            'totalRiskScores',
            'mapData',
            'topHighestRisk',
            'topLowestRisk',
            'weatherData',
            'economyData',
            'currencyData',
            'portData',
            'newsData',
            'riskComposition'
        ));
    }
}
