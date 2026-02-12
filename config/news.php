<?php

return [

    /*
    |--------------------------------------------------------------------------
    | NewsAPI.org API Key
    |--------------------------------------------------------------------------
    | Used by NewsAPI fetcher when source config does not provide api_key.
    | Get a free key at https://newsapi.org/register
    */
    'newsapi_key' => env('NEWSAPI_KEY', null),

    /*
    |--------------------------------------------------------------------------
    | The Guardian Open Platform API Key
    |--------------------------------------------------------------------------
    | Used by Guardian API fetcher when source config does not provide api_key.
    | Get a free key at https://open-platform.theguardian.com/access/
    */
    'guardian_key' => env('GUARDIAN_API_KEY', null),

    /*
    |--------------------------------------------------------------------------
    | New York Times API Key
    |--------------------------------------------------------------------------
    | Used by NYT fetcher when source config does not provide api_key.
    | Get a key at https://developer.nytimes.com/get-started
    */
    'nytimes_key' => env('NYTIMES_API_KEY', null),

];
