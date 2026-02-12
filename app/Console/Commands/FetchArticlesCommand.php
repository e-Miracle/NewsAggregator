<?php

namespace App\Console\Commands;

use App\Models\Source;
use App\Services\News\ArticleAggregationService;
use Illuminate\Console\Command;

class FetchArticlesCommand extends Command
{
    protected $signature = 'articles:fetch {--source= : Fetch only for this source ID}';

    protected $description = 'Fetch articles from configured sources and store in database';

    public function handle(ArticleAggregationService $aggregation): int
    {
        $sourceId = $this->option('source');

        if ($sourceId !== null) {
            $source = Source::find($sourceId);
            if (! $source) {
                $this->error("Source not found: {$sourceId}");

                return self::FAILURE;
            }
            $count = $aggregation->fetchAndStoreForSource($source);
            $this->info("Stored {$count} articles from source: {$source->name}");

            return self::SUCCESS;
        }

        $results = $aggregation->fetchAndStoreAll();
        $this->info("Stored {$results['stored']} articles from {$results['sources']} sources.");
        foreach ($results['errors'] as $err) {
            $this->warn($err);
        }

        return self::SUCCESS;
    }
}
