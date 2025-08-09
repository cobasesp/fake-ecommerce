<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cache;

class ApiCache
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $headers = $request->headers->all();
        if(array_key_exists('no-cache', $headers) && $headers['no-cache'][0] == true) {
            return $next($request);
        }

        $key = 'api_cache:' . $request->fullUrl();

        if (Cache::has($key)) {
            return response(Cache::get($key));
        }

        $response = $next($request);

        // Cachea solo si es GET y status 200
        if ($request->isMethod('get') && $response->getStatusCode() === 200) {
            Cache::put($key, $response->getContent(), now()->addMinutes(1));
        }

        return $response;
    }
}
