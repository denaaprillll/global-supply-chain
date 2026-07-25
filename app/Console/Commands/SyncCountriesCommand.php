<?php

namespace App\Console\Commands;

use App\Services\CountryImportService;
use App\Services\CountryEnrichmentService;
use App\Services\EconomyService;
use App\Services\ExchangeRateService;
use App\Services\WeatherService;
use App\Services\DisasterService;
use App\Services\PortService;
use App\Services\RiskScoreService;
use App\Services\NewsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class SyncCountriesCommand extends Command
{
    protected $signature = 'countries:sync
                            {--countries : Import countries from GitHub dataset only}
                            {--enrich    : Enrich countries from REST Countries API only}
                            {--economy   : Sync economy data from World Bank API only}
                            {--exchange  : Sync exchange rates only}
                            {--weather   : Sync weather only}
                            {--disasters : Sync disasters only}
                            {--ports     : Sync sea ports only}
                            {--risk      : Calculate risk scores only}
                            {--news      : Sync news only}';

    protected $description = 'Full pipeline: countries → enrich → economy → exchange → weather → disasters → ports → risk scores → news';

    public function __construct(
        protected CountryImportService     $countryImportService,
        protected CountryEnrichmentService $countryEnrichmentService,
        protected EconomyService           $economyService,
        protected ExchangeRateService      $exchangeRateService,
        protected WeatherService           $weatherService,
        protected DisasterService          $disasterService,
        protected PortService              $portService,
        protected RiskScoreService         $riskScoreService,
        protected NewsService              $newsService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $runAll = ! $this->hasSpecificOption();

        // ── Step 1: Import countries ─────────────────────────────
        if ($runAll || $this->option('countries')) {
            $this->step('Importing countries from GitHub dataset', function () {
                $count = $this->countryImportService->importCountries();
                $this->line("  → {$count} countries imported/updated.");
            });
        }

        // ── Step 2: Enrich countries ─────────────────────────────
        if ($runAll || $this->option('enrich')) {
            $this->step('Enriching countries via REST Countries API', function () {
                $count = $this->countryEnrichmentService->enrichCountries();
                $this->line("  → {$count} countries enriched.");
            });
        }

        // ── Step 3: Economy (World Bank) ─────────────────────────
        if ($runAll || $this->option('economy')) {
            $this->step('Syncing economy data from World Bank API', function () {
                $count = $this->economyService->sync($this->output);
                $this->line("  → {$count} economy records saved.");
            });
        }

        // ── Step 4: Exchange rates ───────────────────────────────
        if ($runAll || $this->option('exchange')) {
            $this->step('Syncing exchange rates', function () {
                $count = $this->exchangeRateService->sync();
                $this->line("  → {$count} exchange rates saved.");
            });
        }

        // ── Step 5: Weather ──────────────────────────────────────
        if ($runAll || $this->option('weather')) {
            $this->step('Syncing weather data', function () {
                $count = $this->weatherService->sync();
                $this->line("  → {$count} weather records saved.");
            });
        }

        // ── Step 6: Disasters ────────────────────────────────────
        if ($runAll || $this->option('disasters')) {
            $this->step('Syncing disaster records', function () {
                $count = $this->disasterService->sync();
                $this->line("  → {$count} disaster events saved.");
            });
        }

        // ── Step 7: Ports ────────────────────────────────────────
        if ($runAll || $this->option('ports')) {
            $this->step('Syncing sea ports', function () {
                $count = $this->portService->sync();
                $this->line("  → {$count} ports imported/updated.");
            });
        }

        // ── Step 8: Risk scores ──────────────────────────────────
        if ($runAll || $this->option('risk')) {
            $this->step('Calculating risk scores', function () {
                $count = $this->riskScoreService->sync();
                $this->line("  → {$count} risk scores calculated.");
            });
        }

        // ── Step 9: News ─────────────────────────────────────────
        if ($runAll || $this->option('news')) {
            $this->step('Syncing news articles', function () {
                $syncResult = $this->newsService->sync();
                $count = is_array($syncResult) ? ($syncResult['new_count'] ?? 0) : $syncResult;
                $this->line("  → {$count} articles saved.");
            });
        }

        $this->info('');
        $this->info('✓ Sync complete.');

        return self::SUCCESS;
    }

    // ─── Helpers ─────────────────────────────────────────────────

    private function step(string $label, callable $callback): void
    {
        $this->info('');
        $this->info("═══ {$label} ═══");
        
        $startTime = microtime(true);

        try {
            $callback();
            $duration = round(microtime(true) - $startTime, 2);
            $this->line("  ✓ Completed in {$duration}s");
        } catch (Throwable $e) {
            $duration = round(microtime(true) - $startTime, 2);
            $this->error("  ✗ Failed after {$duration}s: " . $e->getMessage());
            Log::error("SyncCountriesCommand step failed: {$label}", [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
        }
    }

    private function hasSpecificOption(): bool
    {
        foreach (['countries', 'enrich', 'economy', 'exchange', 'weather', 'disasters', 'ports', 'risk', 'news'] as $opt) {
            if ($this->option($opt)) {
                return true;
            }
        }

        return false;
    }
}
