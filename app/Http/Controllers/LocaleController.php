<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

class LocaleController extends Controller
{
    /**
     * Switch UI display language between English ('en') and Roman Urdu ('roman').
     */
    public function switchLocale(Request $request, string $locale)
    {
        $normalized = in_array($locale, SetLocale::SUPPORTED, true) ? $locale : 'en';

        $request->session()->put('altaqwa_locale', $normalized);
        App::setLocale($normalized);

        $cookie = Cookie::make(
            'altaqwa_locale',
            $normalized,
            60 * 24 * 365,
            '/',
            null,
            $request->isSecure(),
            false,
            false,
            'Lax'
        );

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'locale' => $normalized,
            ])->withCookie($cookie);
        }

        return redirect()->back()->withCookie($cookie);
    }
}
