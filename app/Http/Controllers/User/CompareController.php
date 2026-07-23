<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    /**
     * Compare two countries
     */
    public function index(Request $request)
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

        return view('user.compare.index', compact('countries', 'country1', 'country2'));
    }
}
