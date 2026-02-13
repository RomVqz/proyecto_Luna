<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Signature: firma de una persona en una campaña.
 */
class Signature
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
            'SELECT id, campaign_id, person_id, status, signed_at, ip_address, created_at, updated_at
             FROM signature WHERE id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findByCampaignId(int $campaignId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, campaign_id, person_id, status, signed_at, created_at
             FROM signature WHERE campaign_id = ? AND deleted_at IS NULL ORDER BY created_at DESC'
        );
        $stmt->execute([$campaignId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findByPersonId(int $personId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, campaign_id, person_id, status, signed_at, created_at
             FROM signature WHERE person_id = ? AND deleted_at IS NULL ORDER BY created_at DESC'
        );
        $stmt->execute([$personId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
