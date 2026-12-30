<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cache halaman publik (khusus tamu) di file store agar navigasi tidak
 * mengulang query Supabase yang mahal pada setiap request.
 * Sengaja tidak berlaku untuk: testing, request terautentikasi, non-GET,
 * dan request dengan header Cache-Control: no-cache.
 */
class CachePublicPage
{
    private const TTL = 60;

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->method() !== 'GET'
            || app()->environment('testing')
            || $request->user() !== null
            || $request->headers->get('Cache-Control') === 'no-cache') {
            return $next($request);
        }

        $key = 'public-page:'.sha1($request->fullUrl());

        if ($cached = Cache::store('file')->get($key)) {
            return response($cached['content'], $cached['status'])
                ->withHeaders($cached['headers'])
                ->header('X-Page-Cache', 'HIT');
        }

        $response = $next($request);

        if ($response->getStatusCode() === 200) {
            Cache::store('file')->put($key, [
                'content' => $response->getContent(),
                'status' => $response->getStatusCode(),
                'headers' => array_intersect_key(
                    $response->headers->all(),
                    array_flip(['content-type'])
                ),
            ], self::TTL);
        }

        return $response->header('X-Page-Cache', 'MISS');
    }
}
