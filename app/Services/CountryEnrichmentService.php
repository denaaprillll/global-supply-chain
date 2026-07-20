<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Currency;
use App\Models\Language;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CountryEnrichmentService
{
    /**
     * Enrich all countries with full detail from REST Countries API.
     * Fields updated: population, timezone, flag, coat_of_arms, map_url,
     *                 latitude, longitude, region, subregion, capital,
     *                 currency, languages.
     *
     * @return int Number of countries successfully enriched.
     */
    public function enrichCountries(): int
    {
        $startTime = microtime(true);
        $baseUrl = rtrim(config('services.restcountries.url'), '/');
        $countries = Country::all();
        
        $stats = [
            'total' => $countries->count(),
            'enriched' => 0,
            'skipped' => 0,
            'failed' => 0,
        ];

        echo "  → Processing {$stats['total']} countries...\n";

        foreach ($countries as $country) {
            try {
                $data = $this->fetchCountry($baseUrl, $country->iso2);

                if ($data === null) {
                    $stats['skipped']++;
                    Log::debug("CountryEnrichmentService: skipped {$country->iso2} - no data");
                    continue;
                }

                $this->applyEnrichment($country, $data);
                $stats['enriched']++;

            } catch (\Throwable $e) {
                $stats['failed']++;
                Log::error("CountryEnrichmentService: failed for {$country->iso2}", [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        $duration = round(microtime(true) - $startTime, 2);

        echo "  ✓ Enriched: {$stats['enriched']}, Skipped: {$stats['skipped']}, Failed: {$stats['failed']}\n";
        echo "  ⏱ Duration: {$duration}s\n";

        Log::info("CountryEnrichmentService: enriched {$stats['enriched']} countries in {$duration}s.");

        return $stats['enriched'];
    }

    // ─── Private Helpers ─────────────────────────────────────────

    /**
     * @return array<string, mixed>|null
     */
    private function fetchCountry(string $baseUrl, string $iso2): ?array
    {
        $response = Http::timeout(15)->get("{$baseUrl}/alpha/{$iso2}");

        if (! $response->successful()) {
            Log::debug("CountryEnrichmentService: HTTP {$response->status()} for {$iso2}");
            return null;
        }

        $body = $response->json();

        // REST Countries v3.1 /alpha/{code} returns a SINGLE OBJECT, not an array
        if (!is_array($body) || empty($body)) {
            Log::debug("CountryEnrichmentService: Invalid or empty response for {$iso2}");
            return null;
        }

        return $body;
    }

    private function applyEnrichment(Country $country, array $data): void
    {
        // Generate FlagCDN URL as primary/fallback
        $flagCdnUrl = 'https://flagcdn.com/w160/' . strtolower($country->iso2) . '.png';
        
        $country->fill([
            'name'         => $data['name']['common']           ?? $country->name,
            'capital'      => $data['capital'][0]               ?? $country->capital,
            'region'       => $data['region']                   ?? $country->region,
            'subregion'    => $data['subregion']                ?? $country->subregion,
            'latitude'     => $data['latlng'][0]                ?? $country->latitude,
            'longitude'    => $data['latlng'][1]                ?? $country->longitude,
            'population'   => $data['population']               ?? $country->population,
            'area'         => $data['area']                     ?? $country->area,
            'timezone'     => $data['timezones'][0]             ?? $country->timezone,
            // Use FlagCDN as primary, REST Countries as fallback
            'flag_url'     => $flagCdnUrl,
            // Coat of arms and map from REST Countries (can be null)
            'coat_of_arms' => $data['coatOfArms']['png']        ?? null,
            'map_url'      => $data['maps']['googleMaps']       ?? null,
            'calling_code' => ($data['idd']['root'] ?? '') . ($data['idd']['suffixes'][0] ?? '') ?: $country->calling_code,
            'internet_domain' => $data['tld'][0]               ?? $country->internet_domain,
        ]);

        // Log warning if coat of arms or map not available
        if (empty($data['coatOfArms']['png'])) {
            Log::warning("CountryEnrichmentService: No coat of arms for {$country->iso2} ({$country->name})");
        }
        
        if (empty($data['maps']['googleMaps'])) {
            Log::warning("CountryEnrichmentService: No map URL for {$country->iso2} ({$country->name})");
        }

        $country->save();

        // Re-sync currency
        if (isset($data['currencies'])) {
            foreach ($data['currencies'] as $code => $info) {
                $currency = Currency::updateOrCreate(
                    ['code' => $code],
                    [
                        'name'      => $info['name']   ?? null,
                        'symbol'    => $info['symbol'] ?? null,
                    ]
                );
                $country->currency_id = $currency->id;
                $country->save();
                break; // primary currency only
            }
        }

        // Re-sync languages
        if (isset($data['languages'])) {
            foreach ($data['languages'] as $code => $name) {
                $language = Language::updateOrCreate(
                    ['code' => $code],
                    ['name' => $name, 'is_active' => true]
                );

                $country->languages()->syncWithoutDetaching([
                    $language->id => ['is_official' => true, 'percentage' => null],
                ]);
            }
        }
    }
}
