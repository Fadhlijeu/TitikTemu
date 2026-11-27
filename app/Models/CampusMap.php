<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class CampusMap
{
    public const CATEGORY_LABELS = [
        'classroom'   => 'Ruang Kelas',
        'laboratory'  => 'Ruang Praktikum',
        'auditorium'  => 'Auditorium',
        'stage'       => 'Panggung Auditorium',
        'lobby'       => 'Lobi / Atrium',
        'security'    => 'Pos Security',
        'toilet'      => 'Toilet',
        'elevator'    => 'Lift',
        'staircase'   => 'Tangga',
        'corridor'    => 'Koridor / Jembatan',
        'library'     => 'Perpustakaan',
        'prayer_room' => 'Musholla',
        'office'      => 'Ruangan / Sekdos',
        'storage'     => 'Gudang',
        'utility'     => 'Utilitas',
        'provisional' => 'Ruangan',
    ];

    public const SOURCE_STATUS_LABELS = [
        'confirmed'                 => 'Denah Lantai Aktif',
        'reconstructed_from_sketch' => 'Denah Lantai Aktif',
        'unverified_placeholder'    => 'Menunggu Pemetaan',
    ];

    public static function getOverviewPayload(): array
    {
        $pdo = Database::getConnection();
        $buildings = $pdo->query('SELECT * FROM campus_buildings ORDER BY code ASC')->fetchAll();
        $floorsStmt = $pdo->query(
            'SELECT id, building_id, floor_number, label, source_status, is_typical_layout, source_note, viewbox_w, viewbox_h
             FROM campus_floors ORDER BY building_id ASC, floor_number ASC'
        );
        $allFloors = $floorsStmt->fetchAll();

        $roomCountsStmt = $pdo->query(
            'SELECT floor_id, COUNT(*) AS room_count FROM campus_rooms GROUP BY floor_id'
        );
        $roomCounts = [];
        foreach ($roomCountsStmt->fetchAll() as $rc) {
            $roomCounts[(int)$rc['floor_id']] = (int)$rc['room_count'];
        }

        $floorsByBldg = [];
        foreach ($allFloors as $fl) {
            $bId = (int)$fl['building_id'];
            $fl['id'] = (int)$fl['id'];
            $fl['building_id'] = $bId;
            $fl['floor_number'] = (int)$fl['floor_number'];
            $fl['is_typical_layout'] = (bool)$fl['is_typical_layout'];
            $fl['room_count'] = $roomCounts[$fl['id']] ?? 0;
            $fl['status_label'] = self::SOURCE_STATUS_LABELS[$fl['source_status']] ?? $fl['source_status'];
            $floorsByBldg[$bId][] = $fl;
        }

        foreach ($buildings as &$b) {
            $b['id'] = (int)$b['id'];
            $b['floors_count'] = (int)$b['floors_count'];
            $b['pos_x'] = (float)$b['pos_x'];
            $b['pos_z'] = (float)$b['pos_z'];
            $b['width_m'] = (float)$b['width_m'];
            $b['depth_m'] = (float)$b['depth_m'];
            $b['floor_height_m'] = (float)$b['floor_height_m'];
            $b['floors'] = $floorsByBldg[$b['id']] ?? [];
        }
        unset($b);

        return [
            'campus' => [
                'name'    => 'Universitas Gunadarma — Kampus K (Karawaci)',
                'address' => 'Jl. Kelapa Dua Raya No. 93, Kelapa Dua, Kabupaten Tangerang, Banten',
            ],
            'buildings' => $buildings,
            'categoryLabels' => self::CATEGORY_LABELS,
            'sourceStatusLabels' => self::SOURCE_STATUS_LABELS,
        ];
    }

    public static function getFloorPlan(string $buildingCode, int $floorNumber): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT f.*, b.code AS building_code, b.name AS building_name, b.address AS building_address, b.floors_count
             FROM campus_floors f
             INNER JOIN campus_buildings b ON b.id = f.building_id
             WHERE b.code = ? AND f.floor_number = ?
             LIMIT 1'
        );
        $stmt->execute([strtoupper(trim($buildingCode)), $floorNumber]);
        $floor = $stmt->fetch();
        if (!$floor) {
            return null;
        }

        $floor['id'] = (int)$floor['id'];
        $floor['building_id'] = (int)$floor['building_id'];
        $floor['floor_number'] = (int)$floor['floor_number'];
        $floor['floors_count'] = (int)$floor['floors_count'];
        $floor['is_typical_layout'] = (bool)$floor['is_typical_layout'];
        $floor['viewbox_w'] = (int)$floor['viewbox_w'];
        $floor['viewbox_h'] = (int)$floor['viewbox_h'];
        $floor['status_label'] = self::SOURCE_STATUS_LABELS[$floor['source_status']] ?? $floor['source_status'];
        $floor['geometry'] = json_decode((string)$floor['geometry_json'], true) ?: [];
        unset($floor['geometry_json']);

        $rStmt = $pdo->prepare(
            'SELECT id, building_id, floor_id, room_code, room_name, category, status, description, geometry_json, metadata_json
             FROM campus_rooms
             WHERE floor_id = ?
             ORDER BY id ASC'
        );
        $rStmt->execute([$floor['id']]);
        $rooms = [];
        foreach ($rStmt->fetchAll() as $r) {
            $r['id'] = (int)$r['id'];
            $r['building_id'] = (int)$r['building_id'];
            $r['floor_id'] = (int)$r['floor_id'];
            $r['category_label'] = self::CATEGORY_LABELS[$r['category']] ?? $r['category'];
            $r['geometry'] = json_decode((string)$r['geometry_json'], true) ?: [];
            $r['metadata'] = json_decode((string)($r['metadata_json'] ?? '{}'), true) ?: [];
            unset($r['geometry_json'], $r['metadata_json']);
            $rooms[] = $r;
        }
        $floor['rooms'] = $rooms;

        return $floor;
    }

    public static function searchRooms(string $rawQuery, ?string $buildingCode = null, ?int $floorFilter = null, int $limit = 20): array
    {
        $q = trim($rawQuery);
        $synonyms = [
            'elevator'     => 'lift',
            'lift'         => 'elevator',
            'stairs'       => 'staircase',
            'staircase'    => 'tangga',
            'tangga'       => 'staircase',
            'restroom'     => 'toilet',
            'wc'           => 'toilet',
            'kamar mandi'  => 'toilet',
            'musala'       => 'musholla',
            'mushola'      => 'musholla',
            'masjid'       => 'musholla',
            'prayer'       => 'prayer_room',
            'library'      => 'library',
            'perpus'       => 'library',
            'perpustakaan' => 'library',
            'classroom'    => 'classroom',
            'kelas'        => 'classroom',
            'praktikum'    => 'laboratory',
            'laboratory'   => 'laboratory',
            'lab'          => 'laboratory',
            'auditorium'   => 'auditorium',
            'aula'         => 'auditorium',
            'panggung'     => 'stage',
            'stage'        => 'panggung',
            'jembatan'     => 'jembatan',
            'bridge'       => 'jembatan',
            'void'         => 'lobby',
            'atrium'       => 'lobby',
            'lobi'         => 'lobby',
            'lobby'        => 'lobby',
            'security'     => 'security',
            'satpam'       => 'security',
            'keamanan'     => 'security',
            'sekdos'       => 'office',
            'dosen'        => 'sekdos',
        ];

        $low = strtolower($q);
        $floorHint = $floorFilter;
        if ($floorHint === null && preg_match('/\b(?:lantai|lt\.?|floor)\s*(\d{1,2})\b/i', $q, $m)) {
            $floorHint = (int)$m[1];
            $low = trim((string)preg_replace('/\b(?:lantai|lt\.?|floor)\s*\d{1,2}\b/i', ' ', $low));
        }
        $low = trim((string)preg_replace('/^(?:cari|find|locate|di|on)\s+/i', '', $low));
        $terms = array_values(array_filter(preg_split('/\s+/', $low) ?: []));

        $where = ['1=1'];
        $params = [];

        if ($buildingCode !== null && $buildingCode !== '') {
            $where[] = 'b.code = ?';
            $params[] = strtoupper(trim($buildingCode));
        }
        if ($floorHint !== null && $floorHint > 0) {
            $where[] = 'f.floor_number = ?';
            $params[] = $floorHint;
        }

        foreach ($terms as $t) {
            if ($t === 'on' || $t === 'in' || $t === 'at' || $t === 'di' || $t === 'ruang' || $t === 'room') {
                continue;
            }
            $mapped = $synonyms[$t] ?? null;
            if ($mapped !== null) {
                $where[] = '(LOWER(r.room_code) LIKE ? OR LOWER(r.room_name) LIKE ? OR LOWER(r.category) LIKE ? OR LOWER(COALESCE(r.description, \'\')) LIKE ? OR LOWER(r.category) LIKE ? OR LOWER(r.room_name) LIKE ?)';
                $like = '%' . $t . '%';
                $likeMapped = '%' . $mapped . '%';
                array_push($params, $like, $like, $like, $like, $likeMapped, $likeMapped);
            } else {
                $where[] = '(LOWER(r.room_code) LIKE ? OR LOWER(r.room_name) LIKE ? OR LOWER(r.category) LIKE ? OR LOWER(COALESCE(r.description, \'\')) LIKE ?)';
                $like = '%' . $t . '%';
                array_push($params, $like, $like, $like, $like);
            }
        }

        $sql = 'SELECT r.id, r.room_code, r.room_name, r.category, r.status, r.description,
                       f.floor_number, f.label AS floor_label, f.source_status,
                       b.code AS building_code, b.name AS building_name
                FROM campus_rooms r
                INNER JOIN campus_floors f ON f.id = r.floor_id
                INNER JOIN campus_buildings b ON b.id = r.building_id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY
                    CASE WHEN LOWER(r.room_code) = ? THEN 0 WHEN LOWER(r.room_name) LIKE ? THEN 1 ELSE 2 END,
                    b.code DESC,
                    f.floor_number ASC,
                    r.room_code ASC
                LIMIT ' . max(1, min(50, $limit));

        $exactLower = strtolower($q);
        $params[] = $exactLower;
        $params[] = '%' . ($low !== '' ? $low : $exactLower) . '%';

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            $row['id'] = (int)$row['id'];
            $row['floor_number'] = (int)$row['floor_number'];
            $row['category_label'] = self::CATEGORY_LABELS[$row['category']] ?? $row['category'];
            $row['status_label'] = self::SOURCE_STATUS_LABELS[$row['source_status']] ?? $row['source_status'];
        }
        unset($row);

        return $rows;
    }

    public static function getRelatedReportCount(): int
    {
        try {
            $stmt = Database::getConnection()->query(
                "SELECT COUNT(*) FROM reports WHERE status IN ('published', 'claim_pending')"
            );
            return (int)$stmt->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
