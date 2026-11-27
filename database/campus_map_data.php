<?php
/**
 * Normalized Indoor Campus Map Seed Builder — Universitas Gunadarma Kampus K (Gedung 2, 12 Lantai).
 *
 * Grid Alignment (1000 x 1240):
 * - Exterior Inverted-L: x=60..940 (Utara y=60), x=940 (Timur), y=1180 (Selatan x=265..940),
 *   x=265 (Barat stem y=535..1180), y=535 (Tembok Selatan Tangga x=60..265), x=60 (Barat sayap utara y=60..535).
 * - North Core (x=60..695, y=60..240):
 *   Lift 1 [60..195] | Koridor Kaca Utara [195..265] | Lift 2 [265..395] | Toilet Pria [395..545] | Toilet Wanita [545..695]
 *   -> Exact alignment at x=695 with East wing (695..940)!
 */

declare(strict_types=1);

return (static function (): array {
    $invertedLPoints = '60,60 940,60 940,1180 265,1180 265,535 60,535';
    $perimeterWalls = [
        ['x1' => 60,  'y1' => 60,   'x2' => 940, 'y2' => 60,   'kind' => 'structural'], // Utara
        ['x1' => 940, 'y1' => 60,   'x2' => 940, 'y2' => 1180, 'kind' => 'structural'], // Timur
        ['x1' => 265, 'y1' => 1180, 'x2' => 940, 'y2' => 1180, 'kind' => 'structural'], // Selatan
        ['x1' => 265, 'y1' => 535,  'x2' => 265, 'y2' => 1180, 'kind' => 'structural'], // Barat Batang (sisi Tanah Kosong)
        ['x1' => 60,  'y1' => 535,  'x2' => 265, 'y2' => 535,  'kind' => 'structural'], // Selatan Tangga (dinding kaca luar)
        ['x1' => 60,  'y1' => 60,   'x2' => 60,  'y2' => 535,  'kind' => 'structural'], // Barat Tangga & Lift 1
    ];

    $outdoorEmptyLot = [
        'x' => 60, 'y' => 535, 'w' => 205, 'h' => 645,
        'label' => 'Tanah Kosong (Area Luar Gedung)',
    ];

    // Base architectural glass strips on ALL floors:
    // - Kaca Tangga along SOUTH exterior wall below Tangga Barat (y=535)
    // - Kaca Utara along North exterior wall between Lift 1 & Lift 2 (y=60, x=198..262)
    $baseWindows = [
        ['x1' => 80,  'y1' => 535, 'x2' => 240, 'y2' => 535, 'orient' => 'h', 'side' => 'south', 'label' => 'Kaca Tangga'],
        ['x1' => 198, 'y1' => 60,  'x2' => 262, 'y2' => 60,  'orient' => 'h', 'side' => 'north', 'label' => 'Kaca Utara'],
    ];

    // Helper: automatically generate outer perimeter glass windows for every exterior side of each room!
    $buildRoomExteriorWindows = static function (array $rooms, array $excludeCats = ['elevator', 'toilet', 'staircase', 'corridor', 'lobby']): array {
        $wins = [];
        foreach ($rooms as $rm) {
            $meta = $rm['meta'] ?? ($rm['metadata'] ?? []);
            if (in_array($rm['category'], $excludeCats, true) || !empty($meta['is_void'])) {
                continue;
            }
            $g = $rm['geom'] ?? ($rm['geometry'] ?? []);
            if (empty($g)) continue;
            $x = (int)$g['x'];
            $y = (int)$g['y'];
            $w = (int)$g['w'];
            $h = (int)$g['h'];
            $x2 = $x + $w;
            $y2 = $y + $h;
            $pad = 26;

            // North wall y=60
            if ($y === 60 && $w >= 90) {
                $wins[] = ['x1' => $x + $pad, 'y1' => 60, 'x2' => $x2 - $pad, 'y2' => 60, 'orient' => 'h', 'side' => 'north', 'label' => ''];
            }
            // East wall x=940
            if ($x2 === 940 && $h >= 90) {
                $wins[] = ['x1' => 940, 'y1' => $y + $pad, 'x2' => 940, 'y2' => $y2 - $pad, 'orient' => 'v', 'side' => 'east', 'label' => ''];
            }
            // South wall y=1180
            if ($y2 === 1180 && $w >= 90) {
                $wins[] = ['x1' => $x + $pad, 'y1' => 1180, 'x2' => $x2 - $pad, 'y2' => 1180, 'orient' => 'h', 'side' => 'south', 'label' => ''];
            }
            // West stem exterior wall x=265 (y >= 535)
            if ($x === 265 && $y >= 535 && $h >= 90) {
                $wins[] = ['x1' => 265, 'y1' => $y + $pad, 'x2' => 265, 'y2' => $y2 - $pad, 'orient' => 'v', 'side' => 'west', 'label' => ''];
            }
        }
        return $wins;
    };

    $makeCoreWalls = static function (bool $isFloor12 = false): array {
        $base = [
            // Lift 1 [60..195, 60..240] — East door facing Lift 2
            ['x1' => 195, 'y1' => 60,  'x2' => 195, 'y2' => 105, 'kind' => 'interior'],
            ['x1' => 195, 'y1' => 195, 'x2' => 195, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 60,  'y1' => 240, 'x2' => 195, 'y2' => 240, 'kind' => 'interior'],

            // Lift 2 [265..395, 60..240] — West door facing Lift 1
            ['x1' => 265, 'y1' => 60,  'x2' => 265, 'y2' => 105, 'kind' => 'interior'],
            ['x1' => 265, 'y1' => 195, 'x2' => 265, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 265, 'y1' => 240, 'x2' => 395, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 395, 'y1' => 60,  'x2' => 395, 'y2' => 240, 'kind' => 'interior'],
        ];

        if ($isFloor12) {
            return array_merge($base, [
                // Spacious Twin Toilets [395..665] & [665..940] along top North wing
                ['x1' => 665, 'y1' => 60,  'x2' => 665, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 395, 'y1' => 240, 'x2' => 585, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 640, 'y1' => 240, 'x2' => 860, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 915, 'y1' => 240, 'x2' => 940, 'y2' => 240, 'kind' => 'interior'],
            ]);
        }

        return array_merge($base, [
            // Widened Toilets [395..545] (150px) & [545..695] (150px) aligned flush with East Wing wall x=695!
            ['x1' => 545, 'y1' => 60,  'x2' => 545, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 695, 'y1' => 60,  'x2' => 695, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 395, 'y1' => 240, 'x2' => 450, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 505, 'y1' => 240, 'x2' => 595, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 650, 'y1' => 240, 'x2' => 695, 'y2' => 240, 'kind' => 'interior'],
        ]);
    };

    $makeCoreDoors = static function (bool $isFloor12 = false): array {
        if ($isFloor12) {
            return [
                ['x' => 585, 'y' => 240, 'r' => 52, 'dir' => 'ne'],
                ['x' => 860, 'y' => 240, 'r' => 52, 'dir' => 'ne'],
            ];
        }
        return [
            ['x' => 450, 'y' => 240, 'r' => 52, 'dir' => 'ne'],
            ['x' => 595, 'y' => 240, 'r' => 52, 'dir' => 'ne'],
        ];
    };

    $makeCoreRooms = static function (int $flNum, bool $isFloor12 = false): array {
        $p = "K2-{$flNum}";
        $rooms = [
            [
                'code' => "{$p}L1",
                'name' => 'Lift 1 (Barat)',
                'category' => 'elevator',
                'status' => 'available',
                'desc' => 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 60, 'w' => 135, 'h' => 180],
                'meta' => ['facing' => 'east'],
            ],
            [
                'code' => "{$p}L2",
                'name' => 'Lift 2 (Timur)',
                'category' => 'elevator',
                'status' => 'available',
                'desc' => 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.',
                'geom' => ['type' => 'rect', 'x' => 265, 'y' => 60, 'w' => 130, 'h' => 180],
                'meta' => ['facing' => 'west'],
            ],
        ];

        if ($isFloor12) {
            $rooms[] = [
                'code' => "{$p}T1",
                'name' => 'Toilet Pria Lantai 12',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Toilet Pria sisi utara melayani lantai Auditorium.',
                'geom' => ['type' => 'rect', 'x' => 395, 'y' => 60, 'w' => 270, 'h' => 180],
                'meta' => ['gender' => 'male'],
            ];
            $rooms[] = [
                'code' => "{$p}T2",
                'name' => 'Toilet Wanita Lantai 12',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Toilet Wanita sisi utara melayani lantai Auditorium.',
                'geom' => ['type' => 'rect', 'x' => 665, 'y' => 60, 'w' => 275, 'h' => 180],
                'meta' => ['gender' => 'female'],
            ];
        } else {
            $rooms[] = [
                'code' => "{$p}T1",
                'name' => 'Toilet Pria',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Toilet Pria di sebelah timur poros lift.',
                'geom' => ['type' => 'rect', 'x' => 395, 'y' => 60, 'w' => 150, 'h' => 180],
                'meta' => ['gender' => 'male'],
            ];
            $rooms[] = [
                'code' => "{$p}T2",
                'name' => 'Toilet Wanita',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Toilet Wanita tepat di sebelah Toilet Pria.',
                'geom' => ['type' => 'rect', 'x' => 545, 'y' => 60, 'w' => 150, 'h' => 180],
                'meta' => ['gender' => 'female'],
            ];
        }

        return $rooms;
    };

    $westStairGeom = [
        'x' => 60, 'y' => 385, 'w' => 195, 'h' => 150,
        'steps' => 10, 'upperDir' => 'right', 'lowerDir' => 'left',
        'label' => 'Tangga Barat',
    ];

    $buildings = [
        [
            'code' => 'K2',
            'name' => 'Gedung 2 Kampus K',
            'campus_name' => 'Universitas Gunadarma Kampus K (Karawaci)',
            'address' => 'Jl. Kelapa Dua Raya No. 93, Kelapa Dua, Kabupaten Tangerang, Banten',
            'floors_count' => 12,
            'pos_x' => 0.0,
            'pos_z' => 0.0,
            'width_m' => 32.0,
            'depth_m' => 38.0,
            'floor_height_m' => 3.7,
            'verification_status' => 'confirmed',
            'summary' => 'Gedung 2 Universitas Gunadarma Kampus K (12 Lantai).',
            'source_notes' => 'Gedung 2 Kampus K (Jl. Kelapa Dua Raya No. 93).',
        ],
    ];

    $floors = [];

    // -------------------------------------------------------------------------
    // LANTAI 1 — Ruang 2105 [695..940, 60..385] dempet sempurna ke dinding selatan (y=385), pintu samping barat menghadap lorong toilet!
    // Pos Security terpisah lapang dari Tangga Barat (100px selasar).
    // -------------------------------------------------------------------------
    $lt1Rooms = array_merge($makeCoreRooms(1, false), [
        [
            'code' => '2105',
            'name' => 'Ruangan Lantai 1 (2105)',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan sudut timur laut menempel langsung pada dinding selatan pembatas lobi dan dinding timur, dengan pintu masuk samping di sebelah lorong toilet.',
            'geom' => ['type' => 'rect', 'x' => 695, 'y' => 60, 'w' => 245, 'h' => 325],
            'meta' => [],
        ],
        [
            'code' => 'K2-1SEC',
            'name' => 'Pos Security',
            'category' => 'security',
            'status' => 'available',
            'desc' => 'Pos keamanan Lantai 1 berjarak lega dari area Tangga Barat.',
            'geom' => ['type' => 'rect', 'x' => 355, 'y' => 385, 'w' => 210, 'h' => 150],
            'meta' => [],
        ],
        [
            'code' => 'K2-1ST1',
            'name' => 'Tangga Barat',
            'category' => 'staircase',
            'status' => 'available',
            'desc' => 'Tangga sisi barat dengan jendela kaca pada dinding selatannya.',
            'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 195, 'h' => 150],
            'meta' => [],
        ],
        [
            'code' => 'K2-1LOB',
            'name' => 'Lobi Utama Gedung 2',
            'category' => 'lobby',
            'status' => 'available',
            'desc' => 'Lobi utama Lantai 1 berplafon tinggi.',
            'geom' => ['type' => 'rect', 'x' => 265, 'y' => 535, 'w' => 675, 'h' => 645],
            'meta' => [],
        ],
    ]);
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 1,
        'label' => 'Lantai 1',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Lantai 1 — Gedung 2 Kampus K',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'windows' => array_merge($baseWindows, $buildRoomExteriorWindows($lt1Rooms)),
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 635, 'h' => 145],
                ['x' => 255, 'y' => 385, 'w' => 100, 'h' => 150],
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(false), [
                // Ruang 2105 [695..940, 60..385] dempet penuh ke y=385, pintu samping x=695 at y=280..340!
                ['x1' => 695, 'y1' => 240, 'x2' => 695, 'y2' => 280, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 340, 'x2' => 695, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 385, 'x2' => 940, 'y2' => 385, 'kind' => 'interior'],
                // Continuous divider separating corridor from Security & Lobby (corridor pass-through 590..650)
                ['x1' => 355, 'y1' => 385, 'x2' => 465, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 520, 'y1' => 385, 'x2' => 590, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 650, 'y1' => 385, 'x2' => 695, 'y2' => 385, 'kind' => 'interior'],
                // Pos Security [355..565, 385..535]
                ['x1' => 355, 'y1' => 385, 'x2' => 355, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 385, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 355, 'y1' => 535, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                ['x' => 695, 'y' => 280, 'r' => 52, 'dir' => 'se'], // Side door Ruang 2105
                ['x' => 465, 'y' => 385, 'r' => 50, 'dir' => 'ne'], // Security door
                ['x' => 590, 'y' => 385, 'r' => 54, 'dir' => 'ne'], // Lobby-corridor access door
            ]),
            'stairs' => [$westStairGeom],
            'entrances' => [
                ['x1' => 480, 'y1' => 1180, 'x2' => 680, 'y2' => 1180, 'label' => 'PINTU MASUK UTAMA'],
            ],
        ],
        'rooms' => $lt1Rooms,
    ];

    // -------------------------------------------------------------------------
    // LANTAI 2 — Tembok Ruangan Tengah Lantai 2 tersambung langsung ke Tangga (x=255..565, y=385..535), Void Atrium di kanan tengah
    // -------------------------------------------------------------------------
    $lt2Rooms = array_merge($makeCoreRooms(2, false), [
        [
            'code' => 'K2-201',
            'name' => 'Ruangan Timur Atas',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan sudut timur laut Lantai 2 menempel ke dinding timur dan pembatas void.',
            'geom' => ['type' => 'rect', 'x' => 695, 'y' => 60, 'w' => 245, 'h' => 325],
            'meta' => [],
        ],
        [
            'code' => 'K2-202',
            'name' => 'Ruangan Tengah Lantai 2',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan tengah yang dinding barat & selatannya menyambung langsung ke struktur Tangga Barat.',
            'geom' => ['type' => 'rect', 'x' => 255, 'y' => 385, 'w' => 310, 'h' => 150],
            'meta' => [],
        ],
        [
            'code' => 'K2-2VOID',
            'name' => 'Void Atrium (Pandangan ke Lobi)',
            'category' => 'lobby',
            'status' => 'available',
            'desc' => 'Area bukaan void menghadap langsung ke Lobi Utama Lantai 1 di bawah.',
            'geom' => ['type' => 'rect', 'x' => 695, 'y' => 385, 'w' => 245, 'h' => 795],
            'meta' => ['is_void' => true],
        ],
        [
            'code' => 'K2-2ST1',
            'name' => 'Tangga Barat',
            'category' => 'staircase',
            'status' => 'available',
            'desc' => 'Tangga sisi barat dengan dinding kaca di sisi selatan.',
            'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 195, 'h' => 150],
            'meta' => [],
        ],
        [
            'code' => 'K2-2HAL',
            'name' => 'Selasar Lantai Dua',
            'category' => 'corridor',
            'status' => 'available',
            'desc' => 'Selasar terbuka berbentuk L-terbalik menghadap ke Void Atrium.',
            'geom' => ['type' => 'rect', 'x' => 265, 'y' => 535, 'w' => 430, 'h' => 645],
            'meta' => [],
        ],
    ]);
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 2,
        'label' => 'Lantai 2',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Lantai 2 — Gedung 2 Kampus K',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'windows' => array_merge($baseWindows, $buildRoomExteriorWindows($lt2Rooms)),
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 635, 'h' => 145],
                ['x' => 265, 'y' => 535, 'w' => 430, 'h' => 645],
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(false), [
                ['x1' => 695, 'y1' => 240, 'x2' => 695, 'y2' => 280, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 340, 'x2' => 695, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 385, 'x2' => 940, 'y2' => 385, 'kind' => 'interior'],
                // Continuous walls connecting Tangga Barat & Ruangan Tengah Lantai 2 directly at y=385 & y=535!
                ['x1' => 255, 'y1' => 385, 'x2' => 410, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 470, 'y1' => 385, 'x2' => 565, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 255, 'y1' => 385, 'x2' => 255, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 385, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 255, 'y1' => 535, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                ['x' => 695, 'y' => 280, 'r' => 52, 'dir' => 'se'],
                ['x' => 410, 'y' => 385, 'r' => 54, 'dir' => 'ne'],
            ]),
            'stairs' => [$westStairGeom],
            'entrances' => [],
        ],
        'rooms' => $lt2Rooms,
    ];

    // -------------------------------------------------------------------------
    // LANTAI 3 — Jembatan Timur antara Musholla & Ruangan Timur; Barat 4 ruang menempel langsung ke x=265 (berjendela luar!)
    // -------------------------------------------------------------------------
    $lt3Rooms = array_merge($makeCoreRooms(3, false), [
        [
            'code' => '2305',
            'name' => 'Ruangan (2305)',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan di sisi barat bersebelahan dengan Sekretariat Dosen (Sekdos).',
            'geom' => ['type' => 'rect', 'x' => 265, 'y' => 535, 'w' => 300, 'h' => 161],
            'meta' => [],
        ],
        [
            'code' => 'K2-3SEK',
            'name' => 'Sekretariat Dosen (Sekdos)',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Sekretariat Dosen di sisi barat tepat di seberang Perpustakaan.',
            'geom' => ['type' => 'rect', 'x' => 265, 'y' => 696, 'w' => 300, 'h' => 161],
            'meta' => [],
        ],
        [
            'code' => 'K2-303',
            'name' => 'Ruangan Barat 3',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan non-kelas ketiga di sisi barat Lantai 3.',
            'geom' => ['type' => 'rect', 'x' => 265, 'y' => 857, 'w' => 300, 'h' => 161],
            'meta' => [],
        ],
        [
            'code' => 'K2-304',
            'name' => 'Ruangan Barat 4',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan non-kelas keempat di ujung selatan sisi barat Lantai 3.',
            'geom' => ['type' => 'rect', 'x' => 265, 'y' => 1018, 'w' => 300, 'h' => 162],
            'meta' => [],
        ],
        [
            'code' => 'K2-3MSH',
            'name' => 'Musholla Lantai 3',
            'category' => 'prayer_room',
            'status' => 'available',
            'desc' => 'Musholla di sudut timur laut di sebelah utara Jembatan Lantai 3.',
            'geom' => ['type' => 'rect', 'x' => 695, 'y' => 60, 'w' => 245, 'h' => 220],
            'meta' => [],
        ],
        [
            'code' => 'K2-3JMB',
            'name' => 'Jembatan Penghubung Lantai 3',
            'category' => 'corridor',
            'status' => 'available',
            'desc' => 'Jembatan penghubung di sisi Timur tepat antara Musholla dan Ruangan Timur.',
            'geom' => ['type' => 'rect', 'x' => 695, 'y' => 280, 'w' => 245, 'h' => 100],
            'meta' => ['bridge' => true],
        ],
        [
            'code' => 'K2-305',
            'name' => 'Ruangan Timur',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan timur di sisi selatan Jembatan Lantai 3.',
            'geom' => ['type' => 'rect', 'x' => 695, 'y' => 380, 'w' => 245, 'h' => 266],
            'meta' => [],
        ],
        [
            'code' => 'K2-3LIB',
            'name' => 'Perpustakaan (Perpus)',
            'category' => 'library',
            'status' => 'available',
            'desc' => 'Perpustakaan tepat di seberang Sekdos dan sebelah Ruang Praktikum.',
            'geom' => ['type' => 'rect', 'x' => 695, 'y' => 646, 'w' => 245, 'h' => 267],
            'meta' => [],
        ],
        [
            'code' => 'K2-3PRK',
            'name' => 'Ruang Praktikum',
            'category' => 'laboratory',
            'status' => 'available',
            'desc' => 'Ruang Praktikum tepat di samping Perpustakaan.',
            'geom' => ['type' => 'rect', 'x' => 695, 'y' => 913, 'w' => 245, 'h' => 267],
            'meta' => [],
        ],
        [
            'code' => 'K2-3ST1',
            'name' => 'Tangga Barat',
            'category' => 'staircase',
            'status' => 'available',
            'desc' => 'Tangga sisi barat dengan dinding kaca di sebelah selatannya.',
            'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 195, 'h' => 150],
            'meta' => [],
        ],
    ]);
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 3,
        'label' => 'Lantai 3',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Lantai 3 — Gedung 2 Kampus K',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'windows' => array_merge($baseWindows, $buildRoomExteriorWindows($lt3Rooms)),
            'liftFacingDoors' => true,
            'skybridge' => [
                'x' => 940, 'y' => 282, 'w' => 52, 'h' => 96,
                'side' => 'east',
                'label' => 'JEMBATAN LT. 3',
            ],
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 635, 'h' => 145],
                ['x' => 255, 'y' => 385, 'w' => 310, 'h' => 150], // Generous landing hall connecting Tangga Barat cleanly!
                ['x' => 565, 'y' => 240, 'w' => 130, 'h' => 940], // Wide 130px central corridor
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(false), [
                // Musholla [695..940, 60..280]
                ['x1' => 695, 'y1' => 60,  'x2' => 695, 'y2' => 135, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 195, 'x2' => 695, 'y2' => 280, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 280, 'x2' => 940, 'y2' => 280, 'kind' => 'interior'],
                // East wing below bridge [695..940, 380..1180]
                ['x1' => 695, 'y1' => 380, 'x2' => 940, 'y2' => 380, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 646, 'x2' => 940, 'y2' => 646, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 913, 'x2' => 940, 'y2' => 913, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 380, 'x2' => 695, 'y2' => 455, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 515, 'x2' => 695, 'y2' => 725, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 785, 'x2' => 695, 'y2' => 995, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 1055, 'x2' => 695, 'y2' => 1180, 'kind' => 'interior'],
                // West 4 flush rooms [265..565, 535..1180] (no dead side alley -> flush to x=265 with outer windows!)
                ['x1' => 265, 'y1' => 535, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 265, 'y1' => 696, 'x2' => 565, 'y2' => 696, 'kind' => 'interior'],
                ['x1' => 265, 'y1' => 857, 'x2' => 565, 'y2' => 857, 'kind' => 'interior'],
                ['x1' => 265, 'y1' => 1018, 'x2' => 565, 'y2' => 1018, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 535, 'x2' => 565, 'y2' => 585, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 640, 'x2' => 565, 'y2' => 745, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 800, 'x2' => 565, 'y2' => 905, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 960, 'x2' => 565, 'y2' => 1065, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 1120, 'x2' => 565, 'y2' => 1180, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                ['x' => 695, 'y' => 135, 'r' => 52, 'dir' => 'se'],
                ['x' => 565, 'y' => 585, 'r' => 50, 'dir' => 'sw'],
                ['x' => 565, 'y' => 745, 'r' => 50, 'dir' => 'sw'],
                ['x' => 565, 'y' => 905, 'r' => 50, 'dir' => 'sw'],
                ['x' => 565, 'y' => 1065, 'r' => 50, 'dir' => 'sw'],
                ['x' => 695, 'y' => 455, 'r' => 52, 'dir' => 'se'],
                ['x' => 695, 'y' => 725, 'r' => 52, 'dir' => 'se'],
                ['x' => 695, 'y' => 995, 'r' => 52, 'dir' => 'se'],
            ]),
            'stairs' => [$westStairGeom],
            'entrances' => [],
        ],
        'rooms' => $lt3Rooms,
    ];

    // -------------------------------------------------------------------------
    // LANTAI 4–11 — Konsisten Sepenuhnya!
    // Lantai 4,5,7,8,9,10,11: Barat = 5 Kelas (1 unit atas [365..565, 365..535] + 4 unit flush [265..565, 535..1180]) | Timur = 4 Kelas RAPAT (695..940, 60..1180)
    // Lantai 6: Ada Jembatan Timur | Barat = 4 Kelas flush [265..565, 535..1180] | Timur = 4 Kelas
    // -------------------------------------------------------------------------
    for ($f = 4; $f <= 11; $f++) {
        $hasBridge = ($f === 6);
        $westWalls = [];
        $westDoors = [];
        $westRooms = [];

        if ($hasBridge) {
            // Lantai 6: Tangga landing clear at 385..535; Barat = 4 flush classrooms [265..565, 535..1180]
            $westWalls = [
                ['x1' => 265, 'y1' => 535, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 265, 'y1' => 696, 'x2' => 565, 'y2' => 696, 'kind' => 'interior'],
                ['x1' => 265, 'y1' => 857, 'x2' => 565, 'y2' => 857, 'kind' => 'interior'],
                ['x1' => 265, 'y1' => 1018, 'x2' => 565, 'y2' => 1018, 'kind' => 'interior'],
            ];
            for ($wIdx = 1; $wIdx <= 4; $wIdx++) {
                $yTop = 535 + ($wIdx - 1) * 161;
                $yBot = ($wIdx === 4) ? 1180 : ($yTop + 161);
                $doorY = $yTop + 52;
                $westWalls[] = ['x1' => 565, 'y1' => $yTop, 'x2' => 565, 'y2' => $doorY, 'kind' => 'interior'];
                $westWalls[] = ['x1' => 565, 'y1' => $doorY + 52, 'x2' => 565, 'y2' => $yBot, 'kind' => 'interior'];
                $westDoors[] = ['x' => 565, 'y' => $doorY, 'r' => 50, 'dir' => 'sw'];

                $rCode = sprintf('K2-60%d', $wIdx);
                $westRooms[] = [
                    'code' => $rCode,
                    'name' => "Kelas {$rCode}",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas sisi barat Lantai 6 (unit {$wIdx} dari 4 kelas barat).",
                    'geom' => ['type' => 'rect', 'x' => 265, 'y' => $yTop, 'w' => 300, 'h' => $yBot - $yTop],
                    'meta' => [],
                ];
            }
        } else {
            // Floors 4,5,7..11: 5 Kelas Barat (unit 1 at [365..565, 365..535] with generous stair hall [255..365], units 2-5 at [265..565, 535..1180])
            $westWalls = [
                ['x1' => 365, 'y1' => 365, 'x2' => 565, 'y2' => 365, 'kind' => 'interior'],
                ['x1' => 365, 'y1' => 365, 'x2' => 365, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 365, 'x2' => 565, 'y2' => 420, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 475, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 265, 'y1' => 535, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
            ];
            $westDoors[] = ['x' => 565, 'y' => 420, 'r' => 50, 'dir' => 'sw'];
            $westRooms[] = [
                'code' => sprintf('K2-%d01', $f),
                'name' => sprintf('Kelas K2-%d01', $f),
                'category' => 'classroom',
                'status' => 'available',
                'desc' => "Ruang kelas sisi barat Lantai {$f} (unit 1 dari 5 kelas barat).",
                'geom' => ['type' => 'rect', 'x' => 365, 'y' => 365, 'w' => 200, 'h' => 170],
                'meta' => [],
            ];

            for ($wIdx = 2; $wIdx <= 5; $wIdx++) {
                $yTop = 535 + ($wIdx - 2) * 161;
                $yBot = ($wIdx === 5) ? 1180 : ($yTop + 161);
                if ($wIdx < 5) {
                    $westWalls[] = ['x1' => 265, 'y1' => $yBot, 'x2' => 565, 'y2' => $yBot, 'kind' => 'interior'];
                }
                $doorY = $yTop + 52;
                $westWalls[] = ['x1' => 565, 'y1' => $yTop, 'x2' => 565, 'y2' => $doorY, 'kind' => 'interior'];
                $westWalls[] = ['x1' => 565, 'y1' => $doorY + 52, 'x2' => 565, 'y2' => $yBot, 'kind' => 'interior'];
                $westDoors[] = ['x' => 565, 'y' => $doorY, 'r' => 50, 'dir' => 'sw'];

                $rCode = sprintf('K2-%d0%d', $f, $wIdx);
                $westRooms[] = [
                    'code' => $rCode,
                    'name' => "Kelas {$rCode}",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas sisi barat Lantai {$f} (unit {$wIdx} dari 5 kelas barat).",
                    'geom' => ['type' => 'rect', 'x' => 265, 'y' => $yTop, 'w' => 300, 'h' => $yBot - $yTop],
                    'meta' => [],
                ];
            }
        }

        // East Column: ALWAYS flush against East outer wall x=940 (zero gap between room and wall!)
        $eastWalls = [];
        $eastDoors = [];
        $eastRooms = [];
        $eastStartIdx = $hasBridge ? 5 : 6;

        if ($hasBridge) {
            $eastWalls = [
                ['x1' => 695, 'y1' => 60,  'x2' => 695, 'y2' => 135, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 195, 'x2' => 695, 'y2' => 280, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 280, 'x2' => 940, 'y2' => 280, 'kind' => 'interior'],

                ['x1' => 695, 'y1' => 380, 'x2' => 940, 'y2' => 380, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 646, 'x2' => 940, 'y2' => 646, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 913, 'x2' => 940, 'y2' => 913, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 380, 'x2' => 695, 'y2' => 455, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 515, 'x2' => 695, 'y2' => 725, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 785, 'x2' => 695, 'y2' => 995, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 1055, 'x2' => 695, 'y2' => 1180, 'kind' => 'interior'],
            ];
            $eastDoors = [
                ['x' => 695, 'y' => 135, 'r' => 52, 'dir' => 'se'],
                ['x' => 695, 'y' => 455, 'r' => 52, 'dir' => 'se'],
                ['x' => 695, 'y' => 725, 'r' => 52, 'dir' => 'se'],
                ['x' => 695, 'y' => 995, 'r' => 52, 'dir' => 'se'],
            ];
            $eastRooms = [
                ['code' => 'K2-605', 'name' => 'Kelas K2-605', 'category' => 'classroom', 'status' => 'available', 'desc' => 'Ruang kelas sisi timur laut di utara Jembatan Lantai 6.', 'geom' => ['type' => 'rect', 'x' => 695, 'y' => 60, 'w' => 245, 'h' => 220], 'meta' => []],
                ['code' => 'K2-6JMB', 'name' => 'Jembatan Penghubung Lantai 6', 'category' => 'corridor', 'status' => 'available', 'desc' => 'Jembatan penghubung di sisi Timur Lantai 6.', 'geom' => ['type' => 'rect', 'x' => 695, 'y' => 280, 'w' => 245, 'h' => 100], 'meta' => ['bridge' => true]],
                ['code' => 'K2-606', 'name' => 'Kelas K2-606', 'category' => 'classroom', 'status' => 'available', 'desc' => 'Ruang kelas sisi timur tepat di selatan Jembatan Lantai 6.', 'geom' => ['type' => 'rect', 'x' => 695, 'y' => 380, 'w' => 245, 'h' => 266], 'meta' => []],
                ['code' => 'K2-607', 'name' => 'Kelas K2-607', 'category' => 'classroom', 'status' => 'available', 'desc' => 'Ruang kelas sisi timur tengah Lantai 6.', 'geom' => ['type' => 'rect', 'x' => 695, 'y' => 646, 'w' => 245, 'h' => 267], 'meta' => []],
                ['code' => 'K2-608', 'name' => 'Kelas K2-608', 'category' => 'classroom', 'status' => 'available', 'desc' => 'Ruang kelas sisi timur selatan Lantai 6.', 'geom' => ['type' => 'rect', 'x' => 695, 'y' => 913, 'w' => 245, 'h' => 267], 'meta' => []],
            ];
        } else {
            for ($eIdx = 0; $eIdx < 4; $eIdx++) {
                $yTop = 60 + $eIdx * 280;
                $yBot = $yTop + 280;
                if ($eIdx > 0) {
                    $eastWalls[] = ['x1' => 695, 'y1' => $yTop, 'x2' => 940, 'y2' => $yTop, 'kind' => 'interior'];
                }
                $doorY = ($eIdx === 0) ? 245 : ($yTop + 110);
                $eastWalls[] = ['x1' => 695, 'y1' => $yTop, 'x2' => 695, 'y2' => $doorY, 'kind' => 'interior'];
                $eastWalls[] = ['x1' => 695, 'y1' => $doorY + 54, 'x2' => 695, 'y2' => $yBot, 'kind' => 'interior'];
                $eastDoors[] = ['x' => 695, 'y' => $doorY, 'r' => 52, 'dir' => 'se'];

                $num = $eastStartIdx + $eIdx;
                $code = sprintf('K2-%d0%d', $f, $num);
                if ($f === 7 && $eIdx === 0) $code = 'K275';
                if ($f === 7 && $eIdx === 1) $code = 'K276';

                $eastRooms[] = [
                    'code' => $code,
                    'name' => "Kelas {$code}",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas sisi timur Lantai {$f} (unit " . ($eIdx + 1) . ' dari 4 kelas timur).',
                    'geom' => ['type' => 'rect', 'x' => 695, 'y' => $yTop, 'w' => 245, 'h' => 280],
                    'meta' => [],
                ];
            }
        }

        $allRooms = array_merge(
            $makeCoreRooms($f, false),
            $westRooms,
            $eastRooms,
            [[
                'code' => "K2-{$f}ST1",
                'name' => 'Tangga Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => "Tangga sirkulasi dua arah sisi barat Lantai {$f} berdinding kaca selatan.",
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 195, 'h' => 150],
                'meta' => [],
            ]]
        );

        $geomArr = [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'windows' => array_merge($baseWindows, $buildRoomExteriorWindows($allRooms)),
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 635, 'h' => 125],
                ['x' => 255, 'y' => 365, 'w' => ($hasBridge ? 310 : 110), 'h' => 170],
                ['x' => 565, 'y' => 240, 'w' => 130, 'h' => 940],
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(false), $westWalls, $eastWalls),
            'doors' => array_merge($makeCoreDoors(false), $westDoors, $eastDoors),
            'stairs' => [$westStairGeom],
            'entrances' => [],
        ];

        if ($hasBridge) {
            $geomArr['skybridge'] = [
                'x' => 940, 'y' => 282, 'w' => 52, 'h' => 96,
                'side' => 'east',
                'label' => 'JEMBATAN LT. 6',
            ];
        }

        $floors[] = [
            'building_code' => 'K2',
            'floor_number' => $f,
            'label' => "Lantai {$f}",
            'source_status' => 'confirmed',
            'is_typical_layout' => $hasBridge ? 0 : 1,
            'source_note' => "Lantai {$f} — Gedung 2 Kampus K",
            'geometry' => $geomArr,
            'rooms' => $allRooms,
        ];
    }

    // -------------------------------------------------------------------------
    // LANTAI 12 — Auditorium Utama & Panggung (tanpa entitas Selasar Foyer)
    // -------------------------------------------------------------------------
    $lt12Rooms = array_merge($makeCoreRooms(12, true), [
        [
            'code' => 'K2-1201',
            'name' => 'Auditorium Utama Gedung 2',
            'category' => 'auditorium',
            'status' => 'available',
            'desc' => 'Ruang Auditorium utama berkapasitas besar di Lantai 12.',
            'geom' => ['type' => 'rect', 'x' => 400, 'y' => 340, 'w' => 540, 'h' => 580],
            'meta' => [],
        ],
        [
            'code' => 'K2-1202',
            'name' => 'Panggung Auditorium',
            'category' => 'stage',
            'status' => 'available',
            'desc' => 'Area Panggung utama Auditorium di sisi selatan Lantai 12.',
            'geom' => ['type' => 'rect', 'x' => 400, 'y' => 920, 'w' => 540, 'h' => 260],
            'meta' => [],
        ],
        [
            'code' => 'K2-12ST1',
            'name' => 'Tangga Barat',
            'category' => 'staircase',
            'status' => 'available',
            'desc' => 'Tangga akses sisi barat Lantai 12 dengan dinding kaca selatan.',
            'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 195, 'h' => 150],
            'meta' => [],
        ],
    ]);
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 12,
        'label' => 'Lantai 12',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Lantai 12 — Gedung 2 Kampus K',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'windows' => array_merge($baseWindows, $buildRoomExteriorWindows($lt12Rooms)),
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 880, 'h' => 100],
                ['x' => 265, 'y' => 340, 'w' => 135, 'h' => 840],
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(true), [
                ['x1' => 400, 'y1' => 340, 'x2' => 455, 'y2' => 340, 'kind' => 'interior'],
                ['x1' => 515, 'y1' => 340, 'x2' => 940, 'y2' => 340, 'kind' => 'interior'],
                ['x1' => 400, 'y1' => 340, 'x2' => 400, 'y2' => 420, 'kind' => 'interior'],
                ['x1' => 400, 'y1' => 480, 'x2' => 400, 'y2' => 1180, 'kind' => 'interior'],
                ['x1' => 400, 'y1' => 920, 'x2' => 940, 'y2' => 920, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(true), [
                ['x' => 455, 'y' => 340, 'r' => 56, 'dir' => 'nw'],
                ['x' => 400, 'y' => 420, 'r' => 56, 'dir' => 'se'],
            ]),
            'stairs' => [$westStairGeom],
            'entrances' => [],
        ],
        'rooms' => $lt12Rooms,
    ];

    return [
        'buildings' => $buildings,
        'floors' => $floors,
    ];
})();
