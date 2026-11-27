<?php

namespace App\Models;

use App\Core\Database;

class Location
{
    public static function getAll(): array
    {
        $stmt = Database::getConnection()->query('SELECT * FROM locations ORDER BY building ASC, name ASC');
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM locations WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByName(string $name, ?int $excludeId = null): ?array
    {
        $sql = 'SELECT * FROM locations WHERE LOWER(name) = LOWER(?)';
        $params = [trim($name)];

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

    public static function getDistinctBuildings(): array
    {
        $stmt = Database::getConnection()->query("SELECT DISTINCT building FROM locations WHERE building != '' ORDER BY building ASC");
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public static function exists(int $id): bool
    {
        $stmt = Database::getConnection()->prepare('SELECT 1 FROM locations WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetchColumn() !== false;
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO locations (name, building, description) VALUES (?, ?, ?)');
        $stmt->execute([$data['name'], $data['building'], $data['description'] ?? null]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $stmt = Database::getConnection()->prepare('UPDATE locations SET name = ?, building = ?, description = ? WHERE id = ?');
        return $stmt->execute([$data['name'], $data['building'], $data['description'] ?? null, $id]);
    }

    public static function delete(int $id): bool
    {
        if (self::hasReports($id)) {
            return false;
        }
        $stmt = Database::getConnection()->prepare('DELETE FROM locations WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function hasReports(int $id): bool
    {
        $stmt = Database::getConnection()->prepare('SELECT COUNT(*) FROM reports WHERE location_id = ?');
        $stmt->execute([$id]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
