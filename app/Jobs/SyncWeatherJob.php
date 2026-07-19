<?php

namespace App\Jobs;

use App\Services\WeatherService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class SyncWeatherJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 300;

    public function handle(WeatherService $service): void
    {
        $count = $service->sync();

        Log::info("SyncWeatherJob: {$count} weather records updated.");
    }

    public function failed(Throwable $e): void
    {
        Log::error('SyncWeatherJob failed: ' . $e->getMessage());
    }
}
