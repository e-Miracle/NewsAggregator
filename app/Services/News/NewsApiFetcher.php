<?php

namespace App\Services\News;

use App\Contracts\ArticleFetcherInterface;
use App\Models\Source;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NewsApiFetcher implements ArticleFetcherInterface
{
    private const SOURCE_TYPE = 'newsapi';

    private const BASE_URL = 'https://newsapi.org/v2';

    public function supports(string $sourceType): bool
    {
        return strtolower($sourceType) === self::SOURCE_TYPE;
    }

    public function fetch(Source $source): array
    {
        $apiKey = $source->getConfigValue('api_key') ?? config('news.newsapi_key');
        if (blank($apiKey)) {
            Log::warning('NewsAPI source missing api_key', ['source_id' => $source->id]);

            return [];
        }

        $endpoint = $source->getConfigValue('endpoint', 'top-headlines');
        $query = array_filter([
            'apiKey' => $apiKey,
            'country' => $source->getConfigValue('country', 'us'),
            'category' => $source->getConfigValue('category'),
            'q' => $source->getConfigValue('q'),
            'pageSize' => min((int) $source->getConfigValue('page_size', 20), 100),
        ]);

        $url = self::BASE_URL.'/'.$endpoint;
        $response = Http::timeout(15)->get($url, $query);

        if (! $response->successful()) {
            Log::warning('NewsAPI fetch failed', ['source_id' => $source->id, 'status' => $response->status(), 'body' => $response->body()]);

            return [];
        }

        $data = $response->json();
        $items = $data['articles'] ?? [];

        return $this->normalizeArticles($items);
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array{title: string, url: string, description?: string, author?: string, published_at?: string, category_name?: string}>
     */
    private function normalizeArticles(array $items): array
    {
        $articles = [];
        foreach ($items as $item) {
            $title = (string) ($item['title'] ?? '');
            $url = (string) ($item['url'] ?? '');
            if ($title === '' || $url === '' || ($item['url'] ?? null) === null) {
                continue;
            }

            $publishedAt = isset($item['publishedAt']) ? (strtotime($item['publishedAt']) !== false ? date('Y-m-d H:i:s', strtotime($item['publishedAt'])) : null) : null;

            $articles[] = [
                'title' => $title,
                'url' => $url,
                'description' => ! empty($item['description']) ? (string) $item['description'] : null,
                'author' => ! empty($item['author']) ? (string) $item['author'] : null,
                'published_at' => $publishedAt,
                'category_name' => null,
            ];
        }

        return $articles;
    }
}
