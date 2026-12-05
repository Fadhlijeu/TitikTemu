<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Claim;
use App\Models\Notification;
use App\Models\Report;
use App\Models\User;
use App\Services\ItemMatcher;

class DashboardController
{
    public function index(): void
    {
        Auth::requireAuth();

        $userId = (int)Auth::id();
        $user = Auth::user();

        $lostReports = Report::getByUser($userId, 'lost');
        $foundReports = Report::getByUser($userId, 'found');
        $claims = Claim::getByClaimantId($userId);
        $incomingHandovers = Claim::getIncomingForReporter($userId);
        $notifications = Notification::getForUser($userId, 15);
        $unreadNotificationCount = Notification::unreadCount($userId);

        $matchSuggestions = [];
        foreach ($lostReports as $rep) {
            if (in_array($rep['status'], ['published', 'pending_review'], true)) {
                $matches = ItemMatcher::findMatchesForReport($rep, 3);
                if (!empty($matches)) {
                    $matchSuggestions[(int)$rep['id']] = $matches;
                }
            }
        }

        echo View::render('student.dashboard', [
            'user'                    => $user,
            'lostReports'             => $lostReports,
            'foundReports'            => $foundReports,
            'claims'                  => $claims,
            'incomingHandovers'       => $incomingHandovers,
            'notifications'           => $notifications,
            'unreadNotificationCount' => $unreadNotificationCount,
            'matchSuggestions'        => $matchSuggestions,
            'pageTitle'               => 'Dashboard Mahasiswa — TitikTemu',
        ], 'layouts.dashboard');
    }

    public function profile(): void
    {
        Auth::requireAuth();
        $user = Auth::user();

        echo View::render('student.profile', [
            'user'      => $user,
            'pageTitle' => 'Pengaturan Profil — TitikTemu',
        ], 'layouts.dashboard');
    }

    public function updateProfile(): void
    {
        Auth::requireAuth();

        if (!Request::isPost()) {
            redirect(url('/profile.php'));
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token keamanan sesi kedaluwarsa.');
            redirect(url('/profile.php'));
        }

        $userId = (int)Auth::id();
        $dbUser = User::findById($userId);
        if (!$dbUser) {
            Auth::logout();
            redirect(url('/login.php'));
        }

        $fullName = trim((string)Request::post('full_name', ''));
        $phone = trim((string)Request::post('phone', ''));
        $currentPassword = (string)Request::post('current_password', '');
        $newPassword = (string)Request::post('new_password', '');
        $confirmPassword = (string)Request::post('new_password_confirmation', '');

        $validator = Validator::make([
            'full_name' => $fullName,
            'phone'     => $phone,
        ], [
            'full_name' => 'required|min:3|max:100',
            'phone'     => 'max:30',
        ]);

        if ($newPassword !== '') {
            if ($currentPassword === '' || !password_verify($currentPassword, (string)$dbUser['password_hash'])) {
                $validator->addError('current_password', 'Kata sandi saat ini tidak sesuai.');
            }
            if (mb_strlen($newPassword, 'UTF-8') < 6) {
                $validator->addError('new_password', 'Kata sandi baru minimal 6 karakter.');
            }
            if ($confirmPassword !== '' && $newPassword !== $confirmPassword) {
                $validator->addError('new_password_confirmation', 'Konfirmasi kata sandi baru tidak cocok.');
            } elseif (Request::post('new_password_confirmation', null) !== null && $newPassword !== $confirmPassword) {
                $validator->addError('new_password_confirmation', 'Konfirmasi kata sandi baru tidak cocok.');
            }
        }

        if ($validator->fails()) {
            $errors = $validator->errors();
            Session::flash('errors', $errors);
            Session::flash('error', reset($errors));
            Session::flash('old', [
                'full_name' => $fullName,
                'phone'     => $phone,
            ]);
            redirect(url('/profile.php'));
        }

        $data = [
            'full_name' => $fullName,
            'phone'     => $phone !== '' ? $phone : null,
        ];

        if ($newPassword !== '') {
            $data['password'] = $newPassword;
        }

        User::update($userId, $data);
        Session::set('user_name', $fullName);
        Auth::clearCache();

        Session::flash('success', 'Profil berhasil diperbarui.');
        redirect(url('/profile.php'));
    }

    public function markNotificationsRead(): void
    {
        Auth::requireAuth();

        if (!Request::isPost()) {
            redirect(url('/dashboard.php'));
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token keamanan sesi kedaluwarsa.');
            redirect(url('/dashboard.php'));
        }

        $userId = (int)Auth::id();
        $notificationId = (int)Request::post('notification_id', 0);

        if ($notificationId > 0) {
            Notification::markRead($notificationId, $userId);
        } else {
            Notification::markAllRead($userId);
        }

        Session::flash('success', 'Notifikasi telah ditandai sudah dibaca.');
        redirect(url('/dashboard.php'));
    }
}
