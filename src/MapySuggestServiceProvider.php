<?php

namespace Misakstvanu\MapySuggest;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class MapySuggestServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/mapy-suggest.php', 'mapy-suggest');

        $this->app->singleton(MapySuggestService::class, function ($app): MapySuggestService {
            $config = $app['config']['mapy-suggest'];

            $apiKey  = $config['api_key'] ?? '';
            $baseUrl = rtrim($config['api_base_url'] ?? 'https://api.mapy.cz/v1', '/');

            $client = new Client([
                'base_uri' => $baseUrl . '/',
                'timeout'  => 5,
                'headers'  => [
                    'Accept' => 'application/json',
                ],
            ]);

            $cacheStore = $config['cache']['store'] ?? null;
            $cache      = $cacheStore
                ? Cache::store($cacheStore)
                : Cache::store();

            return new MapySuggestService($client, $cache, $config);
        });

        // Convenient alias
        $this->app->alias(MapySuggestService::class, 'mapy-suggest');
    }

    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/../config/mapy-suggest.php' => config_path('mapy-suggest.php'),
        ], 'mapy-suggest-config');

        // Register routes
        $routeConfig = config('mapy-suggest.routes');

        if ($routeConfig['enabled'] ?? true) {
            Route::prefix($routeConfig['prefix'] ?? 'mapy-suggest')
                ->middleware($routeConfig['middleware'] ?? ['web', 'auth'])
                ->name($routeConfig['name'] ?? 'mapy-suggest.')
                ->group(__DIR__ . '/../routes/api.php');
        }
    }
}


