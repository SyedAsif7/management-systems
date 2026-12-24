<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Http\UploadedFile;

class R2StorageService
{
    protected $endpoint;
    protected $accessKey;
    protected $secretKey;
    protected $bucket;
    protected $region;
    protected $publicUrl;
    protected $lastError = '';

    public function __construct()
    {
        $accountId = trim((string) env('R2_ACCOUNT_ID', ''));
        $endpoint = trim((string) env('R2_ENDPOINT', env('AWS_ENDPOINT', '')));
        if ($endpoint === '' && $accountId !== '') {
            $endpoint = "https://{$accountId}.r2.cloudflarestorage.com";
        }

        $this->endpoint = rtrim($endpoint, '/');
        $this->accessKey = trim((string) env('R2_ACCESS_KEY_ID', env('AWS_ACCESS_KEY_ID', '')));
        $this->secretKey = trim((string) env('R2_SECRET_ACCESS_KEY', env('AWS_SECRET_ACCESS_KEY', '')));
        $this->bucket = trim((string) env('R2_BUCKET', env('AWS_BUCKET', '')));
        // Cloudflare R2 requires 'auto' (never AWS_DEFAULT_REGION like ap-south-1 used by SES)
        $this->region = trim((string) env('R2_REGION', 'auto')) ?: 'auto';
        $this->publicUrl = rtrim(trim((string) env('R2_PUBLIC_URL', env('AWS_URL', ''))), '/');
    }

    public function getLastError(): string
    {
        return $this->lastError;
    }

    public function isConfigured(): bool
    {
        return $this->endpoint !== ''
            && $this->accessKey !== ''
            && $this->secretKey !== ''
            && $this->bucket !== '';
    }

    public function putUploadedFile(UploadedFile $file, string $key): bool
    {
        $realPath = $file->getRealPath();
        if (!$realPath || !is_readable($realPath)) {
            return false;
        }

        $contents = @file_get_contents($realPath);
        if ($contents === false) {
            return false;
        }

        $mime = $file->getMimeType() ?: 'application/octet-stream';
        return $this->putObject($key, $contents, $mime);
    }

    public function putObject(string $key, string $contents, string $contentType = 'application/octet-stream'): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        $objectKey = ltrim($key, '/');
        $amzDate = gmdate('Ymd\THis\Z');
        $dateStamp = gmdate('Ymd');
        $payloadHash = hash('sha256', $contents);

        $parsed = parse_url($this->endpoint);
        $host = $parsed['host'] ?? '';
        if ($host === '') {
            return false;
        }
        $port = isset($parsed['port']) ? ':' . $parsed['port'] : '';
        $hostHeader = $host . $port;

        $canonicalUri = $this->encodePath('/' . $this->bucket . '/' . $objectKey);
        $canonicalHeaders = "host:{$hostHeader}\n"
            . "x-amz-content-sha256:{$payloadHash}\n"
            . "x-amz-date:{$amzDate}\n";
        $signedHeaders = 'host;x-amz-content-sha256;x-amz-date';

        $canonicalRequest = "PUT\n{$canonicalUri}\n\n{$canonicalHeaders}\n{$signedHeaders}\n{$payloadHash}";
        $credentialScope = "{$dateStamp}/{$this->region}/s3/aws4_request";
        $stringToSign = "AWS4-HMAC-SHA256\n{$amzDate}\n{$credentialScope}\n" . hash('sha256', $canonicalRequest);
        $signature = hash_hmac('sha256', $stringToSign, $this->signingKey($dateStamp));

        $authorization = "AWS4-HMAC-SHA256 Credential={$this->accessKey}/{$credentialScope}, SignedHeaders={$signedHeaders}, Signature={$signature}";

        $url = $this->endpoint . $canonicalUri;

