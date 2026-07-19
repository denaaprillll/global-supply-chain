<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Currency;
use App\Models\Language;

class CountryImportService
{
    public function __construct(
        protected CountryService $countryService
    ) {}

    /**
     * Import all countries from the remote dataset.
     *
     * @return int Number of countries imported/updated.
     */
    public function importCountries(): int
    {
        $countries = $this->countryService->fetchCountries();

        $count = 0;

        foreach ($countries as $data) {
            $country = $this->saveCountry($data);
            $this->saveCurrency($country, $data);
            $this->attachLanguages($country, $data);
            $count++;
        }

        return $count;
    }

    // ─── Private Helpers ─────────────────────────────────────────

    private function saveCountry(array $data): Country
    {
        return Country::updateOrCreate(
            ['iso2' => $data['cca2']],
            [
                'name'          => $data['name']['common'] ?? null,
                'iso3'          => $data['cca3'] ?? null,
                'numeric_code'  => $data['ccn3'] ?? null,
                'capital'       => $data['capital'][0] ?? null,
                'region'        => $data['region'] ?? null,
                'subregion'     => $data['subregion'] ?? null,
                'latitude'      => $data['latlng'][0] ?? null,
                'longitude'     => $data['latlng'][1] ?? null,
                'area'          => $data['area'] ?? null,
                'population'    => $data['population'] ?? null,
                'calling_code'  => ($data['idd']['root'] ?? '') . ($data['idd']['suffixes'][0] ?? ''),
                'internet_domain' => $data['tld'][0] ?? null,
                'timezone'      => $data['timezones'][0] ?? null,
                'flag_url'      => $data['flags']['png'] ?? null,
                'coat_of_arms'  => $data['coatOfArms']['png'] ?? null,
                'map_url'       => $data['maps']['googleMaps'] ?? null,
                'is_active'     => true,
            ]
        );
    }

    private function saveCurrency(Country $country, array $data): void
    {
        if (! isset($data['currencies'])) {
            return;
        }

        foreach ($data['currencies'] as $code => $info) {
            $currency = Currency::updateOrCreate(
                ['code' => $code],
                [
                    'name'      => $info['name'] ?? null,
                    'symbol'    => $info['symbol'] ?? null,
                    'is_active' => true,
                ]
            );

            $country->currency_id = $currency->id;
            $country->save();

            // Only use the first currency.
            break;
        }
    }

    private function attachLanguages(Country $country, array $data): void
    {
        if (! isset($data['languages'])) {
            return;
        }

        foreach ($data['languages'] as $code => $name) {
            $language = Language::updateOrCreate(
                ['code' => $code],
                [
                    'name'        => $name,
                    'native_name' => null,
                    'is_active'   => true,
                ]
            );

            $country->languages()->syncWithoutDetaching([
                $language->id => [
                    'is_official' => true,
                    'percentage'  => null,
                ],
            ]);
        }
    }
}
