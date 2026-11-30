<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps every non-production host (staging.datamysite.com, localhost, ...) out of search engines. PERMANENT RULE: there is no
 * config or .env switch. Decided by the request host only, so pushing this code or copying a .env can never noindex the live site.
 * Pages also carry the matching meta tag (the three layouts); .htaccess adds the header to static files on staging.
 */
class StagingNoindex
{
    public const PRODUCTION_HOSTS = ['datamysite.com', 'www.datamysite.com'];

    public const ROBOTS = 'noindex, nofollow';

    public static function isProductionHost(?Request $request = null): bool
    {
        $request = $request ?: request();
        return in_array(strtolower($request->getHost()), self::PRODUCTION_HOSTS, true);
    }

    public static function isStaging(?Request $request = null): bool
    {
        return !self::isProductionHost($request);
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (self::isStaging($request)) {
            $response->headers->set('X-Robots-Tag', self::ROBOTS);
        }
        return $response;
    }
}
