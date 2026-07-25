<?php

use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DisasterController;
use App\Http\Controllers\Admin\ExchangeRateController;
use App\Http\Controllers\Admin\PortController;
use App\Http\Controllers\Admin\RiskScoreController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WeatherController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Landing\AboutController;
use App\Http\Controllers\Landing\CountriesController;
use App\Http\Controllers\Landing\PortsController;
use App\Http\Controllers\Landing\ContactController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\LandingController;
use App\Http\Controllers\User\MapController;
use App\Http\Controllers\User\SentimentController;
use App\Http\Controllers\InfoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Welcome Page (Landing Awal - No Auth)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| Platform Information Routes (No Auth Required)
|--------------------------------------------------------------------------
*/
Route::get('/sumber-data', [InfoController::class, 'dataSources'])->name('info.data-sources');
Route::get('/dokumentasi-api', [InfoController::class, 'apiDocs'])->name('info.api-docs');

/*
|--------------------------------------------------------------------------
| Landing Pages Routes (No Auth Required)
|--------------------------------------------------------------------------
*/
Route::get('/about', [AboutController::class, 'index'])->name('landing.about');
Route::get('/countries', [CountriesController::class, 'index'])->name('landing.countries');
Route::get('/ports', [PortsController::class, 'index'])->name('landing.ports');
Route::get('/contact', [ContactController::class, 'index'])->name('landing.contact');
Route::post('/contact', [ContactController::class, 'store'])->name('landing.contact.store');

