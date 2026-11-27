<?php

declare(strict_types=1);

namespace App\Services;

use PDO;

/**
 * Deterministic seeder and SQL exporter for Campus Map entities (buildings, floors, rooms).
 */
class CampusMapSeeder
{
    public static function getRawData(): array
    {
        $path = dirname(__DIR__, 2) . '/database/campus_map_data.php';
        if (!file_exists($path)) {
            throw new \RuntimeException('Campus map data definition missing: ' . $path);
        }
        return require $path;
    }

    public static function seed(PDO $pdo): array
    {
        $data = self::getRawData();
        $pdo->exec('DELETE FROM campus_rooms');
        $pdo->exec('DELETE FROM campus_floors');
        $pdo->exec('DELETE FROM campus_buildings');

        $insBldg = $pdo->prepare(
            'INSERT INTO campus_buildings (code, name, campus_name, address, floors_count, pos_x, pos_z, width_m, depth_m, floor_height_m, verification_status, summary, source_notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $bldgIds = [];
        foreach ($data['buildings'] as $b) {
            $insBldg->execute([
                $b['code'],
                $b['name'],
                $b['campus_name'],
                $b['address'],
                $b['floors_count'],
                $b['pos_x'],
                $b['pos_z'],
                $b['width_m'],
                $b['depth_m'],
                $b['floor_height_m'],
                $b['verification_status'],
                $b['summary'],
                $b['source_notes'],
            ]);
            $bldgIds[$b['code']] = (int)$pdo->lastInsertId();
        }

        $insFloor = $pdo->prepare(
            'INSERT INTO campus_floors (building_id, floor_number, label, source_status, is_typical_layout, source_note, viewbox_w, viewbox_h, geometry_json)
             VALUES (?, ?, ?, ?, ?, ?, 1000, 1200, ?)'
        );
        $insRoom = $pdo->prepare(
            'INSERT INTO campus_rooms (building_id, floor_id, room_code, room_name, category, status, description, geometry_json, metadata_json)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $floorCount = 0;
        $roomCount = 0;
        foreach ($data['floors'] as $fl) {
            $bId = $bldgIds[$fl['building_code']];
            $insFloor->execute([
                $bId,
                $fl['floor_number'],
                $fl['label'],
                $fl['source_status'],
                $fl['is_typical_layout'],
                $fl['source_note'],
                json_encode($fl['geometry'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);
            $floorId = (int)$pdo->lastInsertId();
            $floorCount++;

            foreach ($fl['rooms'] as $rm) {
                $insRoom->execute([
                    $bId,
                    $floorId,
                    $rm['code'],
                    $rm['name'],
                    $rm['category'],
                    $rm['status'],
                    $rm['desc'],
                    json_encode($rm['geom'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    json_encode($rm['meta'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ]);
                $roomCount++;
            }
        }

        return [
            'buildings' => count($bldgIds),
            'floors' => $floorCount,
            'rooms' => $roomCount,
        ];
    }

    public static function exportSql(): string
    {
        $data = self::getRawData();
        $q = static function (mixed $v): string {
            if ($v === null) {
                return 'NULL';
            }
            if (is_int($v) || is_float($v)) {
                return (string)$v;
            }
            $s = str_replace(['\\', "'", "\r", "\n"], ['\\\\', "\\'", '\\r', '\\n'], (string)$v);
            return "'{$s}'";
        };

        $lines = [
            '-- 10. Campus Map Data (Gunadarma Kampus K Karawaci: Gedung 1 & Gedung 2)',
            'INSERT INTO `campus_buildings` (`id`, `code`, `name`, `campus_name`, `address`, `floors_count`, `pos_x`, `pos_z`, `width_m`, `depth_m`, `floor_height_m`, `verification_status`, `summary`, `source_notes`) VALUES',
        ];

        $bldgIds = [];
        $bIdx = 1;
        $bRows = [];
        foreach ($data['buildings'] as $b) {
            $bldgIds[$b['code']] = $bIdx;
            $bRows[] = sprintf(
                '(%d, %s, %s, %s, %s, %d, %.2F, %.2F, %.2F, %.2F, %.2F, %s, %s, %s)',
                $bIdx,
                $q($b['code']),
                $q($b['name']),
                $q($b['campus_name']),
                $q($b['address']),
                (int)$b['floors_count'],
                (float)$b['pos_x'],
                (float)$b['pos_z'],
                (float)$b['width_m'],
                (float)$b['depth_m'],
                (float)$b['floor_height_m'],
                $q($b['verification_status']),
                $q($b['summary']),
                $q($b['source_notes'])
            );
            $bIdx++;
        }
        $lines[] = implode(",\n", $bRows) . ";\n";

        $lines[] = 'INSERT INTO `campus_floors` (`id`, `building_id`, `floor_number`, `label`, `source_status`, `is_typical_layout`, `source_note`, `viewbox_w`, `viewbox_h`, `geometry_json`) VALUES';
        $flRows = [];
        $rmRows = [];
        $fId = 1;
        $rId = 1;
        foreach ($data['floors'] as $fl) {
            $bId = $bldgIds[$fl['building_code']];
            $geomJson = json_encode($fl['geometry'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $flRows[] = sprintf(
                '(%d, %d, %d, %s, %s, %d, %s, 1000, 1200, %s)',
                $fId,
                $bId,
                (int)$fl['floor_number'],
                $q($fl['label']),
                $q($fl['source_status']),
                (int)$fl['is_typical_layout'],
                $q($fl['source_note']),
                $q($geomJson)
            );
            foreach ($fl['rooms'] as $rm) {
                $rmGeomJson = json_encode($rm['geom'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $rmMetaJson = json_encode($rm['meta'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $rmRows[] = sprintf(
                    '(%d, %d, %d, %s, %s, %s, %s, %s, %s, %s)',
                    $rId,
                    $bId,
                    $fId,
                    $q($rm['code']),
                    $q($rm['name']),
                    $q($rm['category']),
                    $q($rm['status']),
                    $q($rm['desc']),
                    $q($rmGeomJson),
                    $q($rmMetaJson)
                );
                $rId++;
            }
            $fId++;
        }
        $lines[] = implode(",\n", $flRows) . ";\n";
        $lines[] = 'INSERT INTO `campus_rooms` (`id`, `building_id`, `floor_id`, `room_code`, `room_name`, `category`, `status`, `description`, `geometry_json`, `metadata_json`) VALUES';
        $lines[] = implode(",\n", $rmRows) . ";\n";

        return implode("\n", $lines);
    }
}
