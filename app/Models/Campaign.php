<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Campaign: campañas de firma (pertenecen a PrivacyNotice).
 */
class Campaign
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
            'SELECT id, privacy_notice_id, name, description, status, starts_at, ends_at, created_at, updated_at
             FROM campaign WHERE id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findByPrivacyNoticeId(int $privacyNoticeId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, privacy_notice_id, name, status, starts_at, ends_at, created_at
             FROM campaign WHERE privacy_notice_id = ? AND deleted_at IS NULL ORDER BY created_at DESC'
        );
        $stmt->execute([$privacyNoticeId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
