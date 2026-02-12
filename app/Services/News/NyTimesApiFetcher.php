<?php

namespace App\Services\News;

use App\Contracts\ArticleFetcherInterface;
use App\Models\Source;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NyTimesApiFetcher implements ArticleFetcherInterface
{
    private const SOURCE_TYPE = 'nytimes';

    private const BASE_URL = 'https://api.nytimes.com/svc/search/v2/articlesearch.json';

    public function supports(string $sourceType): bool
    {
        return strtolower($sourceType) === self::SOURCE_TYPE;
    }

    public function fetch(Source $source): array
    {
        $apiKey = $source->getConfigValue('api_key') ?? config('news.nytimes_key');
        if (blank($apiKey)) {
            Log::warning('NYT API source missing api_key', ['source_id' => $source->id]);

            return [];
        }

        $pageSize = min((int) $source->getConfigValue('page_size', 10), 10);
        $maxPages = min((int) $source->getConfigValue('max_pages', 3), 10);
        $allArticles = [];

        for ($page = 0; $page < $maxPages; $page++) {
            $query = array_filter([
                'api-key' => $apiKey,
                'q' => $source->getConfigValue('q', 'news'),
                'page' => $page,
                'sort' => $source->getConfigValue('sort', 'newest'),
                'begin_date' => $source->getConfigValue('begin_date'),
                'end_date' => $source->getConfigValue('end_date'),
                'fq' => $source->getConfigValue('fq'),
            ]);

            $response = Http::timeout(15)->get(self::BASE_URL, $query);

            if (! $response->successful()) {
                Log::warning('NYT API fetch failed', ['source_id' => $source->id, 'page' => $page, 'status' => $response->status()]);
                break;
            }

            $data = $response->json();
            $docs = $data['response']['docs'] ?? [];
            if (empty($docs)) {
                break;
            }

            $normalized = $this->normalizeArticles($docs);
            $allArticles = array_merge($allArticles, $normalized);

            if (count($docs) < $pageSize) {
                break;
            }
        }

        return $allArticles;
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array{title: string, url: string, description?: string, author?: string, published_at?: string, category_name?: string}>
     */
    private function normalizeArticles(array $items): array
    {
        $articles = [];
        foreach ($items as $item) {
            $headline = $item['headline'] ?? [];
            $title = (string) ($headline['main'] ?? $headline['print_headline'] ?? $item['headline'] ?? '');
            $url = (string) ($item['web_url'] ?? $item['url'] ?? '');
            if ($title === '' || $url === '') {
                continue;
            }

            $pubDate = $item['pub_date'] ?? null;
            $publishedAt = $pubDate && strtotime($pubDate) !== false ? date('Y-m-d H:i:s', strtotime($pubDate)) : null;

            $byline = $item['byline'] ?? null;
            $author = null;
            if (is_string($byline)) {
                $author = trim(strip_tags($byline));
            } elseif (is_array($byline) && ! empty($byline['original'])) {
                $author = (string) $byline['original'];
            }

            $snippet = $item['snippet'] ?? $item['abstract'] ?? null;
            $section = $item['section_name'] ?? $item['news_desk'] ?? null;

            $articles[] = [
                'title' => $title,
                'url' => $url,
                'description' => $snippet !== null ? (string) $snippet : null,
                'author' => $author !== '' ? $author : null,
                'published_at' => $publishedAt,
                'category_name' => $section !== null ? (string) $section : null,
            ];
        }

        return $articles;
    }
}
