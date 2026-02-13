<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * PrivacyNotice: avisos de privacidad (pertenecen a UserAdmin).
 */
class PrivacyNotice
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
        $stmt = $this->pdo->prepare(
            'SELECT id, user_admin_id, title, content, version, effective_date, created_at, updated_at
             FROM privacy_notice WHERE id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findByUserAdminId(int $userAdminId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_admin_id, title, version, effective_date, created_at
             FROM privacy_notice WHERE user_admin_id = ? AND deleted_at IS NULL ORDER BY created_at DESC'
        );
        $stmt->execute([$userAdminId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
