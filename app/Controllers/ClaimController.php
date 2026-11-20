<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Claim;
use App\Models\ClaimEvidence;
use App\Models\Report;
use App\Models\StatusHistory;

class ClaimController
{
    public function showCreate(): void
    {
        Auth::requireAuth();

        $reportId = (int)Request::get('report_id', 0);
        $report = Report::findById($reportId, false);

        if (!$report || $report['report_type'] !== 'found') {
            Session::flash('error', 'Hanya laporan barang temuan yang dapat diajukan klaim.');
            redirect(url('/browse.php'));
        }

        // Cannot claim own found report
        if ($report['user_id'] == Auth::id()) {
            Session::flash('error', 'Anda tidak dapat mengajukan klaim atas barang yang Anda laporkan sendiri.');
            redirect(url('/item.php?id=' . $reportId));
        }

        if (Claim::hasPendingClaim($reportId, Auth::id())) {
            Session::flash('error', 'Anda sudah memiliki pengajuan klaim yang sedang diproses untuk barang ini.');
            redirect(url('/item.php?id=' . $reportId));
        }

        // Fetch user's own lost reports if they want to cross-reference
        $userLostReports = Report::getByUser(Auth::id(), 'lost');

        echo View::render('student.claim-create', [
            'report'          => $report,
            'userLostReports' => $userLostReports,
            'pageTitle'       => 'Ajukan Klaim: ' . $report['title'],
        ], 'layouts.dashboard');
    }

    public function store(): void
    {
        Auth::requireAuth();

        if (!CSRF::validate(Request::post('_token'))) {
            Session::flash('error', 'Token sesi kedaluwarsa.');
            redirect(url('/browse.php'));
        }

        $reportId = (int)Request::post('report_id', 0);
        $report = Report::findById($reportId, false);

        if (!$report || $report['report_type'] !== 'found' || $report['user_id'] == Auth::id()) {
            Session::flash('error', 'Permintaan klaim tidak valid.');
            redirect(url('/browse.php'));
        }

        $claimMessage = trim((string)Request::post('claim_message'));
        $relatedLostReportId = (int)Request::post('related_lost_report_id', 0) ?: null;

        $validator = Validator::make([
            'claim_message' => $claimMessage,
        ], [
            'claim_message' => 'required|min:20',
        ]);

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            Session::flash('old', ['claim_message' => $claimMessage]);
            redirect(url('/claim-create.php?report_id=' . $reportId));
        }

        $claimId = Claim::create([
            'report_id'              => $reportId,
            'claimant_id'            => Auth::id(),
            'related_lost_report_id' => $relatedLostReportId,
            'claim_message'          => $claimMessage,
        ]);

        if ($claimId) {
            // Update report status to claim_pending if currently published
            if ($report['status'] === 'published') {
                Report::updateStatus($reportId, 'claim_pending', Auth::id(), 'Klaim baru diajukan oleh ' . Auth::user()['full_name']);
            }

            // Handle evidence file upload
            $this->handleEvidenceUpload($claimId);

            Session::flash('success', 'Klaim kepemilikan berhasil diajukan! Administrator akan memverifikasi bukti Anda.');
            redirect(url('/claims.php'));
        } else {
            Session::flash('error', 'Gagal mengajukan klaim. Silakan coba kembali.');
            redirect(url('/claim-create.php?report_id=' . $reportId));
        }
    }

    public function myClaims(): void
    {
        Auth::requireAuth();

        $claims = Claim::getByClaimantId(Auth::id());

        echo View::render('student.claims', [
            'claims'    => $claims,
            'pageTitle' => 'Riwayat Pengajuan Klaim Saya',
        ], 'layouts.dashboard');
    }

    private function handleEvidenceUpload(int $claimId): void
    {
        if (empty($_FILES['evidence']) || $_FILES['evidence']['error'] !== UPLOAD_ERR_OK) {
            return;
        }

        $file = $_FILES['evidence'];
        $maxBytes = 5 * 1024 * 1024;
        if ($file['size'] > $maxBytes) {
            return;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf', 'image/svg+xml'];
        if (!in_array($mime, $allowedMimes, true)) {
            return;
        }

        $uploadDir = dirname(__DIR__, 2) . '/public/uploads/claims/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = match ($mime) {
            'image/jpeg'        => 'jpg',
            'image/png'         => 'png',
            'image/webp'        => 'webp',
            'application/pdf'   => 'pdf',
            'image/svg+xml'     => 'svg',
            default             => 'jpg',
        };

        $safeFileName = 'claim_' . $claimId . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $dest = $uploadDir . $safeFileName;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            ClaimEvidence::create(
                $claimId,
                'uploads/claims/' . $safeFileName,
                $file['name'],
                $mime,
                $file['size']
            );
        }
    }
}
