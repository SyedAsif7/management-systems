<?php

namespace App\Services;

use App\Helpers\Qs;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;

/**
 * Lightweight YouTube Data API v3 service for OAuth channel connection and direct browser resumable uploads.
 */
class YouTubeService
{
    private const AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const UPLOAD_INIT_URL = 'https://www.googleapis.com/upload/youtube/v3/videos';
    private const SCOPE_UPLOAD = 'https://www.googleapis.com/auth/youtube.upload';

    public function getClientId(): ?string
    {
        $val = trim((string) config('services.youtube.client_id', ''));
        return $val !== '' ? $val : null;
    }

    public function getClientSecret(): ?string
    {
        $val = trim((string) config('services.youtube.client_secret', ''));
        return $val !== '' ? $val : null;
    }

    public function getRedirectUri(): string
    {
        $val = trim((string) config('services.youtube.redirect_uri', ''));
        return $val !== '' ? $val : url('/admin/youtube/callback');
    }

    public function getRefreshToken(): ?string
    {
        $envToken = trim((string) config('services.youtube.refresh_token', ''));
        if ($envToken !== '') {
            return $envToken;
        }

        try {
            if (Qs::hasTable('settings')) {
                $dbToken = trim((string) (Setting::where('type', 'youtube_refresh_token')->value('description') ?? ''));
                if ($dbToken !== '') {
                    return $dbToken;
                }
            }
        } catch (\Throwable $e) {
            // Fall through when settings table is unavailable
        }

        return null;
    }

    public function isClientConfigured(): bool
    {
        return !empty($this->getClientId()) && !empty($this->getClientSecret());
    }

    public function isConnected(): bool
    {
        return $this->isClientConfigured() && !empty($this->getRefreshToken());
    }

    /**
     * Build the Google OAuth 2.0 consent URL requesting offline refresh_token for youtube.upload.
     */
    public function getConsentUrl(string $state): string
    {
        $clientId = $this->getClientId();
        if (!$clientId) {
            throw new \RuntimeException('YOUTUBE_CLIENT_ID is not configured.');
        }

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $this->getRedirectUri(),
            'response_type' => 'code',
            'scope' => self::SCOPE_UPLOAD,
            'access_type' => 'offline',
            'prompt' => 'consent',
            'include_granted_scopes' => 'true',
            'state' => $state,
        ]);

        return self::AUTH_URL . '?' . $query;
    }

    /**
     * Exchange OAuth authorization code for access_token & refresh_token.
     *
     * @return array<string, mixed>
     */
    public function exchangeAuthCode(string $code): array
    {
        $clientId = $this->getClientId();
        $clientSecret = $this->getClientSecret();
        if (!$clientId || !$clientSecret) {
            throw new \RuntimeException('YouTube OAuth client credentials are not configured.');
        }

        $response = Http::asForm()->timeout(15)->post(self::TOKEN_URL, [
            'code' => $code,
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => $this->getRedirectUri(),
            'grant_type' => 'authorization_code',
        ]);

        if (!$response->successful()) {
            $err = $response->json('error_description') ?: $response->json('error') ?: $response->body();
            throw new \RuntimeException('Google token exchange failed: ' . $err);
        }

        $data = $response->json();
        return is_array($data) ? $data : [];
    }

    /**
     * Use the stored refresh_token to mint a short-lived Google access_token.
     */
    public function fetchAccessToken(): string
    {
        $clientId = $this->getClientId();
        $clientSecret = $this->getClientSecret();
        $refreshToken = $this->getRefreshToken();

        if (!$clientId || !$clientSecret) {
            throw new \RuntimeException('YouTube OAuth client credentials are not configured.');
        }
        if (!$refreshToken) {
            throw new \RuntimeException('YouTube channel is not authorized yet. Ask an Admin to connect YouTube first.');
        }

        $response = Http::asForm()->timeout(15)->post(self::TOKEN_URL, [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if (!$response->successful()) {
            $err = $response->json('error_description') ?: $response->json('error') ?: $response->body();
            throw new \RuntimeException('Unable to refresh Google access token: ' . $err);
        }

        $accessToken = trim((string) ($response->json('access_token') ?? ''));
        if ($accessToken === '') {
            throw new \RuntimeException('Google OAuth response did not contain an access_token.');
        }

        return $accessToken;
    }

    /**
     * Create a YouTube resumable upload session and return its Location URL for browser PUT.
     */
    public function initiateResumableUpload(
        string $title,
        string $description,
        int $fileSize,
        string $mimeType,
        string $origin = ''
    ): string {
        $accessToken = $this->fetchAccessToken();

        $headers = [
            'X-Upload-Content-Length' => (string) $fileSize,
            'X-Upload-Content-Type' => $mimeType,
        ];
        if ($origin !== '') {
            $headers['Origin'] = $origin;
        }

        $url = self::UPLOAD_INIT_URL . '?uploadType=resumable&part=snippet,status';
        $response = Http::withToken($accessToken)
            ->withHeaders($headers)
            ->timeout(20)
            ->post($url, [
                'snippet' => [
                    'title' => $title,
                    'description' => $description,
                    'categoryId' => '27', // Education
                ],
                'status' => [
                    'privacyStatus' => 'unlisted',
                    'selfDeclaredMadeForKids' => false,
                ],
            ]);

        if (!$response->successful()) {
            $err = $response->json('error.message') ?: $response->body();
            throw new \RuntimeException('YouTube resumable upload init failed: ' . $err);
        }

        $location = trim((string) ($response->header('Location') ?: $response->header('location') ?: ''));
        if ($location === '') {
            throw new \RuntimeException('YouTube did not return a resumable upload Location header.');
        }

        return $location;
    }

    /**
     * Extract a YouTube video ID from a standard watch, short, or embed URL.
     */
    public static function extractVideoId(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,32})~i', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
