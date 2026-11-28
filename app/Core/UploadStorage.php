<?php

namespace App\Core;

use App\Models\ClaimEvidence;
use App\Models\ReportImage;

class UploadStorage
{
    public const MAX_FILE_BYTES = 5 * 1024 * 1024;

    private const REPORT_IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    private const CLAIM_EVIDENCE_MIMES = [
        'image/jpeg'      => 'jpg',
        'image/png'       => 'png',
        'image/webp'      => 'webp',
        'application/pdf' => 'pdf',
    ];

    /** @var callable|null */
    private static $moveHandler = null;
    private static ?string $publicRoot = null;

    public static function setMoveHandler(?callable $handler): void
    {
        self::$moveHandler = $handler;
    }

    public static function setPublicRoot(?string $publicRoot): void
    {
        self::$publicRoot = $publicRoot !== null ? rtrim($publicRoot, "/\\") : null;
    }

    private static function getPublicRoot(): string
    {
        return self::$publicRoot ?? (dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public');
    }

    /**
     * Store up to $maxTotal report images (JPEG/PNG/WEBP only; SVG strictly rejected).
     *
     * @return array{stored: string[], errors: string[]}
     */
    public static function storeReportImages(int $reportId, array $files, int $maxTotal = 5, bool $persistRecord = true): array
    {
        $stored = [];
        $errors = [];

        $normalized = self::normalizeFilesArray($files);
        if (empty($normalized)) {
            return ['stored' => $stored, 'errors' => $errors];
        }

        $existingImages = $persistRecord ? ReportImage::getByReportId($reportId) : [];
        $currentCount = count($existingImages);
        $nextSortOrder = 1;
        foreach ($existingImages as $img) {
            $nextSortOrder = max($nextSortOrder, (int)($img['sort_order'] ?? 0) + 1);
        }

        $uploadDir = self::getPublicRoot() . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'reports';
        if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            $errors[] = 'Gagal menyiapkan direktori penyimpanan gambar laporan.';
            return ['stored' => $stored, 'errors' => $errors];
        }

        foreach ($normalized as $file) {
            $errCode = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
            $rawName = (string)($file['name'] ?? '');
            $tmpName = (string)($file['tmp_name'] ?? '');

            if ($errCode === UPLOAD_ERR_NO_FILE || ($rawName === '' && $tmpName === '')) {
                continue;
            }

            if ($currentCount >= $maxTotal) {
                $errors[] = "Maksimal {$maxTotal} foto per laporan.";
                break;
            }

            if ($errCode !== UPLOAD_ERR_OK) {
                $errors[] = self::uploadErrorMessage($rawName, $errCode);
                continue;
            }

            $validation = self::validateFile($file, self::REPORT_IMAGE_MIMES);
            if ($validation['error'] !== null) {
                $errors[] = $validation['error'];
                continue;
            }

            $mime = $validation['mime'];
            $ext = $validation['ext'];
            $sizeBytes = $validation['size'];
            $originalName = self::sanitizeOriginalName($rawName, 'image.' . $ext);

            $fileName = 'report_' . $reportId . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $destPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;
            $relativePath = 'uploads/reports/' . $fileName;

            if (!self::moveFile($tmpName, $destPath)) {
                $errors[] = "Gagal menyimpan file \"{$originalName}\".";
                continue;
            }

            if ($persistRecord) {
                try {
                    ReportImage::create(
                        $reportId,
                        $relativePath,
                        $originalName,
                        $mime,
                        $sizeBytes,
                        $nextSortOrder
                    );
                } catch (\Throwable $e) {
                    self::deleteStoredFile($relativePath);
                    $errors[] = "Gagal mencatat gambar \"{$originalName}\" ke database.";
                    continue;
                }
            }

            $stored[] = $relativePath;
            $currentCount++;
            $nextSortOrder++;
        }

        return ['stored' => $stored, 'errors' => $errors];
    }

