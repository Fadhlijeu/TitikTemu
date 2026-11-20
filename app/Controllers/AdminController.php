<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Category;
use App\Models\Claim;
use App\Models\ClaimEvidence;
use App\Models\Location;
use App\Models\Report;
use App\Models\StatusHistory;
use App\Models\User;

class AdminController
{
    public function overview(): void
    {
        Auth::requireAdmin();

        $stats = Report::getStats();
        $stats['total_users'] = User::countAll();
        $stats['pending_claims'] = Claim::countPending();

        $recentReports = Report::getRecent(8);
        $recentActivities = StatusHistory::getRecent(10);
        $pendingClaimsList = Claim::getAll('pending');

        echo View::render('admin.overview', [
            'stats'             => $stats,
            'recentReports'     => $recentReports,
            'recentActivities'  => $recentActivities,
            'pendingClaimsList' => $pendingClaimsList,
            'pageTitle'         => 'Pusat Kontrol Administrator',
        ], 'layouts.admin');
    }

    public function reports(): void
    {
        Auth::requireAdmin();

        $filters = [
            'q'           => Request::get('q', ''),
            'type'        => Request::get('type', ''),
            'category_id' => Request::get('category', ''),
            'status'      => Request::get('status', ''),
            'sort'        => Request::get('sort', 'latest'),
        ];

        $page = max(1, (int)Request::get('page', 1));
        $results = Report::search($filters, $page, 15);
        $categories = Category::getAll();

        echo View::render('admin.reports', [
            'results'    => $results,
            'filters'    => $filters,
            'categories' => $categories,
            'pageTitle'  => 'Manajemen Seluruh Laporan',
        ], 'layouts.admin');
    }

    public function reportDetail(): void
    {
        Auth::requireAdmin();

        $id = (int)Request::get('id', 0);
        $report = Report::findById($id, true);

        if (!$report) {
            Session::flash('error', 'Laporan tidak ditemukan.');
            redirect(url('/admin/reports.php'));
        }

        $claims = Claim::getByReportId($id);
        $statusHistories = StatusHistory::getByReportId($id);

        echo View::render('admin.report-detail', [
            'report'          => $report,
            'claims'          => $claims,
            'statusHistories' => $statusHistories,
            'pageTitle'       => 'Detail Moderasi Laporan #' . $report['reference_code'],
        ], 'layouts.admin');
    }

    public function updateReportStatus(): void
    {
        Auth::requireAdmin();

        if (!CSRF::validate(Request::post('_token'))) {
            Session::flash('error', 'Token sesi kedaluwarsa.');
            redirect(url('/admin/reports.php'));
        }

        $id = (int)Request::post('id', 0);
        $newStatus = Request::post('status');
        $note = trim((string)Request::post('note', 'Perubahan status oleh administrator'));

        $allowed = ['pending_review', 'published', 'claim_pending', 'returned', 'resolved', 'rejected', 'archived'];
        if (in_array($newStatus, $allowed, true)) {
            Report::updateStatus($id, $newStatus, Auth::id(), $note);
            Session::flash('success', 'Status laporan berhasil diperbarui.');
        }

        redirect(url('/admin/report-detail.php?id=' . $id));
    }

    public function claims(): void
    {
        Auth::requireAdmin();

        $status = Request::get('status', '');
        $claims = Claim::getAll($status ?: null);

        echo View::render('admin.claims', [
            'claims'         => $claims,
            'selectedStatus' => $status,
            'pageTitle'      => 'Verifikasi Klaim Kepemilikan',
        ], 'layouts.admin');
    }

    public function claimReview(): void
    {
        Auth::requireAdmin();

        $id = (int)Request::get('id', 0);
        $claim = Claim::findById($id);

        if (!$claim) {
            Session::flash('error', 'Klaim tidak ditemukan.');
            redirect(url('/admin/claims.php'));
        }

        $evidences = ClaimEvidence::getByClaimId($id);
        $report = Report::findById($claim['report_id'], true);

        echo View::render('admin.claim-review', [
            'claim'     => $claim,
            'report'    => $report,
            'evidences' => $evidences,
            'pageTitle' => 'Verifikasi Klaim Kepemilikan #' . $id,
        ], 'layouts.admin');
    }

