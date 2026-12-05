<?php

namespace App\Models;

use App\Core\Database;
use App\Core\UploadStorage;
use PDO;

class Claim
{
    private static bool $schemaRetriedOnce = false;

    private static function rowLockClause(PDO $db): string
    {
        return $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    }

    private static function logInternalError(string $context, \Throwable $e): void
    {
        $line = '[' . date('Y-m-d H:i:s') . '] [' . $context . '] ' . $e->getMessage();
        error_log($line);
        $logDir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }
        if (is_dir($logDir) && is_writable($logDir)) {
            @file_put_contents($logDir . '/app.log', $line . PHP_EOL, FILE_APPEND);
        }
    }

    private static function shouldHealAndRetrySchema(\Throwable $e, PDO $db): bool
    {
        if (self::$schemaRetriedOnce || !($e instanceof \PDOException)) {
            return false;
        }
        if (!preg_match('/interaction_type|handover_pending|reporter_confirmed_at|claimant_confirmed_at|42S22|1054|1265|Data truncated/i', $e->getMessage())) {
            return false;
        }
        Database::ensureP2PSchema($db);
        self::$schemaRetriedOnce = true;
        return true;
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT c.*,
                    u.full_name as claimant_name, u.email as claimant_email, u.phone as claimant_phone,
                    r.user_id as reporter_id, r.title as report_title, r.reference_code,
                    r.report_type, r.status as report_status, r.event_date,
                    r.private_details as report_private_details,
                    rep_u.full_name as reporter_name, rep_u.email as reporter_email, rep_u.phone as reporter_phone,
                    rev.full_name as reviewer_name
             FROM claims c
             JOIN users u ON u.id = c.claimant_id
             JOIN reports r ON r.id = c.report_id
             JOIN users rep_u ON rep_u.id = r.user_id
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
            "SELECT c.*,
                    u.full_name as claimant_name, u.email as claimant_email, u.phone as claimant_phone,
                    (SELECT file_path FROM claim_evidences WHERE claim_id = c.id ORDER BY id ASC LIMIT 1) as evidence_path,
                    (SELECT original_name FROM claim_evidences WHERE claim_id = c.id ORDER BY id ASC LIMIT 1) as evidence_name,
                    (SELECT mime_type FROM claim_evidences WHERE claim_id = c.id ORDER BY id ASC LIMIT 1) as evidence_mime
             FROM claims c
             JOIN users u ON u.id = c.claimant_id
             WHERE c.report_id = ?
             ORDER BY c.created_at DESC, c.id DESC"
        );
        $stmt->execute([$reportId]);
        return $stmt->fetchAll();
    }

    public static function getByClaimantId(int $claimantId): array
    {
        $stmt = Database::getConnection()->prepare(
            "SELECT c.*,
                    r.user_id as reporter_id, r.title as report_title, r.reference_code,
                    r.report_type, r.status as report_status, r.event_date,
                    rep_u.full_name as reporter_name, rep_u.email as reporter_email, rep_u.phone as reporter_phone,
                    cat.name as category_name, loc.name as location_name, loc.building as location_building,
                    (SELECT image_path FROM report_images WHERE report_id = r.id ORDER BY sort_order ASC, id ASC LIMIT 1) as report_image,
                    (SELECT file_path FROM claim_evidences WHERE claim_id = c.id ORDER BY id ASC LIMIT 1) as evidence_path,
                    (SELECT original_name FROM claim_evidences WHERE claim_id = c.id ORDER BY id ASC LIMIT 1) as evidence_name,
                    (SELECT mime_type FROM claim_evidences WHERE claim_id = c.id ORDER BY id ASC LIMIT 1) as evidence_mime
             FROM claims c
             JOIN reports r ON r.id = c.report_id
             JOIN users rep_u ON rep_u.id = r.user_id
             JOIN categories cat ON cat.id = r.category_id
             JOIN locations loc ON loc.id = r.location_id
             WHERE c.claimant_id = ?
             ORDER BY c.created_at DESC, c.id DESC"
        );
        $stmt->execute([$claimantId]);
        return $stmt->fetchAll();
    }

    /**
     * Fetch incoming claims (on found reports) & found offers (on lost reports) received by a reporter.
     */
    public static function getIncomingForReporter(int $reporterId): array
    {
        $stmt = Database::getConnection()->prepare(
            "SELECT c.*,
                    r.title as report_title, r.reference_code, r.report_type, r.status as report_status, r.event_date,
                    u.full_name as claimant_name, u.email as claimant_email, u.phone as claimant_phone,
                    cat.name as category_name, loc.name as location_name, loc.building as location_building,
                    (SELECT image_path FROM report_images WHERE report_id = r.id ORDER BY sort_order ASC, id ASC LIMIT 1) as report_image,
                    (SELECT file_path FROM claim_evidences WHERE claim_id = c.id ORDER BY id ASC LIMIT 1) as evidence_path,
                    (SELECT original_name FROM claim_evidences WHERE claim_id = c.id ORDER BY id ASC LIMIT 1) as evidence_name,
                    (SELECT mime_type FROM claim_evidences WHERE claim_id = c.id ORDER BY id ASC LIMIT 1) as evidence_mime
             FROM claims c
             JOIN reports r ON r.id = c.report_id
             JOIN users u ON u.id = c.claimant_id
             JOIN categories cat ON cat.id = r.category_id
             JOIN locations loc ON loc.id = r.location_id
             WHERE r.user_id = ?
             ORDER BY c.created_at DESC, c.id DESC"
        );
        $stmt->execute([$reporterId]);
        return $stmt->fetchAll();
    }

    public static function getAll(?string $status = null): array
    {
        $sql = 'SELECT c.*,
                       u.full_name as claimant_name, u.email as claimant_email,
                       r.title as report_title, r.reference_code, r.report_type,
                       rep_u.full_name as reporter_name
                FROM claims c
                JOIN users u ON u.id = c.claimant_id
                JOIN reports r ON r.id = c.report_id
                JOIN users rep_u ON rep_u.id = r.user_id';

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

    /**
     * Paginated & searchable claims/handover list for admin panel.
     *
     * @return array{items: array<int, array<string, mixed>>, total: int, page: int, per_page: int, total_pages: int}
     */
    public static function paginate(?string $status = null, ?string $q = null, int $page = 1, int $perPage = 10): array
    {
        $db = Database::getConnection();
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $conditions = [];
        $params = [];

        if ($status !== null && $status !== '') {
            $conditions[] = 'c.status = ?';
            $params[] = $status;
        }

        if ($q !== null && trim($q) !== '') {
            $term = '%' . mb_strtolower(trim($q), 'UTF-8') . '%';
            $conditions[] = '(LOWER(r.title) LIKE ? OR LOWER(r.reference_code) LIKE ? OR LOWER(u.full_name) LIKE ? OR LOWER(u.email) LIKE ? OR LOWER(rep_u.full_name) LIKE ?)';
            array_push($params, $term, $term, $term, $term, $term);
        }

        $whereSql = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $countStmt = $db->prepare(
            "SELECT COUNT(*)
             FROM claims c
             JOIN users u ON u.id = c.claimant_id
             JOIN reports r ON r.id = c.report_id
             JOIN users rep_u ON rep_u.id = r.user_id
             {$whereSql}"
        );
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $stmt = $db->prepare(
            "SELECT c.*,
                    u.full_name as claimant_name, u.email as claimant_email,
                    r.title as report_title, r.reference_code, r.report_type,
                    rep_u.full_name as reporter_name
             FROM claims c
             JOIN users u ON u.id = c.claimant_id
             JOIN reports r ON r.id = c.report_id
             JOIN users rep_u ON rep_u.id = r.user_id
             {$whereSql}
             ORDER BY c.created_at DESC, c.id DESC
             LIMIT ? OFFSET ?"
        );
        $i = 1;
        foreach ($params as $val) {
            $stmt->bindValue($i++, $val);
        }
        $stmt->bindValue($i++, $perPage, PDO::PARAM_INT);
        $stmt->bindValue($i, $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items'       => $stmt->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, (int)ceil($total / $perPage)),
        ];
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $interactionType = ($data['interaction_type'] ?? 'claim') === 'found_offer' ? 'found_offer' : 'claim';
        $stmt = $db->prepare(
            "INSERT INTO claims (report_id, claimant_id, interaction_type, related_lost_report_id, claim_message, status, created_at)
             VALUES (?, ?, ?, ?, ?, 'pending', NOW())"
        );
        $stmt->execute([
            $data['report_id'],
            $data['claimant_id'],
            $interactionType,
            $data['related_lost_report_id'] ?? null,
            $data['claim_message'],
        ]);
        return (int)$db->lastInsertId();
    }

    public static function hasPendingClaim(int $reportId, int $claimantId): bool
    {
        $stmt = Database::getConnection()->prepare(
            "SELECT COUNT(*) FROM claims WHERE report_id = ? AND claimant_id = ? AND status IN ('pending', 'handover_pending')"
        );
        $stmt->execute([$reportId, $claimantId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function countPending(): int
    {
        return (int)Database::getConnection()->query(
            "SELECT COUNT(*) FROM claims WHERE status IN ('pending', 'handover_pending')"
        )->fetchColumn();
    }

    public static function countPendingByReport(int $reportId, ?int $excludeClaimId = null): int
    {
        $sql = "SELECT COUNT(*) FROM claims WHERE report_id = ? AND status IN ('pending', 'handover_pending')";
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
     * Submit an ownership claim on an active FOUND report.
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
        return self::submitInteraction('claim', $reportId, $claimantId, $message, $relatedLostReportId, $evidenceFile);
    }

    /**
     * Submit a finder offer ("Saya Menemukan Barang Ini") on an active LOST report.
     *
     * @return array{ok: bool, claim_id: ?int, error: ?string}
     */
    public static function submitFoundOffer(
        int $reportId,
        int $finderId,
        string $message,
        ?int $relatedFoundReportId = null,
        ?array $evidenceFile = null
    ): array {
        return self::submitInteraction('found_offer', $reportId, $finderId, $message, $relatedFoundReportId, $evidenceFile);
    }

    /**
     * Shared atomic handler for both ownership claims (on found items) and finder offers (on lost items).
     *
     * @return array{ok: bool, claim_id: ?int, error: ?string}
     */
    private static function submitInteraction(
        string $interactionType,
        int $reportId,
        int $actorId,
        string $message,
        ?int $relatedReportId = null,
        ?array $evidenceFile = null
    ): array {
        $isFoundOffer = ($interactionType === 'found_offer');
        $cleanMessage = trim($message);
        if (mb_strlen($cleanMessage, 'UTF-8') < 20) {
            return [
                'ok'       => false,
                'claim_id' => null,
                'error'    => $isFoundOffer
                    ? 'Penjelasan lokasi dan kondisi temuan minimal 20 karakter.'
                    : 'Penjelasan bukti klaim minimal 20 karakter.',
            ];
        }

        $expectedTargetType = $isFoundOffer ? 'lost' : 'found';
        $expectedRelatedType = $isFoundOffer ? 'found' : 'lost';

        $db = Database::getConnection();
        $lock = self::rowLockClause($db);
        $storedEvidencePath = null;

        $db->beginTransaction();
        try {
            $repStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
            $repStmt->execute([$reportId]);
            $report = $repStmt->fetch();

            if (!$report || $report['report_type'] !== $expectedTargetType) {
                $db->rollBack();
                return [
                    'ok'       => false,
                    'claim_id' => null,
                    'error'    => $isFoundOffer
                        ? 'Laporan barang hilang tidak ditemukan atau tidak valid.'
                        : 'Laporan barang temuan tidak ditemukan atau tidak valid.',
                ];
            }

            if (!in_array($report['status'], ['published', 'claim_pending'], true)) {
                $db->rollBack();
                return ['ok' => false, 'claim_id' => null, 'error' => 'Laporan barang ini sudah tidak menerima pengajuan serah terima.'];
            }

            if ((int)$report['user_id'] === $actorId) {
                $db->rollBack();
                return [
                    'ok'       => false,
                    'claim_id' => null,
                    'error'    => $isFoundOffer
                        ? 'Anda tidak dapat mengajukan penemuan untuk laporan yang Anda buat sendiri.'
                        : 'Anda tidak dapat mengklaim laporan yang Anda buat sendiri.',
                ];
            }

            if (self::hasPendingClaim($reportId, $actorId)) {
                $db->rollBack();
                return ['ok' => false, 'claim_id' => null, 'error' => 'Anda sudah memiliki pengajuan yang sedang diproses untuk laporan ini.'];
            }

            if ($relatedReportId !== null) {
                $relStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
                $relStmt->execute([$relatedReportId]);
                $relReport = $relStmt->fetch();

                if (
                    !$relReport
                    || (int)$relReport['user_id'] !== $actorId
                    || $relReport['report_type'] !== $expectedRelatedType
                    || !in_array($relReport['status'], ['pending_review', 'published'], true)
                ) {
                    $db->rollBack();
                    return ['ok' => false, 'claim_id' => null, 'error' => 'Referensi laporan terkait tidak valid atau bukan milik Anda.'];
                }
            }

            $claimId = self::create([
                'report_id'              => $reportId,
                'claimant_id'            => $actorId,
                'interaction_type'       => $interactionType,
                'related_lost_report_id' => $relatedReportId,
                'claim_message'          => $cleanMessage,
            ]);

            $actor = User::findById($actorId);
            $actorName = $actor['full_name'] ?? 'Mahasiswa #' . $actorId;

            if ($report['status'] === 'published') {
                $updRep = $db->prepare("UPDATE reports SET status = 'claim_pending', updated_at = NOW() WHERE id = ?");
                $updRep->execute([$reportId]);

                $histNote = $isFoundOffer
                    ? 'Penawaran pengembalian barang diajukan oleh penemu (' . $actorName . ')'
                    : 'Klaim baru diajukan oleh ' . $actorName;
                StatusHistory::log($reportId, $actorId, 'published', 'claim_pending', $histNote);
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
                $isFoundOffer ? 'found_offer_submitted' : 'claim_submitted',
                $isFoundOffer ? 'Penawaran Penemuan Barang' : 'Pengajuan Klaim Baru',
                $isFoundOffer
                    ? $actorName . ' mengaku menemukan "' . $report['title'] . '". Tinjau dan setujui untuk serah terima langsung.'
                    : $actorName . ' mengajukan klaim pada "' . $report['title'] . '". Tinjau ciri dan setujui atau tolak.',
                '/item.php?id=' . $reportId . '#serah-terima',
                $reportId,
                $claimId
            );

            foreach (User::getActiveAdminIds() as $adminUserId) {
                if ($adminUserId === $actorId || $adminUserId === (int)$report['user_id']) {
                    continue;
                }
                Notification::createForUser(
                    $adminUserId,
                    'claim_review_needed',
                    $isFoundOffer ? 'Aktivitas Penemuan Barang Hilang' : 'Klaim Kepemilikan Masuk',
                    'Pengajuan #' . $claimId . ' untuk "' . $report['title'] . '" sedang ditinjau pelapor.',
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
            self::logInternalError('TitikTemu Claim Submit Error', $e);

            if (self::shouldHealAndRetrySchema($e, $db)) {
                try {
                    return self::submitInteraction($interactionType, $reportId, $actorId, $message, $relatedReportId, $evidenceFile);
                } finally {
                    self::$schemaRetriedOnce = false;
                }
            }

            return ['ok' => false, 'claim_id' => null, 'error' => 'Gagal memproses pengajuan. Silakan coba kembali.'];
        }
    }

    /**
     * Allow claimant/finder to cancel their own pending request atomically.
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
                return ['ok' => false, 'error' => 'Pengajuan tidak ditemukan atau bukan milik Anda.'];
            }

            if ($claim['status'] !== 'pending') {
                $db->rollBack();
                return ['ok' => false, 'error' => 'Hanya pengajuan yang masih menunggu tanggapan yang dapat dibatalkan di tahap ini.'];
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
                StatusHistory::log($reportId, $claimantId, 'claim_pending', 'published', 'Pengajuan #' . $claimId . ' dibatalkan oleh pengaju. Laporan kembali dipublikasikan.');
            }

            if ($report) {
                Notification::createForUser(
                    (int)$report['user_id'],
                    'claim_cancelled',
                    'Pengajuan Dibatalkan',
                    'Pengajuan #' . $claimId . ' pada "' . $report['title'] . '" dibatalkan oleh pengaju.',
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
            return ['ok' => false, 'error' => 'Gagal membatalkan pengajuan.'];
        }
    }

    /**
     * Step 1 (Reporter Accept): Reporter accepts an applicant's request to proceed with direct student handover.
     *
     * @return array{ok: bool, error: ?string}
     */
    public static function reporterAccept(int $claimId, int $reporterId, ?string $note = null): array
    {
        $db = Database::getConnection();
        $lock = self::rowLockClause($db);
        $cleanNote = $note !== null && trim($note) !== '' ? trim($note) : null;

        $db->beginTransaction();
        try {
            $claimStmt = $db->prepare("SELECT * FROM claims WHERE id = ? LIMIT 1{$lock}");
            $claimStmt->execute([$claimId]);
            $claim = $claimStmt->fetch();
            if (!$claim || $claim['status'] !== 'pending') {
                $db->rollBack();
                return ['ok' => false, 'error' => 'Pengajuan tidak ditemukan atau tidak lagi berstatus menunggu tanggapan.'];
            }

            $reportId = (int)$claim['report_id'];
            $repStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
            $repStmt->execute([$reportId]);
            $report = $repStmt->fetch();
            if (!$report || (int)$report['user_id'] !== $reporterId) {
                $db->rollBack();
                return ['ok' => false, 'error' => 'Hanya pembuat laporan yang dapat menyetujui pengajuan ini.'];
            }

            $upd = $db->prepare(
                "UPDATE claims SET status = 'handover_pending', reviewed_by = ?, review_note = ?, reviewed_at = NOW() WHERE id = ?"
            );
            $upd->execute([$reporterId, $cleanNote, $claimId]);

            StatusHistory::log(
                $reportId,
                $reporterId,
                (string)$report['status'],
                (string)$report['status'],
                'Pelapor menyetujui pengajuan #' . $claimId . ' untuk serah terima langsung antar mahasiswa.'
            );

            Notification::createForUser(
                (int)$claim['claimant_id'],
                'handover_ready',
                'Pengajuan Disetujui — Siap Serah Terima',
                'Pelapor menyetujui pengajuan #' . $claimId . ' untuk "' . $report['title'] . '". Koordinasikan pertemuan langsung di kampus lalu konfirmasi serah terima.',
                '/item.php?id=' . $reportId . '#serah-terima',
                $reportId,
                $claimId
            );

            $db->commit();
            return ['ok' => true, 'error' => null];
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            self::logInternalError('TitikTemu Reporter Accept Error', $e);
            if (self::shouldHealAndRetrySchema($e, $db)) {
                try {
                    return self::reporterAccept($claimId, $reporterId, $note);
                } finally {
                    self::$schemaRetriedOnce = false;
                }
            }
            return ['ok' => false, 'error' => 'Gagal memproses persetujuan serah terima.'];
        }
    }

    /**
     * Step 1 (Reporter Decline): Reporter rejects a pending request directly.
     *
     * @return array{ok: bool, error: ?string}
     */
    public static function reporterDecline(int $claimId, int $reporterId, ?string $note = null): array
    {
        $db = Database::getConnection();
        $lock = self::rowLockClause($db);
        $cleanNote = ($note !== null && trim($note) !== '')
            ? trim($note)
            : 'Ciri khusus atau keterangan belum sesuai menurut pelapor.';

        $db->beginTransaction();
        try {
            $claimStmt = $db->prepare("SELECT * FROM claims WHERE id = ? LIMIT 1{$lock}");
            $claimStmt->execute([$claimId]);
            $claim = $claimStmt->fetch();
            if (!$claim || $claim['status'] !== 'pending') {
                $db->rollBack();
                return ['ok' => false, 'error' => 'Pengajuan tidak ditemukan atau tidak sedang menunggu tanggapan.'];
            }

            $reportId = (int)$claim['report_id'];
            $repStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
            $repStmt->execute([$reportId]);
            $report = $repStmt->fetch();
            if (!$report || (int)$report['user_id'] !== $reporterId) {
                $db->rollBack();
                return ['ok' => false, 'error' => 'Hanya pembuat laporan yang dapat menolak pengajuan ini.'];
            }

            self::declineOrRevertTransaction(
                $db,
                $claim,
                $report,
                $reporterId,
                $cleanNote,
                'Pengajuan #' . $claimId . ' ditolak oleh pelapor.',
                (int)$claim['claimant_id'],
                'Pengajuan Ditolak Pelapor',
                'Pengajuan #' . $claimId . ' pada "' . $report['title'] . '" ditolak pelapor: ' . $cleanNote
            );

            $db->commit();
            return ['ok' => true, 'error' => null];
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('[TitikTemu Reporter Decline Error] ' . $e->getMessage());
            return ['ok' => false, 'error' => 'Gagal menolak pengajuan.'];
        }
    }

    /**
     * Step 2 (Mutual P2P Handover Accept): Either Pelapor or Pemohon/Penemu confirms handover verified.
     * Completes automatically once both sides have confirmed.
     *
     * @return array{ok: bool, completed: bool, error: ?string}
     */
    public static function confirmHandover(int $claimId, int $actorId, ?string $note = null): array
    {
        $db = Database::getConnection();
        $lock = self::rowLockClause($db);

        $db->beginTransaction();
        try {
            $claimStmt = $db->prepare("SELECT * FROM claims WHERE id = ? LIMIT 1{$lock}");
            $claimStmt->execute([$claimId]);
            $claim = $claimStmt->fetch();
            if (!$claim || $claim['status'] !== 'handover_pending') {
                $db->rollBack();
                return ['ok' => false, 'completed' => false, 'error' => 'Serah terima belum berada pada tahap verifikasi.'];
            }

            $reportId = (int)$claim['report_id'];
            $repStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
            $repStmt->execute([$reportId]);
            $report = $repStmt->fetch();
            if (!$report) {
                $db->rollBack();
                return ['ok' => false, 'completed' => false, 'error' => 'Laporan terkait tidak ditemukan.'];
            }

            $isReporter = (int)$report['user_id'] === $actorId;
            $isClaimant = (int)$claim['claimant_id'] === $actorId;
            if (!$isReporter && !$isClaimant) {
                $db->rollBack();
                return ['ok' => false, 'completed' => false, 'error' => 'Anda bukan pihak yang terlibat dalam serah terima ini.'];
            }

            if ($isReporter && empty($claim['reporter_confirmed_at'])) {
                $db->prepare('UPDATE claims SET reporter_confirmed_at = NOW() WHERE id = ?')->execute([$claimId]);
            } elseif ($isClaimant && empty($claim['claimant_confirmed_at'])) {
                $db->prepare('UPDATE claims SET claimant_confirmed_at = NOW() WHERE id = ?')->execute([$claimId]);
            }

            $freshStmt = $db->prepare("SELECT * FROM claims WHERE id = ? LIMIT 1{$lock}");
            $freshStmt->execute([$claimId]);
            $freshClaim = $freshStmt->fetch();

            $bothConfirmed = !empty($freshClaim['reporter_confirmed_at']) && !empty($freshClaim['claimant_confirmed_at']);
            if ($bothConfirmed) {
                $cleanNote = ($note !== null && trim($note) !== '')
                    ? trim($note)
                    : 'Serah terima terverifikasi langsung antara pelapor dan mahasiswa.';
                self::completeHandoverTransaction(
                    $db,
                    $freshClaim,
                    $report,
                    $actorId,
                    'Serah terima #' . $claimId . ' telah diverifikasi oleh kedua belah pihak (antar mahasiswa).',
                    $cleanNote,
                    $actorId
                );
                $db->commit();
                return ['ok' => true, 'completed' => true, 'error' => null];
            }

            $otherUserId = $isReporter ? (int)$claim['claimant_id'] : (int)$report['user_id'];
            $actorRoleLabel = $isReporter ? 'Pelapor' : (($claim['interaction_type'] ?? 'claim') === 'found_offer' ? 'Penemu' : 'Pemohon');
            Notification::createForUser(
                $otherUserId,
                'handover_partner_confirmed',
                'Menunggu Konfirmasi Serah Terima Anda',
                $actorRoleLabel . ' telah menekan Terima (Verifikasi Serah Terima) untuk "' . $report['title'] . '". Silakan klik Accept atau Decline untuk menyelesaikan.',
                '/item.php?id=' . $reportId . '#serah-terima',
                $reportId,
                $claimId
            );

            $db->commit();
            return ['ok' => true, 'completed' => false, 'error' => null];
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            self::logInternalError('TitikTemu Confirm Handover Error', $e);
            if (self::shouldHealAndRetrySchema($e, $db)) {
                try {
                    return self::confirmHandover($claimId, $actorId, $note);
                } finally {
                    self::$schemaRetriedOnce = false;
                }
            }
            return ['ok' => false, 'completed' => false, 'error' => 'Gagal mencatat konfirmasi serah terima.'];
        }
    }

    /**
     * Step 2 (P2P Handover Decline): Either Pelapor or Pemohon/Penemu declines/aborts handover verification.
     *
     * @return array{ok: bool, error: ?string}
     */
    public static function declineHandover(int $claimId, int $actorId, ?string $note = null): array
    {
        $db = Database::getConnection();
        $lock = self::rowLockClause($db);

        $db->beginTransaction();
        try {
            $claimStmt = $db->prepare("SELECT * FROM claims WHERE id = ? LIMIT 1{$lock}");
            $claimStmt->execute([$claimId]);
            $claim = $claimStmt->fetch();
            if (!$claim || $claim['status'] !== 'handover_pending') {
                $db->rollBack();
                return ['ok' => false, 'error' => 'Tidak ada sesi serah terima aktif untuk ditolak.'];
            }

            $reportId = (int)$claim['report_id'];
            $repStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
            $repStmt->execute([$reportId]);
            $report = $repStmt->fetch();
            if (!$report) {
                $db->rollBack();
                return ['ok' => false, 'error' => 'Laporan terkait tidak ditemukan.'];
            }

            $isReporter = (int)$report['user_id'] === $actorId;
            $isClaimant = (int)$claim['claimant_id'] === $actorId;
            if (!$isReporter && !$isClaimant) {
                $db->rollBack();
                return ['ok' => false, 'error' => 'Anda bukan pihak yang terlibat dalam serah terima ini.'];
            }

            $actorLabel = $isReporter ? 'pelapor' : 'pemohon/penemu';
            $cleanNote = ($note !== null && trim($note) !== '')
                ? trim($note)
                : 'Verifikasi serah terima ditolak oleh ' . $actorLabel . ' (barang belum cocok / batal bertemu).';

            $otherUserId = $isReporter ? (int)$claim['claimant_id'] : (int)$report['user_id'];
            self::declineOrRevertTransaction(
                $db,
                $claim,
                $report,
                $actorId,
                $cleanNote,
                'Verifikasi serah terima #' . $claimId . ' ditolak oleh ' . $actorLabel . '.',
                $otherUserId,
                'Verifikasi Serah Terima Ditolak',
                'Serah terima untuk "' . $report['title'] . '" dibatalkan/ditolak oleh ' . $actorLabel . ': ' . $cleanNote
            );

            $db->commit();
            return ['ok' => true, 'error' => null];
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('[TitikTemu Decline Handover Error] ' . $e->getMessage());
            return ['ok' => false, 'error' => 'Gagal menolak verifikasi serah terima.'];
        }
    }

    /**
     * Admin optional moderation override approval (works cleanly on both pending and handover_pending).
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
            if (!$claim || !in_array($claim['status'], ['pending', 'handover_pending'], true)) {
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

            $cleanNote = $note !== null ? trim($note) : '';
            self::completeHandoverTransaction(
                $db,
                $claim,
                $report,
                $reviewerId,
                'Serah terima #' . $claimId . ' disetujui.' . ($cleanNote !== '' ? " Catatan: {$cleanNote}" : ''),
                $cleanNote !== '' ? $cleanNote : null,
                $reviewerId
            );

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

    /**
     * Admin optional moderation override rejection.
     */
    public static function reject(int $claimId, int $reviewerId, ?string $note = null): bool
    {
        $db = Database::getConnection();
        $lock = self::rowLockClause($db);
        $cleanNote = ($note !== null && trim($note) !== '')
            ? trim($note)
            : 'Klaim ditolak setelah peninjauan.';

        $db->beginTransaction();
        try {
            $claimStmt = $db->prepare("SELECT * FROM claims WHERE id = ? LIMIT 1{$lock}");
            $claimStmt->execute([$claimId]);
            $claim = $claimStmt->fetch();
            if (!$claim || !in_array($claim['status'], ['pending', 'handover_pending'], true)) {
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

            self::declineOrRevertTransaction(
                $db,
                $claim,
                $report,
                $reviewerId,
                $cleanNote,
                'Pengajuan #' . $claimId . ' ditolak. Laporan kembali dipublikasikan.',
                (int)$claim['claimant_id'],
                'Pengajuan Ditolak',
                'Pengajuan Anda pada "' . $report['title'] . '" ditolak: ' . $cleanNote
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

    private static function completeHandoverTransaction(
        PDO $db,
        array $claim,
        array $report,
        int $actorId,
        string $historyNote,
        ?string $reviewNote = null,
        ?int $reviewerId = null
    ): void {
        $lock = self::rowLockClause($db);
        $claimId = (int)$claim['id'];
        $reportId = (int)$report['id'];

        $compStmt = $db->prepare(
            "SELECT id, claimant_id FROM claims WHERE report_id = ? AND id != ? AND status IN ('pending', 'handover_pending'){$lock}"
        );
        $compStmt->execute([$reportId, $claimId]);
        $competingClaims = $compStmt->fetchAll();

        $db->prepare(
            "UPDATE claims
             SET status = 'approved',
                 reporter_confirmed_at = COALESCE(reporter_confirmed_at, NOW()),
                 claimant_confirmed_at = COALESCE(claimant_confirmed_at, NOW()),
                 reviewed_by = ?,
                 review_note = COALESCE(?, review_note),
                 reviewed_at = NOW()
             WHERE id = ?"
        )->execute([$reviewerId ?? $actorId, $reviewNote, $claimId]);

        $oldReportStatus = (string)$report['status'];
        $finalReportStatus = ($report['report_type'] ?? 'found') === 'lost' ? 'resolved' : 'returned';
        $db->prepare('UPDATE reports SET status = ?, updated_at = NOW() WHERE id = ?')->execute([$finalReportStatus, $reportId]);

        if (!empty($claim['related_lost_report_id'])) {
            $linkedId = (int)$claim['related_lost_report_id'];
            $linkedStmt = $db->prepare("SELECT * FROM reports WHERE id = ? LIMIT 1{$lock}");
            $linkedStmt->execute([$linkedId]);
            $linkedReport = $linkedStmt->fetch();

            $expectedLinkedType = (($claim['interaction_type'] ?? 'claim') === 'found_offer') ? 'found' : 'lost';
            if (
                $linkedReport
                && (int)$linkedReport['user_id'] === (int)$claim['claimant_id']
                && $linkedReport['report_type'] === $expectedLinkedType
                && in_array($linkedReport['status'], ['pending_review', 'published'], true)
            ) {
                $oldLinkedStatus = (string)$linkedReport['status'];
                $finalLinkedStatus = $expectedLinkedType === 'lost' ? 'resolved' : 'returned';
                $db->prepare('UPDATE reports SET status = ?, updated_at = NOW() WHERE id = ?')->execute([$finalLinkedStatus, $linkedId]);
                StatusHistory::log($linkedId, $actorId, $oldLinkedStatus, $finalLinkedStatus, 'Laporan diselesaikan via serah terima #' . $claimId);
            }
        }

        if (!empty($competingClaims)) {
            $db->prepare(
                "UPDATE claims SET status = 'rejected', reviewed_by = ?, review_note = 'Serah terima lain telah diselesaikan untuk barang ini.', reviewed_at = NOW()
                 WHERE report_id = ? AND id != ? AND status IN ('pending', 'handover_pending')"
            )->execute([$reviewerId ?? $actorId, $reportId, $claimId]);
        }

        StatusHistory::log($reportId, $actorId, $oldReportStatus, $finalReportStatus, $historyNote);

        Notification::createForUser(
            (int)$claim['claimant_id'],
            'claim_approved',
            'Serah Terima Selesai & Terverifikasi',
            'Serah terima untuk "' . $report['title'] . '" telah selesai dan diverifikasi.',
            '/claims.php',
            $reportId,
            $claimId
        );

        if ((int)$report['user_id'] !== $actorId) {
            Notification::createForUser(
                (int)$report['user_id'],
                'report_returned',
                'Serah Terima Selesai',
                'Serah terima laporan "' . $report['title'] . '" telah terverifikasi selesai.',
                '/item.php?id=' . $reportId,
                $reportId,
                $claimId
            );
        }

        foreach ($competingClaims as $comp) {
            Notification::createForUser(
                (int)$comp['claimant_id'],
                'claim_rejected',
                'Pengajuan Ditutup',
                'Barang "' . $report['title'] . '" telah selesai diserahterimakan kepada pihak lain.',
                '/claims.php',
                $reportId,
                (int)$comp['id']
            );
        }
    }

    private static function declineOrRevertTransaction(
        PDO $db,
        array $claim,
        array $report,
        int $actorId,
        string $reviewNote,
        string $historyNote,
        int $notifyUserId,
        string $notifyTitle,
        string $notifyMessage
    ): void {
        $claimId = (int)$claim['id'];
        $reportId = (int)$report['id'];

        $db->prepare(
            "UPDATE claims
             SET status = 'rejected',
                 reporter_confirmed_at = NULL,
                 claimant_confirmed_at = NULL,
                 reviewed_by = ?,
                 review_note = ?,
                 reviewed_at = NOW()
             WHERE id = ?"
        )->execute([$actorId, $reviewNote, $claimId]);

        $remaining = self::countPendingByReport($reportId);
        if ($remaining === 0 && $report['status'] === 'claim_pending') {
            $db->prepare("UPDATE reports SET status = 'published', updated_at = NOW() WHERE id = ?")->execute([$reportId]);
            StatusHistory::log($reportId, $actorId, 'claim_pending', 'published', $historyNote);
        }

        Notification::createForUser(
            $notifyUserId,
            'claim_rejected',
            $notifyTitle,
            $notifyMessage,
            '/item.php?id=' . $reportId,
            $reportId,
            $claimId
        );
    }
}
