<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\User;

class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect(url(Auth::isAdmin() ? '/admin/index.php' : '/dashboard.php'));
        }

        echo View::render('auth.login', [
            'pageTitle' => 'Masuk Akun TitikTemu',
        ], 'layouts.auth');
    }

    public function login(): void
    {
        if (!Request::isPost()) {
            redirect(url('/login.php'));
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token keamanan sesi kedaluwarsa. Silakan muat ulang halaman.');
            redirect(url('/login.php'));
        }

        $email = trim((string)Request::post('email', ''));
        $password = (string)Request::post('password', '');

        $validator = Validator::make([
            'email'    => $email,
            'password' => $password,
        ], [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            Session::flash('old', ['email' => $email]);
            redirect(url('/login.php'));
        }

        if (Auth::attempt($email, $password)) {
            Session::flash('success', 'Selamat datang kembali di TitikTemu!');
            redirect(url(Auth::isAdmin() ? '/admin/index.php' : '/dashboard.php'));
        }

        $existing = User::findByEmail($email);
        if ($existing && (int)($existing['is_active'] ?? 1) !== 1 && password_verify($password, (string)$existing['password_hash'])) {
            Session::flash('error', 'Akun Anda saat ini sedang dinonaktifkan oleh administrator.');
        } else {
            Session::flash('error', 'Email atau kata sandi tidak cocok. Silakan coba kembali.');
        }

        Session::flash('old', ['email' => $email]);
        redirect(url('/login.php'));
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            redirect(url(Auth::isAdmin() ? '/admin/index.php' : '/dashboard.php'));
        }

        echo View::render('auth.register', [
            'pageTitle' => 'Daftar Akun Mahasiswa TitikTemu',
        ], 'layouts.auth');
    }

    public function register(): void
    {
        if (!Request::isPost()) {
            redirect(url('/register.php'));
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token keamanan sesi kedaluwarsa. Silakan muat ulang halaman.');
            redirect(url('/register.php'));
        }

        $fullName = trim((string)Request::post('full_name', ''));
        $email = trim((string)Request::post('email', ''));
        $password = (string)Request::post('password', '');
        $passwordConfirm = (string)Request::post('password_confirmation', '');
        $phone = trim((string)Request::post('phone', ''));

        $validator = Validator::make([
            'full_name'             => $fullName,
            'email'                 => $email,
            'password'              => $password,
            'password_confirmation' => $passwordConfirm,
            'phone'                 => $phone,
        ], [
            'full_name'             => 'required|min:3|max:100',
            'email'                 => 'required|email|max:150',
            'password'              => 'required|min:6',
            'password_confirmation' => 'required|matches:password',
            'phone'                 => 'max:30',
        ]);

        if ($email !== '' && User::findByEmail($email)) {
            $validator->addError('email', 'Email tersebut sudah terdaftar di sistem.');
        }

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            Session::flash('old', [
                'full_name' => $fullName,
                'email'     => $email,
                'phone'     => $phone,
            ]);
            redirect(url('/register.php'));
        }

        $userId = User::create([
            'full_name' => $fullName,
            'email'     => $email,
            'password'  => $password,
            'phone'     => $phone !== '' ? $phone : null,
            'role'      => 'student',
        ]);

        if ($userId) {
            Auth::attempt($email, $password);
            Session::flash('success', 'Pendaftaran akun berhasil! Selamat datang di TitikTemu.');
            redirect(url('/dashboard.php'));
        }

        Session::flash('error', 'Gagal mendaftarkan akun. Silakan coba kembali beberapa saat lagi.');
        redirect(url('/register.php'));
    }

    public function logout(): void
    {
        if (!Request::isPost()) {
            if (Auth::check()) {
                Session::flash('warning', 'Gunakan tombol Keluar pada menu akun untuk mengakhiri sesi.');
                redirect(url(Auth::isAdmin() ? '/admin/index.php' : '/dashboard.php'));
            }
            redirect(url('/login.php'));
        }

        if (!CSRF::validate((string)Request::post('_token', ''))) {
            Session::flash('error', 'Token keamanan sesi kedaluwarsa. Silakan ulangi dari menu akun.');
            if (Auth::check()) {
                redirect(url(Auth::isAdmin() ? '/admin/index.php' : '/dashboard.php'));
            }
            redirect(url('/login.php'));
        }

        Auth::logout();
        Session::flash('success', 'Anda telah berhasil keluar dari sistem.');
        redirect(url('/login.php'));
    }
}
