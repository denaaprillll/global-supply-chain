<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of countries
     */
    public function index()
    {
        $countries = Country::active()
            ->with(['latestRiskScore', 'latestWeather', 'currency'])
            ->withCount('ports')
            ->orderBy('name')
            ->get();

        $regions = $countries->pluck('region')->filter()->unique()->sort()->values();

        return view('user.countries.index', compact('countries', 'regions'));
    }

    /**
     * Display the specified country
     */
    public function show($iso2)
    {
        $country = Country::where('iso2', $iso2)
            ->with(['latestEconomy', 'latestWeather', 'latestRiskScore', 'currency', 'ports'])
            ->firstOrFail();

        return view('user.countries.show', compact('country'));
    }
}
