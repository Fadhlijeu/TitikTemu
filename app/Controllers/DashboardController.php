<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;
use App\Models\Claim;
use App\Models\Report;
use App\Models\User;

class DashboardController
{
    public function index(): void
    {
        Auth::requireAuth();

        $userId = Auth::id();
        $user = Auth::user();

        $lostReports = Report::getByUser($userId, 'lost');
        $foundReports = Report::getByUser($userId, 'found');
        $claims = Claim::getByClaimantId($userId);

        echo View::render('student.dashboard', [
            'user'         => $user,
            'lostReports'  => $lostReports,
            'foundReports' => $foundReports,
            'claims'       => $claims,
            'pageTitle'    => 'Dashboard Mahasiswa',
        ], 'layouts.dashboard');
    }

    public function profile(): void
    {
        Auth::requireAuth();
        $user = Auth::user();

        echo View::render('student.profile', [
            'user'      => $user,
            'pageTitle' => 'Profil Pengguna',
        ], 'layouts.dashboard');
    }

    public function updateProfile(): void
    {
        Auth::requireAuth();

        if (!CSRF::validate(Request::post('_token'))) {
            Session::flash('error', 'Token sesi kedaluwarsa.');
            redirect(url('/profile.php'));
        }

        $userId = Auth::id();
        $fullName = trim((string)Request::post('full_name'));
        $phone = trim((string)Request::post('phone'));
        $newPassword = (string)Request::post('new_password');

        $data = [
            'full_name' => $fullName,
            'phone'     => $phone ?: null,
        ];

        if (!empty($newPassword)) {
            if (strlen($newPassword) < 6) {
                Session::flash('error', 'Kata sandi baru minimal 6 karakter.');
                redirect(url('/profile.php'));
            }
            $data['password'] = $newPassword;
        }

        User::update($userId, $data);
        Session::set('user_name', $fullName);
        Session::flash('success', 'Profil berhasil diperbarui.');
        redirect(url('/profile.php'));
    }
}
