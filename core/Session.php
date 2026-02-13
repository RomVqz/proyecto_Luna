<?php

declare(strict_types=1);

namespace Core;

/**
 * Session configuration and start. Call once at bootstrap.
 */
final class Session
{
    public static function start(bool $isProduction): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $name = getenv('SESSION_NAME') ?: 'APP_SID';
        $lifetime = (int) (getenv('SESSION_LIFETIME') ?: 30);

        session_name($name);
        session_set_cookie_params([
            'lifetime' => $lifetime * 60,
            'path' => '/',
            'domain' => '',
            'secure' => $isProduction,
            'httponly' => true,
            'samesite' => 'Strict',
        ]);

        session_start();
    }

    public static function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function destroy(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }
            session_destroy();
        }
    }
}
