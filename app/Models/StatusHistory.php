<?php

namespace App\Models;

use App\Core\Database;
use PDO;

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
             ORDER BY sh.created_at ASC, sh.id ASC'
        );
        $stmt->execute([$reportId]);
        return $stmt->fetchAll();
    }

    public static function getRecent(int $limit = 15): array
    {
        $limit = max(1, min(100, $limit));
        $stmt = Database::getConnection()->prepare(
            'SELECT sh.*, u.full_name as actor_name, r.title as report_title, r.reference_code
             FROM status_histories sh
             JOIN users u ON u.id = sh.actor_id
             JOIN reports r ON r.id = sh.report_id
             ORDER BY sh.created_at DESC, sh.id DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getRecentPublic(int $limit = 5): array
    {
        $limit = max(1, min(50, $limit));
        $stmt = Database::getConnection()->prepare(
            "SELECT sh.*, u.full_name as actor_name, r.title as report_title, r.reference_code, r.report_type,
                    l.name as location_name, l.building as location_building,
                    c.name as category_name,
                    (SELECT image_path FROM report_images WHERE report_id = r.id ORDER BY sort_order ASC, id ASC LIMIT 1) as primary_image
             FROM status_histories sh
             JOIN users u ON u.id = sh.actor_id
             JOIN reports r ON r.id = sh.report_id
             LEFT JOIN locations l ON l.id = r.location_id
             LEFT JOIN categories c ON c.id = r.category_id
             WHERE r.status IN ('published', 'claim_pending', 'returned')
               AND sh.new_status IN ('published', 'claim_pending', 'returned')
             ORDER BY sh.created_at DESC, sh.id DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getFiltered(array $filters = [], int $page = 1, int $perPage = 20): array
    {
        $db = Database::getConnection();
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $conditions = [];
        $params = [];

        if (!empty($filters['status'])) {
            $conditions[] = 'sh.new_status = ?';
            $params[] = trim((string)$filters['status']);
        }

        if (!empty($filters['actor_id'])) {
            $conditions[] = 'sh.actor_id = ?';
            $params[] = (int)$filters['actor_id'];
        }

        if (!empty($filters['q'])) {
            $term = '%' . mb_strtolower(trim((string)$filters['q']), 'UTF-8') . '%';
            $conditions[] = "(LOWER(r.title) LIKE ? OR LOWER(r.reference_code) LIKE ? OR LOWER(u.full_name) LIKE ? OR LOWER(COALESCE(sh.note, '')) LIKE ?)";
            array_push($params, $term, $term, $term, $term);
        }

        $whereSql = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $countSql = "SELECT COUNT(*)
                     FROM status_histories sh
                     JOIN users u ON u.id = sh.actor_id
                     JOIN reports r ON r.id = sh.report_id
                     {$whereSql}";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $sql = "SELECT sh.*, u.full_name as actor_name, u.role as actor_role,
                       r.title as report_title, r.reference_code, r.report_type
                FROM status_histories sh
                JOIN users u ON u.id = sh.actor_id
                JOIN reports r ON r.id = sh.report_id
                {$whereSql}
                ORDER BY sh.created_at DESC, sh.id DESC
                LIMIT ? OFFSET ?";

        $stmt = $db->prepare($sql);
        $idx = 1;
        foreach ($params as $val) {
            $stmt->bindValue($idx++, $val);
        }
        $stmt->bindValue($idx++, $perPage, PDO::PARAM_INT);
        $stmt->bindValue($idx, $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items'       => $stmt->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => (int)ceil($total / $perPage),
        ];
    }
}
