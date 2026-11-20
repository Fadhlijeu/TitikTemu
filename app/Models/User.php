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
        if (isset($data['phone'])) {
            $fields[] = 'phone = ?';
            $params[] = $data['phone'];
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
}
