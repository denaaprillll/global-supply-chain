<?php

namespace App\Services;

use App\Models\Currency;
use App\Models\ExchangeRate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ExchangeRateService
{
    /**
     * Sync latest USD exchange rates and compute change_percentage
     * vs the most recent previously stored rate for each pair.
     *
     * @return int Number of records saved.
     * @throws RuntimeException
     */
    public function sync(): int
    {
        $baseUrl = rtrim(config('services.exchange_rate.url'), '/');
        $apiKey  = config('services.exchange_rate.key', '');

        $params = ['base' => 'USD'];
        if ($apiKey !== '') {
            $params['apikey'] = $apiKey;
        }

        $response = Http::timeout(30)->get("{$baseUrl}/USD", $params);

        if (! $response->successful()) {
            throw new RuntimeException(
                'ExchangeRateService: API returned HTTP ' . $response->status()
            );
        }

        $data = $response->json();

        // open.er-api.com returns { base_code, rates: { CODE: float, … } }
        $baseCode = $data['base_code'] ?? $data['base'] ?? 'USD';
        $rates    = $data['rates']     ?? [];

        if (empty($rates)) {
            throw new RuntimeException('ExchangeRateService: empty rates payload.');
        }

        $baseCurrency = Currency::where('code', $baseCode)->first();

        if ($baseCurrency === null) {
            throw new RuntimeException(
                "ExchangeRateService: base currency \"{$baseCode}\" not found in DB."
            );
        }

        $recordedAt = now();
        $count      = 0;

        foreach ($rates as $code => $rate) {
            $targetCurrency = Currency::where('code', $code)->first();

            if ($targetCurrency === null) {
                continue; // currency not yet imported — skip
            }

            // Look up the last stored rate for this pair to compute change %
            $previous = ExchangeRate::where('base_currency_id',   $baseCurrency->id)
                ->where('target_currency_id', $targetCurrency->id)
                ->orderByDesc('recorded_at')
                ->value('exchange_rate');

            $changePct = null;
            if ($previous !== null && (float) $previous > 0) {
                $changePct = round((($rate - $previous) / $previous) * 100, 4);
            }

            ExchangeRate::updateOrCreate(
                [
                    'base_currency_id'   => $baseCurrency->id,
                    'target_currency_id' => $targetCurrency->id,
                    'recorded_at'        => $recordedAt,
                ],
                [
                    'exchange_rate'     => $rate,
                    'buy_rate'          => null,
                    'sell_rate'         => null,
                    'change_percentage' => $changePct,
                    'source'            => 'ExchangeRate-API (open.er-api.com)',
                ]
            );

            $count++;
        }

        Log::info("ExchangeRateService: synced {$count} rates (base: {$baseCode}).");

        return $count;
    }
}
