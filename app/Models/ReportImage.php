<?php

namespace App\Models;

use App\Core\Database;

class ReportImage
{
    public static function getByReportId(int $reportId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM report_images WHERE report_id = ? ORDER BY sort_order ASC, id ASC'
        );
        $stmt->execute([$reportId]);
        return $stmt->fetchAll();
    }

    public static function create(int $reportId, string $imagePath, string $originalName, string $mimeType, int $sizeBytes, int $sortOrder = 0): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO report_images (report_id, image_path, original_name, mime_type, size_bytes, sort_order, created_at)
             VALUES (?, ?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$reportId, $imagePath, $originalName, $mimeType, $sizeBytes, $sortOrder]);
        return (int)$db->lastInsertId();
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::getConnection()->prepare('SELECT image_path FROM report_images WHERE id = ?');
        $stmt->execute([$id]);
        $path = $stmt->fetchColumn();

        if ($path) {
            $fullPath = dirname(__DIR__, 2) . '/public/' . ltrim($path, '/');
            if (file_exists($fullPath) && !str_contains($path, 'assets/images/demo_')) {
                @unlink($fullPath);
            }
        }

        $delStmt = Database::getConnection()->prepare('DELETE FROM report_images WHERE id = ?');
        return $delStmt->execute([$id]);
    }
}
