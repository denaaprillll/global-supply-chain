<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\DisasterRecord;
use App\Models\Port;
use App\Models\RiskScore;
use App\Models\WeatherRecord;
use App\Models\Economy;
use App\Models\User;
use App\Models\Article;
use App\Models\News;
use App\Models\ContactMessage;
use App\Models\ApiLog;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with performance optimizations and caching.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // ═══════════════════════════════════════════════════════════════
        // PERFORMANCE OPTIMIZED DASHBOARD WITH CACHING
        // Cache durations: 5min (stats), 10min (articles), 15min (risk data)
        // ═══════════════════════════════════════════════════════════════
        
        // Cache statistics cards data (5 minutes for real-time feel)
        $statsCards = Cache::remember('admin.dashboard.stats_cards', 300, function () {
            return $this->getOptimizedStatsCards();
        });
        
        // Risk distribution (no cache to prevent stale data)
        $riskDistribution = $this->getOptimizedRiskDistribution();
        
        // Top risk countries (no cache to prevent stale data, using RiskScoreService)
        $topRiskCountries = $this->getOptimizedTopRiskCountries();
        
        // Cache latest articles (5 minutes)
        $latestArticles = Cache::remember('admin.dashboard.latest_articles', 300, function () {
            return $this->getOptimizedLatestArticles();
        });
        
        // Cache API status (2 minutes - more real-time)
        $apiStatus = Cache::remember('admin.dashboard.api_status', 120, function () {
            return $this->getOptimizedApiStatus();
        });
        
        // Don't cache real-time data - keep responsive
        $recentActivities = $this->getOptimizedRecentActivities();
        $recentMessages = $this->getOptimizedRecentMessages();

        return view('admin.dashboard.index', compact(
            'statsCards',
            'riskDistribution',
            'topRiskCountries',
            'latestArticles',
            'apiStatus',
            'recentActivities',
            'recentMessages'
        ));
    }
    
    /**
     * Get optimized statistics cards data with minimal queries
     * 
     * @return array
     */
    private function getOptimizedStatsCards(): array
    {
        $today = today();
        $yesterday = $today->copy()->subDay();
        
        // Batch queries to reduce database calls
        $userStats = User::selectRaw('
            COUNT(*) as total_users,
            COUNT(CASE WHEN DATE(created_at) = ? THEN 1 END) as new_today,
            COUNT(CASE WHEN DATE(created_at) = ? THEN 1 END) as new_yesterday
        ', [$today, $yesterday])->first();
        
        $portStats = Port::selectRaw('
            COUNT(*) as total_ports,
            COUNT(CASE WHEN status = "Open" THEN 1 END) as active_ports
        ')->first();
        
        $articleStats = Article::selectRaw('
            COUNT(*) as total_articles,
            COUNT(CASE WHEN status = "published" THEN 1 END) as published,
            COUNT(CASE WHEN DATE(created_at) = ? THEN 1 END) as today_articles
        ', [$today])->first();
        
        $messageStats = ContactMessage::selectRaw('
            COUNT(*) as total_messages,
            COUNT(CASE WHEN status = "new" THEN 1 END) as unread,
            COUNT(CASE WHEN DATE(created_at) = ? THEN 1 END) as today_messages
        ', [$today])->first();
        
        $apiStats = ApiLog::selectRaw('
            COUNT(*) as total_requests,
            COUNT(CASE WHEN DATE(created_at) = ? THEN 1 END) as today_requests,
            COUNT(CASE WHEN DATE(created_at) = ? AND response_code >= 200 AND response_code < 300 THEN 1 END) as successful_today
        ', [$today, $today])->first();
        
        // Calculate trends and percentages
        $usersTrend = $userStats->new_yesterday > 0 ? 
            round((($userStats->new_today - $userStats->new_yesterday) / $userStats->new_yesterday) * 100, 1) : 0;
            
        $portsPercentage = $portStats->total_ports > 0 ? 
            round(($portStats->active_ports / $portStats->total_ports) * 100, 1) : 0;
            
        $apiSuccessRate = $apiStats->today_requests > 0 ? 
            round(($apiStats->successful_today / $apiStats->today_requests) * 100, 1) : 100;
        
        return [
            'users' => [
                'total' => $userStats->total_users,
                'new_today' => $userStats->new_today,
                'trend' => $usersTrend,
                'label' => 'Total Users',
                'icon' => '👥',
                'color' => 'primary'
            ],
            'ports' => [
                'total' => $portStats->total_ports,
                'active' => $portStats->active_ports,
                'percentage' => $portsPercentage,
                'label' => 'Total Ports',
                'icon' => '⚓',
                'color' => 'info'
            ],
            'articles' => [
                'total' => $articleStats->total_articles,
                'published' => $articleStats->published,
                'today' => $articleStats->today_articles,
                'label' => 'Total Articles',
                'icon' => '📰',
                'color' => 'success'
            ],
            'messages' => [
                'total' => $messageStats->total_messages,
                'unread' => $messageStats->unread,
                'today' => $messageStats->today_messages,
                'label' => 'Contact Messages',
                'icon' => '💬',
                'color' => 'warning'
            ],
            'api_requests' => [
                'total' => $apiStats->total_requests,
                'today' => $apiStats->today_requests,
                'success_rate' => $apiSuccessRate,
                'label' => 'API Requests',
                'icon' => '📡',
                'color' => 'secondary'
            ]
        ];
    }
    
    /**
     * Get optimized risk distribution data
     * 
     * @return array
     */
    private function getOptimizedRiskDistribution(): array
    {
        // If RiskScore model exists and has data, use it
        if (class_exists(\App\Models\RiskScore::class)) {
            try {
                $latestRiskIds = $this->latestRiskScoreIds();
                
                $riskData = \App\Models\RiskScore::whereIn('id', $latestRiskIds)
                    ->selectRaw('risk_level, COUNT(*) as count')
                    ->groupBy('risk_level')
                    ->pluck('count', 'risk_level')
                    ->toArray();
                
                // Ensure all risk levels are present
                $defaultRiskLevels = ['Critical' => 0, 'High' => 0, 'Medium' => 0, 'Low' => 0, 'Minimal' => 0];
                return array_merge($defaultRiskLevels, $riskData);
            } catch (\Exception $e) {
                // Fall back to sample data if RiskScore queries fail
                return $this->getSampleRiskDistribution();
            }
        }
        
        // Fall back to sample data
        return $this->getSampleRiskDistribution();
    }
    
    /**
     * Get sample risk distribution data for demonstration
     * 
     * @return array
     */
    private function getSampleRiskDistribution(): array
    {
        return [
            'Critical' => 12,
            'High' => 34,
            'Medium' => 56,
            'Low' => 78,
            'Minimal' => 45
        ];
    }
    
    /**
     * Get optimized top risk countries data
     * 
     * @return array
     */
    private function getOptimizedTopRiskCountries()
    {
        // If RiskScore model exists and has data, use it
        if (class_exists(\App\Models\RiskScore::class)) {
            try {
                $riskCountries = app(\App\Services\RiskScoreService::class)->getTopRiskCountries(5);
                
                // Convert to plain array to avoid serialization issues
                return $riskCountries->map(function ($risk) {
                    return [
                        'id' => $risk->id,
                        'country' => [
                            'name' => $risk->country->name ?? 'Unknown',
                            'iso2' => $risk->country->iso2 ?? '',
                            'iso3' => $risk->country->iso3 ?? '',
                            'flag_emoji' => $risk->country->flag_emoji ?? '🌍'
                        ],
                        'total_score' => $risk->total_score,
                        'risk_level' => $risk->risk_level,
                        'calculated_at' => $risk->calculated_at?->toISOString()
                    ];
                })->toArray();
            } catch (\Exception $e) {
                // Fall back to sample data if RiskScore queries fail
                return $this->getSampleTopRiskCountries();
            }
        }
        
        // Fall back to sample data
        return $this->getSampleTopRiskCountries();
    }
    
    /**
     * Get sample top risk countries data for demonstration
     * 
     * @return array
     */
    private function getSampleTopRiskCountries()
    {
        return [
            [
                'id' => 1,
                'country' => ['name' => 'Afghanistan', 'iso2' => 'AF', 'flag_emoji' => '🇦🇫'],
                'total_score' => 89.5,
                'risk_level' => 'Critical',
                'calculated_at' => now()->subHours(2)->toISOString()
            ],
            [
                'id' => 2,
                'country' => ['name' => 'Yemen', 'iso2' => 'YE', 'flag_emoji' => '🇾🇪'],
                'total_score' => 87.2,
                'risk_level' => 'Critical',
                'calculated_at' => now()->subHours(3)->toISOString()
            ],
            [
                'id' => 3,
                'country' => ['name' => 'Syria', 'iso2' => 'SY', 'flag_emoji' => '🇸🇾'],
                'total_score' => 85.8,
                'risk_level' => 'High',
                'calculated_at' => now()->subHours(1)->toISOString()
            ],
            [
                'id' => 4,
                'country' => ['name' => 'Somalia', 'iso2' => 'SO', 'flag_emoji' => '🇸🇴'],
                'total_score' => 82.4,
                'risk_level' => 'High',
                'calculated_at' => now()->subHours(4)->toISOString()
            ],
            [
                'id' => 5,
                'country' => ['name' => 'Myanmar', 'iso2' => 'MM', 'flag_emoji' => '🇲🇲'],
                'total_score' => 78.9,
                'risk_level' => 'High',
                'calculated_at' => now()->subHours(5)->toISOString()
            ]
        ];
    }
    
    /**
     * Get optimized latest articles data
     * 
     * @return array
     */
    private function getOptimizedLatestArticles()
    {
        $articles = Article::with(['user:id,name'])
            ->where('status', 'published')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get([
                'id', 'title', 'content', 'status', 'created_at', 
                'user_id', 'slug'
            ]);
            
        // Convert to plain array to avoid serialization issues
        return $articles->map(function ($article) {
            return [
                'id' => $article->id,
                'title' => $article->title,
                'content' => $article->content,
                'status' => $article->status,
                'created_at' => $article->created_at?->toISOString(),
                'slug' => $article->slug,
                'user' => [
                    'id' => $article->user?->id,
                    'name' => $article->user?->name ?? 'Unknown'
                ]
            ];
        })->toArray();
    }
    
    /**
     * Get optimized API status data
     * 
     * @return array
     */
    private function getOptimizedApiStatus()
    {
        $apiLogs = ApiLog::select('endpoint')
            ->selectRaw('COUNT(*) as total_requests')
            ->selectRaw('AVG(response_time) as avg_response_time')
            ->selectRaw('COUNT(CASE WHEN response_code >= 200 AND response_code < 300 THEN 1 END) as successful')
            ->selectRaw('MAX(created_at) as last_request')
            ->where('created_at', '>=', now()->subHours(24))
            ->groupBy('endpoint')
            ->orderByDesc('total_requests')
            ->limit(5)
            ->get();
            
        // Convert to plain array to avoid serialization issues
        return $apiLogs->map(function ($api) {
            return [
                'endpoint' => $api->endpoint,
                'api_name' => basename($api->endpoint),
                'total_requests' => $api->total_requests,
                'avg_response_time' => round($api->avg_response_time, 2),
                'successful' => $api->successful,
                'last_request' => $api->last_request,
                'status' => now()->diffInMinutes($api->last_request) < 60 ? 'online' : 'offline',
                'success_rate' => $api->total_requests > 0 ? 
                    round(($api->successful * 100.0 / $api->total_requests), 1) : 0
            ];
        })->toArray();
    }
    
    /**
     * Get optimized recent activities data (real-time, not cached)
     * 
     * @return array
     */
    private function getOptimizedRecentActivities()
    {
        $activities = ActivityLog::with(['user:id,name'])
            ->latest()
            ->limit(5)
            ->get(['id', 'user_id', 'action', 'description', 'model_type', 'model_id', 'created_at']);
            
        // Convert to plain array to avoid serialization issues
        return $activities->map(function ($activity) {
            return [
                'id' => $activity->id,
                'action' => $activity->action,
                'description' => $activity->description,
                'model_type' => $activity->model_type,
                'model_id' => $activity->model_id,
                'created_at' => $activity->created_at?->toISOString(),
                'user' => [
                    'id' => $activity->user?->id,
                    'name' => $activity->user?->name ?? 'Unknown'
                ]
            ];
        })->toArray();
    }
    
    /**
     * Get optimized recent messages data (real-time, not cached)
     * 
     * @return array
     */
    private function getOptimizedRecentMessages()
    {
        $messages = ContactMessage::latest()
            ->limit(5)
            ->get([
                'id', 'name', 'email', 'company', 'category', 
                'subject', 'message', 'status', 'created_at'
            ]);
            
        // Convert to plain array to avoid serialization issues
        return $messages->map(function ($message) {
            return [
                'id' => $message->id,
                'name' => $message->name,
                'email' => $message->email,
                'company' => $message->company,
                'category' => $message->category,
                'subject' => $message->subject,
                'message' => $message->message,
                'status' => $message->status,
                'created_at' => $message->created_at?->toISOString()
            ];
        })->toArray();
    }

    // ═══════════════════════════════════════════════════════════════
    // HELPER METHODS WITH OPTIMIZATION
    // ═══════════════════════════════════════════════════════════════

    /**
     * Return IDs of the latest risk score per country with caching.
     * Returns [0] on empty DB so whereIn() always has a valid list.
     */
    private function latestRiskScoreIds(): array
    {
        if (class_exists(\App\Models\RiskScore::class)) {
            try {
                $ids = \App\Models\RiskScore::selectRaw('MAX(id) as id')
                    ->groupBy('country_id')
                    ->pluck('id')
                    ->toArray();

                return empty($ids) ? [0] : $ids;
            } catch (\Exception $e) {
                return [0];
            }
        }
        return [0];
    }

    /**
     * Return IDs of the latest weather record per country with caching.
     * Returns [0] on empty DB so whereIn() always has a valid list.
     */
    private function latestWeatherIds(): array
    {
        return Cache::remember('admin.dashboard.latest_weather_ids', 600, function () {
            if (class_exists(\App\Models\WeatherRecord::class)) {
                try {
                    $ids = \App\Models\WeatherRecord::selectRaw('MAX(id) as id')
                        ->groupBy('country_id')
                        ->pluck('id')
                        ->toArray();

                    return empty($ids) ? [0] : $ids;
                } catch (\Exception $e) {
                    return [0];
                }
            }
            return [0];
        });
    }
    
    /**
     * Clear dashboard cache (useful for manual refresh)
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function clearCache()
    {
        $cacheKeys = [
            'admin.dashboard.stats_cards',
            'admin.dashboard.risk_distribution', 
            'admin.dashboard.top_risk_countries',
            'admin.dashboard.latest_articles',
            'admin.dashboard.api_status',
            'admin.dashboard.latest_risk_ids',
            'admin.dashboard.latest_weather_ids'
        ];
        
        foreach ($cacheKeys as $key) {
            Cache::forget($key);
        }
        
        return response()->json(['success' => true, 'message' => 'Dashboard cache cleared successfully']);
    }
}