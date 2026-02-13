<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * PublicAcuse: acuse público de recepción/firma.
 */
class PublicAcuse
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
            'SELECT id, signature_id, content, hash_sha256, generated_at FROM public_acuse WHERE id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySignatureId(int $signatureId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, signature_id, content, hash_sha256, generated_at FROM public_acuse WHERE signature_id = ? LIMIT 1'
        );
        $stmt->execute([$signatureId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
