<?php

namespace App\Services;

use App\Models\News;
use App\Models\PositiveWord;
use App\Models\NegativeWord;
use App\Models\NewsSentiment;

class SentimentAnalysisService
{
    private $positiveWords;
    private $negativeWords;

    public function __construct()
    {
        // Cache words for better performance
        $this->positiveWords = PositiveWord::pluck('weight', 'word')->toArray();
        $this->negativeWords = NegativeWord::pluck('weight', 'word')->toArray();
    }

    /**
     * Analyze sentiment of given text
     */
    public function analyzeSentiment($text)
    {
        // Clean and prepare text
        $text = $this->cleanText($text);
        $words = $this->extractWords($text);
        
        $positiveScore = 0;
        $negativeScore = 0;
        $positiveMatches = [];
        $negativeMatches = [];
        
        // Analyze each word
        foreach ($words as $word) {
            $word = strtolower($word);
            
            // Check positive words
            if (array_key_exists($word, $this->positiveWords)) {
                $weight = $this->positiveWords[$word] ?: 1.0;
                $positiveScore += $weight;
                $positiveMatches[] = $word;
            }
            
            // Check negative words
            if (array_key_exists($word, $this->negativeWords)) {
                $weight = $this->negativeWords[$word] ?: 1.0;
                $negativeScore += $weight;
                $negativeMatches[] = $word;
            }
        }
        
        // Calculate sentiment
        $totalScore = $positiveScore + $negativeScore;
        
        if ($totalScore === 0) {
            $sentiment = 'neutral';
            $positivePercentage = 0;
            $negativePercentage = 0;
            $neutralPercentage = 100;
        } else {
            $positivePercentage = round(($positiveScore / $totalScore) * 100, 1);
            $negativePercentage = round(($negativeScore / $totalScore) * 100, 1);
            $neutralPercentage = round(100 - ($positivePercentage + $negativePercentage), 1);
            
            if ($positiveScore > $negativeScore) {
                $sentiment = 'positive';
            } elseif ($negativeScore > $positiveScore) {
                $sentiment = 'negative';
            } else {
                $sentiment = 'neutral';
            }
        }
        
        return [
            'sentiment' => $sentiment,
            'scores' => [
                'positive' => $positiveScore,
                'negative' => $negativeScore,
                'total' => $totalScore
            ],
            'percentages' => [
                'positive' => $positivePercentage,
                'negative' => $negativePercentage,
                'neutral' => $neutralPercentage
            ],
            'matches' => [
                'positive' => $positiveMatches,
                'negative' => $negativeMatches
            ],
            'word_count' => count($words),
            'analyzed_words' => count($positiveMatches) + count($negativeMatches)
        ];
    }

    /**
     * Analyze sentiment for news articles
     */
    public function analyzeNews($newsId, $title, $content = null)
    {
        $text = $title . ' ' . ($content ?: '');
        $analysis = $this->analyzeSentiment($text);
        
        $confidence = match ($analysis['sentiment']) {
            'positive' => (int) round($analysis['percentages']['positive']),
            'negative' => (int) round($analysis['percentages']['negative']),
            default => (int) round($analysis['percentages']['neutral']),
        };

        // Save to database
        NewsSentiment::updateOrCreate(
            ['news_id' => $newsId],
            [
                'sentiment' => $analysis['sentiment'],
                'positive_score' => $analysis['scores']['positive'],
                'negative_score' => $analysis['scores']['negative'],
                'positive_percentage' => $analysis['percentages']['positive'],
                'negative_percentage' => $analysis['percentages']['negative'],
                'neutral_percentage' => $analysis['percentages']['neutral'],
                'positive_words' => json_encode($analysis['matches']['positive']),
                'negative_words' => json_encode($analysis['matches']['negative']),
                'total_words' => $analysis['word_count'],
                'analyzed_words' => $analysis['analyzed_words'],
                'confidence' => $confidence,
                'analyzed_at' => now(),
            ]
        );

        // Update main news table sentiment
        $news = News::find($newsId);
        if ($news) {
            $news->update([
                'sentiment' => ucfirst($analysis['sentiment'] ?? 'neutral')
            ]);
        }
        
        return $analysis;
    }

    /**
     * Get sentiment statistics
     */
    public function getSentimentStats($category = null)
    {
        $query = NewsSentiment::query();
        
        if ($category) {
            $query->whereHas('news', function ($q) use ($category) {
                $q->where('category', $category);
            });
        }
        
        $total = $query->count();
        $positive = $query->where('sentiment', 'positive')->count();
        $negative = $query->where('sentiment', 'negative')->count();
        $neutral = $query->where('sentiment', 'neutral')->count();
        
        return [
            'total' => $total,
            'positive' => $positive,
            'negative' => $negative,
            'neutral' => $neutral,
            'percentages' => [
                'positive' => $total > 0 ? round(($positive / $total) * 100, 1) : 0,
                'negative' => $total > 0 ? round(($negative / $total) * 100, 1) : 0,
                'neutral' => $total > 0 ? round(($neutral / $total) * 100, 1) : 0
            ]
        ];
    }

    /**
     * Clean text for analysis
     */
    private function cleanText($text)
    {
        // Remove HTML tags
        $text = strip_tags($text);
        
        // Remove special characters but keep letters, numbers, and spaces
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
        
        // Remove extra whitespaces
        $text = preg_replace('/\s+/', ' ', $text);
        
        return trim($text);
    }

    /**
     * Extract words from text
     */
    private function extractWords($text)
    {
        // Split by whitespace and remove empty elements
        $words = array_filter(explode(' ', $text));
        
        // Remove words shorter than 3 characters
        $words = array_filter($words, function($word) {
            return strlen($word) >= 3;
        });
        
        return $words;
    }

    /**
     * Add positive word to dictionary
     */
    public function addPositiveWord($word, $weight = 1.0, $category = null)
    {
        return PositiveWord::create([
            'word' => strtolower(trim($word)),
            'weight' => $weight,
            'category' => $category
        ]);
    }

    /**
     * Add negative word to dictionary
     */
    public function addNegativeWord($word, $weight = 1.0, $category = null)
    {
        return NegativeWord::create([
            'word' => strtolower(trim($word)),
            'weight' => $weight,
            'category' => $category
        ]);
    }

    /**
     * Bulk add words from array
     */
    public function bulkAddWords($words, $type = 'positive', $category = null)
    {
        $model = $type === 'positive' ? PositiveWord::class : NegativeWord::class;
        
        $data = [];
        foreach ($words as $word => $weight) {
            if (is_numeric($word)) {
                $word = $weight;
                $weight = 1.0;
            }
            
            $data[] = [
                'word' => strtolower(trim($word)),
                'weight' => $weight,
                'category' => $category,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }
        
        return $model::insert($data);
    }
}