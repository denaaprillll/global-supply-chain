<?php

namespace App\Services;

use App\Models\Country;
use App\Models\DisasterRecord;
use App\Models\ExchangeRate;
use App\Models\News;
use App\Models\RiskScore;
use App\Models\RiskWeight;
use App\Models\WeatherRecord;
use Illuminate\Support\Facades\Log;

class RiskScoreService
{
    /**
     * Fallback weights (%) when risk_weights table is empty.
     * Must sum to 100.
     */
    private const DEFAULT_WEIGHTS = [
        'economy'   => 15,
        'inflation' => 10,
        'currency'  => 20,
        'weather'   => 15,
        'disaster'  => 20,
        'political' => 10,
        'port'      =>  10,
    ];

    /** @var array<string, float> Loaded once per sync run. */
    private array $weights = [];

    // ─── Public API ───────────────────────────────────────────────

    /**
     * Calculate and persist risk scores for every active country.
     *
     * @return int Countries scored.
     */
    public function sync(): int
    {
        $this->loadWeights();

        $countries = Country::active()->get();
        $count     = 0;

        foreach ($countries as $country) {
            try {
                $this->calculateForCountry($country);
                $count++;
            } catch (\Throwable $e) {
                Log::error("RiskScoreService: failed for {$country->name}", [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        Log::info("RiskScoreService: scored {$count} countries.");

        \App\Services\ActivityLogService::generateRiskScores($count);

        return $count;
    }

    /**
     * Calculate and persist a risk score for a single country.
     * Public so controllers and Jobs can trigger per-country recalculation.
     */
    public function calculateForCountry(Country $country): RiskScore
    {
        $this->loadWeights();

        $weatherScore   = $this->calculateWeatherScore($country);
        $disasterScore  = $this->calculateDisasterScore($country);
        $currencyScore  = $this->calculateCurrencyScore($country);
        $politicalScore = $this->calculatePoliticalScore($country);
        $economyScore   = $this->calculateEconomyScore($country);
        $inflationScore = $this->calculateInflationScore($country);
        $portScore      = 0.0; // placeholder — extend when port data available

        $components = [
            'economy'   => $economyScore,
            'inflation' => $inflationScore,
            'currency'  => $currencyScore,
            'weather'   => $weatherScore,
            'disaster'  => $disasterScore,
            'political' => $politicalScore,
            'port'      => $portScore,
        ];

        $totalScore        = $this->weightedTotal($components);
        $supplyChainScore  = round(($currencyScore + $portScore + $disasterScore) / 3, 2);

        return RiskScore::updateOrCreate(
            [
                'country_id'    => $country->id,
                'calculated_at' => now()->startOfHour(),
            ],
            [
                'economy_score'      => round($economyScore,   2),
                'inflation_score'    => round($inflationScore, 2),
                'currency_score'     => round($currencyScore,  2),
                'weather_score'      => round($weatherScore,   2),
                'disaster_score'     => round($disasterScore,  2),
                'political_score'    => round($politicalScore, 2),
                'port_score'         => round($portScore,      2),
                'supply_chain_score' => $supplyChainScore,
                'total_score'        => round($totalScore,     2),
                'risk_level'         => $this->riskLevel($totalScore),
                'recommendation'     => $this->recommendation($totalScore),
            ]
        );
    }

    // ─── Score Calculators ────────────────────────────────────────

    private function calculateWeatherScore(Country $country): float
    {
        $record = WeatherRecord::where('country_id', $country->id)
            ->orderByDesc('recorded_at')
            ->first();

        return $record ? (float) $record->storm_risk : 0.0;
    }

    private function calculateDisasterScore(Country $country): float
    {
        $record = DisasterRecord::where('country_id', $country->id)
            ->orderByDesc('occurred_at')
            ->first();

        if ($record === null) {
            return 0.0;
        }

        $score = (float) ($record->magnitude ?? 0) * 10;

        // Shallow quakes (<70 km) cause more surface damage
        if ((float) ($record->depth ?? 999) < 70) {
            $score += 10;
        }

        if ($record->tsunami) {
            $score += 30;
        }

        return min($score, 100);
    }

    private function calculateCurrencyScore(Country $country): float
    {
        if (! $country->currency_id) {
            return 0.0;
        }

        $rate = ExchangeRate::where('target_currency_id', $country->currency_id)
            ->orderByDesc('recorded_at')
            ->first();

        if ($rate === null) {
            return 0.0;
        }

        $r = (float) $rate->exchange_rate;

        // Higher rate vs USD = weaker currency = higher risk score
        return match (true) {
            $r <= 1    => 10.0,
            $r <= 10   => 25.0,
            $r <= 100  => 50.0,
            $r <= 1000 => 75.0,
            default    => 100.0,
        };
    }

    /**
     * Derive political stability score from the sentiment of the most recent
     * news articles mentioning this country (last 30 days, up to 20 articles).
     *
     * Negative-dominant news → higher political risk score.
     * Positive-dominant news → lower score.
     * No news → 0 (unknown / neutral).
     */
    private function calculatePoliticalScore(Country $country): float
    {
        $articles = News::where('country_id', $country->id)
            ->where('published_at', '>=', now()->subDays(30))
            ->orderByDesc('published_at')
            ->limit(20)
            ->pluck('sentiment');

        if ($articles->isEmpty()) {
            return 0.0;
        }

        $total    = $articles->count();
        $negative = $articles->filter(fn ($s) => $s === 'Negative')->count();
        $positive = $articles->filter(fn ($s) => $s === 'Positive')->count();

        // Net sentiment ratio: –1 (all positive) → +1 (all negative)
        $ratio = ($negative - $positive) / $total;

        // Map ratio → 0–100 score
        //   ratio = -1  → score = 0  (all positive, stable)
        //   ratio =  0  → score = 30 (neutral)
        //   ratio = +1  → score = 80 (all negative, unstable)
        $score = 30 + ($ratio * 50);

        return (float) round(max(0, min($score, 100)), 2);
    }

    /**
     * Calculate economy risk score based on GDP.
     * 
     * Lower GDP indicates higher economic vulnerability and supply chain risk.
     * Higher GDP indicates economic stability and lower risk.
     * 
     * @param Country $country
     * @return float Risk score 0-100
     */
    private function calculateEconomyScore(Country $country): float
    {
        // Get latest economy data
        $economy = \App\Models\Economy::where('country_code', $country->iso3)
            ->orderByDesc('year')
            ->first();

        if ($economy === null || $economy->gdp === null) {
            return 50.0; // Unknown/no data → medium risk
        }

        $gdp = (float) $economy->gdp;

        // GDP-based risk scoring (inverse relationship)
        // High GDP = stable economy = low risk
        // Low GDP = vulnerable economy = high risk
        return match (true) {
            $gdp >= 1_000_000_000_000  => 10.0,  // > $1T  → very low risk
            $gdp >= 100_000_000_000    => 25.0,  // $100B-$1T → low risk
            $gdp >= 50_000_000_000     => 40.0,  // $50B-$100B → moderate-low risk
            $gdp >= 10_000_000_000     => 60.0,  // $10B-$50B → moderate-high risk
            default                    => 80.0,  // < $10B → high risk
        };
    }

    /**
     * Calculate inflation risk score based on annual inflation rate.
     * 
     * Stable low inflation (2-3%) is ideal.
     * High inflation or deflation indicates economic instability.
     * 
     * @param Country $country
     * @return float Risk score 0-100
     */
    private function calculateInflationScore(Country $country): float
    {
        // Get latest economy data
        $economy = \App\Models\Economy::where('country_code', $country->iso3)
            ->orderByDesc('year')
            ->first();

        if ($economy === null || $economy->inflation === null) {
            return 50.0; // Unknown/no data → medium risk
        }

        $inflation = (float) $economy->inflation;

        // Deflation (negative inflation) indicates economic recession
        if ($inflation < 0) {
            return 30.0 + (abs($inflation) * 2); // Deflation risk increases with magnitude
        }

        // Inflation-based risk scoring
        return match (true) {
            $inflation < 2      => 10.0,  // < 2% → very low risk (stable)
            $inflation < 5      => 25.0,  // 2-5% → low risk (healthy)
            $inflation < 10     => 50.0,  // 5-10% → moderate risk
            $inflation < 20     => 75.0,  // 10-20% → high risk
            default             => 95.0,  // > 20% → very high risk (hyperinflation)
        };
    }

    // ─── Aggregation ──────────────────────────────────────────────

    /**
     * @param array<string, float> $components
     */
    private function weightedTotal(array $components): float
    {
        $total = 0.0;

        foreach ($components as $indicator => $score) {
            $weight = (float) ($this->weights[$indicator]
                ?? self::DEFAULT_WEIGHTS[$indicator]
                ?? 0);

            $total += $score * ($weight / 100);
        }

        return $total;
    }

    // ─── Risk Level & Recommendation ─────────────────────────────

    private function riskLevel(float $score): string
    {
        return match (true) {
            $score < 25 => 'Low',
            $score < 50 => 'Medium',
            $score < 75 => 'High',
            default     => 'Critical',
        };
    }

    private function recommendation(float $score): string
    {
        return match (true) {
            $score < 25 =>
                'Supply chain conditions are stable. Continue regular monitoring.',
            $score < 50 =>
                'Moderate risk detected. Monitor weather and economic indicators closely.',
            $score < 75 =>
                'High risk. Consider preparing alternative suppliers and contingency routes.',
            default =>
                'Critical risk. Immediate supply chain mitigation action is recommended.',
        };
    }

    /**
     * Get the top highest-risk countries based on their latest risk scores.
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTopRiskCountries(int $limit = 10)
    {
        return RiskScore::with('country')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')->from('risk_scores')->groupBy('country_id');
            })
            ->orderByDesc('total_score')
            ->limit($limit)
            ->get();
    }

    /**
     * Load active weights from the database once; fall back to defaults
     * so the service works even before the seeder has been run.
     */
    private function loadWeights(): void
    {
        if (! empty($this->weights)) {
            return;
        }

        $db = RiskWeight::where('is_active', true)
            ->pluck('weight', 'factor_code')
            ->toArray();

        $this->weights = ! empty($db) ? $db : self::DEFAULT_WEIGHTS;
    }
}
