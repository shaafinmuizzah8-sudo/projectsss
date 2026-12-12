<?php

declare(strict_types=1);

/**
 * Island Xpress authentication helper.
 *
 * Include this file from pages that need login protection:
 * require_once __DIR__ . '/Auth.php';
 * Auth::requireLogin();
 */
require_once __DIR__ . '/config.php';

class Auth
{
    public static function userId(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function email(): ?string
    {
        return isset($_SESSION['user_email'])
            ? (string) $_SESSION['user_email']
            : null;
    }

    public static function role(): ?string
    {
        return isset($_SESSION['user_role'])
            ? (string) $_SESSION['user_role']
            : null;
    }

    public static function isLoggedIn(): bool
    {
        return self::userId() !== null;
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: views/auth/login.php');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();

        if (!self::isAdmin()) {
            http_response_code(403);
            exit('Access denied. Administrator access is required.');
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
    }
}
