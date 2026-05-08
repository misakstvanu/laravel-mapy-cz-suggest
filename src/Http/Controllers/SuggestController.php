<?php

namespace Misakstvanu\MapySuggest\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Misakstvanu\MapySuggest\MapySuggestService;

class SuggestController extends Controller
{
    public function __construct(private readonly MapySuggestService $service) {}

    /**
     * GET {prefix}/suggest
     *
     * Proxy the Mapy.cz Suggest endpoint (address autocomplete).
     *
     * Query params forwarded to Mapy.cz:
     *   query    – required – the text typed by the user
     *   lang     – optional – override default language (e.g. "cs", "en")
     *   limit    – optional – max number of results
     *   country  – optional – ISO country code filter (e.g. "cz")
     *   type     – optional – comma-separated result types
     */
    public function suggest(Request $request): JsonResponse
    {
        $request->validate([
            'query'   => ['required', 'string', 'min:2', 'max:200'],
            'lang'    => ['sometimes', 'string', 'size:2'],
            'limit'   => ['sometimes', 'integer', 'min:1', 'max:20'],
            'country' => ['sometimes', 'string'],
            'type'    => ['sometimes', 'string'],
        ]);

        $options = $request->only(['lang', 'limit', 'country', 'type']);

        $result = $this->service->suggest($request->string('query'), $options);

        return response()->json($result);
    }

    /**
     * GET {prefix}/geocode
     *
     * Proxy the Mapy.cz Geocode endpoint (text → coordinates + structured address).
     *
     * Query params:
     *   query   – required
     *   lang    – optional
     *   limit   – optional
     *   type    – optional
     */
    public function geocode(Request $request): JsonResponse
    {
        $request->validate([
            'query' => ['required', 'string', 'min:2', 'max:300'],
            'lang'  => ['sometimes', 'string', 'size:2'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:20'],
            'type'  => ['sometimes', 'string'],
        ]);

        $options = $request->only(['lang', 'limit', 'type']);

        $result = $this->service->geocode($request->string('query'), $options);

        return response()->json($result);
    }

    /**
     * GET {prefix}/rgeocode
     *
     * Proxy the Mapy.cz Reverse Geocode endpoint (coordinates → address).
     *
     * Query params:
     *   lat  – required – latitude  (WGS-84)
     *   lon  – required – longitude (WGS-84)
     *   lang – optional
     */
    public function reverseGeocode(Request $request): JsonResponse
    {
        $request->validate([
            'lat'  => ['required', 'numeric', 'between:-90,90'],
            'lon'  => ['required', 'numeric', 'between:-180,180'],
            'lang' => ['sometimes', 'string', 'size:2'],
        ]);

        $options = $request->only(['lang']);

        $result = $this->service->reverseGeocode(
            (float) $request->input('lat'),
            (float) $request->input('lon'),
            $options,
        );

        return response()->json($result);
    }
}

