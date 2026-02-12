<?php

namespace App\Services\News;

use App\Contracts\ArticleFetcherInterface;
use App\Models\Source;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RssArticleFetcher implements ArticleFetcherInterface
{
    private const SOURCE_TYPE = 'rss';

    public function supports(string $sourceType): bool
    {
        return strtolower($sourceType) === self::SOURCE_TYPE;
    }

    public function fetch(Source $source): array
    {
        $url = $source->getConfigValue('url');
        if (blank($url)) {
            Log::warning('RSS source missing url', ['source_id' => $source->id]);

            return [];
        }

        $response = Http::timeout(15)->get($url);
        if (! $response->successful()) {
            Log::warning('RSS fetch failed', ['source_id' => $source->id, 'url' => $url, 'status' => $response->status()]);

            return [];
        }

        return $this->parseRssXml($response->body());
    }

    /**
     * @return array<int, array{title: string, url: string, description?: string, author?: string, published_at?: string, category_name?: string}>
     */
    private function parseRssXml(string $xml): array
    {
        $articles = [];
        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($xml);
        if ($doc === false) {
            Log::warning('RSS parse failed', ['errors' => libxml_get_errors()]);
            libxml_clear_errors();

            return [];
        }

        $items = $doc->channel->item ?? [];
        foreach ($items as $item) {
            $title = (string) ($item->title ?? '');
            $url = (string) ($item->link ?? '');
            if ($title === '' || $url === '') {
                continue;
            }

            $description = (string) ($item->description ?? $item->children('content', true)->encoded ?? '');
            $author = (string) ($item->children('dc', true)->creator ?? $item->author ?? '');
            $pubDate = (string) ($item->pubDate ?? '');
            $category = $item->category ?? null;
            $categoryName = is_object($category) ? (string) $category : (is_array($category) ? (string) ($category[0] ?? '') : '');

            $articles[] = [
                'title' => $title,
                'url' => $url,
                'description' => $description !== '' ? $description : null,
                'author' => $author !== '' ? $author : null,
                'published_at' => $pubDate !== '' ? $this->parsePubDate($pubDate) : null,
                'category_name' => $categoryName !== '' ? $categoryName : null,
            ];
        }

        return $articles;
    }

    private function parsePubDate(string $date): ?string
    {
        $ts = strtotime($date);

        return $ts !== false ? date('Y-m-d H:i:s', $ts) : null;
    }
}
