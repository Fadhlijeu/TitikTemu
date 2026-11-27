<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public static function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT id, full_name, email, password_hash, role, phone, is_active, created_at, updated_at FROM users WHERE id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT id, full_name, email, password_hash, role, phone, is_active, created_at, updated_at FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([trim(strtolower($email))]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO users (full_name, email, password_hash, role, phone, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([
            $data['full_name'],
            trim(strtolower($data['email'])),
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['role'] ?? 'student',
            $data['phone'] ?? null,
            $data['is_active'] ?? 1,
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [];

        if (isset($data['full_name'])) {
            $fields[] = 'full_name = ?';
            $params[] = $data['full_name'];
        }
        if (array_key_exists('phone', $data)) {
            $fields[] = 'phone = ?';
            $phone = $data['phone'] !== null ? trim((string)$data['phone']) : null;
            $params[] = ($phone === '') ? null : $phone;
        }
        if (isset($data['role'])) {
            $fields[] = 'role = ?';
            $params[] = $data['role'];
        }
        if (isset($data['is_active'])) {
            $fields[] = 'is_active = ?';
            $params[] = (int)$data['is_active'];
        }
        if (!empty($data['password'])) {
            $fields[] = 'password_hash = ?';
            $params[] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $id;
        $sql = 'UPDATE users SET ' . implode(', ', $fields) . ', updated_at = NOW() WHERE id = ?';
        $stmt = Database::getConnection()->prepare($sql);
        return $stmt->execute($params);
    }

    public static function getAll(): array
    {
        $stmt = Database::getConnection()->query(
            'SELECT id, full_name, email, role, phone, is_active, created_at FROM users ORDER BY id DESC'
        );
        return $stmt->fetchAll();
    }

    public static function countAll(): int
    {
        return (int)Database::getConnection()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public static function countActiveAdmins(): int
    {
        return (int)Database::getConnection()->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_active = 1")->fetchColumn();
    }

    public static function getActiveAdminIds(): array
    {
        $stmt = Database::getConnection()->query("SELECT id FROM users WHERE role = 'admin' AND is_active = 1");
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /**
     * @return array{ok: bool, is_active: ?int, error: ?string}
     */
    public static function toggleActive(int $id, ?int $actorAdminId = null): array
    {
        if ($actorAdminId !== null && $actorAdminId === $id) {
            return ['ok' => false, 'is_active' => null, 'error' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.'];
        }

        $user = self::findById($id);
        if (!$user) {
            return ['ok' => false, 'is_active' => null, 'error' => 'Pengguna tidak ditemukan.'];
        }

        $nextActive = ((int)$user['is_active'] === 1) ? 0 : 1;
        if ($user['role'] === 'admin' && $nextActive === 0 && self::countActiveAdmins() <= 1) {
            return ['ok' => false, 'is_active' => null, 'error' => 'Minimal harus ada satu administrator aktif.'];
        }

        $ok = self::update($id, ['is_active' => $nextActive]);
        if (!$ok) {
            return ['ok' => false, 'is_active' => null, 'error' => 'Gagal memperbarui status pengguna.'];
        }

        return ['ok' => true, 'is_active' => $nextActive, 'error' => null];
    }
}
