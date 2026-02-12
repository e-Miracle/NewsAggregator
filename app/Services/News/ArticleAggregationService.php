<?php

namespace App\Services\News;

use App\Contracts\ArticleFetcherInterface;
use App\Models\Source;
use Illuminate\Support\Facades\Log;

class ArticleAggregationService
{
    /**
     * @param  iterable<ArticleFetcherInterface>  $fetchers
     */
    public function __construct(
        private iterable $fetchers,
        private ArticleStoreService $storeService
    ) {}

    public function fetchAndStoreAll(): array
    {
        $results = ['stored' => 0, 'sources' => 0, 'errors' => []];

        $sources = Source::where('is_active', true)->get();

        foreach ($sources as $source) {
            $fetcher = $this->resolveFetcher($source->type);
            if ($fetcher === null) {
                $results['errors'][] = "No fetcher for source type: {$source->type} (source id: {$source->id})";
                continue;
            }

            try {
                $rawArticles = $fetcher->fetch($source);
                foreach ($rawArticles as $raw) {
                    $this->storeService->upsertFromRaw($source, $raw);
                    $results['stored']++;
                }
                $results['sources']++;
            } catch (\Throwable $e) {
                Log::error('Aggregation failed for source', ['source_id' => $source->id, 'exception' => $e->getMessage()]);
                $results['errors'][] = "Source {$source->id}: {$e->getMessage()}";
            }
        }

        return $results;
    }

    public function fetchAndStoreForSource(Source $source): int
    {
        $fetcher = $this->resolveFetcher($source->type);
        if ($fetcher === null) {
            throw new \InvalidArgumentException("No fetcher for source type: {$source->type}");
        }

        $rawArticles = $fetcher->fetch($source);
        $count = 0;
        foreach ($rawArticles as $raw) {
            $this->storeService->upsertFromRaw($source, $raw);
            $count++;
        }

        return $count;
    }

    private function resolveFetcher(string $sourceType): ?ArticleFetcherInterface
    {
        foreach ($this->fetchers as $fetcher) {
            if ($fetcher->supports($sourceType)) {
                return $fetcher;
            }
        }

        return null;
    }
}
