<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;

class TrackSiteVisits
{
    /**
     * Record lightweight page-view analytics after the response is built.
     * Any database failure is swallowed so visitor experience is never impacted.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        try {
            SiteVisit::recordFromRequest($request, $response);
        } catch (\Throwable $e) {
            // Never interrupt user navigation if telemetry storage is unavailable
        }

        return $response;
    }
}
