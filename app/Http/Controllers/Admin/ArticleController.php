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
    public function index()
    {
        $news = News::with(['country', 'newsCategory', 'newsSentiment'])
                   ->orderBy('published_at', 'desc')
                   ->paginate(15);
        
        // Summary statistics
        $totalArticles = News::count();
        $analyzedArticles = News::whereHas('newsSentiment')->count();
        $publishedArticles = News::whereNotNull('published_at')->count();
        $pendingAnalysis = $totalArticles - $analyzedArticles;
        
        return view('admin.articles.index', compact(
            'news', 
            'totalArticles', 
            'analyzedArticles', 
            'publishedArticles', 
            'pendingAnalysis'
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
            // Use existing sentiment service
            $sentimentController = new SentimentController(app(\App\Services\SentimentAnalysisService::class));
            $result = $sentimentController->analyzeNews($request, $article->id);
            
            return redirect()->route('admin.articles.index')
                           ->with('success', 'Artikel berhasil dianalisis.');
        } catch (\Exception $e) {
            return redirect()->route('admin.articles.index')
                           ->with('error', 'Gagal menganalisis artikel: ' . $e->getMessage());
        }
    }

    public function analyzeAll(Request $request)
    {
        try {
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
            
            return redirect()->route('admin.articles.index')
                           ->with('success', "Berhasil menganalisis {$analyzed} artikel dari " . $unanalyzedNews->count() . " artikel.");
        } catch (\Exception $e) {
            return redirect()->route('admin.articles.index')
                           ->with('error', 'Gagal menganalisis artikel: ' . $e->getMessage());
        }
    }

    public function togglePublish(News $article)
    {
        $isPublished = $article->published_at !== null;
        
        $article->update([
            'published_at' => $isPublished ? null : now()
        ]);
        
        $status = $isPublished ? 'draft' : 'published';
        
        return redirect()->route('admin.articles.index')
                       ->with('success', "Artikel berhasil diubah ke status {$status}.");
    }

    public function destroy(News $article)
    {
        // Delete sentiment analysis first
        if ($article->newsSentiment) {
            $article->newsSentiment->delete();
        }
        
        $article->delete();
        
        return redirect()->route('admin.articles.index')
                       ->with('success', 'Artikel berhasil dihapus.');
    }
}
