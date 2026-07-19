<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Scheduled Tasks
|--------------------------------------------------------------------------
|
| To activate the scheduler on Windows (XAMPP / local dev), add this
| to Windows Task Scheduler to run every minute:
|
|   php C:\xampp\htdocs\global-supply-chain\artisan schedule:run
|
| Or run the daemon manually in a terminal:
|
|   php artisan schedule:work
|
*/

// Sync weather data for all countries every 2 hours
Schedule::command('countries:sync --weather')
    ->everyTwoHours()
    ->withoutOverlapping(120)
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/weather-sync.log'));

// Sync disaster data (earthquakes) every 2 hours
Schedule::command('countries:sync --disasters')
    ->everyTwoHours()
    ->withoutOverlapping(120)
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/disaster-sync.log'));

// Recalculate risk scores after weather/disaster updates (every 2 hours)
Schedule::command('countries:sync --risk')
    ->everyTwoHours()
    ->withoutOverlapping(120)
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/risk-sync.log'));

// Sync economy data from World Bank once per day at 03:00
Schedule::command('countries:sync --economy')
    ->dailyAt('03:00')
    ->withoutOverlapping(60)
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/economy-sync.log'));

// Sync news twice per day (morning and evening) for fresh content
Schedule::command('countries:sync --news')
    ->twiceDaily(6, 18)  // 06:00 and 18:00
    ->withoutOverlapping(30)
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/news-sync.log'));
