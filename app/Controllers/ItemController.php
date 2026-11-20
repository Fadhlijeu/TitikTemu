<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\View;
use App\Models\Claim;
use App\Models\Report;
use App\Models\StatusHistory;

class ItemController
{
    public function show(): void
    {
        $id = (int)Request::get('id', 0);
        $ref = Request::get('ref', '');

        $currentUserId = Auth::id();
        $isAdmin = Auth::isAdmin();

        $report = null;
        if ($id > 0) {
            $isOwner = false;
            // Check ownership to show private notes
            $raw = Report::findById($id, true);
            if ($raw && ($isAdmin || ($currentUserId && (int)$raw['user_id'] === $currentUserId))) {
                $report = $raw;
                $isOwner = true;
            } else {
                $report = Report::findById($id, false);
            }
        } elseif (!empty($ref)) {
            $report = Report::findByRef($ref, false);
        }

        if (!$report) {
            http_response_code(404);
            echo View::render('public.404', [
                'message'   => 'Laporan barang yang Anda cari tidak ditemukan atau telah dihapus.',
                'pageTitle' => 'Laporan Tidak Ditemukan',
            ]);
            return;
        }

        $canClaim = false;
        $hasClaimed = false;
        if (Auth::check() && $report['report_type'] === 'found' && in_array($report['status'], ['published', 'claim_pending'], true)) {
            if ($currentUserId !== (int)$report['user_id']) {
                $canClaim = true;
                $hasClaimed = Claim::hasPendingClaim($report['id'], $currentUserId);
            }
        }

        $statusHistories = StatusHistory::getByReportId($report['id']);

        echo View::render('public.item', [
            'report'          => $report,
            'canClaim'        => $canClaim,
            'hasClaimed'      => $hasClaimed,
            'statusHistories' => $statusHistories,
            'pageTitle'       => $report['title'],
        ]);
    }
}
