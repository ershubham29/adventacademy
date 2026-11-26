<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Public site language. ?lang=hi switches and remembers the choice in a cookie;
 * the admin panel is not affected (this middleware only runs on site routes).
 */
class SetLocale
{
    public const LOCALES = ['en' => 'English', 'hi' => 'हिन्दी'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! setting('hindi_enabled', true)) {
            app()->setLocale('en');

            return $next($request);
        }

        $chosen = $request->query('lang');
        $locale = is_string($chosen) && isset(self::LOCALES[$chosen]) ? $chosen : $request->cookie('lang');

        if (! is_string($locale) || ! isset(self::LOCALES[$locale])) {
            $locale = 'en';
        }

        app()->setLocale($locale);

        if (is_string($chosen) && isset(self::LOCALES[$chosen])) {
            Cookie::queue('lang', $chosen, 60 * 24 * 365);
        }

        return $next($request);
    }
}
