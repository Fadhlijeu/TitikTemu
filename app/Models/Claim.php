<?php

namespace App\Models;

use App\Core\Database;
use App\Core\UploadStorage;
use PDO;

class Claim
{
    private static function rowLockClause(PDO $db): string
    {
        return $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    }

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
             ORDER BY c.created_at DESC, c.id DESC'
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
             ORDER BY c.created_at DESC, c.id DESC'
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

        $sql .= ' ORDER BY c.created_at DESC, c.id DESC';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            "INSERT INTO claims (report_id, claimant_id, related_lost_report_id, claim_message, status, created_at)
             VALUES (?, ?, ?, ?, 'pending', NOW())"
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
            "SELECT COUNT(*) FROM claims WHERE report_id = ? AND claimant_id = ? AND status = 'pending'"
        );
        $stmt->execute([$reportId, $claimantId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function countPending(): int
    {
        return (int)Database::getConnection()->query("SELECT COUNT(*) FROM claims WHERE status = 'pending'")->fetchColumn();
    }

    public static function countPendingByReport(int $reportId, ?int $excludeClaimId = null): int
    {
        $sql = "SELECT COUNT(*) FROM claims WHERE report_id = ? AND status = 'pending'";
        $params = [$reportId];
        if ($excludeClaimId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excludeClaimId;
        }
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Atomically submit a new ownership claim with full eligibility, duplicate,
     * related_lost_report_id ownership, evidence upload, status transition, and notifications.
     *
     * @return array{ok: bool, claim_id: ?int, error: ?string}
     */
    public static function submit(
        int $reportId,
        int $claimantId,
        string $message,
        ?int $relatedLostReportId = null,
        ?array $evidenceFile = null
    ): array {
        $cleanMessage = trim($message);
        if (mb_strlen($cleanMessage, 'UTF-8') < 20) {
            return ['ok' => false, 'claim_id' => null, 'error' => 'Penjelasan bukti klaim minimal 20 karakter.'];
        }

        $db = Database::getConnection();
        $lock = self::rowLockClause($db);
        $storedEvidencePath = null;

        $db->beginTransaction();
        try {
            $repStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
            $repStmt->execute([$reportId]);
            $report = $repStmt->fetch();

            if (!$report || $report['report_type'] !== 'found') {
                $db->rollBack();
                return ['ok' => false, 'claim_id' => null, 'error' => 'Laporan barang temuan tidak ditemukan atau tidak valid.'];
            }

            if (!in_array($report['status'], ['published', 'claim_pending'], true)) {
                $db->rollBack();
                return ['ok' => false, 'claim_id' => null, 'error' => 'Laporan barang ini sudah tidak menerima pengajuan klaim.'];
            }

            if ((int)$report['user_id'] === $claimantId) {
                $db->rollBack();
                return ['ok' => false, 'claim_id' => null, 'error' => 'Anda tidak dapat mengklaim laporan yang Anda buat sendiri.'];
            }

            if (self::hasPendingClaim($reportId, $claimantId)) {
                $db->rollBack();
                return ['ok' => false, 'claim_id' => null, 'error' => 'Anda sudah memiliki pengajuan klaim yang sedang diproses untuk barang ini.'];
            }

            if ($relatedLostReportId !== null) {
                $lostStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
                $lostStmt->execute([$relatedLostReportId]);
                $lostReport = $lostStmt->fetch();

                if (
                    !$lostReport
                    || (int)$lostReport['user_id'] !== $claimantId
                    || $lostReport['report_type'] !== 'lost'
                    || !in_array($lostReport['status'], ['pending_review', 'published'], true)
                ) {
                    $db->rollBack();
                    return ['ok' => false, 'claim_id' => null, 'error' => 'Referensi laporan kehilangan tidak valid atau bukan milik Anda.'];
                }
            }

            $claimId = self::create([
                'report_id'              => $reportId,
                'claimant_id'            => $claimantId,
                'related_lost_report_id' => $relatedLostReportId,
                'claim_message'          => $cleanMessage,
            ]);

            if ($report['status'] === 'published') {
                $updRep = $db->prepare("UPDATE reports SET status = 'claim_pending', updated_at = NOW() WHERE id = ?");
                $updRep->execute([$reportId]);

                $claimant = User::findById($claimantId);
                $claimantName = $claimant['full_name'] ?? 'Pengguna #' . $claimantId;
                StatusHistory::log($reportId, $claimantId, 'published', 'claim_pending', 'Klaim baru diajukan oleh ' . $claimantName);
            }

            if ($evidenceFile !== null && (int)($evidenceFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $uploadRes = UploadStorage::storeClaimEvidence($claimId, $evidenceFile, true);
                $storedEvidencePath = $uploadRes['stored'];
                if (!empty($uploadRes['errors'])) {
                    $db->rollBack();
                    if ($storedEvidencePath !== null) {
                        UploadStorage::deleteStoredFile($storedEvidencePath);
                    }
                    return ['ok' => false, 'claim_id' => null, 'error' => $uploadRes['errors'][0]];
                }
            }

            Notification::createForUser(
                (int)$report['user_id'],
                'claim_submitted',
                'Pengajuan Klaim Baru',
                'Ada klaim baru pada laporan "' . $report['title'] . '".',
                '/item.php?id=' . $reportId,
                $reportId,
                $claimId
            );

            foreach (User::getActiveAdminIds() as $adminUserId) {
                if ($adminUserId === $claimantId) {
                    continue;
                }
                Notification::createForUser(
                    $adminUserId,
                    'claim_review_needed',
                    'Klaim Menunggu Verifikasi',
                    'Klaim #' . $claimId . ' untuk "' . $report['title'] . '" perlu ditinjau.',
                    '/admin/claim-review.php?id=' . $claimId,
                    $reportId,
                    $claimId
                );
            }

            $db->commit();
            return ['ok' => true, 'claim_id' => $claimId, 'error' => null];
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            if ($storedEvidencePath !== null) {
                UploadStorage::deleteStoredFile($storedEvidencePath);
            }
            error_log('[TitikTemu Claim Submit Error] ' . $e->getMessage());
            return ['ok' => false, 'claim_id' => null, 'error' => 'Gagal memproses pengajuan klaim. Silakan coba kembali.'];
        }
    }

    /**
     * Allow a claimant to cancel their own pending claim atomically.
     *
     * @return array{ok: bool, error: ?string}
     */
    public static function cancelByClaimant(int $claimId, int $claimantId): array
    {
        $db = Database::getConnection();
        $lock = self::rowLockClause($db);

        $db->beginTransaction();
        try {
            $claimStmt = $db->prepare("SELECT * FROM claims WHERE id = ? LIMIT 1{$lock}");
            $claimStmt->execute([$claimId]);
            $claim = $claimStmt->fetch();

            if (!$claim || (int)$claim['claimant_id'] !== $claimantId) {
                $db->rollBack();
                return ['ok' => false, 'error' => 'Klaim tidak ditemukan atau bukan milik Anda.'];
            }

            if ($claim['status'] !== 'pending') {
                $db->rollBack();
                return ['ok' => false, 'error' => 'Hanya klaim berstatus menunggu verifikasi yang dapat dibatalkan.'];
            }

            $updClaim = $db->prepare("UPDATE claims SET status = 'cancelled', reviewed_at = NOW() WHERE id = ?");
            $updClaim->execute([$claimId]);

            $reportId = (int)$claim['report_id'];
            $remaining = self::countPendingByReport($reportId);

            $repStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
            $repStmt->execute([$reportId]);
            $report = $repStmt->fetch();

            if ($remaining === 0 && $report && $report['status'] === 'claim_pending') {
                $updRep = $db->prepare("UPDATE reports SET status = 'published', updated_at = NOW() WHERE id = ?");
                $updRep->execute([$reportId]);
                StatusHistory::log($reportId, $claimantId, 'claim_pending', 'published', 'Klaim #' . $claimId . ' dibatalkan oleh pengaju. Laporan kembali dipublikasikan.');
            }

            if ($report) {
                Notification::createForUser(
                    (int)$report['user_id'],
                    'claim_cancelled',
                    'Klaim Dibatalkan Pengaju',
                    'Pengajuan klaim #' . $claimId . ' pada "' . $report['title'] . '" telah dibatalkan.',
                    '/item.php?id=' . $reportId,
                    $reportId,
                    $claimId
                );
            }

            $db->commit();
            return ['ok' => true, 'error' => null];
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('[TitikTemu Claim Cancel Error] ' . $e->getMessage());
            return ['ok' => false, 'error' => 'Gagal membatalkan klaim.'];
        }
    }

    /**
     * Approve claim inside a database transaction:
     * 1. Lock claim & target report, verify pending state.
     * 2. Update claim status to 'approved'.
     * 3. Mark report status as 'returned' (recording actual old_status).
     * 4. If related lost report exists & is owned by claimant, mark it as 'resolved'.
     * 5. Reject all other pending claims on the same report & notify competing claimants.
     * 6. Record status histories & notifications.
     */
    public static function approve(int $claimId, int $reviewerId, ?string $note = null): bool
    {
        $db = Database::getConnection();
        $lock = self::rowLockClause($db);
        $db->beginTransaction();

        try {
            $claimStmt = $db->prepare("SELECT * FROM claims WHERE id = ? LIMIT 1{$lock}");
            $claimStmt->execute([$claimId]);
            $claim = $claimStmt->fetch();
            if (!$claim || $claim['status'] !== 'pending') {
                $db->rollBack();
                return false;
            }

            $reportId = (int)$claim['report_id'];
            $repStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
            $repStmt->execute([$reportId]);
            $report = $repStmt->fetch();
            if (!$report || !in_array($report['status'], ['published', 'claim_pending'], true)) {
                $db->rollBack();
                return false;
            }

            $compStmt = $db->prepare("SELECT id, claimant_id FROM claims WHERE report_id = ? AND id != ? AND status = 'pending'{$lock}");
            $compStmt->execute([$reportId, $claimId]);
            $competingClaims = $compStmt->fetchAll();

            // 1. Update current claim
            $stmt = $db->prepare("UPDATE claims SET status = 'approved', reviewed_by = ?, review_note = ?, reviewed_at = NOW() WHERE id = ?");
            $stmt->execute([$reviewerId, $note, $claimId]);

            // 2. Update report status to 'returned'
            $oldReportStatus = (string)$report['status'];
            $stmt = $db->prepare("UPDATE reports SET status = 'returned', updated_at = NOW() WHERE id = ?");
            $stmt->execute([$reportId]);

            // 3. Update related lost report only if owned by claimant & active lost report
            if (!empty($claim['related_lost_report_id'])) {
                $lostId = (int)$claim['related_lost_report_id'];
                $lostStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
                $lostStmt->execute([$lostId]);
                $lostReport = $lostStmt->fetch();

                if (
                    $lostReport
                    && (int)$lostReport['user_id'] === (int)$claim['claimant_id']
                    && $lostReport['report_type'] === 'lost'
                    && in_array($lostReport['status'], ['pending_review', 'published'], true)
                ) {
                    $oldLostStatus = (string)$lostReport['status'];
                    $updLost = $db->prepare("UPDATE reports SET status = 'resolved', updated_at = NOW() WHERE id = ?");
                    $updLost->execute([$lostId]);

                    StatusHistory::log($lostId, $reviewerId, $oldLostStatus, 'resolved', 'Laporan barang hilang diselesaikan via persetujuan klaim #' . $claimId);
                }
            }

            // 4. Reject other pending claims for this report
            if (!empty($competingClaims)) {
                $rejStmt = $db->prepare("UPDATE claims SET status = 'rejected', reviewed_by = ?, review_note = 'Klaim lain telah diverifikasi dan disetujui untuk barang ini.', reviewed_at = NOW() WHERE report_id = ? AND id != ? AND status = 'pending'");
                $rejStmt->execute([$reviewerId, $reportId, $claimId]);
            }

            // 5. Log status history with actual old_status
            $cleanNote = $note !== null ? trim($note) : '';
            StatusHistory::log(
                $reportId,
                $reviewerId,
                $oldReportStatus,
                'returned',
                'Klaim #' . $claimId . ' disetujui oleh admin.' . ($cleanNote !== '' ? " Catatan: {$cleanNote}" : '')
            );

            // 6. Notifications
            Notification::createForUser(
                (int)$claim['claimant_id'],
                'claim_approved',
                'Klaim Disetujui',
                'Klaim Anda untuk "' . $report['title'] . '" telah disetujui administrator.',
                '/claims.php',
                $reportId,
                $claimId
            );

            if ((int)$report['user_id'] !== $reviewerId) {
                Notification::createForUser(
                    (int)$report['user_id'],
                    'report_returned',
                    'Barang Berhasil Dikembalikan',
                    'Klaim pada laporan "' . $report['title'] . '" telah disetujui dan status barang kini Sudah Dikembalikan.',
                    '/item.php?id=' . $reportId,
                    $reportId,
                    $claimId
                );
            }

            foreach ($competingClaims as $comp) {
                Notification::createForUser(
                    (int)$comp['claimant_id'],
                    'claim_rejected',
                    'Klaim Tidak Disetujui',
                    'Klaim lain telah disetujui untuk barang "' . $report['title'] . '".',
                    '/claims.php',
                    $reportId,
                    (int)$comp['id']
                );
            }

            $db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('[TitikTemu Claim Approve Error] ' . $e->getMessage());
            return false;
        }
    }

    public static function reject(int $claimId, int $reviewerId, ?string $note = null): bool
    {
        $db = Database::getConnection();
        $lock = self::rowLockClause($db);
        $cleanNote = ($note !== null && trim($note) !== '')
            ? trim($note)
            : 'Klaim ditolak oleh administrator.';

        $db->beginTransaction();

        try {
            $claimStmt = $db->prepare("SELECT * FROM claims WHERE id = ? LIMIT 1{$lock}");
            $claimStmt->execute([$claimId]);
            $claim = $claimStmt->fetch();
            if (!$claim || $claim['status'] !== 'pending') {
                $db->rollBack();
                return false;
            }

            $reportId = (int)$claim['report_id'];
            $repStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
            $repStmt->execute([$reportId]);
            $report = $repStmt->fetch();
            if (!$report) {
                $db->rollBack();
                return false;
            }

            // Update claim to rejected
            $stmt = $db->prepare("UPDATE claims SET status = 'rejected', reviewed_by = ?, review_note = ?, reviewed_at = NOW() WHERE id = ?");
            $stmt->execute([$reviewerId, $cleanNote, $claimId]);

            // Check if there are other pending claims for this report
            $remaining = self::countPendingByReport($reportId);

            if ($remaining === 0 && $report['status'] === 'claim_pending') {
                $updRep = $db->prepare("UPDATE reports SET status = 'published', updated_at = NOW() WHERE id = ?");
                $updRep->execute([$reportId]);

                StatusHistory::log($reportId, $reviewerId, 'claim_pending', 'published', 'Klaim #' . $claimId . ' ditolak. Laporan kembali dipublikasikan.');
            }

            Notification::createForUser(
                (int)$claim['claimant_id'],
                'claim_rejected',
                'Klaim Ditolak',
                'Klaim Anda pada "' . $report['title'] . '" ditolak: ' . $cleanNote,
                '/claims.php',
                $reportId,
                $claimId
            );

            $db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('[TitikTemu Claim Reject Error] ' . $e->getMessage());
            return false;
        }
    }
}
