<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class QuoteService
{
    private string $baseUrl = 'https://api.quotable.io';

    /**
     * Get random quotes with caching
     */
    public function getRandomQuotes(int $limit = 10, ?string $tags = null)
    {
        $cacheKey = "quotes_random_{$limit}_{$tags}";

        return Cache::remember($cacheKey, 3600, function () use ($limit, $tags) {
            $params = ['limit' => $limit];
            if ($tags) {
                $params['tags'] = $tags;
            }

            $response = Http::get("{$this->baseUrl}/quotes/random", $params);

            if ($response->successful()) {
                return $response->json();
            }

            return [];
        });
    }

    /**
     * Get quotes by category/tag
     */
    public function getQuotesByTag(string $tag, int $page = 1)
    {
        $cacheKey = "quotes_tag_{$tag}_page_{$page}";

        return Cache::remember($cacheKey, 3600, function () use ($tag, $page) {
            $response = Http::get("{$this->baseUrl}/quotes", [
                'tags' => $tag,
                'page' => $page,
                'limit' => 20
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return ['results' => [], 'totalCount' => 0];
        });
    }

    /**
     * Get available tags/categories
     */
    public function getTags()
    {
        return Cache::remember('quote_tags', 86400, function () {
            $response = Http::get("{$this->baseUrl}/tags");

            if ($response->successful()) {
                return $response->json();
            }

            return [];
        });
    }

    /**
     * Search quotes
     */
    public function searchQuotes(string $query)
    {
        $response = Http::get("{$this->baseUrl}/search/quotes", [
            'query' => $query,
            'limit' => 20
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return ['results' => []];
    }
}
