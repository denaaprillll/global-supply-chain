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
            ->orderByDesc('total_score')
            ->limit(10)
            ->get();
            
        return view('user.visualize.index', compact('economies', 'risks'));
    }
}
