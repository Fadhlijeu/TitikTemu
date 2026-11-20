<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Report
{
    public static function findById(int $id, bool $includePrivate = false): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT r.*, 
                    u.full_name as author_name, u.email as author_email, u.phone as author_phone,
                    c.name as category_name, c.slug as category_slug, c.icon as category_icon,
                    l.name as location_name, l.building as location_building
             FROM reports r
             JOIN users u ON u.id = r.user_id
             JOIN categories c ON c.id = r.category_id
             JOIN locations l ON l.id = r.location_id
             WHERE r.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $report = $stmt->fetch();

        if (!$report) {
            return null;
        }

        // Attach images
        $report['images'] = ReportImage::getByReportId($report['id']);
        $report['primary_image'] = !empty($report['images']) ? $report['images'][0]['image_path'] : 'assets/images/placeholder.svg';

        // Guard private details
        if (!$includePrivate) {
            unset($report['private_details'], $report['author_email'], $report['author_phone']);
        }

        return $report;
    }

    public static function findByRef(string $ref, bool $includePrivate = false): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT id FROM reports WHERE reference_code = ? LIMIT 1');
        $stmt->execute([$ref]);
        $id = $stmt->fetchColumn();
        return $id ? self::findById((int)$id, $includePrivate) : null;
    }

    public static function search(array $filters = [], int $page = 1, int $perPage = 12): array
    {
        $db = Database::getConnection();
        $conditions = [];
        $params = [];

        // Visibility default: published or custom status
        if (!empty($filters['status'])) {
            $conditions[] = 'r.status = ?';
            $params[] = $filters['status'];
        } else {
            // Default public catalog displays published, claim_pending, and returned items
            $conditions[] = 'r.status IN ("published", "claim_pending", "returned")';
        }

        // Report type: lost or found
        if (!empty($filters['type']) && in_array($filters['type'], ['lost', 'found'], true)) {
            $conditions[] = 'r.report_type = ?';
            $params[] = $filters['type'];
        }

        // Category filter
        if (!empty($filters['category_id'])) {
            $conditions[] = 'r.category_id = ?';
            $params[] = (int)$filters['category_id'];
        }

        // Location filter
        if (!empty($filters['location_id'])) {
            $conditions[] = 'r.location_id = ?';
            $params[] = (int)$filters['location_id'];
        }

        // Color filter
        if (!empty($filters['color'])) {
            $conditions[] = 'LOWER(r.color) LIKE ?';
            $params[] = '%' . strtolower(trim($filters['color'])) . '%';
        }

        // Date range filters
        if (!empty($filters['date_from'])) {
            $conditions[] = 'r.event_date >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $conditions[] = 'r.event_date <= ?';
            $params[] = $filters['date_to'];
        }

        // Keyword search with synonym expansion
        if (!empty($filters['q'])) {
            $expandedTerms = SearchSynonym::expandTerms($filters['q']);
            $keywordClauses = [];
            foreach ($expandedTerms as $term) {
                $termParam = '%' . strtolower($term) . '%';
                $keywordClauses[] = '(LOWER(r.title) LIKE ? OR LOWER(r.description) LIKE ? OR LOWER(r.brand) LIKE ? OR LOWER(r.color) LIKE ? OR LOWER(c.name) LIKE ? OR LOWER(l.name) LIKE ?)';
                array_push($params, $termParam, $termParam, $termParam, $termParam, $termParam, $termParam);
            }
            if (!empty($keywordClauses)) {
                $conditions[] = '(' . implode(' OR ', $keywordClauses) . ')';
            }
        }

        $whereSql = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

        // Count total matching
        $countSql = "SELECT COUNT(*) FROM reports r 
                     JOIN categories c ON c.id = r.category_id
                     JOIN locations l ON l.id = r.location_id
                     {$whereSql}";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $totalItems = (int)$countStmt->fetchColumn();

        // Sorting
        $sortOrder = 'r.created_at DESC';
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'oldest':
                    $sortOrder = 'r.event_date ASC, r.created_at ASC';
                    break;
                case 'date_desc':
                    $sortOrder = 'r.event_date DESC';
                    break;
                case 'title_asc':
                    $sortOrder = 'r.title ASC';
                    break;
            }
        }

        $offset = ($page - 1) * $perPage;
        $sql = "SELECT r.id, r.user_id, r.category_id, r.location_id, r.report_type, 
                       r.title, r.description, r.brand, r.color, r.event_date, r.event_time, 
                       r.status, r.reference_code, r.created_at,
                       c.name as category_name, c.slug as category_slug, c.icon as category_icon,
                       l.name as location_name, l.building as location_building,
                       (SELECT image_path FROM report_images WHERE report_id = r.id ORDER BY sort_order ASC, id ASC LIMIT 1) as primary_image
                FROM reports r
                JOIN categories c ON c.id = r.category_id
                JOIN locations l ON l.id = r.location_id
                {$whereSql}
                ORDER BY {$sortOrder}
                LIMIT {$perPage} OFFSET {$offset}";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $items = $stmt->fetchAll();

        // Normalize images
        foreach ($items as &$item) {
            if (empty($item['primary_image'])) {
                $item['primary_image'] = 'assets/images/placeholder.svg';
            }
        }

        return [
            'items'       => $items,
            'total'       => $totalItems,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => (int)ceil($totalItems / $perPage),
        ];
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $refCode = 'TT-' . date('Ym') . '-' . str_pad((string)random_int(1, 9999), 4, '0', STR_PAD_LEFT);

        $stmt = $db->prepare(
            'INSERT INTO reports (user_id, category_id, location_id, report_type, title, description, brand, color, private_details, event_date, event_time, status, reference_code, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())'
        );

        $status = $data['status'] ?? 'published';

        $stmt->execute([
            $data['user_id'],
            $data['category_id'],
            $data['location_id'],
            $data['report_type'],
            $data['title'],
            $data['description'],
            $data['brand'] ?? null,
            $data['color'] ?? null,
            $data['private_details'] ?? null,
            $data['event_date'],
            $data['event_time'] ?? null,
            $status,
            $refCode,
        ]);

        $reportId = (int)$db->lastInsertId();
        StatusHistory::log($reportId, (int)$data['user_id'], 'draft', $status, 'Laporan baru dibuat');
        return $reportId;
    }

    public static function update(int $id, array $data): bool
    {
        $fields = [
            'category_id = ?',
            'location_id = ?',
            'title = ?',
            'description = ?',
            'brand = ?',
            'color = ?',
            'private_details = ?',
            'event_date = ?',
            'event_time = ?',
            'updated_at = NOW()',
        ];
        $params = [
            $data['category_id'],
            $data['location_id'],
            $data['title'],
            $data['description'],
            $data['brand'] ?? null,
            $data['color'] ?? null,
            $data['private_details'] ?? null,
            $data['event_date'],
            $data['event_time'] ?? null,
        ];

        if (isset($data['status'])) {
            $fields[] = 'status = ?';
            $params[] = $data['status'];
        }

        $params[] = $id;
        $sql = 'UPDATE reports SET ' . implode(', ', $fields) . ' WHERE id = ?';
        $stmt = Database::getConnection()->prepare($sql);
        return $stmt->execute($params);
    }

    public static function updateStatus(int $id, string $newStatus, int $actorId, ?string $note = null): bool
    {
        $db = Database::getConnection();
        $currStmt = $db->prepare('SELECT status FROM reports WHERE id = ?');
        $currStmt->execute([$id]);
        $oldStatus = $currStmt->fetchColumn();

        if (!$oldStatus) {
            return false;
        }

        $stmt = $db->prepare('UPDATE reports SET status = ?, updated_at = NOW() WHERE id = ?');
        $res = $stmt->execute([$newStatus, $id]);

        if ($res) {
            StatusHistory::log($id, $actorId, $oldStatus, $newStatus, $note);
        }

        return $res;
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM reports WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function getByUser(int $userId, ?string $type = null): array
    {
        $sql = 'SELECT r.*, c.name as category_name, l.name as location_name,
                       (SELECT image_path FROM report_images WHERE report_id = r.id ORDER BY sort_order ASC, id ASC LIMIT 1) as primary_image
                FROM reports r
                JOIN categories c ON c.id = r.category_id
                JOIN locations l ON l.id = r.location_id
                WHERE r.user_id = ?';
        $params = [$userId];

        if ($type !== null) {
            $sql .= ' AND r.report_type = ?';
            $params[] = $type;
        }

        $sql .= ' ORDER BY r.created_at DESC';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getRecent(int $limit = 6): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT r.*, c.name as category_name, l.name as location_name,
                    (SELECT image_path FROM report_images WHERE report_id = r.id ORDER BY sort_order ASC, id ASC LIMIT 1) as primary_image
             FROM reports r
             JOIN categories c ON c.id = r.category_id
             JOIN locations l ON l.id = r.location_id
             WHERE r.status IN ("published", "claim_pending", "returned")
             ORDER BY r.created_at DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll();
        foreach ($items as &$item) {
            if (empty($item['primary_image'])) {
                $item['primary_image'] = 'assets/images/placeholder.svg';
            }
        }
        return $items;
    }

    public static function getStats(): array
    {
        $db = Database::getConnection();
        return [
            'total'          => (int)$db->query('SELECT COUNT(*) FROM reports')->fetchColumn(),
            'lost'           => (int)$db->query('SELECT COUNT(*) FROM reports WHERE report_type = "lost"')->fetchColumn(),
            'found'          => (int)$db->query('SELECT COUNT(*) FROM reports WHERE report_type = "found"')->fetchColumn(),
            'returned'       => (int)$db->query('SELECT COUNT(*) FROM reports WHERE status = "returned" OR status = "resolved"')->fetchColumn(),
            'pending_review' => (int)$db->query('SELECT COUNT(*) FROM reports WHERE status = "pending_review"')->fetchColumn(),
            'claim_pending'  => (int)$db->query('SELECT COUNT(*) FROM reports WHERE status = "claim_pending"')->fetchColumn(),
        ];
    }
}
