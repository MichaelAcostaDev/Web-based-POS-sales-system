<?php

namespace Controllers;

use Models\SupabaseAuth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\Response;
use App\Support\View;

final class AuthController
{
    public function showLogin(): void
    {
        View::render('auth/login', ['title' => 'Login', 'csrfField' => Csrf::field(), 'messages' => Flash::all()], 'auth');
    }

    public function showConfirm(): void
    {
        View::render('auth/confirm', [
            'title' => 'Email confirmation',
            'csrfField' => Csrf::field(),
        ], 'auth');
    }

    public function showRegister(): void
    {
        View::render('auth/register', [
            'title' => 'Register',
            'csrfField' => Csrf::field(),
            'messages' => Flash::all(),
            'authPageClass' => 'register-page',
            'authBoxClass' => 'register-box',
        ], 'auth');
    }

    public function register(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            Flash::add('danger', 'Enter a name, valid email and password of at least 8 characters.');
            Response::redirect('/register');
        }
        try {
            (new SupabaseAuth())->register($email, $password, $name);
            Flash::add('success', 'Account created. Verify your email before signing in.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/login');
    }

    public function showRecover(): void
    {
        View::render('auth/recover', ['title' => 'Password recovery', 'csrfField' => Csrf::field(), 'messages' => Flash::all()], 'auth');
    }

    public function recover(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        try {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('Enter a valid email.');
            }
            (new SupabaseAuth())->recover($email);
            Flash::add('success', 'If the account exists, a recovery email has been sent.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/recover');
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            Flash::add('danger', 'Enter a valid email and password.');
            Response::redirect('/login');
        }

        try {
            $result = (new SupabaseAuth())->login($email, $password);
            $accessToken = $result['access_token'] ?? '';
            $verifiedUser = (new SupabaseAuth())->verifyAccessToken($accessToken);
            $this->establishSession($verifiedUser, $accessToken, $email);
            $target = $_SESSION['intended_url'] ?? '/dashboard';
            unset($_SESSION['intended_url']);
            Response::redirect($target);
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
            Response::redirect('/login');
        }
    }

    /*
    public function requestSmsOtp(): void
    {
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $createUser = ($_POST['create_user'] ?? '') === '1';
        $phone = preg_replace('/[()\s.-]/', '', $phone) ?? $phone;
        if ($phone !== '' && $phone[0] !== '+') {
            $phone = '+' . $phone;
        }
        if (!preg_match('/^\+[1-9][0-9]{7,14}$/', $phone)) {
            Flash::add('danger', 'Enter a valid phone number with international prefix, for example +18095551234.');
            Response::redirect($createUser ? '/register' : '/login');
        }

        try {
            (new SupabaseAuth())->sendSmsOtp($phone, $createUser);
            $_SESSION['sms_phone_pending'] = $phone;
            Flash::add('success', 'SMS verification code sent.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect($createUser ? '/register' : '/login');
    }

    public function verifySmsOtp(): void
    {
        $phone = (string) ($_SESSION['sms_phone_pending'] ?? '');
        $token = trim((string) ($_POST['sms_token'] ?? ''));
        if ($phone === '' || !preg_match('/^[0-9]{6,8}$/', $token)) {
            Flash::add('danger', 'Enter the verification code sent to your phone.');
            Response::redirect('/login');
        }

        try {
            $result = (new SupabaseAuth())->verifySmsOtp($phone, $token);
            $accessToken = (string) ($result['access_token'] ?? '');
            $verifiedUser = (new SupabaseAuth())->verifyAccessToken($accessToken);
            unset($_SESSION['sms_phone_pending']);
            $this->establishSession($verifiedUser, $accessToken);
            Response::redirect('/dashboard');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
            Response::redirect('/login');
        }
    }
    */

    public function callback(): void
    {
        header('Content-Type: application/json');

        try {
            $accessToken = (string) ($_POST['access_token'] ?? '');
            (new SupabaseAuth())->verifyAccessToken($accessToken);
            echo json_encode(['confirmed' => true]);
        } catch (\Throwable $error) {
            http_response_code(400);
            echo json_encode(['error' => $error->getMessage()]);
        }
    }

    private function establishSession(array $verifiedUser, string $accessToken, string $fallbackEmail = ''): void
    {
        session_regenerate_id(true);
        $_SESSION['auth'] = [
            'id' => $verifiedUser['id'] ?? null,
            'email' => $verifiedUser['email'] ?? $fallbackEmail,
            'name' => $verifiedUser['user_metadata']['name'] ?? $fallbackEmail,
        ];
        $_SESSION['supabase_access_token'] = $accessToken;
        if (\App\Core\Database::isConfigured()) {
            try {
                $pdo = \App\Core\Database::connection();
                $stmt = $pdo->prepare('SELECT company_id FROM memberships WHERE auth_user_id=? ORDER BY created_at LIMIT 1');
                $stmt->execute([$_SESSION['auth']['id']]);
                if ($membership = $stmt->fetch()) {
                    $_SESSION['current_company_id'] = $membership['company_id'];
                }
            } catch (\Throwable) {
                // Authentication remains available while tenant database configuration is blocked.
            }
        }
    }

    public function logout(): void
    {
        session_regenerate_id(true);
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: /demo', true, 302);
        exit;
    }
}
