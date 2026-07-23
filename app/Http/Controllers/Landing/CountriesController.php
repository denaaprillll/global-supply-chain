<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\RiskScore;
use Illuminate\View\View;
use Illuminate\Http\Request;

class CountriesController extends Controller
{
    /**
     * Display the Countries page with pagination and search
     */
    public function index(Request $request): View
    {
        $query = Country::query();
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('iso2', 'like', "%{$search}%")
                  ->orWhere('capital', 'like', "%{$search}%")
                  ->orWhere('region', 'like', "%{$search}%");
            });
        }

        // Get countries with risk scores
        $countries = $query->with(['riskScores' => function($q) {
            $q->latest()->limit(1);
        }])->paginate(12);

        return view('landing.countries', [
            'countries' => $countries,
            'search' => $request->input('search', ''),
        ]);
    }
}
