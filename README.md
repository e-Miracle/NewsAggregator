<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## News Aggregator Backend

Laravel backend for aggregating articles from multiple sources (RSS, NewsAPI), storing them in the database, and exposing REST API for the frontend.

### Data sources

Articles are pulled from these three APIs:

1. **NewsAPI** – 70,000+ sources; search and filtering. Key: [newsapi.org/register](https://newsapi.org/register)
2. **New York Times** – NYT articles, categories, search. Key: [developer.nytimes.com/get-started](https://developer.nytimes.com/get-started)
3. **The Guardian** – Guardian content, categories, search. Key: [open-platform.theguardian.com/access](https://open-platform.theguardian.com/access/)

### Setup

1. Copy `.env.example` to `.env`, set `APP_KEY` and database (default: MySQL `newsaggregator`).
2. Add API keys to `.env`: `NEWSAPI_KEY`, `NYTIMES_API_KEY`, `GUARDIAN_API_KEY`.
3. Run migrations and seed the three sources (NewsAPI, NYT, The Guardian):
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
4. On Windows, if any fetch fails with SSL certificate errors, set `CURL_CA_BUNDLE` to a path to `cacert.pem` or configure PHP’s `openssl.cafile` in `php.ini`.

### Fetching articles

- Fetch from all active sources: `php artisan articles:fetch`
- Fetch from one source: `php artisan articles:fetch --source=1`

Articles are updated **hourly** when the scheduler runs. In development run:

```bash
php artisan schedule:work
```

In production, add a cron entry: `* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1`

### API endpoints (versioned: `/api/v1`)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/v1/articles` | List articles (paginated). Query: `q`, `from`, `to`, `sources`, `categories`, `authors`, `per_page` |
| GET | `/api/v1/articles/{id}` | Single article |
| GET | `/api/v1/sources` | List sources (query: `include_inactive=1` for all) |
| GET | `/api/v1/sources/{id}` | Single source |
| GET | `/api/v1/categories` | List categories |
| GET | `/api/v1/categories/{id}` | Single category |
| GET | `/api/v1/preferences` | Get user preferences (auth or `X-Session-Key` / `session_key`) |
| PUT | `/api/v1/preferences` | Update preferences (body: `selected_sources`, `selected_categories`, `selected_authors`) |

**Articles index query parameters**

- `q` – search in title, description, author
- `from` – date (Y-m-d) from
- `to` – date (Y-m-d) to
- `sources` – comma-separated source IDs or array
- `categories` – comma-separated category IDs or array
- `authors` – comma-separated author names or array
- `per_page` – items per page (max 100, default 15)

### Architecture (DRY, KISS, SOLID)

- **Fetchers**: `App\Contracts\ArticleFetcherInterface` with `supports(string $type)` and `fetch(Source $source)`. Implementations: `NewsApiFetcher`, `GuardianApiFetcher`, `NyTimesApiFetcher`, and optionally `RssArticleFetcher`. New source types = new fetcher class (Open/Closed).
- **Storage**: `ArticleStoreService` upserts articles (single responsibility). `ArticleAggregationService` orchestrates fetchers and storage (dependency injection of fetchers).
- **API**: Controllers use Eloquent and request input for filtering; preferences support both authenticated users and session key for guests.

---

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
