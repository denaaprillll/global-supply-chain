<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\RiskScore;
use App\Services\RiskScoreService;
use Illuminate\Http\Request;

class RiskScoreController extends Controller
{
    public function __construct(
        protected RiskScoreService $riskScoreService
    ) {}

    public function index(Request $request)
    {
        $query = RiskScore::with('country')
            ->whereIn('id', $this->latestScoreIds());

        if ($level = $request->query('risk_level')) {
            $query->where('risk_level', $level);
        }

        if ($search = $request->query('search')) {
            $query->whereHas('country', fn ($q) =>
                $q->where('name', 'like', "%{$search}%")
            );
        }

        $scores = $query->orderByDesc('total_score')->paginate(25)->withQueryString();

        $levels = ['Low', 'Medium', 'High', 'Critical'];

        return view('admin.risk_scores.index', compact('scores', 'levels'));
    }

    public function show(Country $country)
    {
        $latest = $country->latestRiskScore;
        $history = $country->riskScores()
            ->orderByDesc('calculated_at')
            ->limit(30)
            ->get();

        return view('admin.risk_scores.show', compact('country', 'latest', 'history'));
    }

    public function recalculate(Country $country)
    {
        $score = $this->riskScoreService->calculateForCountry($country);

        return back()->with('success', "Risk score recalculated for {$country->name}: {$score->total_score} ({$score->risk_level})");
    }

    // ─── Helpers ─────────────────────────────────────────────────

    private function latestScoreIds(): array
    {
        return RiskScore::selectRaw('MAX(id) as id')
            ->groupBy('country_id')
            ->pluck('id')
            ->toArray();
    }
}
