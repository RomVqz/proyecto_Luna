<?php

declare(strict_types=1);

/**
 * Seed initial admin user. Run once after schema is applied.
 * Usage: php database/seeds/01_admin.php <email> <password>
 * Or set ADMIN_EMAIL and ADMIN_PASSWORD in env (do not commit .env with real password).
 */

$basePath = dirname(__DIR__, 2);
require $basePath . '/vendor/autoload.php';

\Core\EnvLoader::load($basePath);

$email = $argv[1] ?? getenv('ADMIN_EMAIL');
$password = $argv[2] ?? getenv('ADMIN_PASSWORD');

if (empty($email) || empty($password)) {
    fwrite(STDERR, "Usage: php 01_admin.php <email> <password>\n");
    fwrite(STDERR, "Or set ADMIN_EMAIL and ADMIN_PASSWORD in .env\n");
    exit(1);
}

if (strlen($password) < 8) {
    fwrite(STDERR, "Password must be at least 8 characters.\n");
    exit(1);
}

$hash = \App\Models\UserAdmin::hashPassword($password);
$name = 'Administrador';

$config = require $basePath . '/config/database.php';
$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
    $config['host'],
    $config['port'],
    $config['name'],
    $config['charset']
);
$pdo = new PDO($dsn, $config['user'], $config['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$stmt = $pdo->prepare('INSERT INTO user_admin (email, password_hash, name) VALUES (?, ?, ?)');
$stmt->execute([$email, $hash, $name]);

echo "Admin user created: " . $email . "\n";
