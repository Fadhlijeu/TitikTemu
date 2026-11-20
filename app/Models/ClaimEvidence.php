<?php

namespace App\Models;

use App\Core\Database;

class ClaimEvidence
{
    public static function getByClaimId(int $claimId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM claim_evidences WHERE claim_id = ? ORDER BY id ASC'
        );
        $stmt->execute([$claimId]);
        return $stmt->fetchAll();
    }

    public static function create(int $claimId, string $filePath, string $originalName, string $mimeType, int $sizeBytes): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO claim_evidences (claim_id, file_path, original_name, mime_type, size_bytes, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$claimId, $filePath, $originalName, $mimeType, $sizeBytes]);
        return (int)$db->lastInsertId();
    }
}
