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
        if (str_starts_with($path, 'assets/') || str_starts_with($path, 'uploads/')) {
            return url('/' . $path);
        }
        return url('/assets/' . $path);
    }
}

if (!function_exists('picture_asset')) {
    /**
     * Render a <picture> with an optimized WebP <source> (when present on disk)
     * and PNG/original fallback <img> with explicit intrinsic dimensions.
     *
     * @param array<string, string|int|bool|null> $attrs
     */
    function picture_asset(string $path, string $alt = '', string $class = '', array $attrs = []): string
    {
        $cleanPath = ltrim($path, '/');
        $diskRelative = (str_starts_with($cleanPath, 'assets/') || str_starts_with($cleanPath, 'uploads/'))
            ? $cleanPath
            : 'assets/' . $cleanPath;

        $publicRoot = dirname(__DIR__, 2) . '/public/';
        $fullFallbackPath = $publicRoot . $diskRelative;
        $webpRelative = null;

        if (str_ends_with(strtolower($diskRelative), '.png')) {
            $candidate = substr($diskRelative, 0, -4) . '.webp';
            if (is_file($publicRoot . $candidate)) {
                $webpRelative = $candidate;
            }
        }

        if (is_file($fullFallbackPath) && !isset($attrs['width']) && !isset($attrs['height'])) {
            $imgInfo = @getimagesize($fullFallbackPath);
            if (is_array($imgInfo) && !empty($imgInfo[0]) && !empty($imgInfo[1])) {
                $attrs['width'] = (string)$imgInfo[0];
                $attrs['height'] = (string)$imgInfo[1];
            }
        }

        $imgAttrs = ['src' => asset($cleanPath), 'alt' => $alt];
        if ($class !== '') {
            $imgAttrs['class'] = $class;
        }
        foreach ($attrs as $k => $v) {
            if ($v === null || $v === false) {
                continue;
            }
            $imgAttrs[$k] = $v === true ? 'true' : (string)$v;
        }

        $attrHtml = '';
        foreach ($imgAttrs as $k => $v) {
            $attrHtml .= ' ' . e($k) . '="' . e($v) . '"';
        }

        $imgTag = '<img' . $attrHtml . '>';
        if ($webpRelative !== null) {
            return '<picture><source srcset="' . e(asset($webpRelative)) . '" type="image/webp">' . $imgTag . '</picture>';
        }
        return $imgTag;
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
    function old(?string $key = null, mixed $default = ''): mixed
    {
        static $cachedOld = null;

        if ($key === null) {
            $cachedOld = null;
            return null;
        }

        $flashed = Session::flash('old');
        if (is_array($flashed)) {
            $cachedOld = $flashed;
        }

        if ($cachedOld === null) {
            $legacy = Session::get('__old_inputs', []);
            return is_array($legacy) ? ($legacy[$key] ?? $default) : $default;
        }

        return $cachedOld[$key] ?? $default;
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

if (!function_exists('status_meta')) {
    /**
     * @return array{label: string, class: string}
     */
    function status_meta(string $status): array
    {
        $map = [
            'published'        => ['label' => 'Terbit', 'class' => 'chip-published'],
            'pending_review'   => ['label' => 'Menunggu Review', 'class' => 'chip-pending_review'],
            'claim_pending'    => ['label' => 'Proses Serah Terima', 'class' => 'chip-claim_pending'],
            'handover_pending' => ['label' => 'Siap Serah Terima', 'class' => 'chip-handover_pending'],
            'returned'         => ['label' => 'Sudah Dikembalikan', 'class' => 'chip-returned'],
            'resolved'         => ['label' => 'Selesai', 'class' => 'chip-resolved'],
            'rejected'         => ['label' => 'Ditolak', 'class' => 'chip-rejected'],
            'archived'         => ['label' => 'Diarsipkan', 'class' => 'chip-archived'],
            'pending'          => ['label' => 'Menunggu Tanggapan', 'class' => 'chip-pending'],
            'approved'         => ['label' => 'Selesai Serah Terima', 'class' => 'chip-approved'],
            'cancelled'        => ['label' => 'Dibatalkan', 'class' => 'chip-cancelled'],
        ];

        return $map[$status] ?? ['label' => ucfirst(str_replace('_', ' ', $status)), 'class' => 'chip-neutral'];
    }
}

if (!function_exists('status_label')) {
    function status_label(string $status): string
    {
        return status_meta($status)['label'];
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $info = status_meta($status);
        return '<span class="status-chip ' . e($info['class']) . '">' . e($info['label']) . '</span>';
    }
}
