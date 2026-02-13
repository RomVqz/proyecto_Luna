<?php

declare(strict_types=1);

namespace Core;

use PDO;

/**
 * Creates PDO connection from config. Used at bootstrap.
 */
final class Database
{
    private const PDO_OPTIONS = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    /**
     * @throws \PDOException
     */
    public static function connect(string $basePath): PDO
    {
        $config = require $basePath . '/config/database.php';
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['name'],
            $config['charset']
        );
        return new PDO(
            $dsn,
            $config['user'],
            $config['password'],
            self::PDO_OPTIONS
        );
    }
}
