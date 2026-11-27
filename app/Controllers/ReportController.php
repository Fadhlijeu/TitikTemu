<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Request;
use App\Core\Session;
use App\Core\UploadStorage;
use App\Core\Validator;
use App\Core\View;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\ReportImage;

class ReportController
{
    public function showCreate(): void
    {
        Auth::requireAuth();

        $type = trim((string)Request::get('type', 'lost'));
        if (!in_array($type, ['lost', 'found'], true)) {
            $type = 'lost';
        }

        $categories = Category::getAll();
        $locations = Location::getAll();

        echo View::render('student.report-create', [
            'type'       => $type,
            'categories' => $categories,
            'locations'  => $locations,
            'pageTitle'  => $type === 'lost' ? 'Buat Laporan Barang Hilang' : 'Buat Laporan Barang Temuan',
        ], 'layouts.dashboard');
    }

    public function store(): void
    {
        Auth::requireAuth();

        if (!Request::isPost()) {
            redirect(url('/report-create.php'));
        }

        $typeFallback = trim((string)Request::post('report_type', 'lost'));
        if (!in_array($typeFallback, ['lost', 'found'], true)) {
            $typeFallback = 'lost';
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token sesi kedaluwarsa. Silakan ulangi pengisian formulir.');
            redirect(url('/report-create.php?type=' . $typeFallback));
        }

        $data = [
            'report_type'     => $typeFallback,
            'category_id'     => trim((string)Request::post('category_id', '')),
            'location_id'     => trim((string)Request::post('location_id', '')),
            'title'           => trim((string)Request::post('title', '')),
            'description'     => trim((string)Request::post('description', '')),
            'brand'           => trim((string)Request::post('brand', '')),
            'color'           => trim((string)Request::post('color', '')),
            'private_details' => trim((string)Request::post('private_details', '')),
            'event_date'      => trim((string)Request::post('event_date', '')),
            'event_time'      => trim((string)Request::post('event_time', '')),
            'user_id'         => (int)Auth::id(),
            'status'          => 'published',
        ];

        $validator = Validator::make($data, [
            'report_type' => 'required|in:lost,found',
            'category_id' => 'required|positive_int|exists:categories,id',
            'location_id' => 'required|positive_int|exists:locations,id',
            'title'       => 'required|min:5|max:200',
            'description' => 'required|min:15',
            'brand'       => 'max:100',
            'color'       => 'max:60',
            'event_date'  => 'required|date_format:Y-m-d',
            'event_time'  => 'time_format',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            Session::flash('errors', $errors);
            Session::flash('error', reset($errors));
            Session::flash('old', $data);
            redirect(url('/report-create.php?type=' . $data['report_type']));
        }

        $data['category_id'] = (int)$data['category_id'];
        $data['location_id'] = (int)$data['location_id'];

        $reportId = Report::create($data);
        if (!$reportId) {
            Session::flash('error', 'Gagal menyimpan laporan. Silakan coba kembali.');
            Session::flash('old', $data);
            redirect(url('/report-create.php?type=' . $data['report_type']));
        }

        if (!empty($_FILES['images']) && is_array($_FILES['images'])) {
            $uploadRes = UploadStorage::storeReportImages($reportId, $_FILES['images'], 4);
            if (!empty($uploadRes['errors'])) {
                Report::deleteWithFiles($reportId);
                Session::flash('error', $uploadRes['errors'][0]);
                Session::flash('old', $data);
                redirect(url('/report-create.php?type=' . $data['report_type']));
            }
        }

        Session::flash('success', 'Laporan berhasil dibuat dan langsung terbit di katalog.');
        redirect(url('/item.php?id=' . $reportId));
    }

    public function showEdit(): void
    {
        Auth::requireAuth();

        $id = (int)Request::get('id', 0);
        $report = Report::findById($id, true);

        if (!$report) {
            Session::flash('error', 'Laporan tidak ditemukan.');
            redirect(url('/dashboard.php'));
        }

        $isAdmin = Auth::isAdmin();
        if ((int)$report['user_id'] !== (int)Auth::id() && !$isAdmin) {
            Session::flash('error', 'Anda tidak memiliki hak akses untuk mengedit laporan ini.');
            redirect(url('/dashboard.php'));
        }

        if (!$isAdmin && in_array($report['status'], ['claim_pending', 'returned', 'resolved'], true)) {
            Session::flash('error', 'Laporan yang sedang diklaim atau telah selesai tidak dapat diedit.');
            redirect(url('/dashboard.php'));
        }

        $categories = Category::getAll();
        $locations = Location::getAll();

        echo View::render('student.report-edit', [
            'report'     => $report,
            'categories' => $categories,
            'locations'  => $locations,
            'pageTitle'  => 'Edit Laporan: ' . $report['title'],
        ], 'layouts.dashboard');
    }

    public function update(): void
    {
        Auth::requireAuth();

        if (!Request::isPost()) {
            redirect(url('/dashboard.php'));
        }

        $id = (int)Request::post('id', 0);

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token keamanan sesi kedaluwarsa.');
            redirect(url('/dashboard.php'));
        }

        $report = Report::findById($id, true);
        $isAdmin = Auth::isAdmin();

        if (!$report || ((int)$report['user_id'] !== (int)Auth::id() && !$isAdmin)) {
            Session::flash('error', 'Akses ditolak.');
            redirect(url('/dashboard.php'));
        }

        if (!$isAdmin && in_array($report['status'], ['claim_pending', 'returned', 'resolved'], true)) {
            Session::flash('error', 'Laporan yang sedang diklaim atau sudah selesai tidak dapat diperbarui.');
            redirect(url('/dashboard.php'));
        }

        $data = [
            'category_id'     => trim((string)Request::post('category_id', '')),
            'location_id'     => trim((string)Request::post('location_id', '')),
            'title'           => trim((string)Request::post('title', '')),
            'description'     => trim((string)Request::post('description', '')),
            'brand'           => trim((string)Request::post('brand', '')),
            'color'           => trim((string)Request::post('color', '')),
            'private_details' => trim((string)Request::post('private_details', '')),
            'event_date'      => trim((string)Request::post('event_date', '')),
            'event_time'      => trim((string)Request::post('event_time', '')),
        ];

        $validator = Validator::make($data, [
            'category_id' => 'required|positive_int|exists:categories,id',
            'location_id' => 'required|positive_int|exists:locations,id',
            'title'       => 'required|min:5|max:200',
            'description' => 'required|min:15',
            'brand'       => 'max:100',
            'color'       => 'max:60',
            'event_date'  => 'required|date_format:Y-m-d',
            'event_time'  => 'time_format',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            Session::flash('errors', $errors);
            Session::flash('error', reset($errors));
            Session::flash('old', $data);
            redirect(url('/report-edit.php?id=' . $id));
        }

        $data['category_id'] = (int)$data['category_id'];
        $data['location_id'] = (int)$data['location_id'];

        $deleteImageIds = $_POST['delete_images'] ?? [];
        if (is_array($deleteImageIds) && !empty($deleteImageIds)) {
            $existingImages = ReportImage::getByReportId($id);
            $validOwnedIds = array_column($existingImages, 'id');
            foreach ($deleteImageIds as $imgIdRaw) {
                $imgId = (int)$imgIdRaw;
                if ($imgId > 0 && in_array($imgId, $validOwnedIds, false)) {
                    ReportImage::delete($imgId);
                }
            }
        }

        if (!empty($_FILES['images']) && is_array($_FILES['images'])) {
            $uploadRes = UploadStorage::storeReportImages($id, $_FILES['images'], 4);
            if (!empty($uploadRes['errors'])) {
                Session::flash('error', $uploadRes['errors'][0]);
                Session::flash('old', $data);
                redirect(url('/report-edit.php?id=' . $id));
            }
        }

        Report::update($id, $data);

        Session::flash('success', 'Laporan berhasil diperbarui.');
        redirect(url('/item.php?id=' . $id));
    }

    public function delete(): void
    {
        Auth::requireAuth();

        if (!Request::isPost()) {
            Session::flash('warning', 'Metode penghapusan tidak valid.');
            redirect(url('/dashboard.php'));
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token sesi kedaluwarsa.');
            redirect(url('/dashboard.php'));
        }

        $id = (int)Request::post('id', 0);
        $report = Report::findById($id, true);
        $isAdmin = Auth::isAdmin();

        if (!$report || ((int)$report['user_id'] !== (int)Auth::id() && !$isAdmin)) {
            Session::flash('error', 'Akses ditolak.');
            redirect(url('/dashboard.php'));
        }

        if (!$isAdmin && in_array($report['status'], ['claim_pending', 'returned', 'resolved'], true)) {
            Session::flash('error', 'Laporan yang sedang diklaim atau telah selesai tidak dapat dihapus.');
            redirect(url('/dashboard.php'));
        }

        if (Report::deleteWithFiles($id)) {
            Session::flash('success', 'Laporan beserta berkas lampiran berhasil dihapus.');
        } else {
            Session::flash('error', 'Gagal menghapus laporan.');
        }

        redirect(url($isAdmin ? '/admin/reports.php' : '/dashboard.php'));
    }
}
