<?php

namespace App\Jobs;

use App\Services\DisasterService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class SyncDisasterJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 120;

    public function handle(DisasterService $service): void
    {
        $count = $service->sync();

        Log::info("SyncDisasterJob: {$count} disaster events updated.");
    }

    public function failed(Throwable $e): void
    {
        Log::error('SyncDisasterJob failed: ' . $e->getMessage());
    }
}
