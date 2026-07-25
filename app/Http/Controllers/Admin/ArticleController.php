<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsSentiment;
use App\Models\Country;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\User\SentimentController;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        // Start with base query
        $query = News::with(['country', 'newsCategory', 'newsSentiment'])
                    ->orderBy('published_at', 'desc');
        
        // Apply filters if provided
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('category')) {
            $query->where('category', $request->get('category'));
        }
        
        if ($request->filled('country')) {
            $query->where('country_id', $request->get('country'));
        }
        
        if ($request->filled('sentiment')) {
            $query->whereHas('newsSentiment', function($q) use ($request) {
                $q->where('sentiment', $request->get('sentiment'));
            });
        }
        
        if ($request->filled('status')) {
            $status = $request->get('status');
            switch ($status) {
                case 'published':
                    $query->whereNotNull('published_at');
                    break;
                case 'draft':
                    $query->whereNull('published_at');
                    break;
                case 'analyzed':
                    $query->whereHas('newsSentiment');
                    break;
                case 'pending':
                    $query->whereDoesntHave('newsSentiment');
                    break;
            }
        }
        
        if ($request->filled('source')) {
            if ($request->get('source') === 'api') {
                $query->where(function($q) {
                    $q->where('source', '!=', 'Manual')->orWhereNull('source');
                });
            } elseif ($request->get('source') === 'manual') {
                $query->where('source', 'Manual');
            }
        }
        
        // Get paginated results
        $news = $query->paginate(15);
        
        // Comprehensive statistics
        $totalArticles = News::count();
        $apiArticles = News::where(function($q) {
            $q->where('source', '!=', 'Manual')->orWhereNull('source');
        })->count();
        $manualArticles = News::where('source', 'Manual')->count();
        $analyzedArticles = News::whereHas('newsSentiment')->count();
        $publishedArticles = News::whereNotNull('published_at')->count();
        $pendingAnalysis = $totalArticles - $analyzedArticles;
        
        // Advanced statistics
        $todayArticles = News::whereDate('created_at', today())->count();
        $thisWeekArticles = News::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $thisMonthArticles = News::whereMonth('created_at', now()->month)
                                ->whereYear('created_at', now()->year)->count();
        
        // Sentiment statistics
        $sentimentStats = collect();
        try {
            $sentimentStats = News::join('news_sentiments', 'news.id', '=', 'news_sentiments.news_id')
                                 ->selectRaw('
                                     news_sentiments.sentiment,
                                     COUNT(*) as count,
                                     AVG(CASE WHEN news_sentiments.sentiment = "positive" THEN news_sentiments.positive_score ELSE 0 END) as avg_positive_score,
                                     AVG(CASE WHEN news_sentiments.sentiment = "negative" THEN news_sentiments.negative_score ELSE 0 END) as avg_negative_score
                                 ')
                                 ->groupBy('news_sentiments.sentiment')
                                 ->get();
        } catch (\Exception $e) {
            // If no sentiment data exists or join fails, use empty collection
            $sentimentStats = collect();
        }
        
        // Category statistics
        $categoryStats = collect();
        try {
            $categoryStats = News::join('news_categories', 'news.category', '=', 'news_categories.id')
                                ->selectRaw('news_categories.name as category_name, COUNT(*) as count')
                                ->groupBy('news.category', 'news_categories.name')
                                ->orderByDesc('count')
                                ->limit(10)
                                ->get();
        } catch (\Exception $e) {
            // If no category data exists or join fails, use empty collection
            $categoryStats = collect();
        }
        
        // Country statistics  
        $countryStats = collect();
        try {
            $countryStats = News::join('countries', 'news.country_id', '=', 'countries.id')
                               ->selectRaw('countries.name as country_name, COUNT(*) as count')
                               ->groupBy('news.country_id', 'countries.name')
                               ->orderByDesc('count')
                               ->limit(10)
                               ->get();
        } catch (\Exception $e) {
            // If no country data exists or join fails, use empty collection
            $countryStats = collect();
        }
        
        // Risk impact calculation
        $riskImpact = (object)[
            'total_positive_impact' => 0,
            'total_negative_impact' => 0,
            'positive_count' => 0,
            'negative_count' => 0,
            'neutral_count' => 0
        ];
        try {
            $riskImpact = News::join('news_sentiments', 'news.id', '=', 'news_sentiments.news_id')
                             ->selectRaw('
                                 SUM(CASE WHEN news_sentiments.sentiment = "positive" THEN news_sentiments.positive_score * 10 ELSE 0 END) as total_positive_impact,
                                 SUM(CASE WHEN news_sentiments.sentiment = "negative" THEN news_sentiments.negative_score * 10 ELSE 0 END) as total_negative_impact,
                                 COUNT(CASE WHEN news_sentiments.sentiment = "positive" THEN 1 END) as positive_count,
                                 COUNT(CASE WHEN news_sentiments.sentiment = "negative" THEN 1 END) as negative_count,
                                 COUNT(CASE WHEN news_sentiments.sentiment = "neutral" THEN 1 END) as neutral_count
                             ')
                             ->first();
        } catch (\Exception $e) {
            // If no sentiment data exists, use default values
        }
        
        return view('admin.articles.index', compact(
            'news', 
            'totalArticles', 
            'apiArticles',
            'manualArticles',
            'analyzedArticles', 
            'publishedArticles', 
            'pendingAnalysis',
            'todayArticles',
            'thisWeekArticles', 
            'thisMonthArticles',
            'sentimentStats',
            'categoryStats',
            'countryStats',
            'riskImpact'
        ));
    }

    public function show(News $article)
    {
        $article->load(['country', 'newsCategory', 'newsSentiment']);
        return view('admin.articles.show', compact('article'));
    }

    public function analyze(Request $request, News $article)
    {
        try {
            $sentimentController = new SentimentController(app(\App\Services\SentimentAnalysisService::class));
            $result = $sentimentController->analyzeNews($request, $article->id);
            
            \App\Services\ActivityLogService::analyzeArticle($article);

            return redirect()->route('admin.articles.index')
                           ->with('success', 'Artikel berhasil dianalisis.');
        } catch (\Exception $e) {
            return redirect()->route('admin.articles.index')
                           ->with('error', 'Gagal menganalisis artikel: ' . $e->getMessage());
        }
    }

    public function analyzeAll(
        Request $request,
        \App\Services\NewsService $newsService,
        \App\Services\RiskScoreService $riskScoreService
    ) {
        try {
            // 1. Sync news from GNews API
            $syncResult = $newsService->sync();
            $newCount = $syncResult['new_count'] ?? 0;
            $duplicateCount = $syncResult['duplicate_count'] ?? 0;
            
            // 2. Fetch all unanalyzed news
            $unanalyzedNews = News::whereDoesntHave('newsSentiment')->get();
            $sentimentController = new SentimentController(app(\App\Services\SentimentAnalysisService::class));
            
            $analyzed = 0;
            foreach ($unanalyzedNews as $news) {
                try {
                    $sentimentController->analyzeNews($request, $news->id);
                    $analyzed++;
                } catch (\Exception $e) {
                    \Log::error('Failed to analyze article ' . $news->id . ': ' . $e->getMessage());
                }
            }
            
            if ($analyzed > 0) {
                \App\Services\ActivityLogService::analyzeAllArticles($analyzed);
            }

            // 3. Update Risk Scores
            $riskScoreService->sync();

            // Total articles currently in database
            $totalArticles = News::count();

            // 4. Construct message
            if ($newCount === 0 && $analyzed === 0) {
                $message = "Tidak ada artikel baru yang perlu dianalisis.\nSeluruh {$totalArticles} artikel sudah dianalisis sebelumnya.";
            } else {
                $message = "✓ {$newCount} artikel baru berhasil diambil dari GNews\n"
                         . "✓ {$analyzed} artikel berhasil dianalisis\n"
                         . "✓ {$duplicateCount} artikel dilewati karena duplikat\n"
                         . "✓ Risk Score berhasil diperbarui";
            }

            return redirect()->route('admin.articles.index')
                           ->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Failed during Refresh API action: ' . $e->getMessage());
            return redirect()->route('admin.articles.index')
                           ->with('error', 'Gagal memproses Refresh API: ' . $e->getMessage());
        }
    }

    public function togglePublish(News $article)
    {
        $isPublished = $article->published_at !== null;
        
        $article->update([
            'published_at' => $isPublished ? null : now()
        ]);
        
        if ($isPublished) {
            \App\Services\ActivityLogService::unpublishArticle($article);
        } else {
            \App\Services\ActivityLogService::publishArticle($article);
        }

        $status = $isPublished ? 'draft' : 'published';
        
        return redirect()->route('admin.articles.index')
                       ->with('success', "Artikel berhasil diubah ke status {$status}.");
    }

    /**
     * Export articles to CSV
     */
    public function export(Request $request)
    {
        // Apply same filters as index
        $query = News::with(['country', 'newsCategory', 'newsSentiment'])
                    ->orderBy('published_at', 'desc');
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('category')) {
            $query->where('category', $request->get('category'));
        }
        
        if ($request->filled('country')) {
            $query->where('country_id', $request->get('country'));
        }
        
        if ($request->filled('sentiment')) {
            $query->whereHas('newsSentiment', function($q) use ($request) {
                $q->where('sentiment', $request->get('sentiment'));
            });
        }
        
        if ($request->filled('status')) {
            $status = $request->get('status');
            switch ($status) {
                case 'published':
                    $query->whereNotNull('published_at');
                    break;
                case 'draft':
                    $query->whereNull('published_at');
                    break;
                case 'analyzed':
                    $query->whereHas('newsSentiment');
                    break;
                case 'pending':
                    $query->whereDoesntHave('newsSentiment');
                    break;
            }
        }
        
        $articles = $query->get();
        
        $filename = 'articles_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];
        
        $callback = function() use ($articles) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'ID',
                'Title',
                'Description', 
                'Source',
                'Type',
                'Category',
                'Country',
                'Author',
                'URL',
                'Image URL',
                'Sentiment',
                'Positive Score',
                'Negative Score',
                'Risk Impact',
                'Status',
                'Published Date',
                'Created Date'
            ]);
            
            foreach ($articles as $article) {
                $sentiment = $article->newsSentiment;
                $riskImpact = 0;
                
                if ($sentiment) {
                    if ($sentiment->sentiment === 'positive') {
                        $riskImpact = round($sentiment->positive_score * 10);
                    } elseif ($sentiment->sentiment === 'negative') {
                        $riskImpact = -round($sentiment->negative_score * 10);
                    }
                }
                
                fputcsv($file, [
                    $article->id,
                    $article->title,
                    $article->description,
                    $article->source ?? 'Unknown',
                    $article->source === 'Manual' ? 'Manual' : 'API',
                    $article->newsCategory?->name ?? 'Uncategorized',
                    $article->country?->name ?? 'Global',
                    $article->author ?? '',
                    $article->url ?? '',
                    $article->image_url ?? '',
                    $sentiment?->sentiment ?? 'Not Analyzed',
                    $sentiment?->positive_score ?? 0,
                    $sentiment?->negative_score ?? 0,
                    $riskImpact,
                    $article->published_at ? 'Published' : 'Draft',
                    $article->published_at?->format('Y-m-d H:i:s') ?? '',
                    $article->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    public function destroy(News $article)
    {
        // Delete sentiment analysis first
        if ($article->newsSentiment) {
            $article->newsSentiment->delete();
        }
        
        \App\Services\ActivityLogService::deleteArticle($article);

        $article->delete();
        
        return redirect()->route('admin.articles.index')
                       ->with('success', 'Artikel berhasil dihapus.');
    }
    
    /**
     * Bulk operations for selected articles
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:publish,unpublish,analyze,delete',
            'article_ids' => 'required|array|min:1',
            'article_ids.*' => 'exists:news,id'
        ]);
        
        $articleIds = $request->get('article_ids');
        $action = $request->get('action');
        $results = ['success' => 0, 'failed' => 0, 'messages' => []];
        
        switch ($action) {
            case 'publish':
                foreach ($articleIds as $id) {
                    try {
                        $article = News::find($id);
                        if ($article) {
                            $article->update(['published_at' => now()]);
                            \App\Services\ActivityLogService::publishArticle($article);
                            $results['success']++;
                        }
                    } catch (\Exception $e) {
                        $results['failed']++;
                        $results['messages'][] = "Failed to publish article ID {$id}: " . $e->getMessage();
                    }
                }
                break;
                
            case 'unpublish':
                foreach ($articleIds as $id) {
                    try {
                        $article = News::find($id);
                        if ($article) {
                            $article->update(['published_at' => null]);
                            \App\Services\ActivityLogService::unpublishArticle($article);
                            $results['success']++;
                        }
                    } catch (\Exception $e) {
                        $results['failed']++;
                        $results['messages'][] = "Failed to unpublish article ID {$id}: " . $e->getMessage();
                    }
                }
                break;
                
            case 'analyze':
                $sentimentController = new SentimentController(app(\App\Services\SentimentAnalysisService::class));
                foreach ($articleIds as $id) {
                    try {
                        // Check if already analyzed
                        $article = News::find($id);
                        if ($article && !$article->newsSentiment) {
                            $sentimentController->analyzeNews($request, $id);
                            \App\Services\ActivityLogService::analyzeArticle($article);
                            $results['success']++;
                        } else {
                            $results['messages'][] = "Article ID {$id} already analyzed or not found";
                        }
                    } catch (\Exception $e) {
                        $results['failed']++;
                        $results['messages'][] = "Failed to analyze article ID {$id}: " . $e->getMessage();
                    }
                }
                break;
                
            case 'delete':
                foreach ($articleIds as $id) {
                    try {
                        $article = News::find($id);
                        if ($article) {
                            // Delete sentiment first
                            if ($article->newsSentiment) {
                                $article->newsSentiment->delete();
                            }
                            \App\Services\ActivityLogService::deleteArticle($article);
                            $article->delete();
                            $results['success']++;
                        }
                    } catch (\Exception $e) {
                        $results['failed']++;
                        $results['messages'][] = "Failed to delete article ID {$id}: " . $e->getMessage();
                    }
                }
                break;
        }
        
        $message = "Bulk {$action}: {$results['success']} successful";
        if ($results['failed'] > 0) {
            $message .= ", {$results['failed']} failed";
        }
        
        $type = $results['failed'] > 0 ? 'warning' : 'success';
        
        return redirect()->route('admin.articles.index')
                       ->with($type, $message);
    }
    
    /**
     * Get analysis progress for AJAX polling
     */
    public function getAnalysisProgress(Request $request)
    {
        $totalArticles = News::count();
        $analyzedArticles = News::whereHas('newsSentiment')->count();
        $pendingAnalysis = $totalArticles - $analyzedArticles;
        
        return response()->json([
            'total' => $totalArticles,
            'analyzed' => $analyzedArticles,
            'pending' => $pendingAnalysis,
            'percentage' => $totalArticles > 0 ? round(($analyzedArticles / $totalArticles) * 100, 1) : 0
        ]);
    }
}