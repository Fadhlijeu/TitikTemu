<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\View;
use App\Models\Claim;
use App\Models\Report;
use App\Models\StatusHistory;
use App\Services\ItemMatcher;

class ItemController
{
    public function show(): void
    {
        $id = (int)Request::get('id', 0);
        $ref = trim((string)Request::get('ref', ''));

        $currentUserId = Auth::id();
        $isAdmin = Auth::isAdmin();

        $report = null;
        if ($id > 0) {
            $report = Report::findById($id, true);
        } elseif ($ref !== '') {
            $report = Report::findByRef($ref, true);
        }

        $isOwner = $report && $currentUserId !== null && (int)$report['user_id'] === $currentUserId;

        if (!$report || (!Report::isPublicStatus((string)$report['status']) && !$isAdmin && !$isOwner)) {
            http_response_code(404);
            echo View::render('public.404', [
                'message'   => 'Laporan barang yang Anda cari tidak ditemukan atau tidak tersedia untuk publik.',
                'pageTitle' => 'Laporan Tidak Ditemukan',
            ]);
            return;
        }

        $reporterContactCache = [
            'name'  => $report['author_name'] ?? 'Mahasiswa Pelapor',
            'email' => $report['author_email'] ?? null,
            'phone' => $report['author_phone'] ?? null,
            'nim'   => $report['author_nim'] ?? null,
        ];

        if (!$isAdmin && !$isOwner) {
            unset($report['private_details'], $report['author_email'], $report['author_phone']);
        }

        $canClaim = false;
        $hasClaimed = false;
        $userPendingClaim = null;
        $userActiveClaim = null;
        $handoverPartnerContact = null;
        $incomingClaims = [];

        if ($isOwner || $isAdmin) {
            $incomingClaims = Claim::getByReportId((int)$report['id']);
        } elseif (Auth::check() && $currentUserId !== null) {
            $existingClaims = Claim::getByReportId((int)$report['id']);
            foreach ($existingClaims as $c) {
                if ((int)$c['claimant_id'] !== $currentUserId) {
                    continue;
                }
                if (in_array($c['status'], ['pending', 'handover_pending'], true)) {
                    $hasClaimed = true;
                    $userPendingClaim = $c;
                    $userActiveClaim = $c;
                    break;
                }
                if ($userActiveClaim === null) {
                    $userActiveClaim = $c;
                }
            }
            if (
                in_array($report['report_type'], ['found', 'lost'], true)
                && in_array($report['status'], ['published', 'claim_pending'], true)
            ) {
                $canClaim = !$hasClaimed;
            }
            if ($userActiveClaim && in_array($userActiveClaim['status'], ['handover_pending', 'approved'], true)) {
                $handoverPartnerContact = $reporterContactCache;
            }
        }

        $statusHistories = StatusHistory::getByReportId((int)$report['id']);
        $images = $report['images'] ?? [];

        $similarMatches = [];
        if ($isOwner || $isAdmin || in_array($report['status'], ['published', 'claim_pending'], true)) {
            $similarMatches = ItemMatcher::findMatchesForReport($report, 4);
        }

        echo View::render('public.item', [
            'report'                 => $report,
            'images'                 => $images,
            'isOwner'                => $isOwner,
            'isAdmin'                => $isAdmin,
            'canClaim'               => $canClaim,
            'hasClaimed'             => $hasClaimed,
            'userPendingClaim'       => $userPendingClaim,
            'userActiveClaim'        => $userActiveClaim,
            'handoverPartnerContact' => $handoverPartnerContact,
            'incomingClaims'         => $incomingClaims,
            'statusHistories'        => $statusHistories,
            'similarMatches'         => $similarMatches,
            'pageTitle'              => $report['title'] . ' — TitikTemu',
        ]);
    }
}
