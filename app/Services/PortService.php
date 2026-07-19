<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Port;
use Illuminate\Support\Facades\Log;
use League\Csv\Reader;

class PortService
{
    /**
     * Path to the World Port Index CSV file (relative to storage/app).
     */
    private const CSV_PATH = 'ports/updatedpub150.csv';

    // ── Column names as they appear in the CSV header ──────────
    private const COL_LOCODE       = 'UN/LOCODE';
    private const COL_PORT_NAME    = 'Main Port Name';
    private const COL_COUNTRY_NAME = 'Country Code';   // actually full country name in this dataset
    private const COL_LATITUDE     = 'Latitude';
    private const COL_LONGITUDE    = 'Longitude';
    private const COL_HARBOR_TYPE  = 'Harbor Type';
    private const COL_HARBOR_SIZE  = 'Harbor Size';
    private const COL_WPI_NUMBER   = 'World Port Index Number';

    /**
     * Read the CSV file, resolve countries, and upsert into `ports` table.
     *
     * @return int  Number of records upserted.
     */
    public function sync(): int
    {
        $csvPath = storage_path('app/' . self::CSV_PATH);

        if (! file_exists($csvPath)) {
            Log::error('PortService: CSV file not found', ['path' => $csvPath]);
            throw new \RuntimeException("Port CSV not found at: {$csvPath}");
        }

        $csv = Reader::createFromPath($csvPath, 'r');
        $csv->setHeaderOffset(0);   // first row is the header

        // Build country name → country_id lookup (case-insensitive)
        $countryMap = Country::pluck('id', 'name')
            ->mapWithKeys(fn ($id, $name) => [strtolower(trim($name)) => $id])
            ->all();

        $upserted = 0;
        $skipped  = 0;
        $now      = now();

        foreach ($csv->getRecords() as $lineNumber => $record) {
            try {
                $portName    = trim($record[self::COL_PORT_NAME]    ?? '');
                $countryName = trim($record[self::COL_COUNTRY_NAME] ?? '');
                $locode      = strtoupper(trim($record[self::COL_LOCODE] ?? ''));

                // Skip rows without a port name
                if ($portName === '') {
                    $skipped++;
                    continue;
                }

                // Resolve country_id — required (NOT NULL FK)
                $countryId = $countryMap[strtolower($countryName)] ?? null;
                if ($countryId === null) {
                    $skipped++;
                    continue;
                }

                // Use WPI number as fallback port_code when LOCODE is blank
                $wpiNumber = trim($record[self::COL_WPI_NUMBER] ?? '');
                if ($locode === '') {
                    if ($wpiNumber === '') {
                        $skipped++;
                        continue;
                    }
                    $locode = 'WPI-' . rtrim($wpiNumber, '.0');
                }

                // Normalize port_code: remove spaces and ensure uppercase
                // This prevents duplicates like "MX ACA" vs "MXACA"
                $normalizedCode = strtoupper(str_replace(' ', '', $locode));

                $lat = $this->parseFloat($record[self::COL_LATITUDE]  ?? null);
                $lng = $this->parseFloat($record[self::COL_LONGITUDE]  ?? null);

                $harborType = trim($record[self::COL_HARBOR_TYPE] ?? '');
                $harborSize = trim($record[self::COL_HARBOR_SIZE] ?? '');

                // Build a short description from harbor metadata
                $description = $this->buildDescription($harborType, $harborSize);

                Port::updateOrCreate(
                    ['port_code' => $normalizedCode],
                    [
                        'country_id'  => $countryId,
                        'port_name'   => $portName,
                        'city'        => '',          // not present in this dataset
                        'latitude'    => $lat,
                        'longitude'   => $lng,
                        'status'      => 'Open',
                        'description' => $description ?: null,
                        'source'      => 'World Port Index (NGA)',
                        'updated_at'  => $now,
                        'created_at'  => $now,
                    ]
                );

                $upserted++;

            } catch (\Throwable $e) {
                Log::warning('PortService: skipped row due to error', [
                    'line'    => $lineNumber,
                    'message' => $e->getMessage(),
                ]);
                $skipped++;
            }
        }

        Log::info('PortService: sync complete', [
            'upserted' => $upserted,
            'skipped'  => $skipped,
        ]);

        return $upserted;
    }

    // ─── Helpers ─────────────────────────────────────────────────

    /**
     * Parse a numeric string to float, returning null for blank/non-numeric values.
     */
    private function parseFloat(mixed $value): ?float
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $clean = trim((string) $value);

        return is_numeric($clean) ? (float) $clean : null;
    }

    /**
     * Build a short human-readable description from harbor metadata.
     */
    private function buildDescription(string $type, string $size): string
    {
        $parts = array_filter([$size, $type]);

        return implode(' — ', $parts);
    }
}
