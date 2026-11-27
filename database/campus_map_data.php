<?php
/**
 * Normalized Indoor Campus Map Seed Builder — Universitas Gunadarma Kampus K (Gedung 2, 12 Lantai).
 *
 * Konsistensi Arsitektural:
 * - Bentuk L-Terbalik seragam Lantai 1-12; sisi barat daya (x=60..265, y=535..1180) adalah Tanah Kosong.
 * - Posisi tangga seluruhnya berada di sisi Barat (x=60..245, y=385..535), dilengkapi kaca luar di dinding Barat tangganya.
 * - Pintu Lift 1 & Lift 2 saling berhadapan melintasi koridor lift, dengan jendela kaca menghadap ke Utara di antara kedua lift.
 * - Lantai 4-11 seragam 5 Kelas Barat & 4 Kelas Timur tanpa celah koridor mati di belakang ruangan Timur (Timur rapat 60..1180),
 *   kecuali Lantai 3 & Lantai 6 yang memiliki Jembatan Penghubung di sisi Timur tepat antara Musholla Lt.3 / Kelas Timur 1 dan Ruangan Timur.
 * - Lantai 12 berisi Lift, Toilet ganda, Tangga Barat, koridor lobi, Auditorium Utama, dan Panggung (tanpa ruang Selasar Foyer terpisah).
 */

declare(strict_types=1);

