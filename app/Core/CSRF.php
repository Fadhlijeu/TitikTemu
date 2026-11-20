<?php

namespace App\Core;

class CSRF
{
    public static function token(): string
    {
        Session::start();
        $token = Session::get('__csrf_token');
        if (!$token) {
            $token = bin2hex(random_bytes(32));
            Session::set('__csrf_token', $token);
        }
        return $token;
    }

    public static function validate(?string $token): bool
    {
        Session::start();
        $sessionToken = Session::get('__csrf_token');
        if (empty($sessionToken) || empty($token)) {
            return false;
        }
        return hash_equals($sessionToken, $token);
    }

    public static function field(): string
    {
        $token = self::token();
        return '<input type="hidden" name="_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }
}
