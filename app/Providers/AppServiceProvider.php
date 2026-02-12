<?php

namespace App\Providers;

use App\Services\News\ArticleAggregationService;
use App\Services\News\ArticleStoreService;
use App\Services\News\GuardianApiFetcher;
use App\Services\News\NewsApiFetcher;
use App\Services\News\NyTimesApiFetcher;
use App\Services\News\RssArticleFetcher;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ArticleStoreService::class);

        $this->app->singleton(ArticleAggregationService::class, function ($app) {
            $fetchers = [
                $app->make(RssArticleFetcher::class),
                $app->make(NewsApiFetcher::class),
                $app->make(GuardianApiFetcher::class),
                $app->make(NyTimesApiFetcher::class),
            ];

            return new ArticleAggregationService($fetchers, $app->make(ArticleStoreService::class));
        });

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
