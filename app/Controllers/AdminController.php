<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;
use App\Models\Category;
use App\Models\Claim;
use App\Models\ClaimEvidence;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Report;
use App\Models\StatusHistory;
use App\Models\User;
use App\Services\ItemMatcher;

class AdminController
{
    public function overview(): void
    {
        Auth::requireAdmin();

        $stats = Report::getStats();
        $stats['total_users'] = User::countAll();
        $stats['pending_claims'] = Claim::countPending();

        $recentReports = Report::getRecent(5);
        $recentActivities = StatusHistory::getRecent(6);
        $pendingClaimsList = array_slice(Claim::getAll('pending'), 0, 5);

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
            'scope'       => 'admin',
            'q'           => trim((string)Request::get('q', '')),
            'type'        => trim((string)Request::get('type', '')),
            'category_id' => trim((string)Request::get('category', '')),
            'status'      => trim((string)Request::get('status', '')),
            'sort'        => trim((string)Request::get('sort', 'latest')),
        ];

        $page = max(1, (int)Request::get('page', 1));
        $results = Report::search($filters, $page, 10);
        $categories = Category::getAll();

        echo View::render('admin.reports', [
            'reports'    => $results['items'],
            'pagination' => $results,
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
        $similarMatches = ItemMatcher::findMatchesForReport($report, 4);

        echo View::render('admin.report-detail', [
            'report'          => $report,
            'claims'          => $claims,
            'statusHistories' => $statusHistories,
            'similarMatches'  => $similarMatches,
            'pageTitle'       => 'Detail Moderasi Laporan #' . $report['reference_code'],
        ], 'layouts.admin');
    }

    public function updateReportStatus(): void
    {
        Auth::requireAdmin();

        if (!Request::isPost()) {
            redirect(url('/admin/reports.php'));
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token sesi kedaluwarsa.');
            redirect(url('/admin/reports.php'));
        }

        $id = (int)Request::post('id', 0);
        $newStatus = trim((string)Request::post('status', ''));
        $noteInput = trim((string)Request::post('note', ''));
        $note = $noteInput !== '' ? $noteInput : 'Perubahan status oleh administrator';

        $report = Report::findById($id, true);
        if (!$report) {
            Session::flash('error', 'Laporan tidak ditemukan.');
            redirect(url('/admin/reports.php'));
        }

        if (!in_array($newStatus, Report::ALL_STATUSES, true)) {
            Session::flash('error', 'Status laporan yang dipilih tidak valid.');
            redirect(url('/admin/report-detail.php?id=' . $id));
        }

        if (Report::updateStatus($id, $newStatus, (int)Auth::id(), $note)) {
            if ((int)$report['user_id'] !== (int)Auth::id()) {
                Notification::createForUser(
                    (int)$report['user_id'],
                    'report_status_updated',
                    'Pembaruan Status Laporan',
                    'Status laporan "' . $report['title'] . '" diperbarui menjadi "' . $newStatus . '".',
                    '/item.php?id=' . $id,
                    $id
                );
            }
            Session::flash('success', 'Status laporan berhasil diperbarui.');
        } else {
            Session::flash('error', 'Gagal memperbarui status laporan.');
        }

        redirect(url('/admin/report-detail.php?id=' . $id));
    }

    public function claims(): void
    {
        Auth::requireAdmin();

        $statusRaw = trim((string)Request::get('status', ''));
        $status = in_array($statusRaw, ['pending', 'handover_pending', 'approved', 'rejected', 'cancelled'], true) ? $statusRaw : '';
        $q = trim((string)Request::get('q', ''));
        $page = max(1, (int)Request::get('page', 1));
        $results = Claim::paginate($status !== '' ? $status : null, $q !== '' ? $q : null, $page, 10);

        echo View::render('admin.claims', [
            'claims'         => $results['items'],
            'pagination'     => $results,
            'selectedStatus' => $status,
            'searchQuery'    => $q,
            'pageTitle'      => 'Moderasi Klaim & Serah Terima',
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
        $report = Report::findById((int)$claim['report_id'], true);
        $relatedLostReport = !empty($claim['related_lost_report_id'])
            ? Report::findById((int)$claim['related_lost_report_id'], true)
            : null;
        $competingPendingCount = Claim::countPendingByReport((int)$claim['report_id'], (int)$claim['id']);

        echo View::render('admin.claim-review', [
            'claim'                 => $claim,
            'report'                => $report,
            'evidences'             => $evidences,
            'relatedLostReport'     => $relatedLostReport,
            'competingPendingCount' => $competingPendingCount,
            'pageTitle'             => 'Verifikasi Klaim Kepemilikan #' . $id,
        ], 'layouts.admin');
    }

    public function verifyClaim(): void
    {
        Auth::requireAdmin();

        if (!Request::isPost()) {
            redirect(url('/admin/claims.php'));
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token sesi kedaluwarsa.');
            redirect(url('/admin/claims.php'));
        }

        $claimId = (int)Request::post('claim_id', 0);
        $action = trim((string)Request::post('action', ''));
        $note = trim((string)Request::post('note', ''));

        if ($action === 'approve') {
            if (Claim::approve($claimId, (int)Auth::id(), $note)) {
                Session::flash('success', 'Klaim/penemuan berhasil diselesaikan oleh Admin! Status barang telah diperbarui.');
            } else {
                Session::flash('error', 'Gagal memproses persetujuan (pastikan pengajuan masih berstatus aktif).');
            }
        } elseif ($action === 'reject') {
            if ($note === '') {
                Session::flash('error', 'Alasan penolakan wajib dicantumkan.');
                redirect(url('/admin/claim-review.php?id=' . $claimId));
            }
            if (Claim::reject($claimId, (int)Auth::id(), $note)) {
                Session::flash('success', 'Pengajuan telah ditolak dan pihak terkait telah diberi notifikasi.');
            } else {
                Session::flash('error', 'Gagal memproses penolakan (pastikan pengajuan masih berstatus aktif).');
            }
        } else {
            Session::flash('error', 'Aksi verifikasi klaim tidak dikenali.');
        }

        redirect(url('/admin/claim-review.php?id=' . $claimId));
    }

    public function categories(): void
    {
        Auth::requireAdmin();

        if (Request::isPost()) {
            if (!CSRF::validate((string)Request::post('_token', ''))) {
                Session::flash('error', 'Token keamanan sesi kedaluwarsa.');
                redirect(url('/admin/categories.php'));
            }

            $action = trim((string)Request::post('action', ''));
            if ($action === 'create') {
                $name = trim((string)Request::post('name', ''));
                $desc = trim((string)Request::post('description', ''));
                $icon = trim((string)Request::post('icon', 'package'));

                if ($name === '' || mb_strlen($name, 'UTF-8') > 80) {
                    Session::flash('error', 'Nama kategori wajib diisi (maksimal 80 karakter).');
                } else {
                    $slug = Category::generateSlug($name);
                    if (Category::findByNameOrSlug($name, $slug)) {
                        Session::flash('error', 'Kategori dengan nama atau slug serupa sudah ada.');
                    } else {
                        try {
                            Category::create([
                                'name'        => $name,
                                'slug'        => $slug,
                                'description' => $desc !== '' ? $desc : null,
                                'icon'        => $icon !== '' ? $icon : 'package',
                            ]);
                            Session::flash('success', 'Kategori baru berhasil ditambahkan.');
                        } catch (\PDOException $e) {
                            Session::flash('error', 'Gagal menambahkan kategori: kemungkinan nama sudah terdaftar.');
                        }
                    }
                }
            } elseif ($action === 'update') {
                $id = (int)Request::post('id', 0);
                $existing = $id > 0 ? Category::findById($id) : null;
                $name = trim((string)Request::post('name', ''));
                $desc = trim((string)Request::post('description', ''));
                $icon = trim((string)Request::post('icon', 'package'));

                if (!$existing) {
                    Session::flash('error', 'Kategori tidak ditemukan.');
                } elseif ($name === '' || mb_strlen($name, 'UTF-8') > 80) {
                    Session::flash('error', 'Nama kategori wajib diisi (maksimal 80 karakter).');
                } else {
                    $slug = Category::generateSlug($name);
                    if (Category::findByNameOrSlug($name, $slug, $id)) {
                        Session::flash('error', 'Kategori lain dengan nama atau slug tersebut sudah terdaftar.');
                    } else {
                        try {
                            Category::update($id, [
                                'name'        => $name,
                                'slug'        => $slug,
                                'description' => $desc !== '' ? $desc : null,
                                'icon'        => $icon !== '' ? $icon : ($existing['icon'] ?? 'package'),
                            ]);
                            Session::flash('success', 'Kategori "' . $name . '" berhasil diperbarui.');
                        } catch (\PDOException $e) {
                            Session::flash('error', 'Gagal memperbarui kategori karena bentrok data.');
                        }
                    }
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

        $page = max(1, (int)Request::get('page', 1));
        $results = Category::paginate($page, 10);

        echo View::render('admin.categories', [
            'categories' => $results['items'],
            'pagination' => $results,
            'pageTitle'  => 'Kelola Kategori Barang',
        ], 'layouts.admin');
    }

    public function locations(): void
    {
        Auth::requireAdmin();

        if (Request::isPost()) {
            if (!CSRF::validate((string)Request::post('_token', ''))) {
                Session::flash('error', 'Token keamanan sesi kedaluwarsa.');
                redirect(url('/admin/locations.php'));
            }

            $action = trim((string)Request::post('action', ''));
            if ($action === 'create') {
                $name = trim((string)Request::post('name', ''));
                $building = trim((string)Request::post('building', ''));
                $desc = trim((string)Request::post('description', ''));

                if ($name === '' || $building === '') {
                    Session::flash('error', 'Nama lokasi dan gedung wajib diisi.');
                } elseif (Location::findByName($name)) {
                    Session::flash('error', 'Lokasi dengan nama tersebut sudah terdaftar.');
                } else {
                    try {
                        Location::create([
                            'name'        => $name,
                            'building'    => $building,
                            'description' => $desc !== '' ? $desc : null,
                        ]);
                        Session::flash('success', 'Lokasi kampus baru berhasil ditambahkan.');
                    } catch (\PDOException $e) {
                        Session::flash('error', 'Gagal menambahkan lokasi: nama lokasi sudah terdaftar.');
                    }
                }
            } elseif ($action === 'update') {
                $id = (int)Request::post('id', 0);
                $existing = $id > 0 ? Location::findById($id) : null;
                $name = trim((string)Request::post('name', ''));
                $building = trim((string)Request::post('building', ''));
                $desc = trim((string)Request::post('description', ''));

                if (!$existing) {
                    Session::flash('error', 'Lokasi tidak ditemukan.');
                } elseif ($name === '' || $building === '') {
                    Session::flash('error', 'Nama lokasi dan gedung wajib diisi.');
                } elseif (Location::findByName($name, $id)) {
                    Session::flash('error', 'Lokasi lain dengan nama tersebut sudah terdaftar.');
                } else {
                    try {
                        Location::update($id, [
                            'name'        => $name,
                            'building'    => $building,
                            'description' => $desc !== '' ? $desc : null,
                        ]);
                        Session::flash('success', 'Lokasi "' . $name . '" berhasil diperbarui.');
                    } catch (\PDOException $e) {
                        Session::flash('error', 'Gagal memperbarui lokasi karena bentrok nama.');
                    }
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

        $page = max(1, (int)Request::get('page', 1));
        $results = Location::paginate($page, 10);

        echo View::render('admin.locations', [
            'locations'  => $results['items'],
            'pagination' => $results,
            'pageTitle'  => 'Kelola Lokasi Kampus',
        ], 'layouts.admin');
    }

    public function users(): void
    {
        Auth::requireAdmin();

        if (Request::isPost()) {
            if (!CSRF::validate((string)Request::post('_token', ''))) {
                Session::flash('error', 'Token keamanan sesi kedaluwarsa.');
                redirect(url('/admin/users.php'));
            }

            $action = trim((string)Request::post('action', ''));
            if ($action === 'toggle_active') {
                $targetId = (int)Request::post('user_id', Request::post('id', 0));
                $res = User::toggleActive($targetId, (int)Auth::id());
                if ($res['ok']) {
                    $label = $res['is_active'] === 1 ? 'diaktifkan kembali' : 'dinonaktifkan';
                    Session::flash('success', "Status akun pengguna berhasil {$label}.");
                } else {
                    Session::flash('error', $res['error'] ?? 'Gagal mengubah status pengguna.');
                }
            }
            redirect(url('/admin/users.php'));
        }

        $page = max(1, (int)Request::get('page', 1));
        $q = trim((string)Request::get('q', ''));
        $role = trim((string)Request::get('role', ''));
        $results = User::paginate($q !== '' ? $q : null, $role !== '' ? $role : null, $page, 10);

        echo View::render('admin.users', [
            'users'      => $results['items'],
            'pagination' => $results,
            'filters'    => ['q' => $q, 'role' => $role],
            'pageTitle'  => 'Kelola Data Pengguna Sistem',
        ], 'layouts.admin');
    }

    public function activity(): void
    {
        Auth::requireAdmin();

        $filters = [
            'status'   => trim((string)Request::get('status', '')),
            'q'        => trim((string)Request::get('q', '')),
            'actor_id' => trim((string)Request::get('actor_id', '')),
        ];
        $page = max(1, (int)Request::get('page', 1));

        $result = StatusHistory::getFiltered($filters, $page, 20);

        echo View::render('admin.activity', [
            'histories'  => $result['items'],
            'activities' => $result['items'],
            'pagination' => $result,
            'filters'    => $filters,
            'pageTitle'  => 'Audit Log & Riwayat Aktivitas Sistem',
        ], 'layouts.admin');
    }
}
