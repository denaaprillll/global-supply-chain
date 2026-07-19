<?php

namespace App\Jobs;

use App\Services\ExchangeRateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class SyncExchangeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 120;

    public function handle(ExchangeRateService $service): void
    {
        $count = $service->sync();

        Log::info("SyncExchangeJob: {$count} exchange rates updated.");
    }

    public function failed(Throwable $e): void
    {
        Log::error('SyncExchangeJob failed: ' . $e->getMessage());
    }
}
