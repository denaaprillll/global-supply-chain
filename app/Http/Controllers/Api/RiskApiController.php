<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\RiskScore;
use App\Services\RiskScoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RiskApiController extends Controller
{
    public function __construct(
        protected RiskScoreService $riskScoreService
    ) {}

    /**
     * GET /api/risk
     *
     * Returns the latest risk score for every country, optionally filtered by risk level.
     */
    public function index(Request $request): JsonResponse
    {
        $latestIds = RiskScore::selectRaw('MAX(id) as id')
            ->groupBy('country_id')
            ->pluck('id');

        $scores = RiskScore::with('country:id,name,iso2,iso3,region,flag_url')
            ->whereIn('id', $latestIds)
            ->when($request->query('risk_level'), fn ($q, $level) =>
                $q->where('risk_level', $level)
            )
            ->when($request->query('region'), fn ($q, $region) =>
                $q->whereHas('country', fn ($cq) => $cq->where('region', $region))
            )
            ->orderByDesc('total_score')
            ->paginate(50);

        return response()->json($scores);
    }

    /**
     * GET /api/risk/{iso2}
     *
     * Returns the latest risk score for a specific country.
     */
    public function show(string $iso2): JsonResponse
    {
        $country = Country::where('iso2', strtoupper($iso2))->firstOrFail();

        $score = $country->latestRiskScore;

        if ($score === null) {
            return response()->json(['message' => 'No risk score available for this country.'], 404);
        }

        return response()->json([
            'country' => [
                'id'      => $country->id,
                'name'    => $country->name,
                'iso2'    => $country->iso2,
                'region'  => $country->region,
                'flag_url'=> $country->flag_url,
            ],
            'risk_score' => $score,
        ]);
    }

    /**
     * POST /api/risk/{iso2}/recalculate
     *
     * Triggers a fresh risk score calculation for a single country.
     */
    public function recalculate(string $iso2): JsonResponse
    {
        $country = Country::where('iso2', strtoupper($iso2))->firstOrFail();

        $score = $this->riskScoreService->calculateForCountry($country);

        return response()->json([
            'message'    => 'Risk score recalculated successfully.',
            'risk_score' => $score,
        ]);
    }
}
