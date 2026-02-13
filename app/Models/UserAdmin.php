<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * UserAdmin model: find by id or email, verify password (Argon2id).
 */
class UserAdmin
{
    public function __construct(
        private PDO $pdo
    ) {
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, email, name, created_at FROM user_admin WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Find by email (for login). Returns row with password_hash only for verification.
     *
     * @return array{id: int, email: string, password_hash: string, name: string}|null
     */
    public function findByEmailForAuth(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, email, password_hash, name FROM user_admin WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function verifyPassword(string $plainPassword, string $hash): bool
    {
        return password_verify($plainPassword, $hash);
    }

    /**
     * Hash password with Argon2id (PHP 8.2).
     */
    public static function hashPassword(string $plainPassword): string
    {
        return password_hash(
            $plainPassword,
            PASSWORD_ARGON2ID,
            ['memory_cost' => 65536, 'time_cost' => 4]
        );
    }
}
