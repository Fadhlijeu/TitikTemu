<?php
/**
 * Normalized Indoor Campus Map Seed Builder — Universitas Gunadarma Kampus K (Karawaci), Gedung 2.
 *
 * Scope: Gedung 2 (12 Lantai) 우선 (Gedung 1 ditunda untuk tahap ekspansi berikutnya).
 * Architectural Grid: 1000 x 1240 normalized architectural units.
 * Building Footprint: Konsisten Inverted-L (Sayap Utara penuh x=60..940, y=60..535;
 * Batang Selatan x=265..940, y=535..1180; Sisi Barat Daya x=60..265, y=535..1180 adalah tanah kosong luar gedung).
 */

declare(strict_types=1);

return (static function (): array {
    // Shared Inverted-L perimeter polygon on all 12 floors
    $invertedLPoints = '60,60 940,60 940,1180 265,1180 265,535 60,535';
    $perimeterWalls = [
        ['x1' => 60,  'y1' => 60,   'x2' => 940, 'y2' => 60,   'kind' => 'structural'], // Utara
        ['x1' => 940, 'y1' => 60,   'x2' => 940, 'y2' => 1180, 'kind' => 'structural'], // Timur
        ['x1' => 265, 'y1' => 1180, 'x2' => 940, 'y2' => 1180, 'kind' => 'structural'], // Selatan
        ['x1' => 265, 'y1' => 535,  'x2' => 265, 'y2' => 1180, 'kind' => 'structural'], // Lekuk Barat Dalam
        ['x1' => 60,  'y1' => 535,  'x2' => 265, 'y2' => 535,  'kind' => 'structural'], // Bawah Tangga Utama
        ['x1' => 60,  'y1' => 60,   'x2' => 60,  'y2' => 535,  'kind' => 'structural'], // Barat Atas
    ];

    $outdoorEmptyLot = [
        'x' => 60, 'y' => 535, 'w' => 205, 'h' => 645,
        'label' => 'Tanah Kosong (Area Luar Gedung)',
    ];

    // Lift 1 (door facing EAST) & Lift 2 (door facing WEST) across central elevator vestibule [210..295]
    $makeCoreWalls = static function (bool $isFloor12 = false): array {
        $base = [
            // Lift 1 [60..210, 60..240] — sliding door opening East at x=210 (y=105..195)
            ['x1' => 210, 'y1' => 60,  'x2' => 210, 'y2' => 105, 'kind' => 'interior'],
            ['x1' => 210, 'y1' => 195, 'x2' => 210, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 60,  'y1' => 240, 'x2' => 210, 'y2' => 240, 'kind' => 'interior'],
            // Lift 2 [295..440, 60..240] — sliding door opening West at x=295 (y=105..195) facing Lift 1
            ['x1' => 295, 'y1' => 60,  'x2' => 295, 'y2' => 105, 'kind' => 'interior'],
            ['x1' => 295, 'y1' => 195, 'x2' => 295, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 295, 'y1' => 240, 'x2' => 440, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 440, 'y1' => 60,  'x2' => 440, 'y2' => 240, 'kind' => 'interior'],
        ];

        if ($isFloor12) {
            return array_merge($base, [
                // Twin spacious Toilets [440..690] & [690..940] along North top wing
                ['x1' => 690, 'y1' => 60,  'x2' => 690, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 440, 'y1' => 240, 'x2' => 615, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 665, 'y1' => 240, 'x2' => 865, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 915, 'y1' => 240, 'x2' => 940, 'y2' => 240, 'kind' => 'interior'],
            ]);
        }

        return array_merge($base, [
            // Standard Twin Toilets [440..540] & [540..640], doors at y=240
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
                'desc' => 'Lift penumpang sisi barat dengan pintu menghadap timur ke selasar lift (berhadapan dengan Lift 2).',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 60, 'w' => 150, 'h' => 180],
                'meta' => ['facing' => 'east'],
            ],
            [
                'code' => "{$p}L2",
                'name' => 'Lift 2 (Timur)',
                'category' => 'elevator',
                'status' => 'available',
                'desc' => 'Lift penumpang kedua dengan pintu menghadap barat berhadapan langsung dengan Lift 1.',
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

    $leftStairGeom = [
        'x' => 60, 'y' => 390, 'w' => 195, 'h' => 145,
        'steps' => 9, 'upperDir' => 'right', 'lowerDir' => 'left',
        'label' => 'Tangga Utama',
    ];

    $bottomRightStairGeom = [
        'x' => 675, 'y' => 995, 'w' => 265, 'h' => 185,
        'steps' => 10, 'upperDir' => 'right', 'lowerDir' => 'left',
        'label' => 'Tangga Timur',
    ];

    // =========================================================================
    // SINGLE BUILDING IN PHASE 1: GEDUNG 2 KAMPUS K (12 LANTAI)
    // =========================================================================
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
            'summary' => 'Gedung 2 Universitas Gunadarma Kampus K (12 Lantai) berbentuk denah L-terbalik dengan inti lift berhadapan, koridor terpadu, jembatan penghubung di Lantai 3 & Lantai 6, ruang akademik & praktikum, serta Auditorium Utama + Panggung di Lantai 12.',
            'source_notes' => 'Gedung 2 Kampus K (Jl. Kelapa Dua Raya No. 93). Pemetaan Gedung 1 disiapkan terpisah pada tahap ekspansi berikutnya.',
        ],
    ];

    $floors = [];

    // -------------------------------------------------------------------------
    // LANTAI 1 — Lobi Utama, Pos Security, Lift Berhadapan, Toilet + Lorong Samping Toilet menuju Pintu Samping Ruang
    // -------------------------------------------------------------------------
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 1,
        'label' => 'Lantai 1',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Lobi Utama, Pos Security, Lift Berhadapan, Toilet & Lorong Timur ke Ruang Layanan Lantai 1.',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 655, 'h' => 145], // Main top corridor + beside toilet
                ['x' => 640, 'y' => 60,  'w' => 75,  'h' => 180], // Lorong tepat di samping toilet
                ['x' => 60,  'y' => 385, 'w' => 205, 'h' => 150], // Left staircase bay (open east)
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(false), [
                // Top-right Ruangan [715..940, 60..325]: pintu di SAMPING (barat x=715, y=130..190) bukan di depan; sisi depan y=325 tertutup rapat!
                ['x1' => 715, 'y1' => 60,  'x2' => 715, 'y2' => 130, 'kind' => 'interior'],
                ['x1' => 715, 'y1' => 190, 'x2' => 715, 'y2' => 325, 'kind' => 'interior'],
                ['x1' => 715, 'y1' => 325, 'x2' => 940, 'y2' => 325, 'kind' => 'interior'],
                // Divider wall separating upper foyer from Security & Lobby (double door D, D)
                ['x1' => 270, 'y1' => 385, 'x2' => 435, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 505, 'y1' => 385, 'x2' => 565, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 685, 'y1' => 385, 'x2' => 940, 'y2' => 385, 'kind' => 'interior'],
                // Pos Security [270..520, 385..535] (no wall left at x=255 blocking tangga)
                ['x1' => 270, 'y1' => 385, 'x2' => 270, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 520, 'y1' => 385, 'x2' => 520, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 270, 'y1' => 535, 'x2' => 520, 'y2' => 535, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                ['x' => 715, 'y' => 130, 'r' => 56, 'dir' => 'se'], // Side door of Ruang Lantai 1 opening to corridor beside Toilet
                ['x' => 440, 'y' => 385, 'r' => 52, 'dir' => 'nw'], // Security door
                ['x' => 565, 'y' => 385, 'r' => 54, 'dir' => 'ne'], // Foyer double door L
                ['x' => 680, 'y' => 385, 'r' => 54, 'dir' => 'nw'], // Foyer double door R
            ]),
            'stairs' => [$leftStairGeom, $bottomRightStairGeom],
            'entrances' => [
                ['x1' => 450, 'y1' => 1180, 'x2' => 625, 'y2' => 1180, 'label' => 'PINTU MASUK UTAMA'],
            ],
        ],
        'rooms' => array_merge($makeCoreRooms(1, false), [
            [
                'code' => '2105',
                'name' => 'Ruangan Lantai 1 (2105)',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan sudut timur laut Lantai 1 dengan pintu akses samping menghadap langsung ke lorong di sebelah Toilet.',
                'geom' => ['type' => 'rect', 'x' => 715, 'y' => 60, 'w' => 225, 'h' => 265],
                'meta' => [],
            ],
            [
                'code' => 'K2-1SEC',
                'name' => 'Pos Security & Kontrol Akses',
                'category' => 'security',
                'status' => 'available',
                'desc' => 'Pos keamanan utama Lantai 1 mengawasi pintu masuk lobi serta akses ke selasar lift.',
                'geom' => ['type' => 'rect', 'x' => 270, 'y' => 385, 'w' => 250, 'h' => 150],
                'meta' => [],
            ],
            [
                'code' => 'K2-1ST1',
                'name' => 'Tangga Utama Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga sirkulasi dua arah sisi barat laut tepat di sebelah pos keamanan.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 390, 'w' => 195, 'h' => 145],
                'meta' => [],
            ],
            [
                'code' => 'K2-1LOB',
                'name' => 'Lobi Utama Gedung 2',
                'category' => 'lobby',
                'status' => 'available',
                'desc' => 'Area lobi utama Lantai 1 berplafon tinggi (double-height) yang dapat terlihat dari koridor/void Lantai 2.',
                'geom' => ['type' => 'rect', 'x' => 265, 'y' => 535, 'w' => 675, 'h' => 460],
                'meta' => [],
            ],
            [
                'code' => 'K2-1ST2',
                'name' => 'Tangga Timur Bawah',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga akses lantai 1 ke lantai 2 di pojok tenggara gedung.',
                'geom' => ['type' => 'rect', 'x' => 675, 'y' => 995, 'w' => 265, 'h' => 185],
                'meta' => [],
            ],
        ]),
    ];

    // -------------------------------------------------------------------------
    // LANTAI 2 — Ruangan Timur Atas, Void Atrium Melihat ke Lobi Lt. 1, Ruangan Tengah, Lift, Toilet, Dua Tangga
    // -------------------------------------------------------------------------
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 2,
        'label' => 'Lantai 2',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Selasar Lantai 2 dengan area terbuka Void Atrium menghadap Lobi Lantai 1, Ruangan Timur & Tengah, Lift Berhadapan, dan dua Tangga.',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 655, 'h' => 145],
                ['x' => 640, 'y' => 60,  'w' => 75,  'h' => 180],
                ['x' => 265, 'y' => 535, 'w' => 400, 'h' => 645],
            ],
            'voids' => [
                ['x' => 670, 'y' => 355, 'w' => 270, 'h' => 610, 'label' => 'VOID ATRIUM (LIHAT KE LOBI LT. 1)'],
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(false), [
                // Top-right Ruangan [715..940, 60..325] with side door alongside Toilet corridor
                ['x1' => 715, 'y1' => 60,  'x2' => 715, 'y2' => 130, 'kind' => 'interior'],
                ['x1' => 715, 'y1' => 190, 'x2' => 715, 'y2' => 325, 'kind' => 'interior'],
                ['x1' => 715, 'y1' => 325, 'x2' => 940, 'y2' => 325, 'kind' => 'interior'],
                // Island Ruangan Tengah [295..520, 390..520] — NO vertical blocking line beside left staircase!
                ['x1' => 295, 'y1' => 390, 'x2' => 440, 'y2' => 390, 'kind' => 'interior'],
                ['x1' => 495, 'y1' => 390, 'x2' => 520, 'y2' => 390, 'kind' => 'interior'],
                ['x1' => 295, 'y1' => 390, 'x2' => 295, 'y2' => 520, 'kind' => 'interior'],
                ['x1' => 520, 'y1' => 390, 'x2' => 520, 'y2' => 520, 'kind' => 'interior'],
                ['x1' => 295, 'y1' => 520, 'x2' => 520, 'y2' => 520, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                ['x' => 715, 'y' => 130, 'r' => 56, 'dir' => 'se'],
                ['x' => 440, 'y' => 390, 'r' => 50, 'dir' => 'nw'],
            ]),
            'stairs' => [$leftStairGeom, $bottomRightStairGeom],
            'entrances' => [],
        ],
        'rooms' => array_merge($makeCoreRooms(2, false), [
            [
                'code' => 'K2-201',
                'name' => 'Ruangan Timur Atas',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan sudut timur laut Lantai 2 dengan akses dari lorong di samping toilet.',
                'geom' => ['type' => 'rect', 'x' => 715, 'y' => 60, 'w' => 225, 'h' => 265],
                'meta' => [],
            ],
            [
                'code' => 'K2-202',
                'name' => 'Ruangan Tengah Lantai 2',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan kompak di tengah Lantai 2 yang terbuka di sekeliling selasar utama.',
                'geom' => ['type' => 'rect', 'x' => 295, 'y' => 390, 'w' => 225, 'h' => 130],
                'meta' => [],
            ],
            [
                'code' => 'K2-2VOID',
                'name' => 'Void Atrium (Pandangan ke Lobi)',
                'category' => 'lobby',
                'status' => 'available',
                'desc' => 'Area bukaan/void berpagar di sisi kanan Lantai 2 sehingga mahasiswa dapat melihat langsung ke area Lobi Utama di Lantai 1.',
                'geom' => ['type' => 'rect', 'x' => 670, 'y' => 355, 'w' => 270, 'h' => 610],
                'meta' => ['is_void' => true],
            ],
            [
                'code' => 'K2-2ST1',
                'name' => 'Tangga Utama Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga utama sisi barat Lantai 2 tanpa dinding penyekat samping agar aliran selasar lega.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 390, 'w' => 195, 'h' => 145],
                'meta' => [],
            ],
            [
                'code' => 'K2-2HAL',
                'name' => 'Selasar Lantai Dua',
                'category' => 'corridor',
                'status' => 'available',
                'desc' => 'Selasar terbuka berbentuk L terbalik menghadap ke void Lobi dan menghubungkan kedua tangga.',
                'geom' => ['type' => 'rect', 'x' => 265, 'y' => 535, 'w' => 405, 'h' => 645],
                'meta' => [],
            ],
            [
                'code' => 'K2-2ST2',
                'name' => 'Tangga Timur Bawah',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga sirkulasi tenggara antara Lantai 1 dan Lantai 2.',
                'geom' => ['type' => 'rect', 'x' => 675, 'y' => 995, 'w' => 265, 'h' => 185],
                'meta' => [],
            ],
        ]),
    ];

    // -------------------------------------------------------------------------
    // LANTAI 3 — Jembatan + 4 Non-Class Barat (Ruangan, Sekdos, Ruangan, Ruangan) & 4 Timur (Musholla, Ruangan, Perpus, Ruang Praktikum)
    // -------------------------------------------------------------------------
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 3,
        'label' => 'Lantai 3',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Jembatan penghubung di sisi barat, 4 ruangan barat (termasuk Sekdos & Ruangan), serta 4 ruang timur (Musholla, Ruangan, Perpustakaan, dan Ruang Praktikum).',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'liftFacingDoors' => true,
            'skybridge' => [
                'x' => 8, 'y' => 248, 'w' => 52, 'h' => 114,
                'label' => 'JEMBATAN LT. 3',
            ],
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 655, 'h' => 125], // Upper bridge & elevator hall (125px)
                ['x' => 640, 'y' => 60,  'w' => 75,  'h' => 180], // Corridor next to toilet
                ['x' => 265, 'y' => 365, 'w' => 85,  'h' => 815], // West access hallway (85px)
                ['x' => 565, 'y' => 240, 'w' => 130, 'h' => 940], // Wide central corridor (130px)
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(false), [
                // Top-right Musholla [715..940, 60..325]
                ['x1' => 715, 'y1' => 60,  'x2' => 715, 'y2' => 130, 'kind' => 'interior'],
                ['x1' => 715, 'y1' => 190, 'x2' => 715, 'y2' => 325, 'kind' => 'interior'],
                ['x1' => 715, 'y1' => 325, 'x2' => 940, 'y2' => 325, 'kind' => 'interior'],
                // West column below Jembatan bay [350..565, 535..1180] — 4 equal bays (161px each)
                ['x1' => 350, 'y1' => 535, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 535, 'x2' => 350, 'y2' => 1180, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 696, 'x2' => 565, 'y2' => 696, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 857, 'x2' => 565, 'y2' => 857, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 1018, 'x2' => 565, 'y2' => 1018, 'kind' => 'interior'],
                // West east-facing wall segments with doors at x=565
                ['x1' => 565, 'y1' => 535, 'x2' => 565, 'y2' => 585, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 640, 'x2' => 565, 'y2' => 745, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 800, 'x2' => 565, 'y2' => 905, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 960, 'x2' => 565, 'y2' => 1065, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 1120, 'x2' => 565, 'y2' => 1180, 'kind' => 'interior'],
                // East column below Musholla [695..940, 365..1180] — 3 equal bays (271px each) + Musholla top = 4 spaces Timur
                ['x1' => 695, 'y1' => 365, 'x2' => 940, 'y2' => 365, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 636, 'x2' => 940, 'y2' => 636, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 908, 'x2' => 940, 'y2' => 908, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 365, 'x2' => 695, 'y2' => 450, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 505, 'x2' => 695, 'y2' => 720, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 775, 'x2' => 695, 'y2' => 990, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 1045, 'x2' => 695, 'y2' => 1180, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                ['x' => 715, 'y' => 130, 'r' => 54, 'dir' => 'se'],  // Musholla
                ['x' => 565, 'y' => 585, 'r' => 50, 'dir' => 'sw'],  // Ruangan 2305
                ['x' => 565, 'y' => 745, 'r' => 50, 'dir' => 'sw'],  // Sekdos
                ['x' => 565, 'y' => 905, 'r' => 50, 'dir' => 'sw'],  // Ruangan Barat 3
                ['x' => 565, 'y' => 1065, 'r' => 50, 'dir' => 'sw'], // Ruangan Barat 4
                ['x' => 695, 'y' => 450, 'r' => 52, 'dir' => 'se'],  // Ruangan Timur 1
                ['x' => 695, 'y' => 720, 'r' => 52, 'dir' => 'se'],  // Perpus (seberang/samping Sekdos)
                ['x' => 695, 'y' => 990, 'r' => 52, 'dir' => 'se'],  // Ruang Praktikum (samping Perpus)
            ]),
            'stairs' => [$leftStairGeom],
            'entrances' => [],
        ],
        'rooms' => array_merge($makeCoreRooms(3, false), [
            [
                'code' => 'K2-3JMB',
                'name' => 'Akses Jembatan Lantai 3',
                'category' => 'corridor',
                'status' => 'available',
                'desc' => 'Selasar dan pintu keluar menuju Jembatan Penghubung di Lantai 3 (mengurangi jumlah ruang sisi barat menjadi 4 ruang).',
                'geom' => ['type' => 'rect', 'x' => 350, 'y' => 365, 'w' => 215, 'h' => 170],
                'meta' => ['bridge' => true],
            ],
            [
                'code' => '2305',
                'name' => 'Ruangan (2305)',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan di sisi barat bersebelahan langsung dengan Sekretariat Dosen (Sekdos).',
                'geom' => ['type' => 'rect', 'x' => 350, 'y' => 535, 'w' => 215, 'h' => 161],
                'meta' => [],
            ],
            [
                'code' => 'K2-3SEK',
                'name' => 'Sekretariat Dosen (Sekdos)',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Sekretariat Dosen di sisi barat koridor tengah, tepat berhadapan dengan Perpustakaan.',
                'geom' => ['type' => 'rect', 'x' => 350, 'y' => 696, 'w' => 215, 'h' => 161],
                'meta' => [],
            ],
            [
                'code' => 'K2-303',
                'name' => 'Ruangan Barat 3',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan non-kelas di sisi barat bagian tengah bawah Lantai 3.',
                'geom' => ['type' => 'rect', 'x' => 350, 'y' => 857, 'w' => 215, 'h' => 161],
                'meta' => [],
            ],
            [
                'code' => 'K2-304',
                'name' => 'Ruangan Barat 4',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan non-kelas di ujung selatan sisi barat Lantai 3.',
                'geom' => ['type' => 'rect', 'x' => 350, 'y' => 1018, 'w' => 215, 'h' => 162],
                'meta' => [],
            ],
            [
                'code' => 'K2-3MSH',
                'name' => 'Musholla Lantai 3',
                'category' => 'prayer_room',
                'status' => 'available',
                'desc' => 'Musholla di sudut timur laut Lantai 3 dengan akses dari lorong samping toilet.',
                'geom' => ['type' => 'rect', 'x' => 715, 'y' => 60, 'w' => 225, 'h' => 265],
                'meta' => [],
            ],
            [
                'code' => 'K2-305',
                'name' => 'Ruangan Timur',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruangan penunjang di sayap timur di sebelah selatan Musholla.',
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 365, 'w' => 245, 'h' => 271],
                'meta' => [],
            ],
            [
                'code' => 'K2-3LIB',
                'name' => 'Perpustakaan (Perpus)',
                'category' => 'library',
                'status' => 'available',
                'desc' => 'Perpustakaan Kampus K di sayap timur Lantai 3, tepat di samping/seberang Sekdos dan bersisian dengan Ruang Praktikum.',
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 636, 'w' => 245, 'h' => 272],
                'meta' => [],
            ],
            [
                'code' => 'K2-3PRK',
                'name' => 'Ruang Praktikum',
                'category' => 'laboratory',
                'status' => 'available',
                'desc' => 'Ruang Praktikum di sayap timur selatan, terletak persis di sebelah Perpustakaan.',
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 908, 'w' => 245, 'h' => 272],
                'meta' => [],
            ],
            [
                'code' => 'K2-3ST1',
                'name' => 'Tangga Utama Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga dua arah sisi barat laut dekat akses jembatan Lantai 3.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 390, 'w' => 195, 'h' => 145],
                'meta' => [],
            ],
        ]),
    ];

    // -------------------------------------------------------------------------
    // LANTAI 4–11 — Konsisten Sepenuhnya!
    // Lantai 4, 5, 7, 8, 9, 10, 11: Barat = 5 Kelas seragam | Timur = 4 Kelas seragam
    // Lantai 6: Ada Jembatan -> Barat = Akses Jembatan + 4 Kelas seragam | Timur = 4 Kelas seragam
    // -------------------------------------------------------------------------
    for ($f = 4; $f <= 11; $f++) {
        $hasBridge = ($f === 6);
        $westWalls = [];
        $westDoors = [];
        $westRooms = [];

        if ($hasBridge) {
            $westWalls = [
                ['x1' => 350, 'y1' => 535, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 535, 'x2' => 350, 'y2' => 1180, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 696, 'x2' => 565, 'y2' => 696, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 857, 'x2' => 565, 'y2' => 857, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 1018, 'x2' => 565, 'y2' => 1018, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 535, 'x2' => 565, 'y2' => 585, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 640, 'x2' => 565, 'y2' => 745, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 800, 'x2' => 565, 'y2' => 905, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 960, 'x2' => 565, 'y2' => 1065, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 1120, 'x2' => 565, 'y2' => 1180, 'kind' => 'interior'],
            ];
            $westDoors = [
                ['x' => 565, 'y' => 585, 'r' => 48, 'dir' => 'sw'],
                ['x' => 565, 'y' => 745, 'r' => 48, 'dir' => 'sw'],
                ['x' => 565, 'y' => 905, 'r' => 48, 'dir' => 'sw'],
                ['x' => 565, 'y' => 1065, 'r' => 48, 'dir' => 'sw'],
            ];
            $westRooms[] = [
                'code' => 'K2-6JMB',
                'name' => 'Akses Jembatan Lantai 6',
                'category' => 'corridor',
                'status' => 'available',
                'desc' => 'Selasar terbuka dan jembatan penghubung di Lantai 6, sehingga jumlah kelas sisi barat berjumlah 4 ruang.',
                'geom' => ['type' => 'rect', 'x' => 350, 'y' => 365, 'w' => 215, 'h' => 170],
                'meta' => ['bridge' => true],
            ];
            for ($wIdx = 1; $wIdx <= 4; $wIdx++) {
                $yTop = 535 + ($wIdx - 1) * 161;
                $hBox = ($wIdx === 4) ? 162 : 161;
                $rCode = sprintf('K2-%d0%d', $f, $wIdx);
                $westRooms[] = [
                    'code' => $rCode,
                    'name' => "Kelas {$rCode}",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas sisi barat Lantai {$f} menghadap ke koridor tengah yang lapang.",
                    'geom' => ['type' => 'rect', 'x' => 350, 'y' => $yTop, 'w' => 215, 'h' => $hBox],
                    'meta' => [],
                ];
            }
        } else {
            // Standard 5 uniform classrooms West [350..565, 365..1180], h=163 each
            $westWalls = [
                ['x1' => 350, 'y1' => 365, 'x2' => 565, 'y2' => 365, 'kind' => 'interior'],
                ['x1' => 350, 'y1' => 365, 'x2' => 350, 'y2' => 1180, 'kind' => 'interior'],
            ];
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
                    'desc' => "Ruang kelas sisi barat (unit {$wIdx} dari 5) di Lantai {$f}.",
                    'geom' => ['type' => 'rect', 'x' => 350, 'y' => $yTop, 'w' => 215, 'h' => 163],
                    'meta' => [],
                ];
            }
        }

        // East Column: ALWAYS 4 uniform Classrooms (1 north-east [715..940, 60..325] + 3 south-east [695..940, 365..1180])
        $eastWalls = [
            // North-east classroom [715..940, 60..325] with side door on west x=715
            ['x1' => 715, 'y1' => 60,   'x2' => 715, 'y2' => 130, 'kind' => 'interior'],
            ['x1' => 715, 'y1' => 190,  'x2' => 715, 'y2' => 325, 'kind' => 'interior'],
            ['x1' => 715, 'y1' => 325,  'x2' => 940, 'y2' => 325, 'kind' => 'interior'],
            // 3 uniform classrooms below [695..940, 365..1180] (271/272px each)
            ['x1' => 695, 'y1' => 365,  'x2' => 940, 'y2' => 365, 'kind' => 'interior'],
            ['x1' => 695, 'y1' => 636,  'x2' => 940, 'y2' => 636, 'kind' => 'interior'],
            ['x1' => 695, 'y1' => 908,  'x2' => 940, 'y2' => 908, 'kind' => 'interior'],
            ['x1' => 695, 'y1' => 365,  'x2' => 695, 'y2' => 450, 'kind' => 'interior'],
            ['x1' => 695, 'y1' => 505,  'x2' => 695, 'y2' => 720, 'kind' => 'interior'],
            ['x1' => 695, 'y1' => 775,  'x2' => 695, 'y2' => 990, 'kind' => 'interior'],
            ['x1' => 695, 'y1' => 1045, 'x2' => 695, 'y2' => 1180, 'kind' => 'interior'],
        ];
        $eastDoors = [
            ['x' => 715, 'y' => 130, 'r' => 54, 'dir' => 'se'],
            ['x' => 695, 'y' => 450, 'r' => 52, 'dir' => 'se'],
            ['x' => 695, 'y' => 720, 'r' => 52, 'dir' => 'se'],
            ['x' => 695, 'y' => 990, 'r' => 52, 'dir' => 'se'],
        ];

        $eastStartIdx = $hasBridge ? 5 : 6;
        $code6 = ($f === 7) ? 'K275' : sprintf('K2-%d0%d', $f, $eastStartIdx);
        $code7 = ($f === 7) ? 'K276' : sprintf('K2-%d0%d', $f, $eastStartIdx + 1);
        $code8 = sprintf('K2-%d0%d', $f, $eastStartIdx + 2);
        $code9 = sprintf('K2-%d0%d', $f, $eastStartIdx + 3);

        $eastRooms = [
            [
                'code' => $code6,
                'name' => "Kelas {$code6}",
                'category' => 'classroom',
                'status' => 'available',
                'desc' => "Ruang kelas timur laut (unit 1 dari 4 sisi timur) di Lantai {$f}.",
                'geom' => ['type' => 'rect', 'x' => 715, 'y' => 60, 'w' => 225, 'h' => 265],
                'meta' => [],
            ],
            [
                'code' => $code7,
                'name' => "Kelas {$code7}",
                'category' => 'classroom',
                'status' => 'available',
                'desc' => "Ruang kelas sisi timur atas (unit 2 dari 4 sisi timur) di Lantai {$f}.",
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 365, 'w' => 245, 'h' => 271],
                'meta' => [],
            ],
            [
                'code' => $code8,
                'name' => "Kelas {$code8}",
                'category' => 'classroom',
                'status' => 'available',
                'desc' => "Ruang kelas sisi timur tengah (unit 3 dari 4 sisi timur) di Lantai {$f}.",
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 636, 'w' => 245, 'h' => 272],
                'meta' => [],
            ],
            [
                'code' => $code9,
                'name' => "Kelas {$code9}",
                'category' => 'classroom',
                'status' => 'available',
                'desc' => "Ruang kelas sisi timur selatan (unit 4 dari 4 sisi timur) di Lantai {$f}.",
                'geom' => ['type' => 'rect', 'x' => 695, 'y' => 908, 'w' => 245, 'h' => 272],
                'meta' => [],
            ],
        ];

        $geomArr = [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 655, 'h' => 125],
                ['x' => 640, 'y' => 60,  'w' => 75,  'h' => 180],
                ['x' => 265, 'y' => 365, 'w' => 85,  'h' => 815],
                ['x' => 565, 'y' => 240, 'w' => 130, 'h' => 940],
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(false), $westWalls, $eastWalls),
            'doors' => array_merge($makeCoreDoors(false), $westDoors, $eastDoors),
            'stairs' => [$leftStairGeom],
            'entrances' => [],
        ];

        if ($hasBridge) {
            $geomArr['skybridge'] = [
                'x' => 8, 'y' => 248, 'w' => 52, 'h' => 114,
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
                ? 'Terdapat Jembatan Penghubung sisi barat sehingga tata letak terdiri dari 4 Kelas Barat & 4 Kelas Timur.'
                : "Lantai {$f} Ruang Perkuliahan: 5 Kelas seragam di sisi Barat & 4 Kelas seragam di sisi Timur dengan koridor utama 130 unit.",
            'geometry' => $geomArr,
            'rooms' => array_merge(
                $makeCoreRooms($f, false),
                $westRooms,
                $eastRooms,
                [[
                    'code' => "K2-{$f}ST1",
                    'name' => 'Tangga Utama Barat',
                    'category' => 'staircase',
                    'status' => 'available',
                    'desc' => "Tangga sirkulasi vertikal sisi barat Lantai {$f}.",
                    'geom' => ['type' => 'rect', 'x' => 60, 'y' => 390, 'w' => 195, 'h' => 145],
                    'meta' => [],
                ]]
            ),
        ];
    }

    // -------------------------------------------------------------------------
    // LANTAI 12 — Auditorium Utama, Panggung Auditorium, Toilet Ganda, Lift Berhadapan, Tangga Utama
    // -------------------------------------------------------------------------
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 12,
        'label' => 'Lantai 12',
        'source_status' => 'confirmed',
        'is_typical_layout' => 0,
        'source_note' => 'Auditorium Utama, Panggung Auditorium, Toilet ganda, Lift berhadapan, dan Tangga Utama.',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1120],
            'footprintPolygon' => $invertedLPoints,
            'outdoorLot' => $outdoorEmptyLot,
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 880, 'h' => 100],
                ['x' => 265, 'y' => 340, 'w' => 135, 'h' => 840], // Wide foyer west of Auditorium
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls(true), [
                // Auditorium Utama + Panggung [400..940, 340..1180]
                ['x1' => 400, 'y1' => 340, 'x2' => 455, 'y2' => 340, 'kind' => 'interior'],
                ['x1' => 515, 'y1' => 340, 'x2' => 940, 'y2' => 340, 'kind' => 'interior'],
                ['x1' => 400, 'y1' => 340, 'x2' => 400, 'y2' => 420, 'kind' => 'interior'],
                ['x1' => 400, 'y1' => 480, 'x2' => 400, 'y2' => 1180, 'kind' => 'interior'],
                // Panggung apron front edge at y=920
                ['x1' => 400, 'y1' => 920, 'x2' => 940, 'y2' => 920, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(true), [
                ['x' => 455, 'y' => 340, 'r' => 56, 'dir' => 'nw'], // North foyer entry to Auditorium
                ['x' => 400, 'y' => 420, 'r' => 56, 'dir' => 'se'], // Side foyer entry to Auditorium
            ]),
            'stairs' => [$leftStairGeom],
            'entrances' => [],
        ],
        'rooms' => array_merge($makeCoreRooms(12, true), [
            [
                'code' => 'K2-1201',
                'name' => 'Auditorium Utama Gedung 2',
                'category' => 'auditorium',
                'status' => 'available',
                'desc' => 'Ruang Auditorium utama berkapasitas besar di Lantai 12 dengan tribun tempat duduk menghadap ke arah Panggung di selatan.',
                'geom' => ['type' => 'rect', 'x' => 400, 'y' => 340, 'w' => 540, 'h' => 580],
                'meta' => [],
            ],
            [
                'code' => 'K2-1202',
                'name' => 'Panggung Auditorium',
                'category' => 'stage',
                'status' => 'available',
                'desc' => 'Area Panggung utama Auditorium di sisi selatan Lantai 12 untuk seminar, wisuda mini, dan acara resmi.',
                'geom' => ['type' => 'rect', 'x' => 400, 'y' => 920, 'w' => 540, 'h' => 260],
                'meta' => [],
            ],
            [
                'code' => 'K2-12ST1',
                'name' => 'Tangga Utama Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga akses Lantai 12 langsung ke selasar Auditorium.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 390, 'w' => 195, 'h' => 145],
                'meta' => [],
            ],
            [
                'code' => 'K2-12FOY',
                'name' => 'Selasar Foyer Auditorium',
                'category' => 'corridor',
                'status' => 'available',
                'desc' => 'Area tunggu dan registrasi peserta tepat di sebelah barat Auditorium.',
                'geom' => ['type' => 'rect', 'x' => 265, 'y' => 340, 'w' => 135, 'h' => 840],
                'meta' => [],
            ],
        ]),
    ];

    return [
        'buildings' => $buildings,
        'floors' => $floors,
    ];
})();
