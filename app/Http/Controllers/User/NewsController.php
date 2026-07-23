<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsSentiment;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display news list with comprehensive sentiment analysis integration
     */
    public function index()
    {
        // Get news with relationships
        $news = News::with(['country', 'newsCategory', 'newsSentiment'])
            ->whereNotNull('published_at')  // Only show published articles
            ->latest('published_at')
            ->paginate(12);
        
        // Calculate comprehensive sentiment stats
        $totalNews = News::whereNotNull('published_at')->count();
        $analyzedNews = News::whereNotNull('published_at')->whereHas('newsSentiment')->count();
        
        // Sentiment breakdown from NewsSentiment table using correct column names
        $sentimentStats = NewsSentiment::whereHas('news', function($query) {
                $query->whereNotNull('published_at');
            })
            ->selectRaw('
                sentiment,
                COUNT(*) as count,
                ROUND(AVG(positive_score), 1) as avg_positive_score,
                ROUND(AVG(negative_score), 1) as avg_negative_score,
                ROUND(AVG(neutral_score), 1) as avg_neutral_score
            ')
            ->groupBy('sentiment')
            ->get()
            ->keyBy('sentiment');

        $positiveCount = $sentimentStats->get('positive')?->count ?? 0;
        $negativeCount = $sentimentStats->get('negative')?->count ?? 0;
        $neutralCount = $sentimentStats->get('neutral')?->count ?? 0;

        // Today's analysis summary
        $todayAnalyzed = NewsSentiment::whereHas('news', function($query) {
                $query->whereNotNull('published_at')
                      ->whereDate('created_at', today());
            })->count();

        $countriesAffected = News::whereNotNull('published_at')
            ->whereNotNull('country_id')
            ->distinct('country_id')
            ->count();

        // Risk impact categorization based on available columns
        $highRiskArticles = News::whereNotNull('published_at')
            ->whereHas('newsSentiment', function($query) {
                $query->where(function($q) {
                    $q->where('sentiment', 'negative')->where('negative_score', '>=', 70)
                      ->orWhere('sentiment', 'positive')->where('positive_score', '>=', 80);
                });
            })->count();

        $mediumRiskArticles = News::whereNotNull('published_at')
            ->whereHas('newsSentiment', function($query) {
                $query->where(function($q) {
                    $q->where('sentiment', 'negative')->whereBetween('negative_score', [40, 69])
                      ->orWhere('sentiment', 'positive')->whereBetween('positive_score', [50, 79]);
                });
            })->count();

        $lowRiskArticles = News::whereNotNull('published_at')
            ->whereHas('newsSentiment', function($query) {
                $query->where(function($q) {
                    $q->where('sentiment', 'negative')->where('negative_score', '<', 40)
                      ->orWhere('sentiment', 'positive')->where('positive_score', '<', 50)
                      ->orWhere('sentiment', 'neutral');
                });
            })->count();

        $stats = [
            // Summary cards
            'total_articles' => $totalNews,
            'positive_articles' => $positiveCount,
            'neutral_articles' => $neutralCount,
            'negative_articles' => $negativeCount,
            
            // Percentages for display
            'positive_pct' => $analyzedNews > 0 ? round(($positiveCount / $analyzedNews) * 100) : 0,
            'negative_pct' => $analyzedNews > 0 ? round(($negativeCount / $analyzedNews) * 100) : 0,
            'neutral_pct' => $analyzedNews > 0 ? round(($neutralCount / $analyzedNews) * 100) : 0,
            
            // Today's analysis summary
            'today_analyzed' => $todayAnalyzed,
            'countries_affected' => $countriesAffected,
            'high_risk_articles' => $highRiskArticles,
            'medium_risk_articles' => $mediumRiskArticles,
            'low_risk_articles' => $lowRiskArticles,
        ];
        
        return view('user.news.index', compact('news', 'stats'));
    }
}
