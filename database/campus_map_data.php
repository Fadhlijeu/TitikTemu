<?php
/**
 * Normalized Indoor Campus Map Seed Builder — Universitas Gunadarma Kampus K (Karawaci).
 *
 * Single source of truth for Gedung 1 & Gedung 2 building metadata, architectural SVG floor
 * geometry (1000x1200 normalized grid), and independent room definitions.
 *
 * Honest Data Policy:
 * - Only Gedung 2 floors 1, 2, 3, 9, 11, and 12 have user-supplied hand sketches -> 'reconstructed_from_sketch'.
 * - Gedung 2 floors 4-8 and 10 + all Gedung 1 floors -> 'unverified_placeholder'.
 * - Public external facts (address, building count, Gedung 2 12-floor plan, LEPKOM K174/K275/K276)
 *   reflect verified Universitas Gunadarma notices, explicitly kept separate from approximate interior geometry.
 */

declare(strict_types=1);

return (static function (): array {
    // Reusable architectural vertical core helpers (shared stack across Gedung 2)
    $makeCoreWalls = static function (bool $isFloor12 = false): array {
        if ($isFloor12) {
            return [
                // Lift 1 [60..205, 60..255] with side opening
                ['x1' => 205, 'y1' => 60,  'x2' => 205, 'y2' => 115, 'kind' => 'interior'],
                ['x1' => 205, 'y1' => 195, 'x2' => 205, 'y2' => 255, 'kind' => 'interior'],
                ['x1' => 60,  'y1' => 255, 'x2' => 205, 'y2' => 255, 'kind' => 'interior'],
                // Lift 2 [255..390, 60..255] opening bottom
                ['x1' => 255, 'y1' => 60,  'x2' => 255, 'y2' => 255, 'kind' => 'interior'],
                ['x1' => 390, 'y1' => 60,  'x2' => 390, 'y2' => 255, 'kind' => 'interior'],
                ['x1' => 255, 'y1' => 255, 'x2' => 285, 'y2' => 255, 'kind' => 'interior'],
                ['x1' => 360, 'y1' => 255, 'x2' => 390, 'y2' => 255, 'kind' => 'interior'],
                // Wide Toilet 1 & Toilet 2 along top [390..665] & [665..940]
                ['x1' => 665, 'y1' => 60,  'x2' => 665, 'y2' => 255, 'kind' => 'interior'],
                ['x1' => 390, 'y1' => 255, 'x2' => 595, 'y2' => 255, 'kind' => 'interior'],
                ['x1' => 645, 'y1' => 255, 'x2' => 870, 'y2' => 255, 'kind' => 'interior'],
                ['x1' => 920, 'y1' => 255, 'x2' => 940, 'y2' => 255, 'kind' => 'interior'],
            ];
        }

        return [
            // Lift 1 [60..215, 60..250] opening right
            ['x1' => 215, 'y1' => 60,  'x2' => 215, 'y2' => 112, 'kind' => 'interior'],
            ['x1' => 215, 'y1' => 192, 'x2' => 215, 'y2' => 250, 'kind' => 'interior'],
            ['x1' => 60,  'y1' => 250, 'x2' => 215, 'y2' => 250, 'kind' => 'interior'],
            // Lift 2 [295..440, 60..250] opening bottom
            ['x1' => 295, 'y1' => 60,  'x2' => 295, 'y2' => 250, 'kind' => 'interior'],
            ['x1' => 440, 'y1' => 60,  'x2' => 440, 'y2' => 250, 'kind' => 'interior'],
            ['x1' => 295, 'y1' => 250, 'x2' => 328, 'y2' => 250, 'kind' => 'interior'],
            ['x1' => 408, 'y1' => 250, 'x2' => 440, 'y2' => 250, 'kind' => 'interior'],
            // Twin Toilets [440..550] & [550..660], bottom doors D
            ['x1' => 550, 'y1' => 60,  'x2' => 550, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 660, 'y1' => 60,  'x2' => 660, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 440, 'y1' => 240, 'x2' => 465, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 515, 'y1' => 240, 'x2' => 575, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 625, 'y1' => 240, 'x2' => 660, 'y2' => 240, 'kind' => 'interior'],
        ];
    };

    $makeCoreDoors = static function (bool $isFloor12 = false): array {
        if ($isFloor12) {
            return [
                ['x' => 645, 'y' => 255, 'r' => 50, 'dir' => 'nw'],
                ['x' => 920, 'y' => 255, 'r' => 50, 'dir' => 'nw'],
            ];
        }

        return [
            ['x' => 465, 'y' => 240, 'r' => 48, 'dir' => 'ne'],
            ['x' => 575, 'y' => 240, 'r' => 48, 'dir' => 'ne'],
        ];
    };

    $makeCoreRooms = static function (string $bCode, int $flNum, bool $isFloor12 = false, bool $isPlaceholder = false): array {
        $status = $isPlaceholder ? 'placeholder' : 'available';
        $prefix = $bCode . '-' . $flNum;
        if ($isFloor12) {
            return [
                [
                    'code' => $prefix . 'L1',
                    'name' => 'Lift 1 (Barat)',
                    'category' => 'elevator',
                    'status' => $status,
                    'desc' => 'Poros lift penumpang utama sisi barat laut Lantai 12 menuju auditorium.',
                    'geom' => ['type' => 'rect', 'x' => 60, 'y' => 60, 'w' => 145, 'h' => 195],
                    'meta' => ['sketch_label' => 'Lift', 'approximate' => true],
                ],
                [
                    'code' => $prefix . 'L2',
                    'name' => 'Lift 2 (Tengah)',
                    'category' => 'elevator',
                    'status' => $status,
                    'desc' => 'Poros lift kedua menghadap selasar depan auditorium.',
                    'geom' => ['type' => 'rect', 'x' => 255, 'y' => 60, 'w' => 135, 'h' => 195],
                    'meta' => ['sketch_label' => 'Lift', 'approximate' => true],
                ],
                [
                    'code' => $prefix . 'T1',
                    'name' => 'Toilet A (Lantai 12)',
                    'category' => 'toilet',
                    'status' => $status,
                    'desc' => 'Area toilet sisi utara pertama di sebelah lobi lift lantai auditorium.',
                    'geom' => ['type' => 'rect', 'x' => 390, 'y' => 60, 'w' => 275, 'h' => 195],
                    'meta' => ['sketch_label' => 'Toilet', 'approximate' => true],
                ],
                [
                    'code' => $prefix . 'T2',
                    'name' => 'Toilet B (Lantai 12)',
                    'category' => 'toilet',
                    'status' => $status,
                    'desc' => 'Area toilet sisi timur laut lantai auditorium.',
                    'geom' => ['type' => 'rect', 'x' => 665, 'y' => 60, 'w' => 275, 'h' => 195],
                    'meta' => ['sketch_label' => 'Toilet', 'approximate' => true],
                ],
            ];
        }

        return [
            [
                'code' => $prefix . 'L1',
                'name' => 'Lift 1 (Barat)',
                'category' => 'elevator',
                'status' => $status,
                'desc' => 'Poros lift penumpang sisi barat laut Gedung.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 60, 'w' => 155, 'h' => 190],
                'meta' => ['sketch_label' => 'Lift', 'approximate' => true],
            ],
            [
                'code' => $prefix . 'L2',
                'name' => 'Lift 2 (Tengah)',
                'category' => 'elevator',
                'status' => $status,
                'desc' => 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.',
                'geom' => ['type' => 'rect', 'x' => 295, 'y' => 60, 'w' => 145, 'h' => 190],
                'meta' => ['sketch_label' => 'Lift', 'approximate' => true],
            ],
            [
                'code' => $prefix . 'T1',
                'name' => 'Toilet A',
                'category' => 'toilet',
                'status' => $status,
                'desc' => 'Toilet kompartemen barat.',
                'geom' => ['type' => 'rect', 'x' => 440, 'y' => 60, 'w' => 110, 'h' => 180],
                'meta' => ['sketch_label' => 'Toilet', 'approximate' => true],
            ],
            [
                'code' => $prefix . 'T2',
                'name' => 'Toilet B',
                'category' => 'toilet',
                'status' => $status,
                'desc' => 'Toilet kompartemen timur.',
                'geom' => ['type' => 'rect', 'x' => 550, 'y' => 60, 'w' => 110, 'h' => 180],
                'meta' => ['sketch_label' => 'Toilet', 'approximate' => true],
            ],
        ];
    };

    $leftStaircaseGeom = [
        'x' => 60, 'y' => 430, 'w' => 195, 'h' => 135,
        'steps' => 9, 'upperDir' => 'right', 'lowerDir' => 'left',
        'label' => 'Tangga Utama',
    ];

    $bottomRightStairGeom = [
        'x' => 640, 'y' => 955, 'w' => 300, 'h' => 185,
        'steps' => 10, 'upperDir' => 'right', 'lowerDir' => 'left',
        'label' => 'Tangga Timur',
    ];

    // =========================================================================
    // BUILDINGS (Gunadarma Kampus K — Karawaci)
    // =========================================================================
    $buildings = [
        [
            'code' => 'K1',
            'name' => 'Gedung 1 Kampus K',
            'campus_name' => 'Universitas Gunadarma Kampus K (Karawaci)',
            'address' => 'Jl. Kelapa Dua Raya No. 93, Kelapa Dua, Kabupaten Tangerang, Banten',
            'floors_count' => 8,
            'pos_x' => -20.0,
            'pos_z' => 2.0,
            'width_m' => 26.0,
            'depth_m' => 30.0,
            'floor_height_m' => 3.7,
            'verification_status' => 'verified_exterior',
            'summary' => 'Gedung perkuliahan utama pertama di Kampus K Karawaci (8 lantai). Jadwal resmi LEPKOM 2026/2027 mengonfirmasi ruang kursus K174 berada di Lantai 7.',
            'source_notes' => 'Sumber terverifikasi: gunadarma.ac.id/lokasi-kampus & jadwal LEPKOM PTA 2026/2027 (K174). Sketsa denah interior Gedung 1 belum tersedia sehingga lantai ditandai Placeholder.',
        ],
        [
            'code' => 'K2',
            'name' => 'Gedung 2 Kampus K',
            'campus_name' => 'Universitas Gunadarma Kampus K (Karawaci)',
            'address' => 'Jl. Kelapa Dua Raya No. 93, Kelapa Dua, Kabupaten Tangerang, Banten',
            'floors_count' => 12,
            'pos_x' => 18.0,
            'pos_z' => 0.0,
            'width_m' => 28.0,
            'depth_m' => 34.0,
            'floor_height_m' => 3.7,
            'verification_status' => 'reconstructed_from_sketch',
            'summary' => 'Gedung bertingkat 12 lantai tepat di samping Gedung 1. Lantai 1, 2, 3, 9, 11, dan 12 direkonstruksi dari sketsa referensi pengguna; ruang K275 & K276 terkonfirmasi berada di Lantai 7 oleh LEPKOM.',
            'source_notes' => 'Sumber: fpsi.gunadarma.ac.id (2023, gedung 12 lantai), jadwal LEPKOM PTA 2026/2027 (K275 & K276), serta 2 foto sketsa denah pengguna.',
        ],
    ];

    $floors = [];

    // =========================================================================
    // GEDUNG 1 FLOORS (1..8 — All Unverified Placeholder; Floor 7 cites LEPKOM K174)
    // =========================================================================
    for ($f = 1; $f <= 8; $f++) {
        $isLt7 = ($f === 7);
        $walls = array_merge($makeCoreWalls(false), [
            ['x1' => 60, 'y1' => 420, 'x2' => 940, 'y2' => 420, 'kind' => 'interior'],
            ['x1' => 500, 'y1' => 420, 'x2' => 500, 'y2' => 1140, 'kind' => 'interior'],
        ]);
        $rooms = array_merge($makeCoreRooms('K1', $f, false, true), [
            [
                'code' => "K1-{$f}ST",
                'name' => "Tangga Sirkulasi Lt. {$f}",
                'category' => 'staircase',
                'status' => 'placeholder',
                'desc' => 'Zona sirkulasi tangga sementara (belum ada sketsa resmi Gedung 1).',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 430, 'w' => 195, 'h' => 135],
                'meta' => ['approximate' => true, 'placeholder' => true],
            ],
            [
                'code' => $isLt7 ? 'K174' : "K1-{$f}01",
                'name' => $isLt7 ? 'Ruang Kursus LEPKOM K174' : "Zona Barat Lantai {$f} (Placeholder)",
                'category' => $isLt7 ? 'laboratory' : 'provisional',
                'status' => $isLt7 ? 'verified_lepkop' : 'placeholder',
                'desc' => $isLt7
                    ? 'Terkonfirmasi pada jadwal resmi LEPKOM PTA 2026/2027 berada di Gedung 1 Lantai 7. Posisi geometris di dalam denah ini masih perkiraan sementara.'
                    : 'Denah interior Gedung 1 belum memiliki sketsa referensi atau blueprint resmi.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 580, 'w' => 440, 'h' => 560],
                'meta' => ['approximate' => true, 'verified_existence' => $isLt7],
            ],
            [
                'code' => "K1-{$f}02",
                'name' => "Zona Timur Lantai {$f} (Placeholder)",
                'category' => 'provisional',
                'status' => 'placeholder',
                'desc' => 'Area ruang kuliah / layanan sementara menunggu data survei Gedung 1.',
                'geom' => ['type' => 'rect', 'x' => 500, 'y' => 420, 'w' => 440, 'h' => 720],
                'meta' => ['approximate' => true, 'placeholder' => true],
            ],
        ]);

        $floors[] = [
            'building_code' => 'K1',
            'floor_number' => $f,
            'label' => "Lantai {$f}",
            'source_status' => 'unverified_placeholder',
            'is_typical_layout' => 0,
            'source_note' => $isLt7
                ? 'UNVERIFIED / PLACEHOLDER — Geometri perkiraan. Jadwal LEPKOM 2026/2027 mengonfirmasi keberadaan ruang K174 di Gedung 1 Lantai 7.'
                : 'UNVERIFIED / PLACEHOLDER — Denah interior Gedung 1 belum memiliki sketsa atau blueprint terverifikasi.',
            'geometry' => [
                'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1080],
                'corridors' => [['x' => 60, 'y' => 250, 'w' => 880, 'h' => 170]],
                'walls' => $walls,
                'doors' => $makeCoreDoors(false),
                'stairs' => [$leftStaircaseGeom],
                'entrances' => [],
            ],
            'rooms' => $rooms,
        ];
    }

    // =========================================================================
    // GEDUNG 2 FLOORS (1..12)
    // =========================================================================

    // --- LANTAI 1 (Sketch 1 Bottom) ---
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 1,
        'label' => 'Lantai 1',
        'source_status' => 'reconstructed_from_sketch',
        'is_typical_layout' => 0,
        'source_note' => 'Direkonstruksi secara aproksimatif dari sketsa Lantai 1 (Lobi, Security, Lift, Toilet, Ruang, Tangga).',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1080],
            'corridors' => [
                ['x' => 60, 'y' => 250, 'w' => 630, 'h' => 165],
                ['x' => 60, 'y' => 415, 'w' => 210, 'h' => 150],
            ],
            'walls' => array_merge($makeCoreWalls(false), [
                // Top-Right Ruang [690..940, 60..325]
                ['x1' => 690, 'y1' => 60,  'x2' => 690, 'y2' => 325, 'kind' => 'interior'],
                ['x1' => 690, 'y1' => 325, 'x2' => 745, 'y2' => 325, 'kind' => 'interior'],
                ['x1' => 825, 'y1' => 325, 'x2' => 940, 'y2' => 325, 'kind' => 'interior'],
                // Horizontal security/foyer divider wall separating lobby & upper corridor (double door gap)
                ['x1' => 270, 'y1' => 415, 'x2' => 440, 'y2' => 415, 'kind' => 'interior'],
                ['x1' => 510, 'y1' => 415, 'x2' => 560, 'y2' => 415, 'kind' => 'interior'],
                ['x1' => 685, 'y1' => 415, 'x2' => 940, 'y2' => 415, 'kind' => 'interior'],
                // Security box [270..520, 415..555]
                ['x1' => 270, 'y1' => 415, 'x2' => 270, 'y2' => 555, 'kind' => 'interior'],
                ['x1' => 520, 'y1' => 415, 'x2' => 520, 'y2' => 555, 'kind' => 'interior'],
                ['x1' => 270, 'y1' => 555, 'x2' => 520, 'y2' => 555, 'kind' => 'interior'],
                // Lobby east vertical spine divider visible below security
                ['x1' => 270, 'y1' => 555, 'x2' => 270, 'y2' => 1140, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                // Ruang 2105 door
                ['x' => 745, 'y' => 325, 'r' => 58, 'dir' => 'ne'],
                // Security top-right door into corridor
                ['x' => 445, 'y' => 415, 'r' => 54, 'dir' => 'nw'],
                // Double foyer doors between lobby & elevator hall
                ['x' => 562, 'y' => 415, 'r' => 56, 'dir' => 'ne'],
                ['x' => 682, 'y' => 415, 'r' => 56, 'dir' => 'nw'],
            ]),
            'stairs' => [$leftStaircaseGeom, $bottomRightStairGeom],
            'entrances' => [
                ['x1' => 415, 'y1' => 1140, 'x2' => 575, 'y2' => 1140, 'label' => 'PINTU MASUK UTAMA'],
            ],
        ],
        'rooms' => array_merge($makeCoreRooms('K2', 1, false, false), [
            [
                'code' => '2105',
                'name' => 'Ruang Layanan Lantai 1 (2105)',
                'category' => 'office',
                'status' => 'unknown',
                'desc' => 'Ruang tertutup di sudut kanan atas pada sketsa Lantai 1 (kode 2105 merupakan ID placeholder sementara).',
                'geom' => ['type' => 'rect', 'x' => 690, 'y' => 60, 'w' => 250, 'h' => 265],
                'meta' => ['sketch_label' => 'Ruang', 'placeholder_id' => true, 'approximate' => true],
            ],
            [
                'code' => 'K2-1SEC',
                'name' => 'Pos Security & Kontrol Akses',
                'category' => 'security',
                'status' => 'available',
                'desc' => 'Pos keamanan di tengah Lantai 1, terhubung ke lobi utama dan selasar lift.',
                'geom' => ['type' => 'rect', 'x' => 270, 'y' => 415, 'w' => 250, 'h' => 140],
                'meta' => ['sketch_label' => 'Security', 'approximate' => true],
            ],
            [
                'code' => 'K2-1ST1',
                'name' => 'Tangga Utama Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga dua arah sisi kiri gedung di samping pos keamanan.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 430, 'w' => 195, 'h' => 135],
                'meta' => ['sketch_label' => 'tangga', 'approximate' => true],
            ],
            [
                'code' => 'K2-1LOB',
                'name' => 'Lobi Utama Gedung 2',
                'category' => 'lobby',
                'status' => 'available',
                'desc' => 'Area lobi kedatangan mahasiswa dan tamu di Lantai 1 Kampus K Gedung 2.',
                'geom' => ['type' => 'rect', 'x' => 270, 'y' => 555, 'w' => 670, 'h' => 400],
                'meta' => ['sketch_label' => 'Lobi', 'approximate' => true],
            ],
            [
                'code' => 'K2-1HAL',
                'name' => 'Selasar Barat Lantai 1',
                'category' => 'corridor',
                'status' => 'available',
                'desc' => 'Koridor sisi kiri di bawah tangga utama menuju area parkir/selasar.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 565, 'w' => 210, 'h' => 575],
                'meta' => ['sketch_label' => 'Koridor', 'approximate' => true],
            ],
            [
                'code' => 'K2-1ST2',
                'name' => 'Tangga Sisi Timur Bawah',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga akses lantai 1 ke lantai 2 di pojok kanan bawah.',
                'geom' => ['type' => 'rect', 'x' => 640, 'y' => 955, 'w' => 300, 'h' => 185],
                'meta' => ['sketch_label' => 'Tangga', 'approximate' => true],
            ],
        ]),
    ];

    // --- LANTAI 2 (Sketch 1 Top) ---
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 2,
        'label' => 'Lantai 2',
        'source_status' => 'reconstructed_from_sketch',
        'is_typical_layout' => 0,
        'source_note' => 'Direkonstruksi secara aproksimatif dari sketsa Lantai 2 (Lift, Toilet, Ruang sayap kanan, Ruang tengah, Area Lantai dua, dua Tangga).',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1080],
            'corridors' => [
                ['x' => 60, 'y' => 250, 'w' => 600, 'h' => 170],
                ['x' => 60, 'y' => 565, 'w' => 600, 'h' => 575],
            ],
            'walls' => array_merge($makeCoreWalls(false), [
                // Right column stacked 2 rooms [660..940]
                ['x1' => 660, 'y1' => 240, 'x2' => 660, 'y2' => 955, 'kind' => 'interior'],
                ['x1' => 660, 'y1' => 365, 'x2' => 940, 'y2' => 365, 'kind' => 'interior'],
                ['x1' => 660, 'y1' => 955, 'x2' => 940, 'y2' => 955, 'kind' => 'interior'],
                // Center island room [290..515, 430..555]
                ['x1' => 290, 'y1' => 430, 'x2' => 515, 'y2' => 430, 'kind' => 'interior'],
                ['x1' => 515, 'y1' => 430, 'x2' => 515, 'y2' => 555, 'kind' => 'interior'],
                ['x1' => 290, 'y1' => 555, 'x2' => 515, 'y2' => 555, 'kind' => 'interior'],
                ['x1' => 290, 'y1' => 430, 'x2' => 290, 'y2' => 555, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                ['x' => 660, 'y' => 268, 'r' => 50, 'dir' => 'se'],
                ['x' => 660, 'y' => 440, 'r' => 50, 'dir' => 'se'],
                ['x' => 455, 'y' => 430, 'r' => 48, 'dir' => 'sw'],
            ]),
            'stairs' => [$leftStaircaseGeom, $bottomRightStairGeom],
            'entrances' => [],
        ],
        'rooms' => array_merge($makeCoreRooms('K2', 2, false, false), [
            [
                'code' => 'K2-201',
                'name' => 'Ruang Sayap Kanan Atas (2201)',
                'category' => 'office',
                'status' => 'unknown',
                'desc' => 'Ruang tertutup pada sudut kanan atas sketsa Lantai 2.',
                'geom' => ['type' => 'rect', 'x' => 660, 'y' => 60, 'w' => 280, 'h' => 305],
                'meta' => ['sketch_label' => 'ruang', 'placeholder_id' => true, 'approximate' => true],
            ],
            [
                'code' => 'K2-202',
                'name' => 'Ruang Sayap Kanan Tengah (2202)',
                'category' => 'classroom',
                'status' => 'unknown',
                'desc' => 'Kompartemen ruang besar sisi kanan Lantai 2 tepat di atas tangga timur.',
                'geom' => ['type' => 'rect', 'x' => 660, 'y' => 365, 'w' => 280, 'h' => 590],
                'meta' => ['sketch_label' => 'Area kanan Lt. 2', 'placeholder_id' => true, 'approximate' => true],
            ],
            [
                'code' => 'K2-203',
                'name' => 'Ruang Tengah Lantai 2 (2203)',
                'category' => 'office',
                'status' => 'unknown',
                'desc' => 'Ruang kompak di tengah dekat tangga utama barat pada sketsa Lantai 2.',
                'geom' => ['type' => 'rect', 'x' => 290, 'y' => 430, 'w' => 225, 'h' => 125],
                'meta' => ['sketch_label' => 'ruang', 'placeholder_id' => true, 'approximate' => true],
            ],
            [
                'code' => 'K2-2ST1',
                'name' => 'Tangga Utama Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga sirkulasi vertikal sisi barat Lantai 2.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 430, 'w' => 195, 'h' => 135],
                'meta' => ['sketch_label' => 'Tangga', 'approximate' => true],
            ],
            [
                'code' => 'K2-2HAL',
                'name' => 'Area Terbuka / Selasar Lantai Dua',
                'category' => 'corridor',
                'status' => 'available',
                'desc' => 'Ruang terbuka / selasar utama Lantai 2 yang menghubungkan koridor lift dan kedua tangga.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 565, 'w' => 580, 'h' => 575],
                'meta' => ['sketch_label' => 'Lantai dua', 'approximate' => true],
            ],
            [
                'code' => 'K2-2ST2',
                'name' => 'Tangga Sisi Timur Bawah',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga dua arah pojok kanan bawah menuju Lantai 1.',
                'geom' => ['type' => 'rect', 'x' => 640, 'y' => 955, 'w' => 300, 'h' => 185],
                'meta' => ['sketch_label' => 'Tangga', 'approximate' => true],
            ],
        ]),
    ];

    // --- LANTAI 3 (Sketch 2 Bottom: Lift, Toilet, MUSHOLLA, ruang 2305, Sekdos, ruang, Perpus, Tangga) ---
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 3,
        'label' => 'Lantai 3',
        'source_status' => 'reconstructed_from_sketch',
        'is_typical_layout' => 0,
        'source_note' => 'Direkonstruksi secara aproksimatif dari sketsa Lantai 3 (Musholla, Ruang 2305, Sekdos, Ruang, Perpustakaan, Lift, Toilet, Tangga).',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1080],
            'corridors' => [
                ['x' => 60,  'y' => 250, 'w' => 700, 'h' => 165],
                ['x' => 625, 'y' => 415, 'w' => 135, 'h' => 725],
                ['x' => 60,  'y' => 565, 'w' => 305, 'h' => 575],
            ],
            'walls' => array_merge($makeCoreWalls(false), [
                // MUSHOLLA top-right vertical bay [760..940, 60..515], door D bottom-left
                ['x1' => 760, 'y1' => 60,  'x2' => 760, 'y2' => 415, 'kind' => 'interior'],
                ['x1' => 760, 'y1' => 470, 'x2' => 760, 'y2' => 515, 'kind' => 'interior'],
                ['x1' => 760, 'y1' => 515, 'x2' => 940, 'y2' => 515, 'kind' => 'interior'],
                // Center stacked spine [365..625, 425..1110]: Upper Ruang 2305 [425..735] & Sekdos [735..1110]
                ['x1' => 365, 'y1' => 425, 'x2' => 625, 'y2' => 425, 'kind' => 'interior'],
                ['x1' => 365, 'y1' => 425, 'x2' => 365, 'y2' => 1110, 'kind' => 'interior'],
                ['x1' => 365, 'y1' => 735, 'x2' => 625, 'y2' => 735, 'kind' => 'interior'],
                ['x1' => 365, 'y1' => 1110, 'x2' => 625, 'y2' => 1110, 'kind' => 'interior'],
                ['x1' => 625, 'y1' => 425, 'x2' => 625, 'y2' => 650, 'kind' => 'interior'],
                ['x1' => 625, 'y1' => 705, 'x2' => 625, 'y2' => 785, 'kind' => 'interior'],
                ['x1' => 625, 'y1' => 840, 'x2' => 625, 'y2' => 1110, 'kind' => 'interior'],
                // Lower-right perimeter [735..940, 600..1110]: Ruang K2-304 [600..845] & Perpus [845..1110]
                ['x1' => 735, 'y1' => 600, 'x2' => 940, 'y2' => 600, 'kind' => 'interior'],
                ['x1' => 735, 'y1' => 845, 'x2' => 940, 'y2' => 845, 'kind' => 'interior'],
                ['x1' => 735, 'y1' => 1110, 'x2' => 940, 'y2' => 1110, 'kind' => 'interior'],
                ['x1' => 735, 'y1' => 600, 'x2' => 735, 'y2' => 630, 'kind' => 'interior'],
                ['x1' => 735, 'y1' => 685, 'x2' => 735, 'y2' => 880, 'kind' => 'interior'],
                ['x1' => 735, 'y1' => 935, 'x2' => 735, 'y2' => 1110, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(false), [
                ['x' => 760, 'y' => 415, 'r' => 50, 'dir' => 'se'], // Musholla
                ['x' => 625, 'y' => 650, 'r' => 50, 'dir' => 'sw'], // Ruang 2305
                ['x' => 625, 'y' => 785, 'r' => 50, 'dir' => 'sw'], // Sekdos
                ['x' => 735, 'y' => 630, 'r' => 50, 'dir' => 'se'], // Ruang 2306
                ['x' => 735, 'y' => 880, 'r' => 50, 'dir' => 'se'], // Perpus
            ]),
            'stairs' => [$leftStaircaseGeom],
            'entrances' => [],
        ],
        'rooms' => array_merge($makeCoreRooms('K2', 3, false, false), [
            [
                'code' => 'K2-3MSH',
                'name' => 'Musholla Lantai 3',
                'category' => 'prayer_room',
                'status' => 'available',
                'desc' => 'Fasilitas musholla di sisi timur laut Lantai 3 sesuai sketsa referensi.',
                'geom' => ['type' => 'rect', 'x' => 760, 'y' => 60, 'w' => 180, 'h' => 455],
                'meta' => ['sketch_label' => 'MUSHOLLA', 'approximate' => true],
            ],
            [
                'code' => '2305',
                'name' => 'Ruang Kelas / Akademik 2305',
                'category' => 'classroom',
                'status' => 'unknown',
                'desc' => 'Ruang utama tengah atas Lantai 3 pada sketsa referensi (kode 2305 adalah identitas placeholder sementara sesuai pedoman rekonstruksi).',
                'geom' => ['type' => 'rect', 'x' => 365, 'y' => 425, 'w' => 260, 'h' => 310],
                'meta' => ['sketch_label' => 'ruang', 'placeholder_id' => true, 'approximate' => true],
            ],
            [
                'code' => 'K2-3SEK',
                'name' => 'Sekretariat Dosen (Sekdos)',
                'category' => 'office',
                'status' => 'available',
                'desc' => 'Ruang Sekretariat Dosen di sisi tengah bawah Lantai 3 tepat berhadapan dengan Perpustakaan.',
                'geom' => ['type' => 'rect', 'x' => 365, 'y' => 735, 'w' => 260, 'h' => 375],
                'meta' => ['sketch_label' => 'Sekdos', 'approximate' => true],
            ],
            [
                'code' => 'K2-304',
                'name' => 'Ruang Baca / Penunjang (2306)',
                'category' => 'classroom',
                'status' => 'unknown',
                'desc' => 'Ruang di sebelah utara Perpustakaan pada sketsa Lantai 3.',
                'geom' => ['type' => 'rect', 'x' => 735, 'y' => 600, 'w' => 205, 'h' => 245],
                'meta' => ['sketch_label' => 'ruang', 'placeholder_id' => true, 'approximate' => true],
            ],
            [
                'code' => 'K2-3LIB',
                'name' => 'Perpustakaan (Perpus)',
                'category' => 'library',
                'status' => 'available',
                'desc' => 'Perpustakaan Kampus K Gedung 2 Lantai 3 di sisi tenggara bangunan.',
                'geom' => ['type' => 'rect', 'x' => 735, 'y' => 845, 'w' => 205, 'h' => 265],
                'meta' => ['sketch_label' => 'Perpus', 'approximate' => true],
            ],
            [
                'code' => 'K2-3ST1',
                'name' => 'Tangga Utama Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga sirkulasi dua arah di sisi barat Lantai 3.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 430, 'w' => 195, 'h' => 135],
                'meta' => ['sketch_label' => 'Tangga', 'approximate' => true],
            ],
        ]),
    ];

    // --- LANTAI 4..8 & 10 GEDUNG 2 (UNVERIFIED / PLACEHOLDER — Distinct schematic, NOT copying 9-11) ---
    foreach ([4, 5, 6, 7, 8, 10] as $fNum) {
        $isLt7 = ($fNum === 7);
        $walls = array_merge($makeCoreWalls(false), [
            ['x1' => 60, 'y1' => 420, 'x2' => 940, 'y2' => 420, 'kind' => 'interior'],
            ['x1' => 360, 'y1' => 420, 'x2' => 360, 'y2' => 1140, 'kind' => 'interior'],
            ['x1' => 660, 'y1' => 420, 'x2' => 660, 'y2' => 1140, 'kind' => 'interior'],
            ['x1' => 660, 'y1' => 780, 'x2' => 940, 'y2' => 780, 'kind' => 'interior'],
        ]);

        $rooms = array_merge($makeCoreRooms('K2', $fNum, false, true), [
            [
                'code' => "K2-{$fNum}ST",
                'name' => 'Poros Tangga Utama Barat (Perkiraan)',
                'category' => 'staircase',
                'status' => 'placeholder',
                'desc' => 'Kelanjutan poros tangga vertikal sisi barat.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 430, 'w' => 195, 'h' => 135],
                'meta' => ['approximate' => true, 'placeholder' => true],
            ],
            [
                'code' => "K2-{$fNum}ZA",
                'name' => "Zona Akademik Tengah Lt. {$fNum} (Placeholder)",
                'category' => 'provisional',
                'status' => 'placeholder',
                'desc' => "Lantai {$fNum} belum memiliki sketsa denah resmi. Tata letak ruang perkiraan sementara.",
                'geom' => ['type' => 'rect', 'x' => 360, 'y' => 420, 'w' => 300, 'h' => 720],
                'meta' => ['approximate' => true, 'placeholder' => true],
            ],
            [
                'code' => $isLt7 ? 'K275' : "K2-{$fNum}ZB",
                'name' => $isLt7 ? 'Ruang LEPKOM K275 (Posisi Perkiraan)' : "Zona Timur Atas Lt. {$fNum} (Placeholder)",
                'category' => $isLt7 ? 'laboratory' : 'provisional',
                'status' => $isLt7 ? 'verified_lepkop' : 'placeholder',
                'desc' => $isLt7
                    ? 'Ruang kursus LEPKOM K275 terkonfirmasi resmi berada di Gedung 2 Lantai 7 (PTA 2026/2027). Koordinat dinding tepat belum disurvei.'
                    : "Sketsa Lantai {$fNum} belum tersedia. Blok zona timur atas bersifat sementara.",
                'geom' => ['type' => 'rect', 'x' => 660, 'y' => 420, 'w' => 280, 'h' => 360],
                'meta' => ['approximate' => true, 'verified_existence' => $isLt7],
            ],
            [
                'code' => $isLt7 ? 'K276' : "K2-{$fNum}ZC",
                'name' => $isLt7 ? 'Ruang LEPKOM K276 (Posisi Perkiraan)' : "Zona Timur Bawah Lt. {$fNum} (Placeholder)",
                'category' => $isLt7 ? 'laboratory' : 'provisional',
                'status' => $isLt7 ? 'verified_lepkop' : 'placeholder',
                'desc' => $isLt7
                    ? 'Ruang kursus LEPKOM K276 terkonfirmasi resmi berada di Gedung 2 Lantai 7 (PTA 2026/2027). Koordinat dinding tepat belum disurvei.'
                    : "Sketsa Lantai {$fNum} belum tersedia. Blok zona timur bawah bersifat sementara.",
                'geom' => ['type' => 'rect', 'x' => 660, 'y' => 780, 'w' => 280, 'h' => 360],
                'meta' => ['approximate' => true, 'verified_existence' => $isLt7],
            ],
        ]);

        $floors[] = [
            'building_code' => 'K2',
            'floor_number' => $fNum,
            'label' => "Lantai {$fNum}",
            'source_status' => 'unverified_placeholder',
            'is_typical_layout' => 0,
            'source_note' => $isLt7
                ? 'UNVERIFIED / PLACEHOLDER — Belum ada sketsa lantai 7; referensi resmi LEPKOM 2026/2027 mengonfirmasi adanya ruang K275 dan K276 di lantai ini.'
                : "UNVERIFIED / PLACEHOLDER — Belum terdapat sketsa referensi untuk Lantai {$fNum}. Menampilkan poros lift/tangga & zona sementara.",
            'geometry' => [
                'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1080],
                'corridors' => [['x' => 60, 'y' => 250, 'w' => 880, 'h' => 170]],
                'walls' => $walls,
                'doors' => $makeCoreDoors(false),
                'stairs' => [$leftStaircaseGeom],
                'entrances' => [],
            ],
            'rooms' => $rooms,
        ];
    }

    // --- LANTAI 9 & 11 (Sketch 2 Top-Left labeled "9 - 11") ---
    foreach ([9, 11] as $flCls) {
        $tag = $flCls === 9 ? '9' : '11';
        $codePrefix = $flCls === 9 ? '29' : '211';

        $floors[] = [
            'building_code' => 'K2',
            'floor_number' => $flCls,
            'label' => "Lantai {$flCls}",
            'source_status' => 'reconstructed_from_sketch',
            'is_typical_layout' => 1,
            'source_note' => "Direkonstruksi secara aproksimatif dari sketsa gabungan Lantai 9–11 (tata letak ruang kelas tipikal Lantai {$flCls}).",
            'geometry' => [
                'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1080],
                'corridors' => [
                    ['x' => 60,  'y' => 250, 'w' => 640, 'h' => 155],
                    ['x' => 565, 'y' => 265, 'w' => 135, 'h' => 875],
                    ['x' => 60,  'y' => 565, 'w' => 295, 'h' => 575],
                ],
                'walls' => array_merge($makeCoreWalls(false), [
                    // Top-Right Kelas [700..940, 60..265]
                    ['x1' => 700, 'y1' => 60,  'x2' => 700, 'y2' => 265, 'kind' => 'interior'],
                    ['x1' => 700, 'y1' => 265, 'x2' => 745, 'y2' => 265, 'kind' => 'interior'],
                    ['x1' => 800, 'y1' => 265, 'x2' => 940, 'y2' => 265, 'kind' => 'interior'],
                    // Corridor entry partition [700..940, 345] & vestibule door [600..700, 345]
                    ['x1' => 615, 'y1' => 345, 'x2' => 640, 'y2' => 345, 'kind' => 'interior'],
                    ['x1' => 700, 'y1' => 345, 'x2' => 940, 'y2' => 345, 'kind' => 'interior'],
                    // Center column 4 stacked classes [355..615, 405..1120]
                    ['x1' => 355, 'y1' => 405, 'x2' => 615, 'y2' => 405, 'kind' => 'interior'],
                    ['x1' => 355, 'y1' => 405, 'x2' => 355, 'y2' => 1120, 'kind' => 'interior'],
                    ['x1' => 355, 'y1' => 670, 'x2' => 615, 'y2' => 670, 'kind' => 'interior'],
                    ['x1' => 355, 'y1' => 785, 'x2' => 555, 'y2' => 785, 'kind' => 'interior'],
                    ['x1' => 355, 'y1' => 950, 'x2' => 575, 'y2' => 950, 'kind' => 'interior'],
                    ['x1' => 355, 'y1' => 1120, 'x2' => 575, 'y2' => 1120, 'kind' => 'interior'],
                    // East wall segments with door gaps for center 4 classes
                    ['x1' => 615, 'y1' => 405, 'x2' => 615, 'y2' => 595, 'kind' => 'interior'],
                    ['x1' => 615, 'y1' => 650, 'x2' => 615, 'y2' => 670, 'kind' => 'interior'],
                    ['x1' => 555, 'y1' => 670, 'x2' => 555, 'y2' => 695, 'kind' => 'interior'],
                    ['x1' => 555, 'y1' => 745, 'x2' => 555, 'y2' => 785, 'kind' => 'interior'],
                    ['x1' => 575, 'y1' => 785, 'x2' => 575, 'y2' => 810, 'kind' => 'interior'],
                    ['x1' => 575, 'y1' => 860, 'x2' => 575, 'y2' => 975, 'kind' => 'interior'],
                    ['x1' => 575, 'y1' => 1025, 'x2' => 575, 'y2' => 1120, 'kind' => 'interior'],
                    // East wing 2 stacked classes [700..940, 345..1120]
                    ['x1' => 700, 'y1' => 345, 'x2' => 700, 'y2' => 615, 'kind' => 'interior'],
                    ['x1' => 700, 'y1' => 670, 'x2' => 700, 'y2' => 730, 'kind' => 'interior'],
                    ['x1' => 700, 'y1' => 785, 'x2' => 700, 'y2' => 1120, 'kind' => 'interior'],
                    ['x1' => 700, 'y1' => 695, 'x2' => 940, 'y2' => 695, 'kind' => 'interior'],
                    ['x1' => 700, 'y1' => 1120, 'x2' => 940, 'y2' => 1120, 'kind' => 'interior'],
                ]),
                'doors' => array_merge($makeCoreDoors(false), [
                    ['x' => 745, 'y' => 265, 'r' => 50, 'dir' => 'ne'],
                    ['x' => 640, 'y' => 345, 'r' => 48, 'dir' => 'ne'],
                    ['x' => 615, 'y' => 595, 'r' => 50, 'dir' => 'sw'],
                    ['x' => 555, 'y' => 695, 'r' => 46, 'dir' => 'sw'],
                    ['x' => 575, 'y' => 810, 'r' => 46, 'dir' => 'sw'],
                    ['x' => 575, 'y' => 975, 'r' => 46, 'dir' => 'sw'],
                    ['x' => 700, 'y' => 615, 'r' => 50, 'dir' => 'se'],
                    ['x' => 700, 'y' => 730, 'r' => 50, 'dir' => 'se'],
                ]),
                'stairs' => [$leftStaircaseGeom],
                'entrances' => [],
            ],
            'rooms' => array_merge($makeCoreRooms('K2', $flCls, false, false), [
                [
                    'code' => "{$codePrefix}01",
                    'name' => "Ruang Kelas {$codePrefix}01",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas pojok timur laut Lantai {$tag} berdasarkan sketsa tipikal 9–11 (ID sementara).",
                    'geom' => ['type' => 'rect', 'x' => 700, 'y' => 60, 'w' => 240, 'h' => 205],
                    'meta' => ['sketch_label' => 'kelas', 'placeholder_id' => true, 'approximate' => true],
                ],
                [
                    'code' => "{$codePrefix}02",
                    'name' => "Ruang Kelas {$codePrefix}02",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas besar sisi tengah atas Lantai {$tag} berdasarkan sketsa tipikal 9–11.",
                    'geom' => ['type' => 'rect', 'x' => 355, 'y' => 405, 'w' => 260, 'h' => 265],
                    'meta' => ['sketch_label' => 'kelas', 'placeholder_id' => true, 'approximate' => true],
                ],
                [
                    'code' => "{$codePrefix}03",
                    'name' => "Ruang Kelas {$codePrefix}03",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas tengah kedua dari atas Lantai {$tag}.",
                    'geom' => ['type' => 'rect', 'x' => 355, 'y' => 670, 'w' => 200, 'h' => 115],
                    'meta' => ['sketch_label' => 'kelas', 'placeholder_id' => true, 'approximate' => true],
                ],
                [
                    'code' => "{$codePrefix}04",
                    'name' => "Ruang Kelas {$codePrefix}04",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas tengah ketiga dari atas Lantai {$tag}.",
                    'geom' => ['type' => 'rect', 'x' => 355, 'y' => 785, 'w' => 220, 'h' => 165],
                    'meta' => ['sketch_label' => 'kelas', 'placeholder_id' => true, 'approximate' => true],
                ],
                [
                    'code' => "{$codePrefix}05",
                    'name' => "Ruang Kelas {$codePrefix}05",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas tengah paling selatan Lantai {$tag}.",
                    'geom' => ['type' => 'rect', 'x' => 355, 'y' => 950, 'w' => 220, 'h' => 170],
                    'meta' => ['sketch_label' => 'kelas', 'placeholder_id' => true, 'approximate' => true],
                ],
                [
                    'code' => "{$codePrefix}06",
                    'name' => "Ruang Kelas {$codePrefix}06",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas sayap timur tengah Lantai {$tag}.",
                    'geom' => ['type' => 'rect', 'x' => 700, 'y' => 345, 'w' => 240, 'h' => 350],
                    'meta' => ['sketch_label' => 'kelas', 'placeholder_id' => true, 'approximate' => true],
                ],
                [
                    'code' => "{$codePrefix}07",
                    'name' => "Ruang Kelas {$codePrefix}07",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas besar sayap timur selatan Lantai {$tag}.",
                    'geom' => ['type' => 'rect', 'x' => 700, 'y' => 695, 'w' => 240, 'h' => 425],
                    'meta' => ['sketch_label' => 'kelas', 'placeholder_id' => true, 'approximate' => true],
                ],
                [
                    'code' => "K2-{$flCls}ST1",
                    'name' => 'Tangga Utama Barat',
                    'category' => 'staircase',
                    'status' => 'available',
                    'desc' => "Tangga akses vertikal sisi barat Lantai {$tag}.",
                    'geom' => ['type' => 'rect', 'x' => 60, 'y' => 430, 'w' => 195, 'h' => 135],
                    'meta' => ['sketch_label' => 'Tangga', 'approximate' => true],
                ],
            ]),
        ];
    }

    // --- LANTAI 12 (Sketch 2 Top-Right labeled "12": Lift, Lift, Toilet, Toilet, Tangga, Auditorium + Backstage) ---
    $floors[] = [
        'building_code' => 'K2',
        'floor_number' => 12,
        'label' => 'Lantai 12',
        'source_status' => 'reconstructed_from_sketch',
        'is_typical_layout' => 0,
        'source_note' => 'Direkonstruksi secara aproksimatif dari sketsa Lantai 12 (Auditorium Utama, Toilet ganda, Lift, Tangga).',
        'geometry' => [
            'footprint' => ['x' => 60, 'y' => 60, 'w' => 880, 'h' => 1080],
            'corridors' => [
                ['x' => 60, 'y' => 255, 'w' => 330, 'h' => 175],
                ['x' => 60, 'y' => 565, 'w' => 330, 'h' => 575],
            ],
            'walls' => array_merge($makeCoreWalls(true), [
                // Auditorium main west wall [390, 325..1140] with entry door gap near y=325..390
                ['x1' => 390, 'y1' => 325, 'x2' => 440, 'y2' => 325, 'kind' => 'interior'],
                ['x1' => 495, 'y1' => 325, 'x2' => 940, 'y2' => 325, 'kind' => 'interior'],
                ['x1' => 390, 'y1' => 325, 'x2' => 390, 'y2' => 340, 'kind' => 'interior'],
                ['x1' => 390, 'y1' => 400, 'x2' => 390, 'y2' => 1140, 'kind' => 'interior'],
                // Horizontal partition inside lower auditorium (panggung / belakang layar)
                ['x1' => 390, 'y1' => 875, 'x2' => 940, 'y2' => 875, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors(true), [
                ['x' => 390, 'y' => 340, 'r' => 56, 'dir' => 'se'],
            ]),
            'stairs' => [$leftStaircaseGeom],
            'entrances' => [],
        ],
        'rooms' => array_merge($makeCoreRooms('K2', 12, true, false), [
            [
                'code' => 'K2-1201',
                'name' => 'Auditorium Utama Gedung 2',
                'category' => 'auditorium',
                'status' => 'available',
                'desc' => 'Ruang Auditorium utama Kampus K Gedung 2 Lantai 12 sesuai sketsa referensi Lantai 12.',
                'geom' => ['type' => 'rect', 'x' => 390, 'y' => 325, 'w' => 550, 'h' => 550],
                'meta' => ['sketch_label' => 'Auditorium', 'approximate' => true],
            ],
            [
                'code' => 'K2-1202',
                'name' => 'Ruang Belakang / Persiapan Auditorium',
                'category' => 'utility',
                'status' => 'unknown',
                'desc' => 'Zona selatan Auditorium yang dipisahkan dinding horizontal pada sketsa Lantai 12.',
                'geom' => ['type' => 'rect', 'x' => 390, 'y' => 875, 'w' => 550, 'h' => 265],
                'meta' => ['sketch_label' => 'Area bawah Auditorium', 'placeholder_id' => true, 'approximate' => true],
            ],
            [
                'code' => 'K2-12ST1',
                'name' => 'Tangga Utama Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => 'Tangga sirkulasi sisi barat Lantai 12 menuju selasar pra-acara Auditorium.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 430, 'w' => 195, 'h' => 135],
                'meta' => ['sketch_label' => 'Tangga', 'approximate' => true],
            ],
            [
                'code' => 'K2-12FOY',
                'name' => 'Selasar Foyer Auditorium',
                'category' => 'corridor',
                'status' => 'available',
                'desc' => 'Area tunggu / foyer terbuka sisi barat depan Auditorium Lantai 12.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 565, 'w' => 330, 'h' => 575],
                'meta' => ['sketch_label' => 'Selasar', 'approximate' => true],
            ],
        ]),
    ];

    return [
        'buildings' => $buildings,
        'floors' => $floors,
    ];
})();
