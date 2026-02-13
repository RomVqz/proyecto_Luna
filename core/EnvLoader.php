<?php

declare(strict_types=1);

namespace Core;

use Dotenv\Dotenv;

/**
 * Loads and validates environment variables from .env.
 * Call once at bootstrap; fails fast if required vars are missing.
 */
final class EnvLoader
{
    private const REQUIRED_KEYS = ['APP_KEY', 'DB_HOST', 'DB_NAME', 'DB_USER'];

    public static function load(string $basePath): void
    {
        $path = rtrim($basePath, DIRECTORY_SEPARATOR);
        if (is_dir($path) && is_file($path . DIRECTORY_SEPARATOR . '.env')) {
            $dotenv = Dotenv::createImmutable($path);
            $dotenv->safeLoad();
        }
        self::validate();
    }

    /**
     * @throws \RuntimeException when a required env var is missing or empty
     */
    private static function validate(): void
    {
        foreach (self::REQUIRED_KEYS as $key) {
            $value = getenv($key);
            if ($value === false || $value === '') {
                throw new \RuntimeException(
                    "Missing or empty required environment variable: {$key}. " .
                    "Copy .env.example to .env and set all required values."
                );
            }
        }

        $key = getenv('APP_KEY');
        if (is_string($key) && strlen($key) < 32) {
            throw new \RuntimeException(
                'APP_KEY must be at least 32 characters for security.'
            );
        }
    }
}
