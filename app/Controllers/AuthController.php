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
            redirect(url('/dashboard.php'));
        }

        echo View::render('auth.login', [
            'pageTitle' => 'Masuk Akun TitikTemu',
        ], 'layouts.auth');
    }

    public function login(): void
    {
        if (!CSRF::validate(Request::post('_token'))) {
            Session::flash('error', 'Token keamanan sesi kedaluwarsa. Silakan muat ulang halaman.');
            redirect(url('/login.php'));
        }

        $email = trim((string)Request::post('email'));
        $password = (string)Request::post('password');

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
            if (Auth::isAdmin()) {
                redirect(url('/admin/index.php'));
            } else {
                redirect(url('/dashboard.php'));
            }
        } else {
            Session::flash('error', 'Email atau kata sandi tidak cocok. Silakan coba kembali.');
            Session::flash('old', ['email' => $email]);
            redirect(url('/login.php'));
        }
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            redirect(url('/dashboard.php'));
        }

        echo View::render('auth.register', [
            'pageTitle' => 'Daftar Akun Mahasiswa TitikTemu',
        ], 'layouts.auth');
    }

    public function register(): void
    {
        if (!CSRF::validate(Request::post('_token'))) {
            Session::flash('error', 'Token keamanan sesi kedaluwarsa. Silakan muat ulang halaman.');
            redirect(url('/register.php'));
        }

        $fullName = trim((string)Request::post('full_name'));
        $email = trim((string)Request::post('email'));
        $password = (string)Request::post('password');
        $passwordConfirm = (string)Request::post('password_confirmation');
        $phone = trim((string)Request::post('phone'));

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
        ]);

        if (User::findByEmail($email)) {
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
            'phone'     => $phone ?: null,
            'role'      => 'student',
        ]);

        if ($userId) {
            Auth::attempt($email, $password);
            Session::flash('success', 'Pendaftaran akun berhasil! Selamat datang di TitikTemu.');
            redirect(url('/dashboard.php'));
        } else {
            Session::flash('error', 'Gagal mendaftarkan akun. Silakan coba kembali beberapa saat lagi.');
            redirect(url('/register.php'));
        }
    }

    public function logout(): void
    {
        Auth::logout();
        Session::flash('success', 'Anda telah berhasil keluar dari sistem.');
        redirect(url('/login.php'));
    }
}
