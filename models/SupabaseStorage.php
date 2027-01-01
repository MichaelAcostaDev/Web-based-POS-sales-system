<?php

namespace Models;

use App\Support\Env;
use RuntimeException;

final class SupabaseStorage
{
    public function upload(string $path, string $mime, string $contents): array
    {
        $bucket = (string) Env::get('SUPABASE_STORAGE_BUCKET', 'pos-files');
        $accessToken = (string) ($_SESSION['supabase_access_token'] ?? '');
        if ($bucket === '' || $accessToken === '') {
            throw new RuntimeException('Storage upload requires an authenticated Supabase session.');
        }
        $this->validate($mime, strlen($contents));
        $url = rtrim((string) Env::get('SUPABASE_URL'), '/');
        $key = (string) (Env::get('SUPABASE_PUBLISHABLE_KEY') ?: Env::get('SUPABASE_ANON_KEY'));
        if ($url === '' || $key === '') {
            throw new RuntimeException('Missing Supabase Storage configuration.');
        }
        $response = $this->request(
            'POST',
            '/storage/v1/object/' . rawurlencode($bucket) . '/' . ltrim($path, '/'),
            $contents,
            $mime,
            $key,
            $accessToken
        );
        if (!is_array($response)) {
            throw new RuntimeException('Supabase Storage rejected the upload.');
        }
        return ['bucket' => $bucket, 'path' => $path];
    }

    public function delete(string $path): void
    {
        $bucket = (string) Env::get('SUPABASE_STORAGE_BUCKET', 'pos-files');
        $accessToken = (string) ($_SESSION['supabase_access_token'] ?? '');
        $url = rtrim((string) Env::get('SUPABASE_URL'), '/');
        $key = (string) (Env::get('SUPABASE_PUBLISHABLE_KEY') ?: Env::get('SUPABASE_ANON_KEY'));
        if ($url === '' || $key === '' || $accessToken === '') {
            throw new RuntimeException('Missing authenticated Supabase Storage configuration.');
        }
        $payload = json_encode(['prefixes' => [$path]], JSON_UNESCAPED_SLASHES);
        $this->request(
            'POST',
            '/storage/v1/object/' . rawurlencode($bucket) . '/remove',
            (string) $payload,
            'application/json',
            $key,
            $accessToken
        );
    }

    private function validate(string $mime, int $size): void
    {
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw new RuntimeException('Only JPEG, PNG and WebP product images are allowed.');
        }
        if ($size > 5 * 1024 * 1024) {
            throw new RuntimeException('Product image exceeds the 5 MB limit.');
        }
    }

    private function request(string $method, string $path, string $body, string $mime, string $publicKey, string $accessToken): array
    {
        $url = rtrim((string) Env::get('SUPABASE_URL'), '/');
        $ch = curl_init($url . $path);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'apikey: ' . $publicKey,
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: ' . $mime,
            ],
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_TIMEOUT => 30,
        ]);
        $caBundle = (string) Env::get('SUPABASE_CA_BUNDLE', '');
        if ($caBundle !== '') {
            curl_setopt($ch, CURLOPT_CAINFO, $caBundle);
        }
        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($raw === false) {
            throw new RuntimeException('Supabase Storage request failed: ' . curl_error($ch));
        }
        curl_close($ch);
        $payload = json_decode((string) $raw, true);
        if ($status >= 400) {
            $message = is_array($payload) ? ($payload['message'] ?? $payload['error'] ?? 'Storage request failed') : 'Storage request failed';
            throw new RuntimeException((string) $message);
        }
        return is_array($payload) ? $payload : [];
    }
}
