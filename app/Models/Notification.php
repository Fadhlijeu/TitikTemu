<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Notification
{
    public static function createForUser(
        int $userId,
        string $type,
        string $title,
        string $message,
        ?string $linkUrl = null,
        ?int $reportId = null,
        ?int $claimId = null
    ): int {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO notifications (user_id, type, title, message, link_url, related_report_id, related_claim_id, is_read, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, 0, NOW())'
        );

        $safeType = mb_substr(trim($type), 0, 50, 'UTF-8');
        $safeTitle = mb_substr(trim($title), 0, 160, 'UTF-8');
        $safeMessage = mb_substr(trim($message), 0, 255, 'UTF-8');
        $safeLink = ($linkUrl !== null && trim($linkUrl) !== '')
            ? mb_substr(trim($linkUrl), 0, 255, 'UTF-8')
            : null;

        $stmt->execute([
            $userId,
            $safeType,
            $safeTitle,
            $safeMessage,
            $safeLink,
            $reportId,
            $claimId,
        ]);

        return (int)$db->lastInsertId();
    }

    public static function unreadCount(int $userId): int
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0'
        );
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function getForUser(int $userId, int $limit = 15): array
    {
        $limit = max(1, min(100, $limit));
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT ?'
        );
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function markRead(int $notificationId, int $userId): bool
    {
        $db = Database::getConnection();
        $check = $db->prepare('SELECT id, is_read FROM notifications WHERE id = ? AND user_id = ? LIMIT 1');
        $check->execute([$notificationId, $userId]);
        $row = $check->fetch();

        if (!$row) {
            return false;
        }

        if ((int)$row['is_read'] === 0) {
            $upd = $db->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?');
            $upd->execute([$notificationId, $userId]);
        }

        return true;
    }

    public static function markAllRead(int $userId): bool
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0'
        );
        return $stmt->execute([$userId]);
    }
}
