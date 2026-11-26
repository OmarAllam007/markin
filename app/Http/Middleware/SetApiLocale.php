<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The mobile app sends its UI language as Accept-Language, so every message
 * the API returns matches the language the employee picked.
 */
class SetApiLocale
{
    /** @var list<string> */
    public const SUPPORTED = ['en', 'ar'];

    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($request->getPreferredLanguage(self::SUPPORTED) ?? config('app.locale'));

        return $next($request);
    }
}
