<?php

namespace App\Services\News;

use App\Models\Article;
use App\Models\Category;
use App\Models\Source;
use Illuminate\Support\Str;

class ArticleStoreService
{
    public function upsertFromRaw(Source $source, array $rawArticle): Article
    {
        $category = Category::firstOrCreateFromName($rawArticle['category_name'] ?? null);

        $slug = Str::limit(Str::slug($rawArticle['title']), 255);
        if ($slug === '') {
            $slug = Str::random(8);
        }

        $urlHash = hash('sha256', $rawArticle['url']);

        return Article::updateOrCreate(
            [
                'source_id' => $source->id,
                'url_hash' => $urlHash,
            ],
            [
                'category_id' => $category?->id,
                'title' => $rawArticle['title'],
                'slug' => $slug,
                'url' => $rawArticle['url'],
                'url_hash' => $urlHash,
                'description' => $rawArticle['description'] ?? null,
                'author' => $rawArticle['author'] ?? null,
                'published_at' => isset($rawArticle['published_at']) ? $rawArticle['published_at'] : null,
                'raw_data' => $rawArticle,
            ]
        );
    }
}
