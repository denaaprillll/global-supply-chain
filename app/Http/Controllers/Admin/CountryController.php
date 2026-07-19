<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::with(['currency', 'latestRiskScore'])
            ->active()
            ->orderBy('name')
            ->paginate(25);

        return view('admin.countries.index', compact('countries'));
    }

    public function show(Country $country)
    {
        $country->load([
            'currency',
            'languages',
            'latestWeather',
            'latestDisaster',
            'latestRiskScore',
        ]);

        $riskHistory = $country->riskScores()
            ->orderByDesc('calculated_at')
            ->limit(30)
            ->get();

        return view('admin.countries.show', compact('country', 'riskHistory'));
    }
}
