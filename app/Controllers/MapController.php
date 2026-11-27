<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\View;
use App\Models\CampusMap;

class MapController
{
    public function index(): void
    {
        $overview = CampusMap::getOverviewPayload();

        $reqBuilding = strtoupper(trim((string)Request::get('building', 'K2')));
        if (!in_array($reqBuilding, ['K1', 'K2'], true)) {
            $reqBuilding = 'K2';
        }
        $reqFloor = max(1, (int)Request::get('floor', 3));
        $reqRoomCode = trim((string)Request::get('room', ''));
        $reqView = trim((string)Request::get('view', 'campus'));
        if (!in_array($reqView, ['campus', 'building', 'floor'], true)) {
            $reqView = 'campus';
        }

        $initialFloor = CampusMap::getFloorPlan($reqBuilding, $reqFloor)
            ?? CampusMap::getFloorPlan('K2', 3);

        echo View::render('public.map', [
            'overview'              => $overview,
            'initialFloor'          => $initialFloor,
            'initialBuilding'       => $reqBuilding,
            'initialFloorNumber'    => $initialFloor['floor_number'] ?? 3,
            'initialRoomCode'       => $reqRoomCode,
            'initialView'           => $reqView,
            'activeReportsCount'    => CampusMap::getRelatedReportCount(),
            'includeCampusMapAssets'=> true,
            'useMapWorkspace'       => true,
            'pageTitle'             => 'Peta Kampus 3D & Denah Lantai — Gunadarma Kampus K | TitikTemu',
        ]);
    }

    public function api(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        $action = trim((string)Request::get('action', 'overview'));

        try {
            if ($action === 'floor') {
                $building = strtoupper(trim((string)Request::get('building', 'K2')));
                $floor = (int)Request::get('floor', 1);
                $data = CampusMap::getFloorPlan($building, $floor);
                if (!$data) {
                    http_response_code(404);
                    echo json_encode(['ok' => false, 'error' => 'Lantai atau gedung tidak ditemukan.']);
                    return;
                }
                echo json_encode(['ok' => true, 'floor' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                return;
            }

            if ($action === 'search') {
                $q = trim((string)Request::get('q', ''));
                $building = trim((string)Request::get('building', ''));
                $results = CampusMap::searchRooms($q, $building !== '' ? $building : null);
                echo json_encode(['ok' => true, 'results' => $results], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                return;
            }

            echo json_encode([
                'ok' => true,
                'overview' => CampusMap::getOverviewPayload(),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Gagal memuat data peta kampus.']);
        }
    }
}