/*
|--------------------------------------------------------------------------
| Live Dashboard Public (No Auth Required)
|--------------------------------------------------------------------------
*/
Route::get('/public', [LandingController::class, 'index'])->name('public.landing');
Route::get('/public/dashboard', [LandingController::class, 'index'])->name('public.dashboard');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Global Dashboard Redirector
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user && $user->role && str_contains(strtolower($user->role->role_name), 'admin')) {
        return redirect('/admin/dashboard');
    }
    return redirect('/user/dashboard');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role.admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/clear-cache', [DashboardController::class, 'clearCache'])->name('dashboard.clear-cache');
    
    // Test dashboard components
    Route::get('/dashboard/test', function() {
        try {
            // Test basic statistics
            $stats = \App\Models\ContactMessage::selectRaw('
                COUNT(*) as total_messages,
                COUNT(CASE WHEN status = "new" THEN 1 END) as unread,
                COUNT(CASE WHEN status = "replied" THEN 1 END) as replied,
                COUNT(CASE WHEN DATE(created_at) = CURDATE() THEN 1 END) as today
            ')->first();
            
            $articles = \App\Models\Article::where('status', 'published')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(['id', 'title', 'created_at']);
                
            $activities = \App\Models\ActivityLog::with(['user:id,name'])
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(['id', 'user_id', 'action', 'description', 'created_at']);
                
            return response()->json([
                'status' => 'success',
                'message_stats' => $stats,
                'articles_count' => $articles->count(),
                'activities_count' => $activities->count(),
                'sample_article' => $articles->first(),
                'sample_activity' => $activities->first()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    })->name('dashboard.test');

    // User Management
    Route::get('/users',                     [UserController::class, 'index'])->name('users.index');
    Route::get('/users/export',              [UserController::class, 'export'])->name('users.export');
    Route::get('/users/create',              [UserController::class, 'create'])->name('users.create');
    Route::post('/users',                    [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}',              [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit',         [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}',              [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',           [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

    // Article Analysis (News Management)
    Route::get('/articles',                  [\App\Http\Controllers\Admin\ArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/export',           [\App\Http\Controllers\Admin\ArticleController::class, 'export'])->name('articles.export');
    Route::post('/articles/bulk-action',     [\App\Http\Controllers\Admin\ArticleController::class, 'bulkAction'])->name('articles.bulk-action');
    Route::get('/articles/analysis-progress', [\App\Http\Controllers\Admin\ArticleController::class, 'getAnalysisProgress'])->name('articles.analysis-progress');
    Route::get('/articles/{article}',        [\App\Http\Controllers\Admin\ArticleController::class, 'show'])->name('articles.show');
    Route::post('/articles/{article}/analyze', [\App\Http\Controllers\Admin\ArticleController::class, 'analyze'])->name('articles.analyze');
    Route::post('/articles/analyze-all',     [\App\Http\Controllers\Admin\ArticleController::class, 'analyzeAll'])->name('articles.analyze-all');
    Route::patch('/articles/{article}/publish', [\App\Http\Controllers\Admin\ArticleController::class, 'togglePublish'])->name('articles.toggle-publish');
    Route::delete('/articles/{article}',     [\App\Http\Controllers\Admin\ArticleController::class, 'destroy'])->name('articles.destroy');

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

    // Contact Messages
    Route::get('/contact-messages',                    [\App\Http\Controllers\Admin\ContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('/contact-messages/{contactMessage}',   [\App\Http\Controllers\Admin\ContactMessageController::class, 'show'])->name('contact-messages.show');
    Route::post('/contact-messages/{contactMessage}/reply', [\App\Http\Controllers\Admin\ContactMessageController::class, 'reply'])->name('contact-messages.reply');
    Route::post('/contact-messages/{contactMessage}/mark-read', [\App\Http\Controllers\Admin\ContactMessageController::class, 'markAsReadAjax'])->name('contact-messages.mark-read-ajax');
    Route::patch('/contact-messages/{contactMessage}/read', [\App\Http\Controllers\Admin\ContactMessageController::class, 'markAsRead'])->name('contact-messages.mark-read');
    Route::patch('/contact-messages/{contactMessage}/replied', [\App\Http\Controllers\Admin\ContactMessageController::class, 'markAsReplied'])->name('contact-messages.mark-replied');
    Route::delete('/contact-messages/{contactMessage}', [\App\Http\Controllers\Admin\ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');
    Route::post('/contact-messages/bulk',              [\App\Http\Controllers\Admin\ContactMessageController::class, 'bulkAction'])->name('contact-messages.bulk');

    // API Logs
    Route::get('/api-logs',                           [\App\Http\Controllers\Admin\ApiLogController::class, 'index'])->name('api-logs.index');
    Route::get('/api-logs/{apiLog}',                  [\App\Http\Controllers\Admin\ApiLogController::class, 'show'])->name('api-logs.show');
    Route::delete('/api-logs/clear-old',              [\App\Http\Controllers\Admin\ApiLogController::class, 'clearOld'])->name('api-logs.clear-old');

    // Activity Logs
    Route::get('/activity-logs',                      [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/activity-logs/{activityLog}',        [\App\Http\Controllers\Admin\ActivityLogController::class, 'show'])->name('activity-logs.show');
    Route::delete('/activity-logs/clear-old',         [\App\Http\Controllers\Admin\ActivityLogController::class, 'clearOld'])->name('activity-logs.clear-old');

    // Settings
    Route::get('/settings',                           [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings',                           [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::put('/settings/api',                       [\App\Http\Controllers\Admin\SettingsController::class, 'updateApi'])->name('settings.update-api');
    Route::post('/settings/clear-cache/{type}',       [\App\Http\Controllers\Admin\SettingsController::class, 'clearCache'])->name('settings.clear-cache');
    Route::get('/settings/export-data',               [\App\Http\Controllers\Admin\SettingsController::class, 'exportData'])->name('settings.export-data');
    Route::post('/settings/backup-database',          [\App\Http\Controllers\Admin\SettingsController::class, 'backupDatabase'])->name('settings.backup-database');
    Route::post('/settings/toggle-maintenance',       [\App\Http\Controllers\Admin\SettingsController::class, 'toggleMaintenance'])->name('settings.toggle-maintenance');
    Route::get('/settings/test-database',             [\App\Http\Controllers\Admin\SettingsController::class, 'testDatabase'])->name('settings.test-database');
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
| User Dashboard Routes (Require Authentication)
|--------------------------------------------------------------------------
*/
Route::prefix('user')->name('user.')->middleware(['auth', 'role.user'])->group(function () {

    Route::get('/dashboard',               [\App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/risk-map-test', function() {
        return view('user.dashboard.risk-map-test');
    })->name('dashboard.risk-map-test');
    
    // Countries
    Route::get('/countries',               [\App\Http\Controllers\User\CountryController::class, 'index'])->name('countries.index');
    Route::get('/countries/{iso2}',        [\App\Http\Controllers\User\CountryController::class, 'show'])->name('countries.show');
    
    // Weather
    Route::get('/weather',                 [\App\Http\Controllers\User\WeatherController::class, 'index'])->name('weather.index');
    Route::get('/weather/live',            [\App\Http\Controllers\User\WeatherController::class, 'live'])->name('weather.live');
    Route::post('/weather/sync',           [\App\Http\Controllers\User\WeatherController::class, 'sync'])->name('weather.sync');
    Route::get('/weather/sync-progress',   [\App\Http\Controllers\User\WeatherController::class, 'syncProgress'])->name('weather.sync-progress');
    
    // Ports
    Route::get('/ports',                   [\App\Http\Controllers\User\PortController::class, 'index'])->name('ports.index');
    Route::get('/ports/test',              function() {
        $controller = new \App\Http\Controllers\User\PortController();
        $data = $controller->index(request());
        return view('user.ports.test', $data->getData());
    })->name('ports.test');
    Route::get('/ports/{id}',              [\App\Http\Controllers\User\PortController::class, 'show'])->name('ports.show');
    
    // Currency
    Route::get('/currency',                [\App\Http\Controllers\User\CurrencyController::class, 'index'])->name('currency.index');
    Route::get('/currency/{code}',         [\App\Http\Controllers\User\CurrencyController::class, 'show'])->name('currency.show');
    Route::get('/currency-compare',        [\App\Http\Controllers\User\CurrencyController::class, 'compare'])->name('currency.compare');
    Route::post('/currency/convert',       [\App\Http\Controllers\User\CurrencyController::class, 'convert'])->name('currency.convert');
    Route::get('/currency/historical-data', [\App\Http\Controllers\User\CurrencyController::class, 'getHistoricalData'])->name('currency.historical_data');
    
    // News
    Route::get('/news',                    [\App\Http\Controllers\User\NewsController::class, 'index'])->name('news.index');
    
    // Compare
    Route::get('/compare',                 [\App\Http\Controllers\User\CompareController::class, 'index'])->name('compare.index');
    
    // Visualize
    Route::get('/visualize',               [\App\Http\Controllers\User\VisualizeController::class, 'index'])->name('visualize.index');

    // Watchlist
    Route::get('/watchlist',               [\App\Http\Controllers\User\WatchlistController::class, 'index'])->name('watchlist.index');
    Route::post('/watchlist/{country_id}', [\App\Http\Controllers\User\WatchlistController::class, 'toggle'])->name('watchlist.toggle');

    // AI Sentiment Analysis
    Route::get('/sentiment',               [SentimentController::class, 'index'])->name('sentiment.index');
    Route::post('/sentiment/analyze/{news}', [SentimentController::class, 'analyzeNews'])->name('sentiment.analyze-news');
    Route::post('/sentiment/analyze-text', [SentimentController::class, 'analyzeText'])->name('sentiment.analyze-text');
    Route::get('/sentiment/news/{news}',   [SentimentController::class, 'getNewsDetail'])->name('sentiment.news-detail');
    Route::post('/sentiment/bulk-analyze', [SentimentController::class, 'bulkAnalyze'])->name('sentiment.bulk-analyze');

    // Profile
    Route::get('/profile',           [\App\Http\Controllers\User\ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile',          [\App\Http\Controllers\User\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [\App\Http\Controllers\User\ProfileController::class, 'changePassword'])->name('profile.password');
});


/*
|--------------------------------------------------------------------------
| Backward Compatibility Routes (public.* with auth - kecuali dashboard)
|--------------------------------------------------------------------------
*/
Route::prefix('public')->name('public.')->middleware(['auth', 'role.user'])->group(function () {

    Route::get('/countries',               [\App\Http\Controllers\User\CountryController::class, 'index'])->name('countries.index');
    Route::get('/countries/{iso2}',        [\App\Http\Controllers\User\CountryController::class, 'show'])->name('countries.show');
    Route::get('/weather',                 [\App\Http\Controllers\User\WeatherController::class, 'index'])->name('weather.index');
    Route::get('/ports',                   [\App\Http\Controllers\User\PortController::class, 'index'])->name('ports.index');
    Route::get('/currency',                [\App\Http\Controllers\User\CurrencyController::class, 'index'])->name('currency.index');
    Route::get('/currency/{code}',         [\App\Http\Controllers\User\CurrencyController::class, 'show'])->name('currency.show');
    Route::get('/currency-compare',        [\App\Http\Controllers\User\CurrencyController::class, 'compare'])->name('currency.compare');
    Route::get('/news',                    [\App\Http\Controllers\User\NewsController::class, 'index'])->name('news.index');
    Route::get('/compare',                 [\App\Http\Controllers\User\CompareController::class, 'index'])->name('compare.index');
    Route::get('/visualize',               [\App\Http\Controllers\User\VisualizeController::class, 'index'])->name('visualize.index');

    // Watchlist
    Route::get('/watchlist',               [\App\Http\Controllers\User\WatchlistController::class, 'index'])->name('watchlist.index');
    Route::post('/watchlist/{country_id}', [\App\Http\Controllers\User\WatchlistController::class, 'toggle'])->name('watchlist.toggle');
});
