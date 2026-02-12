<?php

namespace App\Contracts;

use App\Models\Source;

interface ArticleFetcherInterface
{
    /**
     * Whether this fetcher supports the given source type.
     */
    public function supports(string $sourceType): bool;

    /**
     * Fetch articles from the given source.
     *
     * @return array<int, array{title: string, url: string, description?: string, author?: string, published_at?: string, category_name?: string}>
     */
    public function fetch(Source $source): array;
}
