<?php

namespace App\Services;

use App\Models\Country;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NewsService
{
    /**
     * Sync supply-chain news from GNews API.
     * Uses small, focused queries to avoid timeouts.
     *
     * @return array News sync metrics.
     */
    public function sync(): array
    {
        $url    = config('services.gnews.url');
        $apiKey = config('services.gnews.key', '');

        if (empty($apiKey)) {
            Log::warning('NewsService: GNEWS_API_KEY is not set — skipping sync.');
            return [
                'new_count' => 0,
                'duplicate_count' => 0,
            ];
        }

        // Pre-load all country names once to avoid N+1 in detectCountry()
        $countryMap = $this->buildCountryMap();

        // Small, focused keywords - one per request to avoid timeout
        $keywords = [
            'supply chain',
            'logistics',
            'shipping',
            'freight',
            'cargo',
            'port',
            'export',
            'import',
            'semiconductor',
            'tariff',
            'trade war',
            'sanction',
        ];

        $allArticles = [];
        $newCount = 0;
        $duplicateCount = 0;

        foreach ($keywords as $keyword) {
            Log::info("NewsService: Fetching articles for keyword: {$keyword}");
            
            $articles = $this->fetchArticlesWithRetry($url, $apiKey, [
                'q'    => $keyword,
                'lang' => 'en',
                'max'  => 10,  // Small batch to avoid timeout
            ]);

            if (!empty($articles)) {
                Log::info("NewsService: Received " . count($articles) . " articles for '{$keyword}'");
                $allArticles = array_merge($allArticles, $articles);
            } else {
                Log::warning("NewsService: No articles received for '{$keyword}'");
            }

            // Small delay between requests to avoid rate limiting
            usleep(500000); // 0.5 second
        }

        // Remove duplicates by URL
        $uniqueArticles = [];
        $seenUrls = [];
        
        foreach ($allArticles as $article) {
            $url = $article['url'] ?? null;
            if ($url && !isset($seenUrls[$url])) {
                $uniqueArticles[] = $article;
                $seenUrls[$url] = true;
            }
        }

        Log::info("NewsService: Total unique articles after dedup: " . count($uniqueArticles));

        // Save articles with filtering
        foreach ($uniqueArticles as $article) {
            $articleUrl = $article['url'] ?? null;
            if ($articleUrl && News::where('url', $articleUrl)->exists()) {
                $duplicateCount++;
                continue;
            }

            if ($this->saveArticleWithFiltering($article, $countryMap)) {
                $newCount++;
            }
        }

        Log::info("NewsService: Successfully saved {$newCount} new articles after filtering, {$duplicateCount} skipped as duplicates.");

        return [
            'new_count' => $newCount,
            'duplicate_count' => $duplicateCount,
        ];
    }

    /**
     * Fetch and save articles from one API call.
     */
    private function fetchAndSaveArticles(string $url, string $apiKey, array $params, array $countryMap): int
    {
        $response = Http::timeout(30)->get($url, array_merge(['apikey' => $apiKey], $params));

        if (! $response->successful()) {
            Log::warning('NewsService: GNews API returned HTTP ' . $response->status());
            return 0;
        }

        $articles = $response->json()['articles'] ?? [];

        if (empty($articles)) {
            return 0;
        }

        $count = 0;

        foreach ($articles as $article) {
            // Skip articles with no URL — url is the unique key
            $articleUrl = $article['url'] ?? null;
            if (empty($articleUrl)) {
                continue;
            }

            // Calculate relevance score and filter
            $relevanceScore = $this->calculateRelevanceScore($article);
            if ($relevanceScore < 40) {
                continue;
            }

            // Check for negative keywords
            if ($this->hasNegativeKeywords($article)) {
                continue;
            }

            $categoryName = $this->detectCategory($article);

            $category = NewsCategory::firstOrCreate(
                ['category_name' => $categoryName],
                [
                    'slug'      => strtolower(str_replace(' ', '-', $categoryName)),
                    'is_active' => true,
                ]
            );

            News::updateOrCreate(
                ['url' => $articleUrl],
                [
                    'country_id'   => $this->detectCountry($article, $countryMap),
                    'title'        => $article['title']              ?? null,
                    'description'  => $article['description']        ?? null,
                    'content'      => $article['content']            ?? null,
                    'source'       => $article['source']['name']     ?? null,
                    'author'       => null,
                    'category'     => $category->category_name,
                    'sentiment'    => $this->detectSentiment($article),
                    'image_url'    => isset($article['image'])
                                        ? substr($article['image'], 0, 255)
                                        : null,
                    'published_at' => $article['publishedAt']        ?? now(),
                ]
            );

            $count++;
        }

        return $count;
    }

    /**
     * Fetch articles with retry mechanism to handle timeouts.
     * 
     * @param string $url
     * @param string $apiKey
     * @param array $params
     * @return array
     */
    private function fetchArticlesWithRetry(string $url, string $apiKey, array $params): array
    {
        $attempts = 0;
        $maxAttempts = 3;
        $timeout = 60; // 60 seconds timeout

        while ($attempts < $maxAttempts) {
            $attempts++;
            
            try {
                $startTime = microtime(true);
                
                $response = Http::timeout($timeout)
                    ->retry(2, 1000) // Retry 2 times with 1 second delay
                    ->get($url, array_merge(['apikey' => $apiKey], $params));

                $duration = round((microtime(true) - $startTime) * 1000, 2);

                if ($response->successful()) {
                    Log::info("NewsService: API request successful for '{$params['q']}' (HTTP {$response->status()}, {$duration}ms)");
                    return $response->json()['articles'] ?? [];
                } else {
                    Log::warning("NewsService: API request failed for '{$params['q']}' (HTTP {$response->status()}, {$duration}ms)");
                    
                    if ($attempts < $maxAttempts) {
                        sleep(2); // Wait 2 seconds before retry
                        continue;
                    }
                    
                    return [];
                }
            } catch (\Exception $e) {
                Log::error("NewsService: API request exception for '{$params['q']}' (Attempt {$attempts}/{$maxAttempts}): " . $e->getMessage());
                
                if ($attempts < $maxAttempts) {
                    sleep(2); // Wait 2 seconds before retry
                    continue;
                }
                
                return [];
            }
        }

        return [];
    }

    /**
     * Save article with relevance filtering.
     * 
     * @param array $article
     * @param array $countryMap
     * @return bool True if saved, false if rejected
     */
    private function saveArticleWithFiltering(array $article, array $countryMap): bool
    {
        // Skip articles with no URL
        $articleUrl = $article['url'] ?? null;
        if (empty($articleUrl)) {
            return false;
        }

        // Calculate relevance score
        $relevanceScore = $this->calculateRelevanceScore($article);
        if ($relevanceScore < 40) {
            Log::debug("NewsService: Rejected low relevance (score: {$relevanceScore}): " . ($article['title'] ?? 'N/A'));
            return false;
        }

        // Check for negative keywords
        if ($this->hasNegativeKeywords($article)) {
            Log::debug("NewsService: Rejected negative keywords: " . ($article['title'] ?? 'N/A'));
            return false;
        }

        // Detect category
        $categoryName = $this->detectCategory($article);

        $category = NewsCategory::firstOrCreate(
            ['category_name' => $categoryName],
            [
                'slug'      => strtolower(str_replace(' ', '-', $categoryName)),
                'is_active' => true,
            ]
        );

        // Save article
        News::updateOrCreate(
            ['url' => $articleUrl],
            [
                'country_id'   => $this->detectCountry($article, $countryMap),
                'title'        => $article['title']              ?? null,
                'description'  => $article['description']        ?? null,
                'content'      => $article['content']            ?? null,
                'source'       => $article['source']['name']     ?? null,
                'author'       => null,
                'category'     => $category->category_name,
                'sentiment'    => $this->detectSentiment($article),
                'image_url'    => isset($article['image'])
                                    ? substr($article['image'], 0, 255)
                                    : null,
                'published_at' => $article['publishedAt']        ?? now(),
            ]
        );

        return true;
    }

    // ─── Private Helpers ─────────────────────────────────────────

    /**
     * Calculate supply chain relevance score for an article.
     * Minimum score of 40 required to save the article.
     */
    private function calculateRelevanceScore(array $article): int
    {
        $text = strtolower(
            ($article['title']       ?? '') . ' ' .
            ($article['description'] ?? '') . ' ' .
            ($article['content']     ?? '')
        );

        $score = 0;

        // High Priority (+20 points)
        if (str_contains($text, 'supply chain') || str_contains($text, 'supply-chain')) {
            $score += 20;
        }

        // Core Keywords (+15 points, max once)
        $coreKeywords = ['logistics', 'shipping', 'port', 'harbor', 'freight', 'cargo', 'container'];
        foreach ($coreKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $score += 15;
                break;
            }
        }

        // Trade Keywords (+15 points, max once)
        $tradeKeywords = ['trade', 'export', 'import', 'customs', 'tariff', 'sanction', 'embargo'];
        foreach ($tradeKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $score += 15;
                break;
            }
        }

        // Manufacturing (+10 points, max once)
        $manufacturingKeywords = ['manufacturing', 'factory', 'production', 'semiconductor', 'chip', 'warehouse', 'procurement'];
        foreach ($manufacturingKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $score += 10;
                break;
            }
        }

        // Critical Materials (+10 points, max once)
        $materialsKeywords = ['rare earth', 'lithium', 'nickel', 'copper', 'cobalt', 'battery'];
        foreach ($materialsKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $score += 10;
                break;
            }
        }

        // Energy (+10 points, max once)
        $energyKeywords = ['energy', 'oil', 'gas', 'lng', 'petroleum', 'fuel'];
        foreach ($energyKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $score += 10;
                break;
            }
        }

        // Infrastructure (+10 points, max once)
        $infrastructureKeywords = ['canal', 'suez', 'panama', 'red sea', 'strait', 'rail freight', 'air cargo', 'ocean freight'];
        foreach ($infrastructureKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $score += 10;
                break;
            }
        }

        // Disruption Keywords (+15 points, max once)
        $disruptionKeywords = ['disruption', 'shortage', 'delay', 'strike', 'congestion', 'bottleneck', 'closure'];
        foreach ($disruptionKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $score += 15;
                break;
            }
        }

        return $score;
    }

    /**
     * Check if article contains negative keywords (non-supply-chain topics).
     * 
     * @return bool True if article should be rejected
     */
    private function hasNegativeKeywords(array $article): bool
    {
        $text = strtolower(
            ($article['title']       ?? '') . ' ' .
            ($article['description'] ?? '')
        );

        // Topics to reject
        $negativeKeywords = [
            'celebrity', 'celebrities', 'entertainment',
            'sports', 'football', 'soccer', 'basketball', 'tennis', 'golf',
            'hollywood', 'fashion show', 'beauty', 'gossip', 'lifestyle',
            'music festival', 'concert', 'award show', 'oscars', 'grammy',
        ];

        foreach ($negativeKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                // Exception: if article also has strong supply chain keywords, allow it
                $hasSupplyChainContext = str_contains($text, 'supply chain') 
                    || str_contains($text, 'logistics') 
                    || str_contains($text, 'shipping')
                    || str_contains($text, 'trade');
                
                if (!$hasSupplyChainContext) {
                    return true; // Reject
                }
            }
        }

        // Politics: only reject if no trade/economy impact
        $politicsKeywords = ['campaign', 'election', 'politician', 'debate'];
        foreach ($politicsKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $hasEconomicImpact = str_contains($text, 'trade') 
                    || str_contains($text, 'tariff')
                    || str_contains($text, 'sanction')
                    || str_contains($text, 'economy')
                    || str_contains($text, 'export')
                    || str_contains($text, 'import');
                
                if (!$hasEconomicImpact) {
                    return true; // Reject
                }
            }
        }

        return false; // Allow
    }

    /**
     * Build a lowercased name → id map loaded once per sync run.
     *
     * @return array<string, int>
     */
    private function buildCountryMap(): array
    {
        return Country::active()
            ->get(['id', 'name'])
            ->mapWithKeys(fn ($c) => [strtolower($c->name) => $c->id])
            ->toArray();
    }

    /**
     * @param array<string, int> $countryMap
     */
    private function detectCountry(array $article, array $countryMap): ?int
    {
        $text = strtolower(
            ($article['title']       ?? '') . ' ' .
            ($article['description'] ?? '')
        );

        // Country aliases for better detection
        $aliases = [
            'usa'              => 'united states',
            'us'               => 'united states',
            'america'          => 'united states',
            'uk'               => 'united kingdom',
            'britain'          => 'united kingdom',
            'england'          => 'united kingdom',
            'uae'              => 'united arab emirates',
            'south korea'      => 'korea, republic of',
            'north korea'      => 'korea, democratic people\'s republic of',
            'russia'           => 'russian federation',
            'vietnam'          => 'viet nam',
        ];

        // Check aliases first
        foreach ($aliases as $alias => $fullName) {
            if (str_contains($text, $alias)) {
                $countryId = $countryMap[strtolower($fullName)] ?? null;
                if ($countryId) {
                    return $countryId;
                }
            }
        }

        // Check full country names
        foreach ($countryMap as $name => $id) {
            if (str_contains($text, $name)) {
                return $id;
            }
        }

        return null;
    }

    private function detectCategory(array $article): string
    {
        $text = strtolower(
            ($article['title']       ?? '') . ' ' .
            ($article['description'] ?? '') . ' ' .
            ($article['content']     ?? '')
        );

        // Priority order - check most specific first
        $map = [
            'Supply Chain'     => ['supply chain', 'supply-chain', 'supplier', 'procurement', 'inventory'],
            'Shipping'         => ['shipping', 'cargo', 'vessel', 'maritime', 'container', 'freight', 'ocean freight'],
            'Logistics'        => ['logistics', 'warehouse', 'distribution', 'delivery'],
            'Port'             => ['port', 'harbor', 'seaport', 'terminal'],
            'Manufacturing'    => ['manufacturing', 'factory', 'production', 'assembly', 'semiconductor', 'chip'],
            'Trade'            => ['trade', 'export', 'import', 'customs', 'tariff'],
            'Energy'           => ['energy', 'oil', 'gas', 'lng', 'petroleum', 'fuel'],
            'Critical Minerals'=> ['rare earth', 'lithium', 'nickel', 'copper', 'cobalt', 'battery', 'mineral'],
            'Geopolitics'      => ['sanction', 'embargo', 'trade war', 'diplomatic', 'geopolitical'],
            'Disaster'         => ['earthquake', 'flood', 'hurricane', 'typhoon', 'storm', 'tsunami'],
            'Weather'          => ['weather', 'climate', 'drought', 'temperature'],
            'Economy'          => ['economy', 'economic', 'inflation', 'gdp', 'pmi', 'recession'],
        ];

        foreach ($map as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($text, $keyword)) {
                    return $category;
                }
            }
        }

        return 'General';
    }

    private function detectSentiment(array $article): string
    {
        $text = strtolower(
            ($article['title']       ?? '') . ' ' .
            ($article['description'] ?? '')
        );

        $negative = [
            'war', 'conflict', 'sanction', 'crisis', 'earthquake',
            'flood', 'storm', 'strike', 'delay', 'shortage',
            'inflation', 'recession', 'disruption', 'collapse',
        ];

        $positive = [
            'growth', 'recovery', 'agreement', 'investment',
            'improve', 'expansion', 'increase', 'surge', 'boost',
        ];

        $negCount = 0;
        $posCount = 0;

        foreach ($negative as $word) {
            if (str_contains($text, $word)) {
                $negCount++;
            }
        }

        foreach ($positive as $word) {
            if (str_contains($text, $word)) {
                $posCount++;
            }
        }

        if ($posCount > $negCount) {
            return 'Positive';
        }

        if ($negCount > $posCount) {
            return 'Negative';
        }

        return 'Neutral';
    }
}