    /**
     * Store a single claim evidence file (JPEG/PNG/WEBP/PDF; SVG strictly rejected).
     *
     * @return array{stored: ?string, errors: string[]}
     */
    public static function storeClaimEvidence(int $claimId, array $file, bool $persistRecord = true): array
    {
        $errors = [];
        $errCode = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
        $rawName = (string)($file['name'] ?? '');
        $tmpName = (string)($file['tmp_name'] ?? '');

        if ($errCode === UPLOAD_ERR_NO_FILE || ($rawName === '' && $tmpName === '')) {
            return ['stored' => null, 'errors' => []];
        }

        if ($errCode !== UPLOAD_ERR_OK) {
            $errors[] = self::uploadErrorMessage($rawName, $errCode);
            return ['stored' => null, 'errors' => $errors];
        }

        $validation = self::validateFile($file, self::CLAIM_EVIDENCE_MIMES);
        if ($validation['error'] !== null) {
            $errors[] = $validation['error'];
            return ['stored' => null, 'errors' => $errors];
        }

        $uploadDir = self::getPublicRoot() . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'claims';
        if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            $errors[] = 'Gagal menyiapkan direktori penyimpanan bukti klaim.';
            return ['stored' => null, 'errors' => $errors];
        }

        $mime = $validation['mime'];
        $ext = $validation['ext'];
        $sizeBytes = $validation['size'];
        $originalName = self::sanitizeOriginalName($rawName, 'evidence.' . $ext);

        $fileName = 'claim_' . $claimId . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;
        $relativePath = 'uploads/claims/' . $fileName;

        if (!self::moveFile($tmpName, $destPath)) {
            $errors[] = "Gagal menyimpan bukti \"{$originalName}\".";
            return ['stored' => null, 'errors' => $errors];
        }

        if ($persistRecord) {
            try {
                ClaimEvidence::create(
                    $claimId,
                    $relativePath,
                    $originalName,
                    $mime,
                    $sizeBytes
                );
            } catch (\Throwable $e) {
                self::deleteStoredFile($relativePath);
                $errors[] = "Gagal mencatat bukti \"{$originalName}\" ke database.";
                return ['stored' => null, 'errors' => $errors];
            }
        }

