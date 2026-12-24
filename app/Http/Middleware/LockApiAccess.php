<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LockApiAccess
{
    /**
     * Lock internal & mobile API endpoints behind either:
     * 1) A server-configured API access token (Bearer or X-API-Key), OR
     * 2) An authenticated web user session.
     * Fails closed (401) if neither is valid.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $configuredKey = trim((string) config('services.api.access_key', ''));
        $providedKey = trim((string) ($request->bearerToken() ?: $request->header('X-API-Key', '')));

        if ($configuredKey !== '' && $providedKey !== '' && hash_equals($configuredKey, $providedKey)) {
            $request->attributes->set('api_key_authenticated', true);
            return $next($request);
        }

        if (Auth::guard('web')->check() || Auth::check()) {
            return $next($request);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unauthorized. This API endpoint is locked.',
        ], 401);
    }
}
