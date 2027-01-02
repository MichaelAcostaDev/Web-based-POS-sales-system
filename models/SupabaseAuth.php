<?php

namespace Models;

use App\Support\Env;
use App\Support\Locale;
use RuntimeException;

final class SupabaseAuth
{
    public function login(string $email, string $password): array
    {
        return $this->request('POST', '/auth/v1/token?grant_type=password', [
            'email' => $email,
            'password' => $password,
        ]);
    }

    public function register(string $email, string $password, string $name): array
    {
        $redirect = rtrim((string) Env::get('APP_URL', 'http://localhost:8000'), '/') . '/auth/confirm';
        return $this->request('POST', '/auth/v1/signup?redirect_to=' . rawurlencode($redirect), [
            'email' => $email,
            'password' => $password,
            'data' => ['name' => $name],
            'redirect_to' => $redirect,
        ]);
    }

    public function recover(string $email): array
    {
        $redirect = rtrim((string) Env::get('APP_URL', 'http://localhost:8000'), '/') . '/login';
        return $this->request('POST', '/auth/v1/recover', [
            'email' => $email,
            'redirect_to' => $redirect,
        ]);
    }

    public function verifyAccessToken(string $accessToken): array
    {
        $url = rtrim((string) Env::get('SUPABASE_URL'), '/');
        $key = (string) (Env::get('SUPABASE_PUBLISHABLE_KEY') ?: Env::get('SUPABASE_ANON_KEY'));
        if ($url === '' || $key === '' || $accessToken === '') {
            throw new RuntimeException('Missing Supabase Auth configuration');
        }

        $ch = curl_init($url . '/auth/v1/user');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'apikey: ' . $key,
                'Authorization: Bearer ' . $accessToken,
            ],
            CURLOPT_TIMEOUT => 15,
        ]);
        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($raw === false) {
            throw new RuntimeException('Supabase token verification failed: ' . curl_error($ch));
        }
        curl_close($ch);
        $payload = json_decode((string) $raw, true);
        if ($status >= 400 || !is_array($payload) || empty($payload['id'])) {
            throw new RuntimeException('The Supabase access token is invalid or expired.');
        }
        return $payload;
    }

    private function request(string $method, string $path, array $body): array
    {
        $url = rtrim((string) Env::get('SUPABASE_URL'), '/');
        $key = (string) (Env::get('SUPABASE_PUBLISHABLE_KEY') ?: Env::get('SUPABASE_ANON_KEY'));
        if ($url === '' || $key === '') {
            throw new RuntimeException('Missing Supabase Auth configuration');
        }

        $ch = curl_init($url . $path);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'apikey: ' . $key,
                'Authorization: Bearer ' . $key,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_SLASHES),
            CURLOPT_TIMEOUT => 15,
        ]);
        $caBundle = (string) Env::get('SUPABASE_CA_BUNDLE', '');
        if ($caBundle !== '') {
            curl_setopt($ch, CURLOPT_CAINFO, $caBundle);
        }
        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($raw === false) {
            throw new RuntimeException('Supabase request failed: ' . curl_error($ch));
        }
        curl_close($ch);

        $payload = json_decode((string) $raw, true);
        if (!is_array($payload)) {
            throw new RuntimeException('Supabase returned an invalid response');
        }
        if ($status >= 400) {
            $message = (string) ($payload['msg'] ?? $payload['error_description'] ?? 'Authentication request failed');
            if (stripos($message, 'email rate limit exceeded') !== false) {
                $message = Locale::current() === 'es'
                    ? 'Se excedio el limite de correos. Espera unos minutos antes de intentar de nuevo.'
                    : 'The email sending limit was exceeded. Wait a few minutes before trying again.';
            }
            throw new RuntimeException($message);
        }
        return $payload;
    }
}
