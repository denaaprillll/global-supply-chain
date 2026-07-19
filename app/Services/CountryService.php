<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class CountryService
{
    private const SOURCE_URL = 'https://raw.githubusercontent.com/mledoze/countries/master/countries.json';

    /**
     * Fetch all countries from the remote dataset.
     *
     * @return array<int, array<string, mixed>>
     *
     * @throws RuntimeException
     */
    public function fetchCountries(): array
    {
        $response = Http::timeout(30)->get(self::SOURCE_URL);

        if (! $response->successful()) {
            throw new RuntimeException(
                'Failed to fetch country data. HTTP ' . $response->status()
            );
        }

        return $response->json();
    }
}
