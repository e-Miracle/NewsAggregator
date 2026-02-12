<?php

namespace App\Services\News;

use App\Contracts\ArticleFetcherInterface;
use App\Models\Source;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GuardianApiFetcher implements ArticleFetcherInterface
{
    private const SOURCE_TYPE = 'guardian';

    private const BASE_URL = 'https://content.guardianapis.com/search';

    public function supports(string $sourceType): bool
    {
        return strtolower($sourceType) === self::SOURCE_TYPE;
    }

    public function fetch(Source $source): array
    {
        $apiKey = $source->getConfigValue('api_key') ?? config('news.guardian_key');
        if (blank($apiKey)) {
            Log::warning('Guardian API source missing api_key', ['source_id' => $source->id]);

            return [];
        }

        $query = array_filter([
            'api-key' => $apiKey,
            'page-size' => min((int) $source->getConfigValue('page_size', 50), 50),
            'page' => 1,
            'order-by' => $source->getConfigValue('order_by', 'newest'),
            'section' => $source->getConfigValue('section'),
            'q' => $source->getConfigValue('q'),
            'show-fields' => 'byline,trailText',
        ]);

        $response = Http::timeout(15)->get(self::BASE_URL, $query);

        if (! $response->successful()) {
            Log::warning('Guardian API fetch failed', ['source_id' => $source->id, 'status' => $response->status(), 'body' => $response->body()]);

            return [];
        }

        $data = $response->json();
        $results = $data['response']['results'] ?? [];

        return $this->normalizeArticles($results);
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array{title: string, url: string, description?: string, author?: string, published_at?: string, category_name?: string}>
     */
    private function normalizeArticles(array $items): array
    {
        $articles = [];
        foreach ($items as $item) {
            $title = (string) ($item['webTitle'] ?? '');
            $url = (string) ($item['webUrl'] ?? '');
            if ($title === '' || $url === '') {
                continue;
            }

            $pubDate = $item['webPublicationDate'] ?? null;
            $publishedAt = $pubDate && strtotime($pubDate) !== false ? date('Y-m-d H:i:s', strtotime($pubDate)) : null;

            $fields = $item['fields'] ?? [];
            $byline = $fields['byline'] ?? null;
            $author = $byline !== null ? strip_tags((string) $byline) : null;
            $description = $fields['trailText'] ?? null;

            $articles[] = [
                'title' => $title,
                'url' => $url,
                'description' => $description !== null ? (string) $description : null,
                'author' => $author !== null && $author !== '' ? $author : null,
                'published_at' => $publishedAt,
                'category_name' => ! empty($item['sectionName']) ? (string) $item['sectionName'] : null,
            ];
        }

        return $articles;
    }
}
