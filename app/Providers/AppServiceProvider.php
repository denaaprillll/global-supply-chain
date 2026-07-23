<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register SentimentAnalysisService as singleton
        $this->app->singleton(\App\Services\SentimentAnalysisService::class, function ($app) {
            return new \App\Services\SentimentAnalysisService();
        });
    }

    public function boot(): void
    {
        // Use Tailwind CSS pagination views.
        Paginator::useTailwind();
    }
}
