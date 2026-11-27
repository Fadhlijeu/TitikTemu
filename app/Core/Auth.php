<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    private static ?array $cachedUser = null;
    private static ?int $cachedUserId = null;

    public static function clearCache(): void
    {
        self::$cachedUser = null;
        self::$cachedUserId = null;
    }

    private static function invalidateAuthSession(): void
    {
        self::clearCache();
        Session::remove('user_id');
        Session::remove('user_role');
        Session::remove('user_name');
        Session::remove('user_email');
        Session::remove('__csrf_token');
        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
            session_regenerate_id(true);
        }
    }

    public static function attempt(string $email, string $password): bool
    {
        Session::start();
        $user = User::findByEmail($email);

        if (!$user) {
            return false;
        }

        if ((int)($user['is_active'] ?? 0) !== 1) {
            return false;
        }

        if (password_verify($password, $user['password_hash'])) {
            // Session regeneration on authentication
            if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
                session_regenerate_id(true);
            }

            Session::set('user_id', (int)$user['id']);
            Session::set('user_role', $user['role']);
            Session::set('user_name', $user['full_name']);
            Session::set('user_email', $user['email']);
            self::$cachedUser = $user;
            self::$cachedUserId = (int)$user['id'];
            return true;
        }

        return false;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function user(): ?array
    {
        Session::start();
        $userId = Session::get('user_id');
        if (!$userId) {
            self::clearCache();
            return null;
        }

        $uid = (int)$userId;
        if (self::$cachedUser !== null && self::$cachedUserId === $uid) {
            if ((int)(self::$cachedUser['is_active'] ?? 0) !== 1) {
                self::invalidateAuthSession();
                return null;
            }
            return self::$cachedUser;
        }

        $user = User::findById($uid);
        if (!$user || (int)($user['is_active'] ?? 0) !== 1) {
            self::invalidateAuthSession();
            return null;
        }

        self::$cachedUser = $user;
        self::$cachedUserId = $uid;
        return $user;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int)$user['id'] : null;
    }

    public static function role(): string
    {
        $user = self::user();
        return $user ? (string)$user['role'] : 'guest';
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
        self::clearCache();
        Session::destroy();
    }
}
