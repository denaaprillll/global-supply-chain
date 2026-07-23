<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Economy;
use Illuminate\Support\Facades\Log;

/**
 * Fetches economic indicators from the World Bank API (free, no key required).
 *
 * API base : https://api.worldbank.org/v2/
 * Docs     : https://datahelpdesk.worldbank.org/knowledgebase/articles/898581
 *
 * NOTE: Uses file_get_contents() with a stream context instead of Guzzle/cURL
 * because the local XAMPP cURL build cannot reach external HTTPS endpoints,
 * while PHP's native socket stack (allow_url_fopen = on) works fine.
 *
 * Strategy: one HTTP call per indicator, all valid ISO3 codes batched in
 * groups of 30 (to avoid "Invalid value" errors from non-WB territories).
 * On batch error the group is retried one country at a time.
 * Total API calls: 5 indicators × ~9 batches = ~45 calls for 250 countries.
 */
class EconomyService
{
    private const BASE_URL  = 'https://api.worldbank.org/v2/country';
    private const MRV       = 1;      // most recent value
    private const PER_PAGE  = 100;    // rows per page (100 per 30-country batch is safe)
    private const TIMEOUT   = 30;     // seconds per request
    private const CHUNK     = 30;     // countries per batch
    private const SOURCE    = 'World Bank API';

    /**
     * Indicator code → Economy column name.
     */
    private const INDICATORS = [
        'NY.GDP.MKTP.CD'    => 'gdp',             // GDP current USD
        'FP.CPI.TOTL.ZG'    => 'inflation',       // CPI inflation annual %
        'SP.POP.TOTL'       => 'population',      // Population total
        'NE.EXP.GNFS.CD'    => 'exports',         // Exports goods & services USD
        'NE.IMP.GNFS.CD'    => 'imports',         // Imports goods & services USD
    ];

    private $output = null;

    // ─── Public API ───────────────────────────────────────────────

    public function sync($output = null): int
    {
        $startTime = microtime(true);
        $this->output = $output;
        
        $countries = Country::active()
            ->whereNotNull('iso3')
            ->where('iso3', '!=', '')
            ->get(['id', 'iso3']);

        if ($countries->isEmpty()) {
            Log::warning('EconomyService: no countries with iso3 found.');
            $this->writeLine('  ⚠ No countries with ISO3 code found.');
            return 0;
        }

        $totalCountries = $countries->count();
        $this->writeLine("  → Processing {$totalCountries} countries...");

        // Uppercase ISO3 → country_id map
        $iso3Map = $countries
            ->mapWithKeys(fn ($c) => [strtoupper($c->iso3) => $c->id])
            ->all();

        // Structure: [ 'IDN' => ['gdp' => 1.2e12, 'inflation' => 3.5, ...] ]
        $data  = [];
        $years = [];

        $indicatorCount = count(self::INDICATORS);
        $currentIndicator = 0;

        foreach (self::INDICATORS as $code => $column) {
            $currentIndicator++;
            $this->writeLine("  → [{$currentIndicator}/{$indicatorCount}] Fetching {$column}...");
            
            $rows = $this->fetchIndicator($code, array_keys($iso3Map));
            
            $rowCount = count($rows);
            $this->writeLine("    ✓ Received {$rowCount} data points");

            foreach ($rows as $row) {
                $iso3  = strtoupper($row['countryiso3code'] ?? '');
                $value = $row['value'] ?? null;
                $year  = (int) ($row['date'] ?? 0);

                if ($iso3 === '' || $value === null || !isset($iso3Map[$iso3])) {
                    continue;
                }

                $data[$iso3][$column] = (float) $value;

                if (!isset($years[$iso3]) || $year > $years[$iso3]) {
                    $years[$iso3] = $year;
                }
            }
        }

        if (empty($data)) {
            Log::warning('EconomyService: no data accumulated from World Bank.');
            $this->writeLine('  ⚠ No valid data received from World Bank API.');
            return 0;
        }

        $countriesWithData = count($data);
        $this->writeLine("  → Saving economy data for {$countriesWithData} countries...");

        $saved = 0;
        $now   = now();

        foreach ($data as $iso3 => $indicators) {
            $countryId = $iso3Map[$iso3] ?? null;
            if ($countryId === null) continue;

            $year = $years[$iso3] ?? (int) now()->year;

            Economy::updateOrCreate(
                ['country_code' => $iso3, 'year' => $year],
                $indicators
            );

            $saved++;
        }

        $duration = round(microtime(true) - $startTime, 2);
        $this->writeLine("  ✓ Saved: {$saved} records");
        $this->writeLine("  ⏱ Duration: {$duration}s");

        Log::info("EconomyService: upserted {$saved} economy records in {$duration}s.");

        return $saved;
    }

    private function writeLine(string $message): void
    {
        // Only use output if available, otherwise echo
        if ($this->output && method_exists($this->output, 'writeln')) {
            $this->output->writeln($message);
        } else {
            echo $message . PHP_EOL;
        }
    }

    // ─── Private Helpers ─────────────────────────────────────────

    /**
     * Fetch one indicator for all ISO3 codes, chunking into groups of 30.
     * If a chunk returns a WB error, fall back to single-country requests.
     */
    private function fetchIndicator(string $indicator, array $iso3Codes): array
    {
        $allRows = [];

        foreach (array_chunk($iso3Codes, self::CHUNK) as $chunk) {
            $rows = $this->fetchBatch($indicator, $chunk);

            if ($rows === null) {
                // Batch failed (invalid territory in chunk) — retry one by one
                foreach ($chunk as $iso3) {
                    $single = $this->fetchBatch($indicator, [$iso3]);
                    if ($single !== null) {
                        $allRows = array_merge($allRows, $single);
                    }
                }
            } else {
                $allRows = array_merge($allRows, $rows);
            }
        }

        return $allRows;
    }

    /**
     * Perform one API call using file_get_contents() with a stream context.
     * Returns the data-rows array, or null when the API returns an error object.
     */
    private function fetchBatch(string $indicator, array $codes): ?array
    {
        $codeStr = implode(';', $codes);
        $query   = http_build_query([
            'format'   => 'json',
            'mrv'      => self::MRV,
            'per_page' => self::PER_PAGE,
        ]);
        $url = sprintf('%s/%s/indicator/%s?%s', self::BASE_URL, $codeStr, $indicator, $query);

        try {
            $context = stream_context_create([
                'http' => [
                    'method'  => 'GET',
                    'timeout' => self::TIMEOUT,
                    'header'  => "Accept: application/json\r\n",
                ],
                'ssl' => [
                    'verify_peer'      => false, // XAMPP ships without proper CA bundle
                    'verify_peer_name' => false,
                ],
            ]);

            // Suppress the E_WARNING that file_get_contents emits on failure
            $raw = @file_get_contents($url, false, $context);

            if ($raw === false || $raw === '') {
                Log::warning("EconomyService: empty response for [{$indicator}] codes=[{$codeStr}]");
                return null;
            }

            $body = json_decode($raw, true);

            if (!is_array($body)) {
                return null;
            }

            // WB error format: [{"message":[{"id":"120","key":"Invalid value",...}]}]
            if (isset($body[0]['message'])) {
                return null; // signals caller to retry individually
            }

            // Normal format: [ {meta}, [rows] ]
            $rows = $body[1] ?? [];

            return is_array($rows) ? $rows : null;

        } catch (\Throwable $e) {
            Log::warning("EconomyService: exception [{$indicator}] [{$codeStr}]: " . $e->getMessage());
            return null;
        }
    }
}
