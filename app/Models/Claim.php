<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Claim
{
    public static function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT c.*, 
                    u.full_name as claimant_name, u.email as claimant_email, u.phone as claimant_phone,
                    r.title as report_title, r.reference_code, r.report_type, r.event_date,
                    rev.full_name as reviewer_name
             FROM claims c
             JOIN users u ON u.id = c.claimant_id
             JOIN reports r ON r.id = c.report_id
             LEFT JOIN users rev ON rev.id = c.reviewed_by
             WHERE c.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function getByReportId(int $reportId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT c.*, u.full_name as claimant_name, u.email as claimant_email
             FROM claims c
             JOIN users u ON u.id = c.claimant_id
             WHERE c.report_id = ?
             ORDER BY c.created_at DESC'
        );
        $stmt->execute([$reportId]);
        return $stmt->fetchAll();
    }

    public static function getByClaimantId(int $claimantId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT c.*, r.title as report_title, r.reference_code, r.report_type, r.status as report_status,
                    cat.name as category_name, loc.name as location_name
             FROM claims c
             JOIN reports r ON r.id = c.report_id
             JOIN categories cat ON cat.id = r.category_id
             JOIN locations loc ON loc.id = r.location_id
             WHERE c.claimant_id = ?
             ORDER BY c.created_at DESC'
        );
        $stmt->execute([$claimantId]);
        return $stmt->fetchAll();
    }

    public static function getAll(?string $status = null): array
    {
        $sql = 'SELECT c.*, 
                       u.full_name as claimant_name, u.email as claimant_email,
                       r.title as report_title, r.reference_code, r.report_type
                FROM claims c
                JOIN users u ON u.id = c.claimant_id
                JOIN reports r ON r.id = c.report_id';

        $params = [];
        if ($status !== null && $status !== '') {
            $sql .= ' WHERE c.status = ?';
            $params[] = $status;
        }

        $sql .= ' ORDER BY c.created_at DESC';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO claims (report_id, claimant_id, related_lost_report_id, claim_message, status, created_at)
             VALUES (?, ?, ?, ?, "pending", NOW())'
        );
        $stmt->execute([
            $data['report_id'],
            $data['claimant_id'],
            $data['related_lost_report_id'] ?? null,
            $data['claim_message'],
        ]);
        return (int)$db->lastInsertId();
    }

    public static function hasPendingClaim(int $reportId, int $claimantId): bool
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT COUNT(*) FROM claims WHERE report_id = ? AND claimant_id = ? AND status = "pending"'
        );
        $stmt->execute([$reportId, $claimantId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function countPending(): int
    {
        return (int)Database::getConnection()->query('SELECT COUNT(*) FROM claims WHERE status = "pending"')->fetchColumn();
    }

    /**
     * Approve claim inside a database transaction:
     * 1. Update claim status to 'approved'.
     * 2. Mark report status as 'returned'.
     * 3. If related lost report exists, mark it as 'resolved'.
     * 4. Reject all other pending claims on the same report.
     * 5. Record status histories.
     */
    public static function approve(int $claimId, int $reviewerId, ?string $note = null): bool
    {
        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $claim = self::findById($claimId);
            if (!$claim || $claim['status'] !== 'pending') {
                $db->rollBack();
                return false;
            }

            // 1. Update current claim
            $stmt = $db->prepare('UPDATE claims SET status = "approved", reviewed_by = ?, review_note = ?, reviewed_at = NOW() WHERE id = ?');
            $stmt->execute([$reviewerId, $note, $claimId]);

            // 2. Update report status to 'returned'
            $stmt = $db->prepare('UPDATE reports SET status = "returned", updated_at = NOW() WHERE id = ?');
            $stmt->execute([$claim['report_id']]);

            // 3. Update related lost report if valid
            if (!empty($claim['related_lost_report_id'])) {
                $stmt = $db->prepare('UPDATE reports SET status = "resolved", updated_at = NOW() WHERE id = ?');
                $stmt->execute([$claim['related_lost_report_id']]);

                StatusHistory::log($claim['related_lost_report_id'], $reviewerId, 'published', 'resolved', 'Laporan barang hilang diselesaikan via persetujuan klaim #' . $claimId);
            }

            // 4. Reject other pending claims for this report
            $stmt = $db->prepare('UPDATE claims SET status = "rejected", reviewed_by = ?, review_note = "Klaim lain telah diverifikasi dan disetujui untuk barang ini.", reviewed_at = NOW() WHERE report_id = ? AND id != ? AND status = "pending"');
            $stmt->execute([$reviewerId, $claim['report_id'], $claimId]);

            // 5. Log status history
            StatusHistory::log($claim['report_id'], $reviewerId, 'claim_pending', 'returned', 'Klaim #' . $claimId . ' disetujui oleh admin. ' . ($note ? "Catatan: {$note}" : ''));

            $db->commit();
            return true;
        } catch (\Throwable $e) {
            $db->rollBack();
            error_log('[TitikTemu Claim Approve Error] ' . $e->getMessage());
            return false;
        }
    }

    public static function reject(int $claimId, int $reviewerId, string $note): bool
    {
        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $claim = self::findById($claimId);
            if (!$claim || $claim['status'] !== 'pending') {
                $db->rollBack();
                return false;
            }

            // Update claim to rejected
            $stmt = $db->prepare('UPDATE claims SET status = "rejected", reviewed_by = ?, review_note = ?, reviewed_at = NOW() WHERE id = ?');
            $stmt->execute([$reviewerId, $note, $claimId]);

            // Check if there are other pending claims for this report
            $stmt = $db->prepare('SELECT COUNT(*) FROM claims WHERE report_id = ? AND status = "pending"');
            $stmt->execute([$claim['report_id']]);
            $remaining = (int)$stmt->fetchColumn();

            if ($remaining === 0) {
                // Revert report status back to published
                $stmt = $db->prepare('UPDATE reports SET status = "published", updated_at = NOW() WHERE id = ? AND status = "claim_pending"');
                $stmt->execute([$claim['report_id']]);

                StatusHistory::log($claim['report_id'], $reviewerId, 'claim_pending', 'published', 'Klaim #' . $claimId . ' ditolak. Laporan kembali dipublikasikan.');
            }

            $db->commit();
            return true;
        } catch (\Throwable $e) {
            $db->rollBack();
            error_log('[TitikTemu Claim Reject Error] ' . $e->getMessage());
            return false;
        }
    }
}
