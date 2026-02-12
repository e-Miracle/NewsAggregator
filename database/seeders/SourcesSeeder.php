<?php

namespace Database\Seeders;

use App\Models\Source;
use Illuminate\Database\Seeder;

class SourcesSeeder extends Seeder
{
    /**
     * Seed the three official data sources: NewsAPI, New York Times, The Guardian.
     */
    public function run(): void
    {
        $sources = [
            [
                'name' => 'NewsAPI',
                'slug' => 'newsapi',
                'type' => 'newsapi',
                'config' => [
                    'endpoint' => 'top-headlines',
                    'country' => 'us',
                    'page_size' => 50,
                ],
                'is_active' => true,
            ],
            [
                'name' => 'New York Times',
                'slug' => 'new-york-times',
                'type' => 'nytimes',
                'config' => [
                    'q' => 'news',
                    'page_size' => 10,
                    'max_pages' => 5,
                    'sort' => 'newest',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'The Guardian',
                'slug' => 'the-guardian',
                'type' => 'guardian',
                'config' => [
                    'page_size' => 50,
                    'order_by' => 'newest',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($sources as $data) {
            Source::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
