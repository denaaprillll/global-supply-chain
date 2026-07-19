<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Summary stats for the home dashboard
        $stats = [
            'countries' => \App\Models\Country::active()->count(),
            'ports'     => \App\Models\Port::count(),
            'weather'   => \App\Models\WeatherRecord::selectRaw('MAX(id) as id')->groupBy('country_id')->get()->count(),
            'news'      => \App\Models\News::count(),
            'disasters' => \App\Models\DisasterRecord::whereDate('occurred_at', '>=', now()->subDays(30))->count(),
            'risks'     => \App\Models\RiskScore::selectRaw('MAX(id) as id')->groupBy('country_id')->get()->count(),
        ];

        // Top 5 highest-risk countries
        $topRisk = \App\Models\RiskScore::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('risk_scores')->groupBy('country_id');
            })
            ->orderByDesc('total_score')
            ->limit(5)
            ->get();

        // Latest weather alerts
        $weatherAlerts = \App\Models\WeatherRecord::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('weather_records')->groupBy('country_id');
            })
            ->where('storm_risk', '>=', 50)
            ->orderByDesc('storm_risk')
            ->limit(5)
            ->get();

        // Latest news
        $latestNews = \App\Models\News::with('country')
            ->latest('published_at')
            ->limit(5)
            ->get();

        // Recent disasters
        $recentDisasters = \App\Models\DisasterRecord::with('country')
            ->orderByDesc('occurred_at')
            ->limit(5)
            ->get();

        // Top 5 economies by GDP
        $topEconomies = \App\Models\Economy::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('economies')->groupBy('country_code');
            })
            ->orderByDesc('gdp')
            ->limit(5)
            ->get();

        return view('public.dashboard.index', compact(
            'stats', 'topRisk', 'weatherAlerts', 'latestNews', 'recentDisasters', 'topEconomies'
        ));
    }

    /**
     * Countries listing page (was the old dashboard index).
     */
    public function countries()
    {
        $countries = Country::active()
            ->with(['latestRiskScore', 'latestWeather', 'currency'])
            ->withCount('ports')
            ->orderBy('name')
            ->get();

        $regions = $countries->pluck('region')->filter()->unique()->sort()->values();

        return view('public.countries.index', compact('countries', 'regions'));
    }

    public function show($iso2)
    {
        $country = Country::where('iso2', $iso2)
            ->with(['latestEconomy', 'latestWeather', 'latestRiskScore', 'currency', 'ports'])
            ->firstOrFail();

        return view('public.countries.show', compact('country'));
    }

    public function currency()
    {
        // Load all active countries with their single currency relation
        $countries = Country::active()
            ->with('currency')
            ->orderBy('name')
            ->get();

        return view('public.currency.index', compact('countries'));
    }

    public function news()
    {
        $news = \App\Models\News::with('country')->latest('published_at')->paginate(12);
        
        // Calculate sentiment stats for summary
        $total = \App\Models\News::count();
        $positive = \App\Models\News::where('sentiment', 'Positive')->count();
        $negative = \App\Models\News::where('sentiment', 'Negative')->count();
        $neutral = \App\Models\News::where('sentiment', 'Neutral')->count();
        
        $stats = [
            'positive_pct' => $total > 0 ? round(($positive / $total) * 100) : 0,
            'negative_pct' => $total > 0 ? round(($negative / $total) * 100) : 0,
            'neutral_pct' => $total > 0 ? round(($neutral / $total) * 100) : 0,
        ];
        
        return view('public.news.index', compact('news', 'stats'));
    }

    public function compare(Request $request)
    {
        $countries = Country::orderBy('name')->get();
        $country1 = null;
        $country2 = null;

        if ($request->has('country1') && $request->has('country2')) {
            $country1 = Country::where('iso2', $request->country1)
                ->with(['latestEconomy', 'latestWeather', 'riskScores', 'currency'])
                ->first();
            $country2 = Country::where('iso2', $request->country2)
                ->with(['latestEconomy', 'latestWeather', 'riskScores', 'currency'])
                ->first();
        }

        return view('public.compare.index', compact('countries', 'country1', 'country2'));
    }

    public function visualize()
    {
        // Get top 10 countries by GDP
        $economies = \App\Models\Economy::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('economies')->groupBy('country_code');
            })
            ->orderByDesc('gdp')
            ->limit(10)
            ->get();
        
        // Get top risk scores
        $risks = \App\Models\RiskScore::with('country')
            ->whereIn('id', function($query) {
                $query->selectRaw('MAX(id)')->from('risk_scores')->groupBy('country_id');
            })
            ->orderByDesc('total_score')->limit(10)->get();
            
        return view('public.visualize.index', compact('economies', 'risks'));
    }

    public function watchlist()
    {
        $user = auth()->user();
        $watchlists = \App\Models\Watchlist::where('user_id', $user->id)->with('country')->get();
        return view('public.watchlist.index', compact('watchlists'));
    }

    public function toggleWatchlist(Request $request, $country_id)
    {
        $user = auth()->user();
        $exists = \App\Models\Watchlist::where('user_id', $user->id)->where('country_id', $country_id)->first();
        
        if ($exists) {
            $exists->delete();
            return back()->with('success', 'Removed from watchlist.');
        } else {
            \App\Models\Watchlist::create([
                'user_id' => $user->id,
                'country_id' => $country_id
            ]);
            return back()->with('success', 'Added to watchlist.');
        }
    }
}
