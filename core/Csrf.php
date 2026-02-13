<?php

declare(strict_types=1);

namespace Core;

/**
 * CSRF token generation and validation. Uses session.
 */
final class Csrf
{
    private const SESSION_KEY = 'csrf_token';

    /**
     * Get current token or generate a new one. Store in session.
     */
    public static function getToken(): string
    {
        $token = Session::get(self::SESSION_KEY);
        if ($token === null || !is_string($token) || strlen($token) < 32) {
            $token = bin2hex(random_bytes(32));
            Session::set(self::SESSION_KEY, $token);
        }
        return $token;
    }

    /**
     * Validate submitted token against session. Returns true if valid.
     */
    public static function validate(string $submittedToken): bool
    {
        if ($submittedToken === '') {
            return false;
        }
        $stored = Session::get(self::SESSION_KEY);
        if (!is_string($stored)) {
            return false;
        }
        return hash_equals($stored, $submittedToken);
    }
}
