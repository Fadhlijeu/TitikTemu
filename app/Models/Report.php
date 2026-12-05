<?php

namespace App\Models;

use App\Core\Database;
use App\Core\UploadStorage;
use PDO;

class Report
{
    public const PUBLIC_STATUSES = ['published', 'claim_pending', 'returned', 'resolved'];
    public const ALL_STATUSES = ['pending_review', 'published', 'claim_pending', 'returned', 'resolved', 'rejected', 'archived'];

    public static function isPublicStatus(string $status): bool
    {
        return in_array($status, self::PUBLIC_STATUSES, true);
    }

    private static function normalizeNullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $trimmed = trim((string)$value);
        return $trimmed === '' ? null : $trimmed;
    }

    private static function isValidDate(mixed $value): bool
    {
        if (!is_string($value) && !is_numeric($value)) {
            return false;
        }
        $str = trim((string)$value);
        if ($str === '') {
            return false;
        }
        $dt = \DateTimeImmutable::createFromFormat('!Y-m-d', $str);
        if ($dt === false) {
            return false;
        }
        $errors = \DateTimeImmutable::getLastErrors();
        if (is_array($errors) && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
            return false;
        }
        return $dt->format('Y-m-d') === $str;
    }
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

        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $scope = ($filters['scope'] ?? 'public') === 'admin' ? 'admin' : 'public';

        // Strict status visibility enforcement by scope
        $requestedStatus = is_string($filters['status'] ?? null) ? trim((string)$filters['status']) : '';
        if ($scope === 'public') {
            if ($requestedStatus !== '' && in_array($requestedStatus, self::PUBLIC_STATUSES, true)) {
                $conditions[] = 'r.status = ?';
                $params[] = $requestedStatus;
            } else {
                $conditions[] = "r.status IN ('published', 'claim_pending', 'returned', 'resolved')";
            }
        } else {
            if ($requestedStatus !== '' && in_array($requestedStatus, self::ALL_STATUSES, true)) {
                $conditions[] = 'r.status = ?';
                $params[] = $requestedStatus;
            }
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

        // Building filter
        if (!empty($filters['building'])) {
            $conditions[] = 'l.building = ?';
            $params[] = trim((string)$filters['building']);
        }

        // Color filter
        if (!empty($filters['color'])) {
            $conditions[] = 'LOWER(r.color) LIKE ?';
            $params[] = '%' . mb_strtolower(trim((string)$filters['color']), 'UTF-8') . '%';
        }

        // Date range filters (validated Y-m-d to avoid MySQL 8.4 strict errors)
        if (!empty($filters['date_from']) && self::isValidDate($filters['date_from'])) {
            $conditions[] = 'r.event_date >= ?';
            $params[] = trim((string)$filters['date_from']);
        }
        if (!empty($filters['date_to']) && self::isValidDate($filters['date_to'])) {
            $conditions[] = 'r.event_date <= ?';
            $params[] = trim((string)$filters['date_to']);
        }

        // Keyword search with synonym expansion
        if (!empty($filters['q'])) {
            $expandedTerms = SearchSynonym::expandTerms((string)$filters['q']);
            $keywordClauses = [];
            foreach ($expandedTerms as $term) {
                $termParam = '%' . mb_strtolower($term, 'UTF-8') . '%';
                $keywordClauses[] = '(LOWER(r.title) LIKE ? OR LOWER(r.description) LIKE ? OR LOWER(COALESCE(r.brand, \'\')) LIKE ? OR LOWER(COALESCE(r.color, \'\')) LIKE ? OR LOWER(c.name) LIKE ? OR LOWER(l.name) LIKE ? OR LOWER(l.building) LIKE ?)';
                array_push($params, $termParam, $termParam, $termParam, $termParam, $termParam, $termParam, $termParam);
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
        $sortOrder = 'r.created_at DESC, r.id DESC';
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'oldest':
                    $sortOrder = 'r.event_date ASC, r.created_at ASC, r.id ASC';
                    break;
                case 'date_desc':
                    $sortOrder = 'r.event_date DESC, r.id DESC';
                    break;
                case 'title_asc':
                    $sortOrder = 'r.title ASC, r.id ASC';
                    break;
            }
        }

        // Keep returned/resolved items as historical archive at the bottom of the public catalog
        if ($scope === 'public') {
            $sortOrder = "CASE WHEN r.status IN ('returned', 'resolved') THEN 1 ELSE 0 END ASC, " . $sortOrder;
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
                LIMIT ? OFFSET ?";

        $stmt = $db->prepare($sql);
        $paramIndex = 1;
        foreach ($params as $val) {
            $stmt->bindValue($paramIndex++, $val);
        }
        $stmt->bindValue($paramIndex++, $perPage, PDO::PARAM_INT);
        $stmt->bindValue($paramIndex, $offset, PDO::PARAM_INT);
        $stmt->execute();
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
        $status = $data['status'] ?? 'published';

        $stmt = $db->prepare(
            'INSERT INTO reports (user_id, category_id, location_id, report_type, title, description, brand, color, private_details, event_date, event_time, status, reference_code, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())'
        );

        $brand = self::normalizeNullableString($data['brand'] ?? null);
        $color = self::normalizeNullableString($data['color'] ?? null);
        $privateDetails = self::normalizeNullableString($data['private_details'] ?? null);
        $eventTime = self::normalizeNullableString($data['event_time'] ?? null);

        $reportId = 0;
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $refCode = 'TT-' . date('Ym') . '-' . str_pad((string)random_int(1, 9999), 4, '0', STR_PAD_LEFT);
            try {
                $stmt->execute([
                    $data['user_id'],
                    $data['category_id'],
                    $data['location_id'],
                    $data['report_type'],
                    $data['title'],
                    $data['description'],
                    $brand,
                    $color,
                    $privateDetails,
                    $data['event_date'],
                    $eventTime,
                    $status,
                    $refCode,
                ]);
                $reportId = (int)$db->lastInsertId();
                break;
            } catch (\PDOException $e) {
                if ($attempt === 4) {
                    throw $e;
                }
            }
        }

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
            self::normalizeNullableString($data['brand'] ?? null),
            self::normalizeNullableString($data['color'] ?? null),
            self::normalizeNullableString($data['private_details'] ?? null),
            $data['event_date'],
            self::normalizeNullableString($data['event_time'] ?? null),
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

    public static function deleteWithFiles(int $id): bool
    {
        $db = Database::getConnection();
        $existsStmt = $db->prepare('SELECT id FROM reports WHERE id = ? LIMIT 1');
        $existsStmt->execute([$id]);
        if ($existsStmt->fetchColumn() === false) {
            return false;
        }

        $imgStmt = $db->prepare('SELECT image_path FROM report_images WHERE report_id = ?');
        $imgStmt->execute([$id]);
        $imagePaths = $imgStmt->fetchAll(PDO::FETCH_COLUMN);

        $evStmt = $db->prepare(
            'SELECT ce.file_path
             FROM claim_evidences ce
             JOIN claims c ON c.id = ce.claim_id
             WHERE c.report_id = ?'
        );
        $evStmt->execute([$id]);
        $evidencePaths = $evStmt->fetchAll(PDO::FETCH_COLUMN);

        $claimIdsStmt = $db->prepare('SELECT id FROM claims WHERE report_id = ?');
        $claimIdsStmt->execute([$id]);
        $claimIds = array_map('intval', $claimIdsStmt->fetchAll(PDO::FETCH_COLUMN));

        $db->beginTransaction();
        try {
            if (!empty($claimIds)) {
                $placeholders = implode(',', array_fill(0, count($claimIds), '?'));
                $db->prepare("UPDATE notifications SET related_claim_id = NULL WHERE related_claim_id IN ({$placeholders})")->execute($claimIds);
                $db->prepare("DELETE FROM claim_evidences WHERE claim_id IN ({$placeholders})")->execute($claimIds);
            }

            $db->prepare('UPDATE notifications SET related_report_id = NULL WHERE related_report_id = ?')->execute([$id]);
            $db->prepare('UPDATE claims SET related_lost_report_id = NULL WHERE related_lost_report_id = ?')->execute([$id]);
            $db->prepare('DELETE FROM claims WHERE report_id = ?')->execute([$id]);
            $db->prepare('DELETE FROM report_images WHERE report_id = ?')->execute([$id]);
            $db->prepare('DELETE FROM status_histories WHERE report_id = ?')->execute([$id]);
            $db->prepare('DELETE FROM reports WHERE id = ?')->execute([$id]);

            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('[TitikTemu Report Delete Error] ' . $e->getMessage());
            return false;
        }

        foreach (array_merge($imagePaths, $evidencePaths) as $path) {
            if (is_string($path) && $path !== '') {
                UploadStorage::deleteStoredFile($path);
            }
        }

        return true;
    }

    public static function getByUser(int $userId, ?string $type = null): array
    {
        $sql = 'SELECT r.*, c.name as category_name, l.name as location_name, l.building as location_building,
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

        $sql .= ' ORDER BY r.created_at DESC, r.id DESC';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        $items = $stmt->fetchAll();
        foreach ($items as &$item) {
            if (empty($item['primary_image'])) {
                $item['primary_image'] = 'assets/images/placeholder.svg';
            }
        }
        return $items;
    }

    public static function getRecent(int $limit = 6): array
    {
        $limit = max(1, min(100, $limit));
        $stmt = Database::getConnection()->prepare(
            "SELECT r.*, c.name as category_name, l.name as location_name, l.building as location_building,
                    (SELECT image_path FROM report_images WHERE report_id = r.id ORDER BY sort_order ASC, id ASC LIMIT 1) as primary_image
             FROM reports r
             JOIN categories c ON c.id = r.category_id
             JOIN locations l ON l.id = r.location_id
             WHERE r.status IN ('published', 'claim_pending', 'returned', 'resolved')
             ORDER BY CASE WHEN r.status IN ('returned', 'resolved') THEN 1 ELSE 0 END ASC,
                      r.created_at DESC, r.id DESC
             LIMIT ?"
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
            'active_total'   => (int)$db->query("SELECT COUNT(*) FROM reports WHERE status IN ('published', 'claim_pending')")->fetchColumn(),
            'public_total'   => (int)$db->query("SELECT COUNT(*) FROM reports WHERE status IN ('published', 'claim_pending', 'returned', 'resolved')")->fetchColumn(),
            'lost'           => (int)$db->query("SELECT COUNT(*) FROM reports WHERE report_type = 'lost'")->fetchColumn(),
            'active_lost'    => (int)$db->query("SELECT COUNT(*) FROM reports WHERE report_type = 'lost' AND status IN ('published', 'claim_pending')")->fetchColumn(),
            'found'          => (int)$db->query("SELECT COUNT(*) FROM reports WHERE report_type = 'found'")->fetchColumn(),
            'active_found'   => (int)$db->query("SELECT COUNT(*) FROM reports WHERE report_type = 'found' AND status IN ('published', 'claim_pending')")->fetchColumn(),
            'returned'       => (int)$db->query("SELECT COUNT(*) FROM reports WHERE status = 'returned' OR status = 'resolved'")->fetchColumn(),
            'pending_review' => (int)$db->query("SELECT COUNT(*) FROM reports WHERE status = 'pending_review'")->fetchColumn(),
            'claim_pending'  => (int)$db->query("SELECT COUNT(*) FROM reports WHERE status = 'claim_pending'")->fetchColumn(),
        ];
    }
}
