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
        $baseUrl = rtrim(config('services.restcountries.url'), '/');
        $countries = Country::all();
        $count = 0;

        foreach ($countries as $country) {
            try {
                $data = $this->fetchCountry($baseUrl, $country->iso2);

                if ($data === null) {
                    Log::warning("CountryEnrichmentService: no data returned for {$country->iso2}");
                    continue;
                }

                $this->applyEnrichment($country, $data);
                $count++;

            } catch (\Throwable $e) {
                Log::error("CountryEnrichmentService: failed for {$country->iso2}", [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        Log::info("CountryEnrichmentService: enriched {$count} countries.");

        return $count;
    }

    // ─── Private Helpers ─────────────────────────────────────────

    /**
     * @return array<string, mixed>|null
     */
    private function fetchCountry(string $baseUrl, string $iso2): ?array
    {
        $response = Http::timeout(15)->get("{$baseUrl}/alpha/{$iso2}");

        if (! $response->successful()) {
            return null;
        }

        $body = $response->json();

        // REST Countries wraps results in an array
        return is_array($body) ? ($body[0] ?? null) : null;
    }

    private function applyEnrichment(Country $country, array $data): void
    {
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
            'flag_url'     => $data['flags']['png']             ?? $country->flag_url,
            'coat_of_arms' => $data['coatOfArms']['png']        ?? $country->coat_of_arms,
            'map_url'      => $data['maps']['googleMaps']       ?? $country->map_url,
            'calling_code' => ($data['idd']['root'] ?? '') . ($data['idd']['suffixes'][0] ?? '') ?: $country->calling_code,
            'internet_domain' => $data['tld'][0]               ?? $country->internet_domain,
        ]);

        $country->save();

        // Re-sync currency
        if (isset($data['currencies'])) {
            foreach ($data['currencies'] as $code => $info) {
                $currency = Currency::updateOrCreate(
                    ['code' => $code],
                    [
                        'name'      => $info['name']   ?? null,
                        'symbol'    => $info['symbol'] ?? null,
                        'is_active' => true,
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
