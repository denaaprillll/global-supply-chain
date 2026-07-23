<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\SentimentAnalysisService;
use App\Models\News;
use App\Models\NewsSentiment;
use App\Models\PositiveWord;
use App\Models\NegativeWord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SentimentController extends Controller
{
    private $sentimentService;

    public function __construct(SentimentAnalysisService $sentimentService)
    {
        $this->sentimentService = $sentimentService;
    }

    /**
     * Display sentiment analysis dashboard
     */
    public function index(Request $request)
    {
        $category = $request->get('category', 'all');
        
        // Get latest news with sentiment
        $newsQuery = News::with('newsSentiment')
            ->orderBy('published_at', 'desc');
            
        if ($category !== 'all') {
            $newsQuery->where('category', $category);
        }
        
        $news = $newsQuery->paginate(10);
        
        // Get sentiment statistics
        $stats = $this->sentimentService->getSentimentStats($category !== 'all' ? $category : null);
        
        // Get sentiment trends (last 7 days)
        $trends = $this->getSentimentTrends($category !== 'all' ? $category : null);
        
        // Get word clouds
        $wordClouds = $this->getWordClouds($category !== 'all' ? $category : null);
        
        return view('user.sentiment.index', compact('news', 'stats', 'trends', 'wordClouds', 'category'));
    }

    /**
     * Analyze single news article
     */
    public function analyzeNews(Request $request, $newsId)
    {
        $news = News::findOrFail($newsId);
        
        $analysis = $this->sentimentService->analyzeNews(
            $news->id,
            $news->title,
            $news->content
        );
        
        return response()->json([
            'success' => true,
            'analysis' => $analysis
        ]);
    }

    /**
     * Analyze custom text
     */
    public function analyzeText(Request $request)
    {
        $request->validate([
            'text' => 'required|string|min:10'
        ]);
        
        $analysis = $this->sentimentService->analyzeSentiment($request->text);
        
        return response()->json([
            'success' => true,
            'analysis' => $analysis
        ]);
    }

    /**
     * Get sentiment details for news
     */
    public function getNewsDetail($newsId)
    {
        $news = News::with('newsSentiment')->findOrFail($newsId);
        
        if (!$news->newsSentiment) {
            // Analyze if not yet analyzed
            $analysis = $this->sentimentService->analyzeNews($news->id, $news->title, $news->content);
            $news->refresh();
        }
        
        return response()->json([
            'success' => true,
            'news' => $news,
            'sentiment' => $news->newsSentiment
        ]);
    }

    /**
     * Bulk analyze news
     */
    public function bulkAnalyze(Request $request)
    {
        $category = $request->get('category');
        $limit = $request->get('limit', 50);
        
        $query = News::whereDoesntHave('sentiment');
        
        if ($category) {
            $query->where('category', $category);
        }
        
        $news = $query->limit($limit)->get();
        
        $analyzed = 0;
        foreach ($news as $article) {
            try {
                $this->sentimentService->analyzeNews(
                    $article->id,
                    $article->title,
                    $article->content
                );
                $analyzed++;
            } catch (\Exception $e) {
                // Log error but continue
                \Log::error('Sentiment analysis failed for news ' . $article->id . ': ' . $e->getMessage());
            }
        }
        
        return response()->json([
            'success' => true,
            'analyzed' => $analyzed,
            'total' => $news->count()
        ]);
    }

    /**
     * Get sentiment trends for charts
     */
    private function getSentimentTrends($category = null)
    {
        $query = NewsSentiment::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(CASE WHEN sentiment = "positive" THEN 1 END) as positive'),
            DB::raw('COUNT(CASE WHEN sentiment = "negative" THEN 1 END) as negative'),
            DB::raw('COUNT(CASE WHEN sentiment = "neutral" THEN 1 END) as neutral')
        )
        ->where('created_at', '>=', now()->subDays(7))
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderBy('date');
        
        if ($category) {
            $query->whereHas('news', function ($q) use ($category) {
                $q->where('category', $category);
            });
        }
        
        return $query->get();
    }

    /**
     * Get word clouds data
     */
    private function getWordClouds($category = null)
    {
        $query = NewsSentiment::query();
        
        if ($category) {
            $query->whereHas('news', function ($q) use ($category) {
                $q->where('category', $category);
            });
        }
        
        $sentiments = $query->get();
        
        $positiveWords = [];
        $negativeWords = [];
        
        foreach ($sentiments as $sentiment) {
            $positive = json_decode($sentiment->positive_words, true) ?: [];
            $negative = json_decode($sentiment->negative_words, true) ?: [];
            
            foreach ($positive as $word) {
                $positiveWords[$word] = ($positiveWords[$word] ?? 0) + 1;
            }
            
            foreach ($negative as $word) {
                $negativeWords[$word] = ($negativeWords[$word] ?? 0) + 1;
            }
        }
        
        // Sort and limit
        arsort($positiveWords);
        arsort($negativeWords);
        
        return [
            'positive' => array_slice($positiveWords, 0, 20, true) ?: [],
            'negative' => array_slice($negativeWords, 0, 20, true) ?: []
        ];
    }
}
