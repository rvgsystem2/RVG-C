<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Test subdomain Google mein na aaye. Asli domain par kuch nahi karta. */
class HideTestSites
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $live = preg_replace('/^www\./', '', (string) parse_url(config('rvg.site_url'), PHP_URL_HOST));

        if (preg_replace('/^www\./', '', $request->getHost()) !== $live) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
