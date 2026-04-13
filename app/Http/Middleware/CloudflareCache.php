<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CloudflareCache
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Cache only GET requests
        if ($request->isMethod('get')) {
            $response->headers->set(
                'Cache-Control',
                'public, max-age=600, s-maxage=600'
            );
        }

        return $response;
    }
}
