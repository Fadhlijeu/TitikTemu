<?php

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Session;
use App\Core\View;

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        return dirname(__DIR__, 2) . ($path ? DIRECTORY_SEPARATOR . ltrim($path, '/\\') : '');
    }
}

if (!function_exists('base_url')) {
    function base_url(): string
    {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $pos = strpos($scriptName, '/public');
        if ($pos !== false) {
            return substr($scriptName, 0, $pos + 7); // includes '/public'
        }
        return '';
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $base = base_url();
        $path = '/' . ltrim($path, '/');
        return $base . $path;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        $path = ltrim($path, '/');
        if (str_starts_with($path, 'assets/')) {
            return url('/' . $path);
        }
        return url('/assets/' . $path);
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return CSRF::token();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return CSRF::field();
    }
}

if (!function_exists('auth')) {
    function auth(): string
    {
        return Auth::class;
    }
}

if (!function_exists('user')) {
    function user(): ?array
    {
        return Auth::user();
    }
}

if (!function_exists('flash')) {
    function flash(string $key, mixed $value = null): mixed
    {
        return Session::flash($key, $value);
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        $oldInputs = Session::get('__old_inputs', []);
        return $oldInputs[$key] ?? $default;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $date): string
    {
        if (!$date) return '-';
        $timestamp = strtotime($date);
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $d = date('j', $timestamp);
        $m = (int)date('n', $timestamp);
        $y = date('Y', $timestamp);
        return "{$d} {$months[$m]} {$y}";
    }
}

if (!function_exists('format_datetime')) {
    function format_datetime(?string $datetime): string
    {
        if (!$datetime) return '-';
        return format_date($datetime) . ' ' . date('H:i', strtotime($datetime));
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $map = [
            'published'      => ['label' => 'Terbit', 'class' => 'badge-published'],
            'pending_review' => ['label' => 'Menunggu Review', 'class' => 'badge-pending'],
            'claim_pending'  => ['label' => 'Klaim Diproses', 'class' => 'badge-claim-pending'],
            'returned'       => ['label' => 'Sudah Dikembalikan', 'class' => 'badge-returned'],
            'resolved'       => ['label' => 'Selesai', 'class' => 'badge-resolved'],
            'rejected'       => ['label' => 'Ditolak', 'class' => 'badge-rejected'],
            'archived'       => ['label' => 'Diarsipkan', 'class' => 'badge-archived'],
            'pending'        => ['label' => 'Menunggu Verifikasi', 'class' => 'badge-pending'],
            'approved'       => ['label' => 'Disetujui', 'class' => 'badge-returned'],
            'cancelled'      => ['label' => 'Dibatalkan', 'class' => 'badge-archived'],
        ];

        $info = $map[$status] ?? ['label' => ucfirst($status), 'class' => 'badge-neutral'];
        return '<span class="status-badge ' . $info['class'] . '">' . e($info['label']) . '</span>';
    }
}
