<?php

namespace App\Models;

use App\Core\Database;

class StatusHistory
{
    public static function log(int $reportId, int $actorId, string $oldStatus, string $newStatus, ?string $note = null): bool
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO status_histories (report_id, actor_id, old_status, new_status, note, created_at) VALUES (?, ?, ?, ?, ?, NOW())'
        );
        return $stmt->execute([$reportId, $actorId, $oldStatus, $newStatus, $note]);
    }

    public static function getByReportId(int $reportId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT sh.*, u.full_name as actor_name, u.role as actor_role
             FROM status_histories sh
             JOIN users u ON u.id = sh.actor_id
             WHERE sh.report_id = ?
             ORDER BY sh.created_at ASC'
        );
        $stmt->execute([$reportId]);
        return $stmt->fetchAll();
    }

    public static function getRecent(int $limit = 15): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT sh.*, u.full_name as actor_name, r.title as report_title, r.reference_code
             FROM status_histories sh
             JOIN users u ON u.id = sh.actor_id
             JOIN reports r ON r.id = sh.report_id
             ORDER BY sh.created_at DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
