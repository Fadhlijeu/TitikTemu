<?php

namespace App\Models;

use App\Core\Database;

class Category
{
    public static function getAll(): array
    {
        $stmt = Database::getConnection()->query('SELECT * FROM categories ORDER BY name ASC');
        return $stmt->fetchAll();
    }

    /**
     * Paginated category list for admin panel.
     *
     * @return array{items: array<int, array<string, mixed>>, total: int, page: int, per_page: int, total_pages: int}
     */
    public static function paginate(int $page = 1, int $perPage = 10): array
    {
        $db = Database::getConnection();
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $total = (int)$db->query('SELECT COUNT(*) FROM categories')->fetchColumn();
        $offset = ($page - 1) * $perPage;

        $stmt = $db->prepare('SELECT * FROM categories ORDER BY name ASC LIMIT ? OFFSET ?');
        $stmt->bindValue(1, $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items'       => $stmt->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, (int)ceil($total / $perPage)),
        ];
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function generateSlug(string $name): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name) ?? '', '-'));
        return $slug !== '' ? $slug : 'kategori';
    }

    public static function findByNameOrSlug(string $name, string $slug, ?int $excludeId = null): ?array
    {
        $sql = 'SELECT * FROM categories WHERE (LOWER(name) = LOWER(?) OR LOWER(slug) = LOWER(?))';
        $params = [trim($name), trim($slug)];

        if ($excludeId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }

        $sql .= ' LIMIT 1';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function exists(int $id): bool
    {
        $stmt = Database::getConnection()->prepare('SELECT 1 FROM categories WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetchColumn() !== false;
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $slug = !empty($data['slug']) ? trim((string)$data['slug']) : self::generateSlug((string)$data['name']);
        $stmt = $db->prepare('INSERT INTO categories (name, slug, description, icon) VALUES (?, ?, ?, ?)');
        $stmt->execute([$data['name'], $slug, $data['description'] ?? null, $data['icon'] ?? 'package']);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $slug = !empty($data['slug']) ? trim((string)$data['slug']) : self::generateSlug((string)$data['name']);
        $stmt = Database::getConnection()->prepare('UPDATE categories SET name = ?, slug = ?, description = ?, icon = ? WHERE id = ?');
        return $stmt->execute([$data['name'], $slug, $data['description'] ?? null, $data['icon'] ?? 'package', $id]);
    }

    public static function delete(int $id): bool
    {
        if (self::hasReports($id)) {
            return false;
        }
        $stmt = Database::getConnection()->prepare('DELETE FROM categories WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function hasReports(int $id): bool
    {
        $stmt = Database::getConnection()->prepare('SELECT COUNT(*) FROM reports WHERE category_id = ?');
        $stmt->execute([$id]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
