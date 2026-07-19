<?php

use App\Http\Controllers\Api\CountryApiController;
use App\Http\Controllers\Api\PortApiController;
use App\Http\Controllers\Api\RiskApiController;
use App\Http\Controllers\Public\MapController;
use Illuminate\Support\Facades\Route;

// ── Live weather endpoint (used by public dashboard AJAX refresh) ──
Route::get('/weather/live', [MapController::class, 'weatherLive'])->name('weather.live');

// ── Port endpoints (used by public port dashboard AJAX) ────────────
Route::prefix('ports')->name('api.ports.')->group(function () {
    Route::get('/map',   [PortApiController::class, 'map'])->name('map');
    Route::get('/stats', [PortApiController::class, 'stats'])->name('stats');
    Route::get('/list',  [PortApiController::class, 'list'])->name('list');
});

Route::prefix('v1')->name('api.v1.')->group(function () {

    // Countries
    Route::get('/countries',           [CountryApiController::class, 'index'])->name('countries.index');
    Route::get('/countries/{iso2}',    [CountryApiController::class, 'show'])->name('countries.show');

    // Risk scores
    Route::get('/risk',                [RiskApiController::class, 'index'])->name('risk.index');
    Route::get('/risk/{iso2}',         [RiskApiController::class, 'show'])->name('risk.show');
    Route::post('/risk/{iso2}/recalculate', [RiskApiController::class, 'recalculate'])->name('risk.recalculate');
});
