<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;
use App\Models\Claim;
use App\Models\Report;
use App\Services\ItemMatcher;

class ClaimController
{
    public function showCreate(): void
    {
        Auth::requireAuth();

        $reportId = (int)Request::get('report_id', 0);
        $report = Report::findById($reportId, false);

        if (!$report || $report['report_type'] !== 'found') {
            Session::flash('error', 'Hanya laporan barang temuan aktif yang dapat diajukan klaim.');
            redirect(url('/browse.php'));
        }

        if (!in_array($report['status'], ['published', 'claim_pending'], true)) {
            Session::flash('error', 'Laporan barang ini sudah tidak menerima pengajuan klaim.');
            redirect(url('/item.php?id=' . $reportId));
        }

        $userId = (int)Auth::id();
        if ((int)$report['user_id'] === $userId) {
            Session::flash('error', 'Anda tidak dapat mengajukan klaim atas barang yang Anda laporkan sendiri.');
            redirect(url('/item.php?id=' . $reportId));
        }

        if (Claim::hasPendingClaim($reportId, $userId)) {
            Session::flash('error', 'Anda sudah memiliki pengajuan klaim yang sedang diproses untuk barang ini.');
            redirect(url('/item.php?id=' . $reportId));
        }

        $allUserLost = Report::getByUser($userId, 'lost');
        $userLostReports = array_values(array_filter(
            $allUserLost,
            static fn(array $r): bool => in_array($r['status'], ['pending_review', 'published'], true)
        ));

        $recommendedLostReportId = null;
        $bestScore = 0;
        foreach ($userLostReports as $lostRep) {
            $pair = ItemMatcher::scorePair($report, $lostRep);
            if ($pair['score'] >= ItemMatcher::MIN_SCORE_THRESHOLD && $pair['score'] > $bestScore) {
                $bestScore = $pair['score'];
                $recommendedLostReportId = (int)$lostRep['id'];
            }
        }

        echo View::render('student.claim-create', [
            'report'                  => $report,
            'userLostReports'         => $userLostReports,
            'recommendedLostReportId' => $recommendedLostReportId,
            'pageTitle'               => 'Ajukan Klaim: ' . $report['title'],
        ], 'layouts.dashboard');
    }

    public function store(): void
    {
        Auth::requireAuth();

        if (!Request::isPost()) {
            redirect(url('/browse.php'));
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token keamanan sesi kedaluwarsa.');
            redirect(url('/browse.php'));
        }

        $reportId = (int)Request::post('report_id', 0);
        $claimMessage = trim((string)Request::post('claim_message', ''));
        $relatedRaw = trim((string)Request::post('related_lost_report_id', ''));
        $relatedLostReportId = $relatedRaw !== '' && ctype_digit($relatedRaw) && (int)$relatedRaw > 0
            ? (int)$relatedRaw
            : null;
        $evidenceFile = $_FILES['evidence'] ?? null;

        $result = Claim::submit(
            $reportId,
            (int)Auth::id(),
            $claimMessage,
            $relatedLostReportId,
            is_array($evidenceFile) ? $evidenceFile : null
        );

        if ($result['ok']) {
            Session::flash('success', 'Klaim kepemilikan berhasil diajukan! Administrator akan memverifikasi bukti Anda.');
            redirect(url('/claims.php'));
        }

        Session::flash('error', $result['error'] ?? 'Gagal mengajukan klaim kepemilikan.');
        Session::flash('old', [
            'claim_message'          => $claimMessage,
            'related_lost_report_id' => $relatedLostReportId,
        ]);

        $targetReport = $reportId > 0 ? Report::findById($reportId, false) : null;
        if (
            $targetReport
            && $targetReport['report_type'] === 'found'
            && in_array($targetReport['status'], ['published', 'claim_pending'], true)
            && (int)$targetReport['user_id'] !== (int)Auth::id()
        ) {
            redirect(url('/claim-create.php?report_id=' . $reportId));
        }

        redirect(url('/claims.php'));
    }

    public function myClaims(): void
    {
        Auth::requireAuth();

        $claims = Claim::getByClaimantId((int)Auth::id());

        echo View::render('student.claims', [
            'claims'    => $claims,
            'pageTitle' => 'Riwayat Pengajuan Klaim Saya',
        ], 'layouts.dashboard');
    }

    public function cancel(): void
    {
        Auth::requireAuth();

        if (!Request::isPost()) {
            redirect(url('/claims.php'));
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token keamanan sesi kedaluwarsa.');
            redirect(url('/claims.php'));
        }

        $claimId = (int)Request::post('claim_id', 0);
        $result = Claim::cancelByClaimant($claimId, (int)Auth::id());

        if ($result['ok']) {
            Session::flash('success', 'Pengajuan klaim #' . $claimId . ' berhasil dibatalkan.');
        } else {
            Session::flash('error', $result['error'] ?? 'Gagal membatalkan klaim.');
        }

        redirect(url('/claims.php'));
    }
}
