<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CountryApiController extends Controller
{
    /**
     * GET /api/countries
     *
     * Returns a paginated list of active countries with their latest risk score.
     */
    public function index(Request $request): JsonResponse
    {
        $countries = Country::with(['currency', 'latestRiskScore'])
            ->active()
            ->when($request->query('search'), fn ($q, $search) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('iso2', strtoupper($search))
                  ->orWhere('iso3', strtoupper($search))
            )
            ->when($request->query('region'), fn ($q, $region) =>
                $q->where('region', $region)
            )
            ->orderBy('name')
            ->paginate(50);

        return response()->json($countries);
    }

    /**
     * GET /api/countries/{iso2}
     *
     * Returns full details for a single country including weather, disaster and risk data.
     */
    public function show(string $iso2): JsonResponse
    {
        $country = Country::with([
            'currency',
            'languages',
            'latestWeather',
            'latestDisaster',
            'latestRiskScore',
        ])->where('iso2', strtoupper($iso2))->firstOrFail();

        return response()->json($country);
    }
}
