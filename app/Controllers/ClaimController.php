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

        if (!$report || !in_array($report['report_type'], ['found', 'lost'], true)) {
            Session::flash('error', 'Hanya laporan barang hilang atau temuan aktif yang dapat diajukan.');
            redirect(url('/browse.php'));
        }

        if (!in_array($report['status'], ['published', 'claim_pending'], true)) {
            Session::flash('error', 'Laporan barang ini sudah tidak menerima pengajuan serah terima.');
            redirect(url('/item.php?id=' . $reportId));
        }

        $userId = (int)Auth::id();
        if ((int)$report['user_id'] === $userId) {
            Session::flash('error', 'Anda tidak dapat mengajukan klaim atau penemuan atas barang yang Anda laporkan sendiri.');
            redirect(url('/item.php?id=' . $reportId));
        }

        if (Claim::hasPendingClaim($reportId, $userId)) {
            Session::flash('error', 'Anda sudah memiliki pengajuan aktif yang sedang diproses untuk barang ini.');
            redirect(url('/item.php?id=' . $reportId));
        }

        $isFoundOffer = $report['report_type'] === 'lost';
        $oppositeType = $isFoundOffer ? 'found' : 'lost';
        $allOpposite = Report::getByUser($userId, $oppositeType);
        $userOppositeReports = array_values(array_filter(
            $allOpposite,
            static fn(array $r): bool => in_array($r['status'], ['pending_review', 'published'], true)
        ));

        $recommendedReportId = null;
        $bestScore = 0;
        foreach ($userOppositeReports as $oppRep) {
            $pair = $isFoundOffer
                ? ItemMatcher::scorePair($oppRep, $report)
                : ItemMatcher::scorePair($report, $oppRep);
            if ($pair['score'] >= ItemMatcher::MIN_SCORE_THRESHOLD && $pair['score'] > $bestScore) {
                $bestScore = $pair['score'];
                $recommendedReportId = (int)$oppRep['id'];
            }
        }

        echo View::render('student.claim-create', [
            'report'                  => $report,
            'isFoundOffer'            => $isFoundOffer,
            'userOppositeReports'     => $userOppositeReports,
            'userLostReports'         => $userOppositeReports,
            'recommendedReportId'     => $recommendedReportId,
            'recommendedLostReportId' => $recommendedReportId,
            'pageTitle'               => ($isFoundOffer ? 'Saya Menemukan Barang Ini: ' : 'Ajukan Klaim: ') . $report['title'],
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
        $relatedRaw = trim((string)Request::post(
            'related_report_id',
            Request::post('related_lost_report_id', '')
        ));
        $relatedReportId = $relatedRaw !== '' && ctype_digit($relatedRaw) && (int)$relatedRaw > 0
            ? (int)$relatedRaw
            : null;
        $evidenceFile = $_FILES['evidence'] ?? null;

        $targetReport = $reportId > 0 ? Report::findById($reportId, false) : null;
        $isFoundOffer = $targetReport && $targetReport['report_type'] === 'lost';

        $result = $isFoundOffer
            ? Claim::submitFoundOffer(
                $reportId,
                (int)Auth::id(),
                $claimMessage,
                $relatedReportId,
                is_array($evidenceFile) ? $evidenceFile : null
            )
            : Claim::submit(
                $reportId,
                (int)Auth::id(),
                $claimMessage,
                $relatedReportId,
                is_array($evidenceFile) ? $evidenceFile : null
            );

        if ($result['ok']) {
            Session::flash(
                'success',
                $isFoundOffer
                    ? 'Konfirmasi penemuan berhasil dikirim ke pelapor! Tunggu pelapor menyetujui untuk koordinasi serah terima.'
                    : 'Klaim kepemilikan berhasil diajukan ke pelapor! Tunggu pelapor menyetujui untuk koordinasi serah terima.'
            );
            redirect(url('/claims.php'));
        }

        Session::flash('error', $result['error'] ?? 'Gagal mengirim pengajuan serah terima.');
        Session::flash('old', [
            'claim_message'          => $claimMessage,
            'related_lost_report_id' => $relatedReportId,
            'related_report_id'      => $relatedReportId,
        ]);

        if (
            $targetReport
            && in_array($targetReport['report_type'], ['found', 'lost'], true)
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

        $userId = (int)Auth::id();
        $claims = Claim::getByClaimantId($userId);
        $incomingHandovers = Claim::getIncomingForReporter($userId);

        echo View::render('student.claims', [
            'claims'            => $claims,
            'incomingHandovers' => $incomingHandovers,
            'pageTitle'         => 'Serah Terima & Klaim Saya',
        ], 'layouts.dashboard');
    }

    public function respondHandover(): void
    {
        Auth::requireAuth();

        $returnTo = trim((string)Request::post('return_to', '/claims.php'));
        if (
            $returnTo === ''
            || $returnTo[0] !== '/'
            || str_starts_with($returnTo, '//')
            || str_contains($returnTo, "\r")
            || str_contains($returnTo, "\n")
        ) {
            $returnTo = '/claims.php';
        }

        if (!Request::isPost()) {
            redirect(url($returnTo));
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token keamanan sesi kedaluwarsa.');
            redirect(url($returnTo));
        }

        $claimId = (int)Request::post('claim_id', 0);
        $action = trim((string)Request::post('action', ''));
        $noteRaw = trim((string)Request::post('note', ''));
        $note = $noteRaw !== '' ? $noteRaw : null;
        $userId = (int)Auth::id();

        if ($action === 'reporter_accept') {
            $res = Claim::reporterAccept($claimId, $userId, $note);
            if ($res['ok']) {
                Session::flash('success', 'Pengajuan disetujui! Kontak terbuka agar kedua mahasiswa dapat bertemu dan mengonfirmasi serah terima.');
            } else {
                Session::flash('error', $res['error'] ?? 'Gagal menyetujui pengajuan.');
            }
        } elseif ($action === 'reporter_decline') {
            $res = Claim::reporterDecline($claimId, $userId, $note);
            if ($res['ok']) {
                Session::flash('success', 'Pengajuan #' . $claimId . ' telah ditolak.');
            } else {
                Session::flash('error', $res['error'] ?? 'Gagal menolak pengajuan.');
            }
        } elseif ($action === 'confirm_handover') {
            $res = Claim::confirmHandover($claimId, $userId, $note);
            if ($res['ok']) {
                Session::flash(
                    'success',
                    !empty($res['completed'])
                        ? 'Serah terima terverifikasi oleh kedua belah pihak! Kasus barang ini resmi selesai.'
                        : 'Konfirmasi serah terima Anda tersimpan. Menunggu pihak pasangan menekan Terima Serah Terima.'
                );
            } else {
                Session::flash('error', $res['error'] ?? 'Gagal mengonfirmasi serah terima.');
            }
        } elseif ($action === 'decline_handover') {
            $res = Claim::declineHandover($claimId, $userId, $note);
            if ($res['ok']) {
                Session::flash('success', 'Serah terima dibatalkan/ditolak. Laporan kembali tersedia.');
            } else {
                Session::flash('error', $res['error'] ?? 'Gagal membatalkan serah terima.');
            }
        } else {
            Session::flash('error', 'Aksi serah terima tidak dikenali.');
        }

        redirect(url($returnTo));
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
