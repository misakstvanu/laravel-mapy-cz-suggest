<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mapy.cz API Key
    |--------------------------------------------------------------------------
    |
    | Your Mapy.cz API key obtained from https://developer.mapy.cz
    | Set MAPY_SUGGEST_API_KEY in your .env file.
    |
    */

    'api_key' => env('MAPY_SUGGEST_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Mapy.cz API Base URL
    |--------------------------------------------------------------------------
    */

    'api_base_url' => env('MAPY_SUGGEST_API_BASE_URL', 'https://api.mapy.com/v1'),

    /*
    |--------------------------------------------------------------------------
    | Routes Configuration
    |--------------------------------------------------------------------------
    |
    | Configure the prefix, middleware and name prefix for the routes exposed
    | by this package. Set `enabled` to false to disable route registration
    | entirely (e.g. when you want to register routes manually).
    |
    */

    'routes' => [
        'enabled'    => true,
        'prefix'     => env('MAPY_SUGGEST_ROUTE_PREFIX', 'mapy-suggest'),
        'middleware' => explode(',', env('MAPY_SUGGEST_MIDDLEWARE', 'web,auth')),
        'name'       => env('MAPY_SUGGEST_ROUTE_NAME', 'mapy-suggest.'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Suggest API Defaults
    |--------------------------------------------------------------------------
    |
    | Default parameters forwarded to the Mapy.cz Suggest endpoint.
    | Individual requests may override these via query parameters.
    |
    */

    'defaults' => [
        'lang'    => env('MAPY_SUGGEST_LANG', 'cs'),
        'limit'   => (int) env('MAPY_SUGGEST_LIMIT', 5),
        'country' => env('MAPY_SUGGEST_COUNTRY', 'cz'),
        'types'   => explode(',', env('MAPY_SUGGEST_TYPES', 'regional.address')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Response Caching
    |--------------------------------------------------------------------------
    |
    | Cache Mapy.cz API responses to reduce outbound requests and stay within
    | rate limits. Set `ttl` to 0 to disable caching.
    |
    */

    'cache' => [
        'enabled' => (bool) env('MAPY_SUGGEST_CACHE', true),
        'ttl'     => (int) env('MAPY_SUGGEST_CACHE_TTL', 300),
        'store'   => env('MAPY_SUGGEST_CACHE_STORE', null), // null = default cache store
    ],

];


