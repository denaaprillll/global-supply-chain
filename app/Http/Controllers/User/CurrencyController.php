<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Currency;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CurrencyController extends Controller
{
    /**
     * Display currency exchange rates - Simple connection to database
     */
    public function index()
    {
        // Get base currency (USD)
        $baseCur = Currency::where('code', 'USD')->first();
        
        // Load countries dengan currency yang ada di database
        $countries = Country::active()
            ->with(['currency' => function($q) {
                $q->with(['exchangeRatesAsTarget' => function($eq) {
                    // Ambil USD sebagai base currency
                    $usdCurrency = Currency::where('code', 'USD')->first();
                    if ($usdCurrency) {
                        $eq->where('base_currency_id', $usdCurrency->id)
                           ->orderBy('recorded_at', 'desc')
                           ->limit(30);
                    }
                }]);
            }])
            ->whereHas('currency') // Hanya negara yang punya currency
            ->orderBy('name')
            ->get();

        return view('user.currency.index', compact('countries', 'baseCur'));
    }

    /**
     * Show detailed currency information
     */
    public function show(Request $request, $code)
    {
        $currency = Currency::where('code', strtoupper($code))->firstOrFail();
        $baseCurrency = $request->get('base', 'USD');
        $period = $request->get('period', '30');
        
        $baseCur = Currency::where('code', $baseCurrency)->first();
        if (!$baseCur) {
            $baseCur = Currency::where('code', 'USD')->first();
        }

        // Get historical rates
        $historicalRates = ExchangeRate::where('base_currency_id', $baseCur->id)
                                     ->where('target_currency_id', $currency->id)
                                     ->where('recorded_at', '>=', now()->subDays($period))
                                     ->orderBy('recorded_at')
                                     ->get();

        // Get latest rate
        $latestRate = ExchangeRate::where('base_currency_id', $baseCur->id)
                                ->where('target_currency_id', $currency->id)
                                ->orderBy('recorded_at', 'desc')
                                ->first();

        // Get countries using this currency
        $countries = Country::where('currency_id', $currency->id)
                           ->active()
                           ->orderBy('name')
                           ->get();

        // Calculate statistics
        $rates = $historicalRates->pluck('exchange_rate');
        $highestRate = $rates->max();
        $lowestRate = $rates->min();
        $avgRate = $rates->avg();
        
        // Volatility calculation (standard deviation)
        $volatility = 0;
        if ($rates->count() > 1) {
            $mean = $avgRate;
            $variance = $rates->reduce(function ($carry, $rate) use ($mean) {
                return $carry + pow($rate - $mean, 2);
            }, 0) / ($rates->count() - 1);
            $volatility = sqrt($variance);
        }

        // Get correlation with major currencies
        $correlations = $this->calculateCorrelations($currency->id, $baseCur->id, $period);

        return view('user.currency.show', compact(
            'currency', 'baseCur', 'period', 'historicalRates', 'latestRate',
            'countries', 'highestRate', 'lowestRate', 'avgRate', 'volatility',
            'correlations'
        ));
    }

    /**
     * Currency comparison tool
     */
    public function compare(Request $request)
    {
        $currency1Code = $request->get('currency1', 'USD');
        $currency2Code = $request->get('currency2', 'EUR');
        $period = $request->get('period', '30');

        $currency1 = Currency::where('code', $currency1Code)->first();
        $currency2 = Currency::where('code', $currency2Code)->first();

        if (!$currency1 || !$currency2) {
            return redirect()->route('user.currency.index')->with('error', 'Invalid currency codes');
        }

        // Get USD as base for comparison
        $usdCurrency = Currency::where('code', 'USD')->first();

        // Get historical rates for both currencies against USD
        $rates1 = ExchangeRate::where('base_currency_id', $usdCurrency->id)
                             ->where('target_currency_id', $currency1->id)
                             ->where('recorded_at', '>=', now()->subDays($period))
                             ->orderBy('recorded_at')
                             ->get();

        $rates2 = ExchangeRate::where('base_currency_id', $usdCurrency->id)
                             ->where('target_currency_id', $currency2->id)
                             ->where('recorded_at', '>=', now()->subDays($period))
                             ->orderBy('recorded_at')
                             ->get();

        // Calculate performance metrics
        $performance1 = $this->calculatePerformance($rates1);
        $performance2 = $this->calculatePerformance($rates2);

        // Get available currencies for dropdown
        $availableCurrencies = Currency::whereHas('exchangeRatesAsTarget')
                                      ->orderBy('code')
                                      ->get();

        return view('user.currency.compare', compact(
            'currency1', 'currency2', 'period', 'rates1', 'rates2',
            'performance1', 'performance2', 'availableCurrencies'
        ));
    }

    /**
     * Currency converter API endpoint
     */
    public function convert(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'from' => 'required|string|size:3',
            'to' => 'required|string|size:3',
        ]);

        $amount = $request->get('amount');
        $fromCode = strtoupper($request->get('from'));
        $toCode = strtoupper($request->get('to'));

        if ($fromCode === $toCode) {
            return response()->json([
                'success' => true,
                'result' => $amount,
                'rate' => 1,
                'from' => $fromCode,
                'to' => $toCode,
                'amount' => $amount
            ]);
        }

        $fromCurrency = Currency::where('code', $fromCode)->first();
        $toCurrency = Currency::where('code', $toCode)->first();

        if (!$fromCurrency || !$toCurrency) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid currency code'
            ], 400);
        }

        // Get latest exchange rate
        $exchangeRate = ExchangeRate::where('base_currency_id', $fromCurrency->id)
                                  ->where('target_currency_id', $toCurrency->id)
                                  ->orderBy('recorded_at', 'desc')
                                  ->first();

        if (!$exchangeRate) {
            // Try reverse rate
            $reverseRate = ExchangeRate::where('base_currency_id', $toCurrency->id)
                                     ->where('target_currency_id', $fromCurrency->id)
                                     ->orderBy('recorded_at', 'desc')
                                     ->first();
            
            if ($reverseRate) {
                $rate = 1 / $reverseRate->exchange_rate;
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Exchange rate not available'
                ], 404);
            }
        } else {
            $rate = $exchangeRate->exchange_rate;
        }

        $result = $amount * $rate;

        return response()->json([
            'success' => true,
            'result' => round($result, 4),
            'rate' => $rate,
            'from' => $fromCode,
            'to' => $toCode,
            'amount' => $amount,
            'updated_at' => $exchangeRate ? $exchangeRate->recorded_at->toISOString() : null
        ]);
    }

    /**
     * Get historical data for AJAX charts
     */
    public function getHistoricalData(Request $request)
    {
        $currencyCode = $request->get('currency');
        $baseCurrencyCode = $request->get('base', 'USD');
        $period = $request->get('period', '30');

        $currency = Currency::where('code', $currencyCode)->first();
        $baseCurrency = Currency::where('code', $baseCurrencyCode)->first();

        if (!$currency || !$baseCurrency) {
            return response()->json(['error' => 'Invalid currency codes'], 400);
        }

        $rates = ExchangeRate::where('base_currency_id', $baseCurrency->id)
                            ->where('target_currency_id', $currency->id)
                            ->where('recorded_at', '>=', now()->subDays($period))
                            ->orderBy('recorded_at')
                            ->get(['recorded_at', 'exchange_rate', 'change_percentage']);

        return response()->json([
            'success' => true,
            'data' => $rates->map(function($rate) {
                return [
                    'date' => $rate->recorded_at->format('Y-m-d H:i'),
                    'rate' => $rate->exchange_rate,
                    'change' => $rate->change_percentage
                ];
            })
        ]);
    }

    /**
     * Calculate correlations with major currencies
     */
    private function calculateCorrelations($currencyId, $baseCurrencyId, $period)
    {
        $majorCurrencies = ['EUR', 'GBP', 'JPY', 'AUD', 'CAD', 'CHF'];
        $correlations = collect();

        $targetRates = ExchangeRate::where('base_currency_id', $baseCurrencyId)
                                 ->where('target_currency_id', $currencyId)
                                 ->where('recorded_at', '>=', now()->subDays($period))
                                 ->orderBy('recorded_at')
                                 ->pluck('exchange_rate')
                                 ->toArray();

        foreach ($majorCurrencies as $code) {
            $majorCurrency = Currency::where('code', $code)->first();
            if (!$majorCurrency || $majorCurrency->id === $currencyId) continue;

            $majorRates = ExchangeRate::where('base_currency_id', $baseCurrencyId)
                                    ->where('target_currency_id', $majorCurrency->id)
                                    ->where('recorded_at', '>=', now()->subDays($period))
                                    ->orderBy('recorded_at')
                                    ->pluck('exchange_rate')
                                    ->toArray();

            if (count($targetRates) === count($majorRates) && count($targetRates) > 1) {
                $correlation = $this->calculatePearsonCorrelation($targetRates, $majorRates);
                $correlations->push([
                    'currency' => $majorCurrency,
                    'correlation' => round($correlation, 3)
                ]);
            }
        }

        return $correlations->sortByDesc('correlation');
    }

    /**
     * Calculate Pearson correlation coefficient
     */
    private function calculatePearsonCorrelation($x, $y)
    {
        $n = count($x);
        if ($n === 0) return 0;

        $sumX = array_sum($x);
        $sumY = array_sum($y);
        $sumXY = 0;
        $sumX2 = 0;
        $sumY2 = 0;

        for ($i = 0; $i < $n; $i++) {
            $sumXY += $x[$i] * $y[$i];
            $sumX2 += $x[$i] * $x[$i];
            $sumY2 += $y[$i] * $y[$i];
        }

        $numerator = ($n * $sumXY) - ($sumX * $sumY);
        $denominator = sqrt((($n * $sumX2) - ($sumX * $sumX)) * (($n * $sumY2) - ($sumY * $sumY)));

        return $denominator !== 0 ? $numerator / $denominator : 0;
    }

    /**
     * Calculate performance metrics for a currency
     */
    private function calculatePerformance($rates)
    {
        if ($rates->isEmpty()) {
            return [
                'return' => 0,
                'volatility' => 0,
                'max_drawdown' => 0,
                'sharpe_ratio' => 0
            ];
        }

        $values = $rates->pluck('exchange_rate');
        $first = $values->first();
        $last = $values->last();

        // Calculate return
        $return = $first > 0 ? (($last - $first) / $first) * 100 : 0;

        // Calculate volatility (standard deviation of returns)
        $returns = collect();
        for ($i = 1; $i < $values->count(); $i++) {
            $prevValue = $values[$i - 1];
            $currentValue = $values[$i];
            if ($prevValue > 0) {
                $dailyReturn = ($currentValue - $prevValue) / $prevValue;
                $returns->push($dailyReturn);
            }
        }

        $volatility = 0;
        if ($returns->count() > 1) {
            $meanReturn = $returns->avg();
            $variance = $returns->reduce(function ($carry, $ret) use ($meanReturn) {
                return $carry + pow($ret - $meanReturn, 2);
            }, 0) / ($returns->count() - 1);
            $volatility = sqrt($variance) * sqrt(365) * 100; // Annualized volatility
        }

        // Calculate maximum drawdown
        $peak = $values->first();
        $maxDrawdown = 0;
        foreach ($values as $value) {
            if ($value > $peak) {
                $peak = $value;
            }
            $drawdown = ($peak - $value) / $peak * 100;
            if ($drawdown > $maxDrawdown) {
                $maxDrawdown = $drawdown;
            }
        }

        // Calculate Sharpe ratio (simplified, assuming risk-free rate of 2%)
        $riskFreeRate = 2;
        $sharpeRatio = $volatility > 0 ? ($return - $riskFreeRate) / $volatility : 0;

        return [
            'return' => round($return, 2),
            'volatility' => round($volatility, 2),
            'max_drawdown' => round($maxDrawdown, 2),
            'sharpe_ratio' => round($sharpeRatio, 2)
        ];
    }
}
