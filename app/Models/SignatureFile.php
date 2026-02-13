<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * SignatureFile: archivo asociado a una firma.
 */
class SignatureFile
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
            'SELECT id, signature_id, file_path, file_name, mime_type, file_size, hash_sha256, created_at
             FROM signature_file WHERE id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findBySignatureId(int $signatureId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, signature_id, file_name, mime_type, file_size, hash_sha256, created_at
             FROM signature_file WHERE signature_id = ?'
        );
        $stmt->execute([$signatureId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
