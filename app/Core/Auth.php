<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        Session::start();
        $user = User::findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!$user['is_active']) {
            return false;
        }

        if (password_verify($password, $user['password_hash'])) {
            // Session regeneration on authentication
            session_regenerate_id(true);

            Session::set('user_id', (int)$user['id']);
            Session::set('user_role', $user['role']);
            Session::set('user_name', $user['full_name']);
            Session::set('user_email', $user['email']);
            return true;
        }

        return false;
    }

    public static function check(): bool
    {
        Session::start();
        return Session::has('user_id');
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        $userId = Session::get('user_id');
        return User::findById((int)$userId);
    }

    public static function id(): ?int
    {
        return Session::get('user_id');
    }

    public static function role(): string
    {
        return Session::get('user_role', 'guest');
    }

    public static function isAdmin(): bool
    {
        return self::check() && self::role() === 'admin';
    }

    public static function isStudent(): bool
    {
        return self::check() && self::role() === 'student';
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            Session::flash('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
            header('Location: ' . url('/login.php'));
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireAuth();
        if (!self::isAdmin()) {
            http_response_code(403);
            Session::flash('error', 'Akses ditolak. Halaman ini hanya dapat diakses oleh Administrator.');
            header('Location: ' . url('/dashboard.php'));
            exit;
        }
    }

    public static function logout(): void
    {
        Session::destroy();
    }
}
