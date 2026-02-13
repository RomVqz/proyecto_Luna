<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Person: personas que firman (reutilizable entre campañas).
 */
class Person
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
            'SELECT id, email, full_name, identifier, created_at, updated_at
             FROM person WHERE id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