        try {
            $this->lastError = '';
            $client = new Client(['timeout' => 30]);
            $response = $client->request('PUT', $url, [
                'headers' => [
                    'Host' => $hostHeader,
                    'Content-Type' => $contentType,
                    'x-amz-content-sha256' => $payloadHash,
                    'x-amz-date' => $amzDate,
                    'Authorization' => $authorization,
                ],
                'body' => $contents,
            ]);
            return $response->getStatusCode() >= 200 && $response->getStatusCode() < 300;
        } catch (\Throwable $e) {
            $this->lastError = $e->getMessage();
            \Log::error('Cloudflare R2 upload failed: ' . $this->lastError);
            return false;
        }
    }

    public function deleteObject(string $key): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        $objectKey = ltrim($key, '/');
        $amzDate = gmdate('Ymd\THis\Z');
        $dateStamp = gmdate('Ymd');
        $payloadHash = hash('sha256', '');

        $parsed = parse_url($this->endpoint);
        $host = $parsed['host'] ?? '';
        if ($host === '') {
            return false;
        }
        $port = isset($parsed['port']) ? ':' . $parsed['port'] : '';
        $hostHeader = $host . $port;

        $canonicalUri = $this->encodePath('/' . $this->bucket . '/' . $objectKey);
        $canonicalHeaders = "host:{$hostHeader}\n"
            . "x-amz-content-sha256:{$payloadHash}\n"
            . "x-amz-date:{$amzDate}\n";
        $signedHeaders = 'host;x-amz-content-sha256;x-amz-date';

        $canonicalRequest = "DELETE\n{$canonicalUri}\n\n{$canonicalHeaders}\n{$signedHeaders}\n{$payloadHash}";
        $credentialScope = "{$dateStamp}/{$this->region}/s3/aws4_request";
        $stringToSign = "AWS4-HMAC-SHA256\n{$amzDate}\n{$credentialScope}\n" . hash('sha256', $canonicalRequest);
        $signature = hash_hmac('sha256', $stringToSign, $this->signingKey($dateStamp));

        $authorization = "AWS4-HMAC-SHA256 Credential={$this->accessKey}/{$credentialScope}, SignedHeaders={$signedHeaders}, Signature={$signature}";

        try {
            $client = new Client(['timeout' => 15]);
            $response = $client->request('DELETE', $this->endpoint . $canonicalUri, [
                'headers' => [
                    'Host' => $hostHeader,
                    'x-amz-content-sha256' => $payloadHash,
                    'x-amz-date' => $amzDate,
                    'Authorization' => $authorization,
                ],
            ]);
            return $response->getStatusCode() >= 200 && $response->getStatusCode() < 300;
        } catch (\Throwable $e) {
            \Log::warning('Cloudflare R2 delete failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate a short-lived S3v4 presigned GET URL directly to Cloudflare R2.
     */
    public function presignedGetUrl(string $key, int $expiresSeconds = 300, array $responseParams = []): string
    {
        $objectKey = ltrim($key, '/');
        $amzDate = gmdate('Ymd\THis\Z');
        $dateStamp = gmdate('Ymd');
        $expiresSeconds = max(30, min(604800, $expiresSeconds));

        $parsed = parse_url($this->endpoint);
        $host = $parsed['host'] ?? '';
        $port = isset($parsed['port']) ? ':' . $parsed['port'] : '';
        $hostHeader = $host . $port;

        $canonicalUri = $this->encodePath('/' . $this->bucket . '/' . $objectKey);
        $credentialScope = "{$dateStamp}/{$this->region}/s3/aws4_request";

        $query = array_merge($responseParams, [
            'X-Amz-Algorithm' => 'AWS4-HMAC-SHA256',
            'X-Amz-Credential' => "{$this->accessKey}/{$credentialScope}",
            'X-Amz-Date' => $amzDate,
            'X-Amz-Expires' => (string) $expiresSeconds,
            'X-Amz-SignedHeaders' => 'host',
        ]);
        ksort($query);

        $canonicalQuery = http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        $canonicalHeaders = "host:{$hostHeader}\n";
        $canonicalRequest = "GET\n{$canonicalUri}\n{$canonicalQuery}\n{$canonicalHeaders}\nhost\nUNSIGNED-PAYLOAD";

        $stringToSign = "AWS4-HMAC-SHA256\n{$amzDate}\n{$credentialScope}\n" . hash('sha256', $canonicalRequest);
        $signature = hash_hmac('sha256', $stringToSign, $this->signingKey($dateStamp));

        return $this->endpoint . $canonicalUri . '?' . $canonicalQuery . '&X-Amz-Signature=' . $signature;
    }

    /**
     * Resolve public CDN URL if R2_PUBLIC_URL is set, otherwise route through the app's R2 media redirector.
     */
    public function publicAssetUrl(string $key): string
    {
        $cleanKey = ltrim($key, '/');
        if ($this->publicUrl !== '') {
            return $this->publicUrl . '/' . $cleanKey;
        }
        return '/media/r2/' . $cleanKey;
    }

    public function extractKeyFromStoredPath(?string $storedPath): ?string
    {
        $value = trim((string) $storedPath);
        if ($value === '') {
            return null;
        }
        if (strpos($value, 'r2:') === 0) {
            return ltrim(substr($value, 3), '/');
        }
        if (strpos($value, '/media/r2/') === 0) {
            return ltrim(substr($value, strlen('/media/r2/')), '/');
        }
        if ($this->publicUrl !== '' && strpos($value, $this->publicUrl . '/') === 0) {
            return ltrim(substr($value, strlen($this->publicUrl . '/')), '/');
        }
        return null;
    }

    protected function signingKey(string $dateStamp): string
    {
        $kDate = hash_hmac('sha256', $dateStamp, 'AWS4' . $this->secretKey, true);
        $kRegion = hash_hmac('sha256', $this->region, $kDate, true);
        $kService = hash_hmac('sha256', 's3', $kRegion, true);
        return hash_hmac('sha256', 'aws4_request', $kService, true);
    }

    protected function encodePath(string $path): string
    {
        $segments = explode('/', $path);
        return implode('/', array_map(function ($seg) {
            return rawurlencode($seg);
        }, $segments));
    }
}
