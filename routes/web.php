<?php

use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DisasterController;
use App\Http\Controllers\Admin\ExchangeRateController;
use App\Http\Controllers\Admin\PortController;
use App\Http\Controllers\Admin\RiskScoreController;
use App\Http\Controllers\Admin\WeatherController;
use App\Http\Controllers\Public\DashboardController as PublicDashboardController;
use App\Http\Controllers\Public\MapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Root  →  Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Admin routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Countries
    Route::get('/countries',              [CountryController::class, 'index'])->name('countries.index');
    Route::get('/countries/{country}',    [CountryController::class, 'show'])->name('countries.show');

    // Exchange Rates
    Route::get('/exchange-rates',         [ExchangeRateController::class, 'index'])->name('exchange_rates.index');
    Route::post('/exchange-rates/sync',   [ExchangeRateController::class, 'sync'])->name('exchange_rates.sync');

    // Weather
    Route::get('/weather',                [WeatherController::class, 'index'])->name('weather.index');
    Route::post('/weather/sync',          [WeatherController::class, 'sync'])->name('weather.sync');

    // Disasters
    Route::get('/disasters',              [DisasterController::class, 'index'])->name('disasters.index');
    Route::post('/disasters/sync',        [DisasterController::class, 'sync'])->name('disasters.sync');

    // Ports
    Route::get('/ports',                  [PortController::class, 'index'])->name('ports.index');
    Route::get('/ports/{port}',           [PortController::class, 'show'])->name('ports.show');
    Route::post('/ports/sync',            [PortController::class, 'sync'])->name('ports.sync');

    // Risk Scores
    Route::get('/risk-scores',            [RiskScoreController::class, 'index'])->name('risk_scores.index');
    Route::get('/risk-scores/{country}',  [RiskScoreController::class, 'show'])->name('risk_scores.show');
    Route::post('/risk-scores/{country}/recalculate', [RiskScoreController::class, 'recalculate'])->name('risk_scores.recalculate');
});

/*
|--------------------------------------------------------------------------
| Dev helper  (remove in production)
|--------------------------------------------------------------------------
*/
Route::get('/test-country', function (\App\Services\CountryService $s) {
    return response()->json($s->fetchCountries());
});

/*
|--------------------------------------------------------------------------
| Public / User routes
|--------------------------------------------------------------------------
*/
Route::prefix('public')->name('public.')->group(function () {

    Route::get('/dashboard',               [PublicDashboardController::class, 'index'])->name('dashboard');
    Route::get('/countries',               [PublicDashboardController::class, 'countries'])->name('countries.index');
    Route::get('/countries/{iso2}',        [PublicDashboardController::class, 'show'])->name('countries.show');
    Route::get('/weather',                 [MapController::class, 'weather'])->name('weather.index');
    Route::get('/ports',                   [MapController::class, 'ports'])->name('ports.index');
    Route::get('/currency',                [PublicDashboardController::class, 'currency'])->name('currency.index');
    Route::get('/news',                    [PublicDashboardController::class, 'news'])->name('news.index');
    Route::get('/compare',                 [PublicDashboardController::class, 'compare'])->name('compare');
    Route::get('/visualize',               [PublicDashboardController::class, 'visualize'])->name('visualize.index');

    // Watchlist requires login
    Route::middleware('auth')->group(function () {
        Route::get('/watchlist',               [PublicDashboardController::class, 'watchlist'])->name('watchlist.index');
        Route::post('/watchlist/{country_id}', [PublicDashboardController::class, 'toggleWatchlist'])->name('watchlist.toggle');
    });
});
