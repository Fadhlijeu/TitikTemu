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

        if (!$isAdmin && !$isOwner) {
            unset($report['private_details'], $report['author_email'], $report['author_phone']);
        }

        $canClaim = false;
        $hasClaimed = false;
        $userPendingClaim = null;

        if (
            Auth::check()
            && $currentUserId !== null
            && !$isOwner
            && $report['report_type'] === 'found'
            && in_array($report['status'], ['published', 'claim_pending'], true)
        ) {
            $existingClaims = Claim::getByReportId((int)$report['id']);
            foreach ($existingClaims as $c) {
                if ((int)$c['claimant_id'] === $currentUserId && $c['status'] === 'pending') {
                    $hasClaimed = true;
                    $userPendingClaim = $c;
                    break;
                }
            }
            $canClaim = !$hasClaimed;
        }

        $statusHistories = StatusHistory::getByReportId((int)$report['id']);
        $images = $report['images'] ?? [];

        $similarMatches = [];
        if ($isOwner || $isAdmin || in_array($report['status'], ['published', 'claim_pending'], true)) {
            $similarMatches = ItemMatcher::findMatchesForReport($report, 4);
        }

        echo View::render('public.item', [
            'report'           => $report,
            'images'           => $images,
            'isOwner'          => $isOwner,
            'canClaim'         => $canClaim,
            'hasClaimed'       => $hasClaimed,
            'userPendingClaim' => $userPendingClaim,
            'statusHistories'  => $statusHistories,
            'similarMatches'   => $similarMatches,
            'pageTitle'        => $report['title'] . ' — TitikTemu',
        ]);
    }
}
