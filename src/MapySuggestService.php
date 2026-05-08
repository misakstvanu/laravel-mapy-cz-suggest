<?php

namespace Misakstvanu\MapySuggest;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Arr;

class MapySuggestService
{
    private readonly string $apiKey;

    public function __construct(
        private readonly Client $client,
        private readonly Cache $cache,
        private readonly array $config,
    ) {
        $this->apiKey = (string) Arr::get($this->config, 'api_key', '');
    }

    /**
     * Suggest addresses matching the given query string.
     *
     * @param  array<string,mixed>  $options  Override default suggest parameters.
     * @return array<string,mixed>
     */
    public function suggest(string $query, array $options = []): array
    {
        $params = array_merge([
            'lang'    => Arr::get($this->config, 'defaults.lang', 'cs'),
            'limit'   => Arr::get($this->config, 'defaults.limit', 5),
            'country' => Arr::get($this->config, 'defaults.country', 'cz'),
            'type'    => implode(',', Arr::get($this->config, 'defaults.types', ['regional.address'])),
        ], $options, ['query' => $query]);

        return $this->fetch('suggest', $params);
    }

    /**
     * Forward-geocode: find a place by text query and return structured coordinates.
     *
     * @param  array<string,mixed>  $options
     * @return array<string,mixed>
     */
    public function geocode(string $query, array $options = []): array
    {
        $params = array_merge([
            'lang'    => Arr::get($this->config, 'defaults.lang', 'cs'),
            'limit'   => Arr::get($this->config, 'defaults.limit', 5),
            'type'    => implode(',', Arr::get($this->config, 'defaults.types', ['regional.address'])),
        ], $options, ['query' => $query]);

        return $this->fetch('geocode', $params);
    }

    /**
     * Reverse-geocode: find the address closest to the given WGS-84 coordinates.
     *
     * @param  array<string,mixed>  $options
     * @return array<string,mixed>
     */
    public function reverseGeocode(float $lat, float $lon, array $options = []): array
    {
        $params = array_merge([
            'lang' => Arr::get($this->config, 'defaults.lang', 'cs'),
        ], $options, ['lon' => $lon, 'lat' => $lat]);

        return $this->fetch('rgeocode', $params);
    }

    /**
     * Make a GET request to the Mapy.cz API, optionally serving the response
     * from cache.
     *
     * @param  array<string,mixed>  $params
     * @return array<string,mixed>
     *
     * @throws \RuntimeException
     */
    private function fetch(string $path, array $params): array
    {
        $cacheEnabled = (bool) Arr::get($this->config, 'cache.enabled', true);
        $cacheTtl     = (int) Arr::get($this->config, 'cache.ttl', 300);

        $cacheKey = 'mapy_suggest:' . md5($path . serialize($params));

        $doFetch = function () use ($path, $params): array {
            try {
                // Merge apikey explicitly — per-request 'query' replaces Guzzle's
                // client-level default query entirely, so we must add it here.
                $response = $this->client->get($path, [
                    'query' => array_merge(['apikey' => $this->apiKey], $params),
                ]);

                return json_decode((string) $response->getBody(), true) ?? [];
            } catch (GuzzleException $e) {
                throw new \RuntimeException('Mapy.cz API request failed: ' . $e->getMessage(), 0, $e);
            }
        };

        if ($cacheEnabled && $cacheTtl > 0) {
            return $this->cache->remember($cacheKey, $cacheTtl, $doFetch);
        }

        return $doFetch();
    }
}




