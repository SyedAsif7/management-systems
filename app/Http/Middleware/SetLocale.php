<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    const SUPPORTED = ['en', 'roman'];

    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('altaqwa_locale')
            ?: $request->cookie('altaqwa_locale', 'en');

        if (!in_array($locale, self::SUPPORTED, true)) {
            $locale = 'en';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
