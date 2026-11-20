<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Request;
use App\Core\Session;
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

        $type = Request::get('type', 'lost');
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

        if (!CSRF::validate(Request::post('_token'))) {
            Session::flash('error', 'Token sesi kedaluwarsa. Silakan ulangi pengisian formulir.');
            redirect(url('/report-create.php'));
        }

        $data = [
            'report_type'     => Request::post('report_type'),
            'category_id'     => (int)Request::post('category_id'),
            'location_id'     => (int)Request::post('location_id'),
            'title'           => trim((string)Request::post('title')),
            'description'     => trim((string)Request::post('description')),
            'brand'           => trim((string)Request::post('brand')),
            'color'           => trim((string)Request::post('color')),
            'private_details' => trim((string)Request::post('private_details')),
            'event_date'      => Request::post('event_date'),
            'event_time'      => Request::post('event_time'),
            'user_id'         => Auth::id(),
            'status'          => 'published',
        ];

        $validator = Validator::make($data, [
            'report_type' => 'required|in:lost,found',
            'category_id' => 'required',
            'location_id' => 'required',
            'title'       => 'required|min:5|max:200',
            'description' => 'required|min:15',
            'event_date'  => 'required|date',
        ]);

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            Session::flash('old', $data);
            redirect(url('/report-create.php?type=' . $data['report_type']));
        }

        $reportId = Report::create($data);

        if ($reportId) {
            // Process Image Uploads
            $this->handleImageUploads($reportId);

            Session::flash('success', 'Laporan berhasil dibuat dan langsung terbit di katalog.');
            redirect(url('/item.php?id=' . $reportId));
        } else {
            Session::flash('error', 'Gagal menyimpan laporan.');
            redirect(url('/report-create.php?type=' . $data['report_type']));
        }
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

        // Only author or admin can edit
        if ($report['user_id'] != Auth::id() && !Auth::isAdmin()) {
            Session::flash('error', 'Anda tidak memiliki hak akses untuk mengedit laporan ini.');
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

        if (!CSRF::validate(Request::post('_token'))) {
            Session::flash('error', 'Token sesi kedaluwarsa.');
            redirect(url('/dashboard.php'));
        }

        $id = (int)Request::post('id', 0);
        $report = Report::findById($id, true);

        if (!$report || ($report['user_id'] != Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Akses ditolak.');
            redirect(url('/dashboard.php'));
        }

        $data = [
            'category_id'     => (int)Request::post('category_id'),
            'location_id'     => (int)Request::post('location_id'),
            'title'           => trim((string)Request::post('title')),
            'description'     => trim((string)Request::post('description')),
            'brand'           => trim((string)Request::post('brand')),
            'color'           => trim((string)Request::post('color')),
            'private_details' => trim((string)Request::post('private_details')),
            'event_date'      => Request::post('event_date'),
            'event_time'      => Request::post('event_time'),
        ];

        $validator = Validator::make($data, [
            'category_id' => 'required',
            'location_id' => 'required',
            'title'       => 'required|min:5|max:200',
            'description' => 'required|min:15',
            'event_date'  => 'required|date',
        ]);

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            redirect(url('/report-edit.php?id=' . $id));
        }

        Report::update($id, $data);
        $this->handleImageUploads($id);

        Session::flash('success', 'Laporan berhasil diperbarui.');
        redirect(url('/item.php?id=' . $id));
    }

    public function delete(): void
    {
        Auth::requireAuth();

        if (!CSRF::validate(Request::post('_token'))) {
            Session::flash('error', 'Token sesi kedaluwarsa.');
            redirect(url('/dashboard.php'));
        }

        $id = (int)Request::post('id', 0);
        $report = Report::findById($id, true);

        if (!$report || ($report['user_id'] != Auth::id() && !Auth::isAdmin())) {
            Session::flash('error', 'Akses ditolak.');
            redirect(url('/dashboard.php'));
        }

        Report::delete($id);
        Session::flash('success', 'Laporan berhasil dihapus.');
        redirect(url('/dashboard.php'));
    }

    private function handleImageUploads(int $reportId): void
    {
        if (empty($_FILES['images']) || empty($_FILES['images']['name'][0])) {
            return;
        }

        $files = $_FILES['images'];
        $count = count($files['name']);
        $maxImages = 4;
        $maxBytes = 5 * 1024 * 1024; // 5 MB
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];

        $uploadDir = dirname(__DIR__, 2) . '/public/uploads/reports/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $uploadedCount = count(ReportImage::getByReportId($reportId));

        for ($i = 0; $i < $count && ($uploadedCount + $i) < $maxImages; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            if ($files['size'][$i] > $maxBytes) {
                continue;
            }

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $files['tmp_name'][$i]);
            finfo_close($finfo);

            if (!in_array($mime, $allowedMimes, true)) {
                continue;
            }

            $ext = match ($mime) {
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
                'image/svg+xml' => 'svg',
                default      => 'jpg',
            };

            $safeFileName = 'report_' . $reportId . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $destination = $uploadDir . $safeFileName;

            if (move_uploaded_file($files['tmp_name'][$i], $destination)) {
                $publicPath = 'uploads/reports/' . $safeFileName;
                ReportImage::create(
                    $reportId,
                    $publicPath,
                    $files['name'][$i],
                    $mime,
                    $files['size'][$i],
                    $uploadedCount + $i
                );
            }
        }
    }
}