return (static function (): array {
    $invertedLPoints = '60,60 940,60 940,1180 265,1180 265,535 60,535';
    $perimeterWalls = [
        ['x1' => 60,  'y1' => 60,   'x2' => 940, 'y2' => 60,   'kind' => 'structural'],
        ['x1' => 940, 'y1' => 60,   'x2' => 940, 'y2' => 1180, 'kind' => 'structural'],
        ['x1' => 265, 'y1' => 1180, 'x2' => 940, 'y2' => 1180, 'kind' => 'structural'],
        ['x1' => 265, 'y1' => 535,  'x2' => 265, 'y2' => 1180, 'kind' => 'structural'],
        ['x1' => 60,  'y1' => 535,  'x2' => 265, 'y2' => 535,  'kind' => 'structural'],
        ['x1' => 60,  'y1' => 60,   'x2' => 60,  'y2' => 535,  'kind' => 'structural'],
    ];

    $outdoorEmptyLot = [
        'x' => 60, 'y' => 535, 'w' => 205, 'h' => 645,
        'label' => 'Tanah Kosong (Area Luar Gedung)',
    ];

    // Architectural glass strips: beside West staircase + North end of corridor between Lift 1 & Lift 2
    $sharedWindows = [
        ['x1' => 60,  'y1' => 395, 'x2' => 60,  'y2' => 525, 'orient' => 'v', 'label' => 'Kaca Tangga'],
        ['x1' => 214, 'y1' => 60,  'x2' => 291, 'y2' => 60,  'orient' => 'h', 'label' => 'Kaca Utara'],
    ];

    // Lift 1 (East door facing Lift 2) & Lift 2 (West door facing Lift 1)
    $makeCoreWalls = static function (bool $isFloor12 = false): array {
        $base = [
            ['x1' => 210, 'y1' => 60,  'x2' => 210, 'y2' => 105, 'kind' => 'interior'],
            ['x1' => 210, 'y1' => 195, 'x2' => 210, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 60,  'y1' => 240, 'x2' => 210, 'y2' => 240, 'kind' => 'interior'],

            ['x1' => 295, 'y1' => 60,  'x2' => 295, 'y2' => 105, 'kind' => 'interior'],
            ['x1' => 295, 'y1' => 195, 'x2' => 295, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 295, 'y1' => 240, 'x2' => 440, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 440, 'y1' => 60,  'x2' => 440, 'y2' => 240, 'kind' => 'interior'],
        ];

        if ($isFloor12) {
            return array_merge($base, [
                ['x1' => 690, 'y1' => 60,  'x2' => 690, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 440, 'y1' => 240, 'x2' => 615, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 665, 'y1' => 240, 'x2' => 865, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 915, 'y1' => 240, 'x2' => 940, 'y2' => 240, 'kind' => 'interior'],
            ]);
        }

        return array_merge($base, [
            ['x1' => 540, 'y1' => 60,  'x2' => 540, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 640, 'y1' => 60,  'x2' => 640, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 440, 'y1' => 240, 'x2' => 465, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 515, 'y1' => 240, 'x2' => 565, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 615, 'y1' => 240, 'x2' => 640, 'y2' => 240, 'kind' => 'interior'],
        ]);
    };

    $makeCoreDoors = static function (bool $isFloor12 = false): array {
        if ($isFloor12) {
            return [
                ['x' => 665, 'y' => 240, 'r' => 48, 'dir' => 'nw'],
                ['x' => 915, 'y' => 240, 'r' => 48, 'dir' => 'nw'],
            ];
        }
        return [
            ['x' => 465, 'y' => 240, 'r' => 48, 'dir' => 'ne'],
            ['x' => 565, 'y' => 240, 'r' => 48, 'dir' => 'ne'],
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
                'desc' => 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan langsung dengan Lift 2; koridor antar-lift dilengkapi kaca ke utara.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 60, 'w' => 150, 'h' => 180],
                'meta' => ['facing' => 'east'],
            ],
            [
                'code' => "{$p}L2",
                'name' => 'Lift 2 (Timur)',
                'category' => 'elevator',
                'status' => 'available',
                'desc' => 'Lift penumpang kedua menghadap barat langsung berhadapan dengan Lift 1.',
                'geom' => ['type' => 'rect', 'x' => 295, 'y' => 60, 'w' => 145, 'h' => 180],
                'meta' => ['facing' => 'west'],
            ],
        ];

        if ($isFloor12) {
            $rooms[] = [
                'code' => "{$p}T1",
                'name' => 'Toilet Barat Lantai 12',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Fasilitas toilet utara sisi barat melayani pengunjung Auditorium.',
                'geom' => ['type' => 'rect', 'x' => 440, 'y' => 60, 'w' => 250, 'h' => 180],
                'meta' => [],
            ];
            $rooms[] = [
                'code' => "{$p}T2",
                'name' => 'Toilet Timur Lantai 12',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Fasilitas toilet utara sisi timur melayani pengunjung Auditorium.',
                'geom' => ['type' => 'rect', 'x' => 690, 'y' => 60, 'w' => 250, 'h' => 180],
                'meta' => [],
            ];
        } else {
            $rooms[] = [
                'code' => "{$p}T1",
                'name' => 'Toilet A',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Kompartemen toilet sisi barat.',
                'geom' => ['type' => 'rect', 'x' => 440, 'y' => 60, 'w' => 100, 'h' => 180],
                'meta' => [],
            ];
            $rooms[] = [
                'code' => "{$p}T2",
                'name' => 'Toilet B',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Kompartemen toilet sisi timur.',
                'geom' => ['type' => 'rect', 'x' => 540, 'y' => 60, 'w' => 100, 'h' => 180],
                'meta' => [],
            ];
        }

        return $rooms;
    };

    // Unified West Staircase (all floors: anchored in West wing above Tanah Kosong, glass window outside West wall)
    $westStairGeom = [
        'x' => 60, 'y' => 385, 'w' => 185, 'h' => 150,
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
            'summary' => 'Gedung 2 Universitas Gunadarma Kampus K (12 Lantai) berbentuk L-terbalik dengan tangga di sisi barat berdinding kaca, pintu lift berhadapan berkaca utara, jembatan penghubung Timur di Lantai 3 & Lantai 6, tata ruang seragam 5 Barat / 4 Timur di Lantai 4–11, serta Auditorium & Panggung di Lantai 12.',
            'source_notes' => 'Gedung 2 Kampus K (Jl. Kelapa Dua Raya No. 93). Gedung 1 disiapkan pada tahap berikutnya.',
        ],
    ];

    $floors = [];

    // -------------------------------------------------------------------------
    // LANTAI 1 — Tangga hanya di Barat, Security terpisah lega (x=355..565), Ruang 2105 pintu samping menghadap lorong sebelah Toilet
    // -------------------------------------------------------------------------
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 1,
        'label' => 'Lantai 1',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Lobi Utama, Pos Security, Lift Berhadapan berkaca utara, Tangga Barat berkaca luar, dan Ruang 2105 berpintu samping di sebelah Toilet.',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'windows' => $sharedWindows,
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 660, 'h' => 145],
                ['x' => 640, 'y' => 60,  'w' => 80,  'h' => 180], // Lorong tepat di sebelah Toilet ke pintu samping 2105
                ['x' => 245, 'y' => 385, 'w' => 110, 'h' => 150], // Selasar lega pemisah Tangga Barat dan Pos Security (110px)
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(false), [
                // Ruang 2105 [720..940, 60..335] rapat dengan dinding timur & depan tertutup, pintu di samping (x=720)
                ['x1' => 720, 'y1' => 60,  'x2' => 720, 'y2' => 135, 'kind' => 'interior'],
                ['x1' => 720, 'y1' => 195, 'x2' => 720, 'y2' => 335, 'kind' => 'interior'],
                ['x1' => 720, 'y1' => 335, 'x2' => 940, 'y2' => 335, 'kind' => 'interior'],
                // Continuous top divider between Foyer/Corridor and Security+Lobby connected seamlessly to outer walls!
                ['x1' => 355, 'y1' => 385, 'x2' => 465, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 520, 'y1' => 385, 'x2' => 590, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 710, 'y1' => 385, 'x2' => 940, 'y2' => 385, 'kind' => 'interior'],
                // Pos Security [355..565, 385..535] cleanly bounded & well spaced from Tangga Barat (gap 110px!)
                ['x1' => 355, 'y1' => 385, 'x2' => 355, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 385, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 355, 'y1' => 535, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                ['x' => 720, 'y' => 135, 'r' => 56, 'dir' => 'se'], // Side door 2105
                ['x' => 465, 'y' => 385, 'r' => 52, 'dir' => 'ne'], // Security door
                ['x' => 592, 'y' => 385, 'r' => 56, 'dir' => 'ne'], // Lobby double doors
                ['x' => 706, 'y' => 385, 'r' => 56, 'dir' => 'nw'],
            ]),
            'stairs' => [$westStairGeom],
            'entrances' => [
                ['x1' => 480, 'y1' => 1180, 'x2' => 680, 'y2' => 1180, 'label' => 'PINTU MASUK UTAMA'],
            ],
        ],
        'rooms' => array_merge($makeCoreRooms(1, false), [
            [
                'code' => '2105',
                'name' => 'Ruangan Lantai 1 (2105)',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan sudut timur laut dengan pintu masuk di samping (sisi barat) menghadap langsung ke lorong di sebelah Toilet.',
                'geom' => ['type' => 'rect', 'x' => 720, 'y' => 60, 'w' => 220, 'h' => 275],
                'meta' => [],
            ],
            [
                'code' => 'K2-1SEC',
                'name' => 'Pos Security & Kontrol Akses',
                'category' => 'security',
                'status' => 'available',
                'desc' => 'Pos keamanan Lantai 1 dengan jarak selasar yang lapang dari Tangga Barat.',
                'geom' => ['type' => 'rect', 'x' => 355, 'y' => 385, 'w' => 210, 'h' => 150],
                'meta' => [],
            ],
            [
                'code' => 'K2-1ST1',
                'name' => 'Tangga Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga sirkulasi dua arah sisi barat gedung berdinding kaca luar.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 185, 'h' => 150],
                'meta' => [],
            ],
            [
                'code' => 'K2-1LOB',
                'name' => 'Lobi Utama Gedung 2',
                'category' => 'lobby',
                'status' => 'available',
                'desc' => 'Area lobi utama Lantai 1 berplafon ganda terbuka menuju Lantai 2.',
                'geom' => ['type' => 'rect', 'x' => 265, 'y' => 535, 'w' => 675, 'h' => 645],
                'meta' => [],
            ],
        ]),
    ];

    // -------------------------------------------------------------------------
    // LANTAI 2 — Tangga Barat only, Ruangan Tengah terpisah lega dari Tangga, Ruangan Timur Atas rapat tanpa gap, Void Atrium ke Lobi Lt 1
    // -------------------------------------------------------------------------
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 2,
        'label' => 'Lantai 2',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Selasar Lantai 2 terbuka berbentuk L-terbalik dengan Void Atrium menghadap Lobi Lantai 1, Ruangan Tengah & Timur, serta Tangga Barat.',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'windows' => $sharedWindows,
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 635, 'h' => 145],
                ['x' => 245, 'y' => 385, 'w' => 110, 'h' => 150],
                ['x' => 265, 'y' => 535, 'w' => 415, 'h' => 645],
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(false), [
                // Ruangan Timur Atas flush along x=695..940 with zero dead back gap
                ['x1' => 695, 'y1' => 60,  'x2' => 695, 'y2' => 135, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 195, 'x2' => 695, 'y2' => 340, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 340, 'x2' => 940, 'y2' => 340, 'kind' => 'interior'],
                // Continuous Ruangan Tengah Lantai 2 [355..565, 385..535] well separated from Tangga Barat (110px corridor!)
                ['x1' => 355, 'y1' => 385, 'x2' => 465, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 520, 'y1' => 385, 'x2' => 565, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 355, 'y1' => 385, 'x2' => 355, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 385, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 355, 'y1' => 535, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                ['x' => 695, 'y' => 135, 'r' => 54, 'dir' => 'se'],
                ['x' => 465, 'y' => 385, 'r' => 52, 'dir' => 'ne'],
            ]),
            'stairs' => [$westStairGeom],
            'entrances' => [],
        ],
        'rooms' => array_merge($makeCoreRooms(2, false), [
            [
                'code' => 'K2-201',
                'name' => 'Ruangan Timur Atas',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan sudut timur laut Lantai 2 rapat dengan dinding utara dan koridor toilet.',
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 60, 'w' => 245, 'h' => 280],
                'meta' => [],
            ],
            [
                'code' => 'K2-202',
                'name' => 'Ruangan Tengah Lantai 2',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan tengah dengan jarak selasar yang lapang di sebelah timur Tangga Barat.',
                'geom' => ['type' => 'rect', 'x' => 355, 'y' => 385, 'w' => 210, 'h' => 150],
                'meta' => [],
            ],
            [
                'code' => 'K2-2VOID',
                'name' => 'Void Atrium (Pandangan ke Lobi)',
                'category' => 'lobby',
                'status' => 'available',
                'desc' => 'Bukaan void berpagar pengaman di sayap kanan tengah sehingga mahasiswa dapat melihat langsung ke area Lobi Lantai 1.',
                'geom' => ['type' => 'rect', 'x' => 680, 'y' => 350, 'w' => 260, 'h' => 640],
                'meta' => ['is_void' => true],
            ],
            [
                'code' => 'K2-2ST1',
                'name' => 'Tangga Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga sirkulasi dua arah sisi barat gedung berdinding kaca luar.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 185, 'h' => 150],
                'meta' => [],
            ],
            [
                'code' => 'K2-2HAL',
                'name' => 'Selasar Lantai Dua',
                'category' => 'corridor',
                'status' => 'available',
                'desc' => 'Selasar terbuka berbentuk L-terbalik menghadap ke Void Atrium Lobi Lantai 1.',
                'geom' => ['type' => 'rect', 'x' => 265, 'y' => 535, 'w' => 415, 'h' => 645],
                'meta' => [],
            ],
        ]),
    ];

    // -------------------------------------------------------------------------
    // LANTAI 3 — JEMBATAN di TIMUR (di antara Musholla Lt 3 & Ruangan Timur)!
    // Barat = 4 ruangan non-kelas seragam (Ruangan 2305, Sekdos, Ruangan, Ruangan)
    // Timur = Musholla + Jembatan Timur + 3 ruang berurutan (Ruangan Timur, Perpus berhadapan Sekdos, Ruang Praktikum sebelah Perpus)
    // -------------------------------------------------------------------------
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 3,
        'label' => 'Lantai 3',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Jembatan Penghubung di sisi Timur tepat antara Musholla dan Ruangan Timur; Barat memuat Sekdos & Ruangan; Timur memuat Musholla, Perpustakaan & Ruang Praktikum.',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'windows' => $sharedWindows,
            'liftFacingDoors' => true,
            'skybridge' => [
                'x' => 940, 'y' => 282, 'w' => 52, 'h' => 96,
                'side' => 'east',
                'label' => 'JEMBATAN LT. 3',
            ],
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 635, 'h' => 125],
                ['x' => 245, 'y' => 365, 'w' => 105, 'h' => 170],
                ['x' => 265, 'y' => 535, 'w' => 85,  'h' => 645],
                ['x' => 565, 'y' => 240, 'w' => 130, 'h' => 940], // Wide 130px central corridor
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(false), [
                // Top-right Musholla [695..940, 60..280]
                ['x1' => 695, 'y1' => 60,  'x2' => 695, 'y2' => 135, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 195, 'x2' => 695, 'y2' => 280, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 280, 'x2' => 940, 'y2' => 280, 'kind' => 'interior'],
                // East bridge opening gap between Musholla (y=280) and Ruangan Timur (y=380), connected via x=940 opening
                // East 3 continuous rooms below Jembatan [695..940, 380..1180] — zero back gaps!
                ['x1' => 695, 'y1' => 380, 'x2' => 940, 'y2' => 380, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 646, 'x2' => 940, 'y2' => 646, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 913, 'x2' => 940, 'y2' => 913, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 380, 'x2' => 695, 'y2' => 455, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 515, 'x2' => 695, 'y2' => 725, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 785, 'x2' => 695, 'y2' => 995, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 1055, 'x2' => 695, 'y2' => 1180, 'kind' => 'interior'],
                // West 4 equal non-class rooms [350..565, 380..1180] (200px tall each, continuous vertical & horizontal walls!)
                ['x1' => 350, 'y1' => 380, 'x2' => 565, 'y2' => 380, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 380, 'x2' => 350, 'y2' => 1180, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 580, 'x2' => 565, 'y2' => 580, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 780, 'x2' => 565, 'y2' => 780, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 980, 'x2' => 565, 'y2' => 980, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 380, 'x2' => 565, 'y2' => 440, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 495, 'x2' => 565, 'y2' => 640, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 695, 'x2' => 565, 'y2' => 840, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 895, 'x2' => 565, 'y2' => 1040, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 1095, 'x2' => 565, 'y2' => 1180, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                ['x' => 695, 'y' => 135, 'r' => 52, 'dir' => 'se'],  // Musholla
                ['x' => 565, 'y' => 440, 'r' => 50, 'dir' => 'sw'],  // Ruangan 2305
                ['x' => 565, 'y' => 640, 'r' => 50, 'dir' => 'sw'],  // Sekdos
                ['x' => 565, 'y' => 840, 'r' => 50, 'dir' => 'sw'],  // Ruangan Barat 3
                ['x' => 565, 'y' => 1040, 'r' => 50, 'dir' => 'sw'], // Ruangan Barat 4
                ['x' => 695, 'y' => 455, 'r' => 52, 'dir' => 'se'],  // Ruangan Timur
                ['x' => 695, 'y' => 725, 'r' => 52, 'dir' => 'se'],  // Perpus
                ['x' => 695, 'y' => 995, 'r' => 52, 'dir' => 'se'],  // Ruang Praktikum
            ]),
            'stairs' => [$westStairGeom],
            'entrances' => [],
        ],
        'rooms' => array_merge($makeCoreRooms(3, false), [
            [
                'code' => '2305',
                'name' => 'Ruangan (2305)',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan di sisi barat koridor bersebelahan dengan Sekretariat Dosen (Sekdos).',
                'geom' => ['type' => 'rect', 'x' => 350, 'y' => 380, 'w' => 215, 'h' => 200],
                'meta' => [],
            ],
            [
                'code' => 'K2-3SEK',
                'name' => 'Sekretariat Dosen (Sekdos)',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Sekretariat Dosen di sisi barat Lantai 3 tepat di seberang Perpustakaan.',
                'geom' => ['type' => 'rect', 'x' => 350, 'y' => 580, 'w' => 215, 'h' => 200],
                'meta' => [],
            ],
            [
                'code' => 'K2-303',
                'name' => 'Ruangan Barat 3',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan penunjang non-kelas ketiga di sisi barat Lantai 3.',
                'geom' => ['type' => 'rect', 'x' => 350, 'y' => 780, 'w' => 215, 'h' => 200],
                'meta' => [],
            ],
            [
                'code' => 'K2-304',
                'name' => 'Ruangan Barat 4',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan penunjang non-kelas keempat di ujung selatan sisi barat Lantai 3.',
                'geom' => ['type' => 'rect', 'x' => 350, 'y' => 980, 'w' => 215, 'h' => 200],
                'meta' => [],
            ],
            [
                'code' => 'K2-3MSH',
                'name' => 'Musholla Lantai 3',
                'category' => 'prayer_room',
                'status' => 'available',
                'desc' => 'Musholla Lantai 3 di sayap timur laut, tepat di sebelah utara akses Jembatan Lantai 3.',
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 60, 'w' => 245, 'h' => 220],
                'meta' => [],
            ],
            [
                'code' => 'K2-3JMB',
                'name' => 'Jembatan Penghubung Lantai 3',
                'category' => 'corridor',
                'status' => 'available',
                'desc' => 'Akses jembatan penghubung di sisi Timur Lantai 3 yang terletak persis di antara Musholla dan Ruangan Timur.',
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 280, 'w' => 245, 'h' => 100],
                'meta' => ['bridge' => true],
            ],
            [
                'code' => 'K2-305',
                'name' => 'Ruangan Timur',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan di sayap timur tepat di sisi selatan Jembatan Penghubung Lantai 3.',
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 380, 'w' => 245, 'h' => 266],
                'meta' => [],
            ],
            [
                'code' => 'K2-3LIB',
                'name' => 'Perpustakaan (Perpus)',
                'category' => 'library',
                'status' => 'available',
                'desc' => 'Perpustakaan Kampus K di sisi timur berhadapan langsung dengan Sekdos dan bersisian dengan Ruang Praktikum.',
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 646, 'w' => 245, 'h' => 267],
                'meta' => [],
            ],
            [
                'code' => 'K2-3PRK',
                'name' => 'Ruang Praktikum',
                'category' => 'laboratory',
                'status' => 'available',
                'desc' => 'Ruang Praktikum di sudut tenggara tepat di sebelah Perpustakaan.',
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 913, 'w' => 245, 'h' => 267],
                'meta' => [],
            ],
            [
                'code' => 'K2-3ST1',
                'name' => 'Tangga Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga dua arah sisi barat gedung dengan jendela kaca menghadap ke area luar.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 185, 'h' => 150],
                'meta' => [],
            ],
        ]),
    ];

    // -------------------------------------------------------------------------
    // LANTAI 4–11 — Konsisten Sepenuhnya!
    // Lantai 4,5,7,8,9,10,11: Barat = 5 Kelas seragam (y=365..1180) | Timur = 4 Kelas RAPAT TANPA GAP (y=60..1180)
    // Lantai 6: Ada Jembatan di Timur (y=280..380) | Barat = 4 Kelas seragam | Timur = 4 Kelas
    // -------------------------------------------------------------------------
    for ($f = 4; $f <= 11; $f++) {
        $hasBridge = ($f === 6);
        $westWalls = [
            ['x1' => 350, 'y1' => 365, 'x2' => 565, 'y2' => 365, 'kind' => 'interior'],
            ['x1' => 350, 'y1' => 365, 'x2' => 350, 'y2' => 1180, 'kind' => 'interior'],
        ];
        $westDoors = [];
        $westRooms = [];

        if ($hasBridge) {
            // Lantai 6 Barat: 4 equal classrooms across [365..1180] (203/204px tall each, consistent!)
            for ($wIdx = 1; $wIdx <= 4; $wIdx++) {
                $yTop = 365 + ($wIdx - 1) * 204;
                $yBot = ($wIdx === 4) ? 1180 : ($yTop + 204);
                if ($wIdx < 4) {
                    $westWalls[] = ['x1' => 350, 'y1' => $yBot, 'x2' => 565, 'y2' => $yBot, 'kind' => 'interior'];
                }
                $doorY = $yTop + 66;
                $westWalls[] = ['x1' => 565, 'y1' => $yTop, 'x2' => 565, 'y2' => $doorY, 'kind' => 'interior'];
                $westWalls[] = ['x1' => 565, 'y1' => $doorY + 54, 'x2' => 565, 'y2' => $yBot, 'kind' => 'interior'];
                $westDoors[] = ['x' => 565, 'y' => $doorY, 'r' => 50, 'dir' => 'sw'];

                $rCode = sprintf('K2-60%d', $wIdx);
                $westRooms[] = [
                    'code' => $rCode,
                    'name' => "Kelas {$rCode}",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas sisi barat Lantai 6 (unit {$wIdx} dari 4 kelas barat).",
                    'geom' => ['type' => 'rect', 'x' => 350, 'y' => $yTop, 'w' => 215, 'h' => $yBot - $yTop],
                    'meta' => [],
                ];
            }
        } else {
            // Standard 4,5,7,8,9,10,11 Barat: 5 equal classrooms across [365..1180] (163px tall each!)
            for ($wIdx = 1; $wIdx <= 5; $wIdx++) {
                $yTop = 365 + ($wIdx - 1) * 163;
                $yBot = $yTop + 163;
                if ($wIdx < 5) {
                    $westWalls[] = ['x1' => 350, 'y1' => $yBot, 'x2' => 565, 'y2' => $yBot, 'kind' => 'interior'];
                }
                $doorY = $yTop + 54;
                $westWalls[] = ['x1' => 565, 'y1' => $yTop, 'x2' => 565, 'y2' => $doorY, 'kind' => 'interior'];
                $westWalls[] = ['x1' => 565, 'y1' => $doorY + 50, 'x2' => 565, 'y2' => $yBot, 'kind' => 'interior'];
                $westDoors[] = ['x' => 565, 'y' => $doorY, 'r' => 48, 'dir' => 'sw'];

                $rCode = sprintf('K2-%d0%d', $f, $wIdx);
                $westRooms[] = [
                    'code' => $rCode,
                    'name' => "Kelas {$rCode}",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas sisi barat Lantai {$f} (unit {$wIdx} dari 5 kelas barat).",
                    'geom' => ['type' => 'rect', 'x' => 350, 'y' => $yTop, 'w' => 215, 'h' => 163],
                    'meta' => [],
                ];
            }
        }

        // East Column: ZERO back gap behind East wing (`x=695..940` sits flush against perimeter walls!)
        $eastWalls = [];
        $eastDoors = [];
        $eastRooms = [];
        $eastStartIdx = $hasBridge ? 5 : 6;

        if ($hasBridge) {
            // Lantai 6 East has Bridge gap between East Room 1 (60..280) and East Room 2 (380..646)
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
                [
                    'code' => 'K2-605',
                    'name' => 'Kelas K2-605',
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => 'Ruang kelas sisi timur laut di utara Jembatan Lantai 6.',
                    'geom' => ['type' => 'rect', 'x' => 695, 'y' => 60, 'w' => 245, 'h' => 220],
                    'meta' => [],
                ],
                [
                    'code' => 'K2-6JMB',
                    'name' => 'Jembatan Penghubung Lantai 6',
                    'category' => 'corridor',
                    'status' => 'available',
                    'desc' => 'Akses jembatan penghubung di sisi Timur Lantai 6.',
                    'geom' => ['type' => 'rect', 'x' => 695, 'y' => 280, 'w' => 245, 'h' => 100],
                    'meta' => ['bridge' => true],
                ],
                [
                    'code' => 'K2-606',
                    'name' => 'Kelas K2-606',
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => 'Ruang kelas sisi timur tepat di sebelah selatan Jembatan Lantai 6.',
                    'geom' => ['type' => 'rect', 'x' => 695, 'y' => 380, 'w' => 245, 'h' => 266],
                    'meta' => [],
                ],
                [
                    'code' => 'K2-607',
                    'name' => 'Kelas K2-607',
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => 'Ruang kelas sisi timur tengah Lantai 6.',
                    'geom' => ['type' => 'rect', 'x' => 695, 'y' => 646, 'w' => 245, 'h' => 267],
                    'meta' => [],
                ],
                [
                    'code' => 'K2-608',
                    'name' => 'Kelas K2-608',
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => 'Ruang kelas sisi timur selatan Lantai 6.',
                    'geom' => ['type' => 'rect', 'x' => 695, 'y' => 913, 'w' => 245, 'h' => 267],
                    'meta' => [],
                ],
            ];
        } else {
            // Floors 4,5,7,8,9,10,11: 4 EQUAL classrooms flush wall-to-wall on East (`y=60..1180`, `280px` tall each, ZERO gap!)
            for ($eIdx = 0; $eIdx < 4; $eIdx++) {
                $yTop = 60 + $eIdx * 280;
                $yBot = $yTop + 280;
                if ($eIdx > 0) {
                    $eastWalls[] = ['x1' => 695, 'y1' => $yTop, 'x2' => 940, 'y2' => $yTop, 'kind' => 'interior'];
                }
                // Door facing central/top corridor (for eIdx=0 at y=250 in corridor opening, or x=695 at yTop+120)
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

        $geomArr = [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'windows' => $sharedWindows,
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 635, 'h' => 125],
                ['x' => 245, 'y' => 365, 'w' => 105, 'h' => 815],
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
            'source_note' => $hasBridge
                ? 'Terdapat Jembatan Penghubung sisi Timur sehingga tata letak terdiri dari 4 Kelas Barat & 4 Kelas Timur.'
                : "Lantai {$f}: 5 Kelas Barat & 4 Kelas Timur tersusun rapat tanpa celah dengan koridor tengah 130 unit.",
            'geometry' => $geomArr,
            'rooms' => array_merge(
                $makeCoreRooms($f, false),
                $westRooms,
                $eastRooms,
                [[
                    'code' => "K2-{$f}ST1",
                    'name' => 'Tangga Barat',
                    'category' => 'staircase',
                    'status' => 'available',
                    'desc' => "Tangga sirkulasi dua arah sisi barat Lantai {$f} berdinding kaca luar.",
                    'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 185, 'h' => 150],
                    'meta' => [],
                ]]
            ),
        ];
    }

    // -------------------------------------------------------------------------
    // LANTAI 12 — Auditorium Utama & Panggung (tanpa entitas Selasar Foyer terpisah)
    // -------------------------------------------------------------------------
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 12,
        'label' => 'Lantai 12',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Auditorium Utama, Panggung Auditorium, Toilet ganda, Lift Berhadapan berkaca utara, dan Tangga Barat.',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'windows' => $sharedWindows,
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
        'rooms' => array_merge($makeCoreRooms(12, true), [
            [
                'code' => 'K2-1201',
                'name' => 'Auditorium Utama Gedung 2',
                'category' => 'auditorium',
                'status' => 'available',
                'desc' => 'Ruang Auditorium utama berkapasitas besar di Lantai 12 dengan tribun tempat duduk menghadap ke Panggung di selatan.',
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
                'desc' => 'Tangga akses dua arah sisi barat Lantai 12 berdinding kaca luar.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 185, 'h' => 150],
                'meta' => [],
            ],
        ]),
    ];

    return [
        'buildings' => $buildings,
        'floors' => $floors,
    ];
})();