    public function verifyClaim(): void
    {
        Auth::requireAdmin();

        if (!CSRF::validate(Request::post('_token'))) {
            Session::flash('error', 'Token sesi kedaluwarsa.');
            redirect(url('/admin/claims.php'));
        }

        $claimId = (int)Request::post('claim_id', 0);
        $action = Request::post('action'); // 'approve' or 'reject'
        $note = trim((string)Request::post('note', ''));

        if ($action === 'approve') {
            if (Claim::approve($claimId, Auth::id(), $note)) {
                Session::flash('success', 'Klaim kepemilikan berhasil disetujui! Status barang otomatis dialihkan ke Sudah Dikembalikan.');
            } else {
                Session::flash('error', 'Gagal memproses persetujuan klaim.');
            }
        } elseif ($action === 'reject') {
            if (empty($note)) {
                Session::flash('error', 'Alasan penolakan wajib dicantumkan.');
                redirect(url('/admin/claim-review.php?id=' . $claimId));
            }
            if (Claim::reject($claimId, Auth::id(), $note)) {
                Session::flash('success', 'Klaim telah ditolak.');
            } else {
                Session::flash('error', 'Gagal memproses penolakan klaim.');
            }
        }

        redirect(url('/admin/claim-review.php?id=' . $claimId));
    }

    public function categories(): void
    {
        Auth::requireAdmin();

        if (Request::isPost()) {
            if (!CSRF::validate(Request::post('_token'))) {
                Session::flash('error', 'Token kedaluwarsa.');
                redirect(url('/admin/categories.php'));
            }

            $action = Request::post('action');
            if ($action === 'create') {
                $name = trim((string)Request::post('name'));
                $desc = trim((string)Request::post('description'));
                $icon = trim((string)Request::post('icon', 'package'));

                if (!empty($name)) {
                    Category::create(['name' => $name, 'description' => $desc, 'icon' => $icon]);
                    Session::flash('success', 'Kategori baru berhasil ditambahkan.');
                }
            } elseif ($action === 'delete') {
                $id = (int)Request::post('id', 0);
                if (Category::delete($id)) {
                    Session::flash('success', 'Kategori berhasil dihapus.');
                } else {
                    Session::flash('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh laporan.');
                }
            }
            redirect(url('/admin/categories.php'));
        }

        $categories = Category::getAll();

        echo View::render('admin.categories', [
            'categories' => $categories,
            'pageTitle'  => 'Kelola Kategori Barang',
        ], 'layouts.admin');
    }

    public function locations(): void
    {
        Auth::requireAdmin();

        if (Request::isPost()) {
            if (!CSRF::validate(Request::post('_token'))) {
                Session::flash('error', 'Token kedaluwarsa.');
                redirect(url('/admin/locations.php'));
            }

            $action = Request::post('action');
            if ($action === 'create') {
                $name = trim((string)Request::post('name'));
                $building = trim((string)Request::post('building'));
                $desc = trim((string)Request::post('description'));

                if (!empty($name) && !empty($building)) {
                    Location::create(['name' => $name, 'building' => $building, 'description' => $desc]);
                    Session::flash('success', 'Lokasi kampus baru berhasil ditambahkan.');
                }
            } elseif ($action === 'delete') {
                $id = (int)Request::post('id', 0);
                if (Location::delete($id)) {
                    Session::flash('success', 'Lokasi berhasil dihapus.');
                } else {
                    Session::flash('error', 'Lokasi tidak dapat dihapus karena masih terkait dengan laporan.');
                }
            }
            redirect(url('/admin/locations.php'));
        }

        $locations = Location::getAll();

        echo View::render('admin.locations', [
            'locations' => $locations,
            'pageTitle' => 'Kelola Lokasi Kampus',
        ], 'layouts.admin');
    }

    public function users(): void
    {
        Auth::requireAdmin();

        $users = User::getAll();

        echo View::render('admin.users', [
            'users'     => $users,
            'pageTitle' => 'Kelola Data Pengguna Sistem',
        ], 'layouts.admin');
    }

    public function activity(): void
    {
        Auth::requireAdmin();

        $activities = StatusHistory::getRecent(50);

        echo View::render('admin.activity', [
            'activities' => $activities,
            'pageTitle'  => 'Audit Log & Riwayat Aktivitas Sistem',
        ], 'layouts.admin');
    }
}