        return ['stored' => $relativePath, 'errors' => []];
    }

    /**
     * Safely delete an uploaded file strictly inside public/uploads/.
     * Never deletes assets/images/* or traverses outside public/uploads/.
     */
    public static function deleteStoredFile(string $relativePath): bool
    {
        if ($relativePath === '' || str_contains($relativePath, "\0")) {
            return false;
        }

        $normalized = ltrim(str_replace('\\', '/', trim($relativePath)), '/');
        if (!str_starts_with($normalized, 'uploads/')) {
            return false;
        }

        $publicRoot = self::getPublicRoot();
        $uploadsBase = realpath($publicRoot . DIRECTORY_SEPARATOR . 'uploads');
        if ($uploadsBase === false) {
            return false;
        }

        $candidate = $publicRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
        $realTarget = realpath($candidate);
        if ($realTarget === false || !is_file($realTarget)) {
            return false;
        }

        $basePrefix = rtrim($uploadsBase, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (DIRECTORY_SEPARATOR === '\\') {
            if (!str_starts_with(strtolower($realTarget), strtolower($basePrefix))) {
                return false;
            }
        } else {
            if (!str_starts_with($realTarget, $basePrefix)) {
                return false;
            }
        }

        return @unlink($realTarget);
    }

    private static function normalizeFilesArray(array $files): array
    {
        if (empty($files)) {
            return [];
        }

        // Standard multi-upload $_FILES['images'] shape
        if (isset($files['name']) && is_array($files['name'])) {
            $list = [];
            foreach (array_keys($files['name']) as $idx) {
                $list[] = [
                    'name'     => $files['name'][$idx] ?? '',
                    'type'     => $files['type'][$idx] ?? '',
                    'tmp_name' => $files['tmp_name'][$idx] ?? '',
                    'error'    => $files['error'][$idx] ?? UPLOAD_ERR_NO_FILE,
                    'size'     => $files['size'][$idx] ?? 0,
                ];
            }
            return $list;
        }

        // Single $_FILES['image'] shape
        if (isset($files['name'])) {
            return [$files];
        }

        // Already a list of normalized file entries
        $list = [];
        foreach ($files as $entry) {
            if (is_array($entry) && isset($entry['name'])) {
                $list[] = $entry;
            }
        }
        return $list;
    }

    /**
     * @return array{mime: ?string, ext: ?string, size: int, error: ?string}
     */
    private static function validateFile(array $file, array $allowedMimes): array
    {
        $tmpName = (string)($file['tmp_name'] ?? '');
        $rawName = (string)($file['name'] ?? 'file');
        $displayName = self::sanitizeOriginalName($rawName, 'file');

        if ($tmpName === '' || !is_file($tmpName)) {
            return ['mime' => null, 'ext' => null, 'size' => 0, 'error' => "File sementara \"{$displayName}\" tidak ditemukan."];
        }

        $actualSize = @filesize($tmpName);
        $reportedSize = (int)($file['size'] ?? 0);
        if ($actualSize === false || $actualSize <= 0 || $reportedSize <= 0) {
            return ['mime' => null, 'ext' => null, 'size' => 0, 'error' => "File \"{$displayName}\" kosong atau tidak valid."];
        }

        if ($actualSize > self::MAX_FILE_BYTES || $reportedSize > self::MAX_FILE_BYTES) {
            return ['mime' => null, 'ext' => null, 'size' => 0, 'error' => "Ukuran file \"{$displayName}\" melebihi batas maksimal 5 MB."];
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo !== false ? finfo_file($finfo, $tmpName) : false;
        if ($finfo !== false && PHP_VERSION_ID < 80500) {
            finfo_close($finfo);
        }

        if (!is_string($mime) || $mime === 'image/svg+xml' || !isset($allowedMimes[$mime])) {
            return ['mime' => null, 'ext' => null, 'size' => 0, 'error' => "Format file \"{$displayName}\" tidak diizinkan."];
        }

        if ($mime === 'application/pdf') {
            $fh = @fopen($tmpName, 'rb');
            $header = $fh !== false ? fread($fh, 5) : false;
            if ($fh !== false) {
                fclose($fh);
            }
            if ($header !== '%PDF-') {
                return ['mime' => null, 'ext' => null, 'size' => 0, 'error' => "File PDF \"{$displayName}\" rusak atau tidak valid."];
            }
        } else {
            $imgInfo = @getimagesize($tmpName);
            if ($imgInfo === false || ($imgInfo[0] ?? 0) <= 0 || ($imgInfo[1] ?? 0) <= 0 || ($imgInfo['mime'] ?? '') !== $mime) {
                return ['mime' => null, 'ext' => null, 'size' => 0, 'error' => "File gambar \"{$displayName}\" rusak atau bukan gambar yang valid."];
            }
        }

        return [
            'mime'  => $mime,
            'ext'   => $allowedMimes[$mime],
            'size'  => (int)$actualSize,
            'error' => null,
        ];
    }

    private static function moveFile(string $tmpName, string $destPath): bool
    {
        if (self::$moveHandler !== null) {
            return (bool)(self::$moveHandler)($tmpName, $destPath);
        }

        return is_uploaded_file($tmpName) && move_uploaded_file($tmpName, $destPath);
    }

    private static function sanitizeOriginalName(string $rawName, string $fallback): string
    {
        $base = basename(str_replace('\\', '/', $rawName));
        $base = preg_replace('/[\x00-\x1F\x7F]/u', '', $base) ?? '';
        $base = trim($base);
        if ($base === '') {
            return $fallback;
        }
        return mb_substr($base, 0, 255, 'UTF-8');
    }

    private static function uploadErrorMessage(string $rawName, int $code): string
    {
        $name = self::sanitizeOriginalName($rawName, 'file');
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "Ukuran file \"{$name}\" melebihi batas maksimal server.",
            UPLOAD_ERR_PARTIAL                        => "Upload file \"{$name}\" terputus sebelum selesai.",
            default                                   => "Gagal mengunggah file \"{$name}\" (kode {$code}).",
        };
    }
}
