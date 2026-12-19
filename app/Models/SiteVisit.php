<?php

namespace App\Models;

use App\Helpers\Qs;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SiteVisit extends Model
{
    public $timestamps = false;

    protected $table = 'site_visits';

    protected $fillable = [
        'visit_date',
        'path',
        'visitor_hash',
        'user_id',
        'user_role',
        'device_type',
        'browser',
        'referer_host',
        'country_code',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Check whether a request should be recorded as a real human page view.
     */
    public static function shouldTrack(Request $request, $response = null): bool
    {
        if (!$request->isMethod('GET') || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        if ($response !== null && method_exists($response, 'getStatusCode')) {
            $status = (int) $response->getStatusCode();
            if ($status < 200 || $status >= 400) {
                return false;
            }
            $contentType = strtolower((string) $response->headers->get('Content-Type', ''));
            if ($contentType !== '' && strpos($contentType, 'text/html') === false) {
                return false;
            }
        }

        $path = '/' . ltrim($request->path(), '/');

        // Ignore internal polling, API, admin-only traffic telemetry, debug, and static file paths
        $ignoredPrefixes = [
            '/api/',
            '/notifications/poll',
            '/admin/traffic',
            '/_debugbar',
            '/assets/',
            '/global_assets/',
            '/uploads/',
            '/storage/',
            '/vendor/',
        ];
        foreach ($ignoredPrefixes as $prefix) {
            if ($path === rtrim($prefix, '/') || strpos($path, $prefix) === 0) {
                return false;
            }
        }

        if (preg_match('/\.(css|js|png|jpe?g|gif|ico|svg|webp|woff2?|ttf|eot|map|json|xml|txt|pdf)$/i', $path)) {
            return false;
        }

        $ua = (string) $request->userAgent();
        if (static::isBot($ua)) {
            return false;
        }

        return true;
    }

    public static function isBot(string $userAgent): bool
    {
        if (trim($userAgent) === '') {
            return true;
        }

        return (bool) preg_match(
            '/(bot|crawl|spider|slurp|mediapartners|facebookexternalhit|whatsapp|telegrambot|discordbot|bingpreview|lighthouse|gtmetrix|pingdom|uptime|headlesschrome|puppeteer|playwright|curl|wget|python-requests|go-http-client|apachebench)/i',
            $userAgent
        );
    }

    public static function detectDevice(string $userAgent): string
    {
        if (preg_match('/(ipad|tablet|playbook|silk)|(android(?!.*mobile))/i', $userAgent)) {
            return 'tablet';
        }
        if (preg_match('/(mobile|iphone|ipod|android.*mobile|blackberry|iemobile|opera mini|webos)/i', $userAgent)) {
            return 'mobile';
        }
        return 'desktop';
    }

    public static function detectBrowser(string $userAgent): string
    {
        if (stripos($userAgent, 'Edg/') !== false || stripos($userAgent, 'Edge/') !== false) {
            return 'Edge';
        }
        if (stripos($userAgent, 'OPR/') !== false || stripos($userAgent, 'Opera') !== false) {
            return 'Opera';
        }
        if (stripos($userAgent, 'Chrome/') !== false && stripos($userAgent, 'Chromium') === false) {
            return 'Chrome';
        }
        if (stripos($userAgent, 'Safari/') !== false && stripos($userAgent, 'Chrome') === false) {
            return 'Safari';
        }
        if (stripos($userAgent, 'Firefox/') !== false) {
            return 'Firefox';
        }
        return 'Other';
    }

    public static function normalizeRefererHost(Request $request): string
    {
        $referer = trim((string) $request->headers->get('referer', ''));
        if ($referer === '') {
            return 'direct';
        }

        $host = strtolower((string) parse_url($referer, PHP_URL_HOST));
        $appHost = strtolower((string) $request->getHost());

        if ($host === '' || $host === $appHost || $host === ('www.' . $appHost) || ('www.' . $host) === $appHost) {
            return 'direct';
        }

        // Normalize well-known mobile/subdomains
        $host = preg_replace('/^(www\.|m\.|l\.|lm\.)/', '', $host);
        if (strpos($host, 'google.') === 0) {
            return 'google.com';
        }
        if (strpos($host, 'instagram.com') !== false) {
            return 'instagram.com';
        }
        if (strpos($host, 'facebook.com') !== false || $host === 'fb.com') {
            return 'facebook.com';
        }
        if (strpos($host, 'youtube.com') !== false || $host === 'youtu.be') {
            return 'youtube.com';
        }
        if (strpos($host, 'whatsapp.com') !== false || $host === 'wa.me') {
            return 'whatsapp.com';
        }
        if ($host === 't.co' || strpos($host, 'twitter.com') !== false || strpos($host, 'x.com') !== false) {
            return 'x.com';
        }

        return substr($host, 0, 120);
    }

    public static function recordFromRequest(Request $request, $response = null): void
    {
        if (!static::shouldTrack($request, $response)) {
            return;
        }

        if (!Qs::hasTable('site_visits')) {
            return;
        }

        $now = now();
        $today = $now->toDateString();
        $ua = (string) $request->userAgent();
        $ip = (string) ($request->ip() ?? '0.0.0.0');
        $user = auth()->user();

        $path = '/' . ltrim($request->path(), '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }
        $path = substr($path, 0, 255);

        $country = strtoupper(trim((string) ($request->headers->get('x-vercel-ip-country')
            ?? $request->headers->get('cf-ipcountry')
            ?? '')));
        if ($country === '' || $country === 'XX' || strlen($country) > 8) {
            $country = null;
        }

        static::create([
            'visit_date'   => $today,
            'path'         => $path,
            'visitor_hash' => hash('sha256', $today . '|' . $ip . '|' . $ua . '|' . (string) config('app.key')),
            'user_id'      => $user ? $user->id : null,
            'user_role'    => $user ? strtolower((string) ($user->user_type ?: 'student')) : 'guest',
            'device_type'  => static::detectDevice($ua),
            'browser'      => static::detectBrowser($ua),
            'referer_host' => static::normalizeRefererHost($request),
            'country_code' => $country,
            'created_at'   => $now,
        ]);

        // Lightweight serverless retention (~1% of live visits) so raw logs stay bounded cleanly
        if (!app()->runningUnitTests() && mt_rand(1, 100) === 1) {
            static::pruneOlderThan(180);
        }
    }

    public static function pruneOlderThan(int $days = 180): int
    {
        if (!Qs::hasTable('site_visits')) {
            return 0;
        }
        $days = max(1, $days);
        $cutoff = now()->subDays($days)->toDateString();
        return (int) static::where('visit_date', '<', $cutoff)->delete();
    }
}
