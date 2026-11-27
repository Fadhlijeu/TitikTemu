<?php
/**
 * Normalized Indoor Campus Map Seed Builder — Universitas Gunadarma Kampus K (Gedung 2, 12 Lantai).
 *
 * Grid Alignment (1000 x 1240 Inverted-L across ALL 12 floors):
 * - Exterior Inverted-L: (60,60) -> (940,60) -> (940,1180) -> (405,1180) -> (405,535) -> (60,535)
 *   West stem wall is x=405 (aligning Toilet West / Double-Door Divider / Front Wall of Class 1..4 / Lobi / Selasar).
 *   Tanah Kosong (Area Luar Gedung) occupies [60..405, 535..1180].
 * - North Lift + Stair Core:
 *   Lift 1 [60..190] | Koridor Kaca Utara [190..265] | Lift 2 [265..395]
 *   Tangga Barat [60..300, 385..535] + Landing Gap [300..405, 385..535]
 */

declare(strict_types=1);

return (static function (): array {
    $invertedLPoints = '60,60 940,60 940,1180 405,1180 405,535 60,535';
    $perimeterWalls = [
        ['x1' => 60,  'y1' => 60,   'x2' => 940, 'y2' => 60,   'kind' => 'structural'], // Utara
        ['x1' => 940, 'y1' => 60,   'x2' => 940, 'y2' => 1180, 'kind' => 'structural'], // Timur
        ['x1' => 405, 'y1' => 1180, 'x2' => 940, 'y2' => 1180, 'kind' => 'structural'], // Selatan
        ['x1' => 405, 'y1' => 535,  'x2' => 405, 'y2' => 1180, 'kind' => 'structural'], // Barat Batang (sisi Tanah Kosong)
        ['x1' => 60,  'y1' => 535,  'x2' => 405, 'y2' => 535,  'kind' => 'structural'], // Selatan Tangga + sambungan penuh ke sudut L (405,535)
        ['x1' => 60,  'y1' => 60,   'x2' => 60,  'y2' => 535,  'kind' => 'structural'], // Barat Tangga & Lift 1
    ];

    $outdoorEmptyLot = [
        'x' => 60, 'y' => 535, 'w' => 345, 'h' => 645,
        'label' => 'Tanah Kosong (Area Luar Gedung)',
    ];

    // Base architectural glass strips on ALL floors:
    // - Kaca Tangga along SOUTH exterior wall below Tangga Barat (y=535)
    // - Kaca Utara along North exterior wall between Lift 1 & Lift 2 (y=60, x=194..261)
    $baseWindows = [
        ['x1' => 85,  'y1' => 535, 'x2' => 285, 'y2' => 535, 'orient' => 'h', 'side' => 'south', 'label' => 'Kaca Tangga'],
        ['x1' => 194, 'y1' => 60,  'x2' => 261, 'y2' => 60,  'orient' => 'h', 'side' => 'north', 'label' => 'Kaca Utara'],
    ];

    // Automatically generate exterior glass windows for every outside wall of each room/classroom!
    $buildRoomExteriorWindows = static function (array $rooms, array $excludeCats = ['elevator', 'toilet', 'staircase', 'corridor', 'lobby']): array {
        $wins = [];
        foreach ($rooms as $rm) {
            $meta = $rm['meta'] ?? ($rm['metadata'] ?? []);
            if (in_array($rm['category'], $excludeCats, true) || !empty($meta['is_void'])) {
                continue;
            }
            $g = $rm['geom'] ?? ($rm['geometry'] ?? []);
            if (empty($g)) {
                continue;
            }
            $x = (int) $g['x'];
            $y = (int) $g['y'];
            $w = (int) $g['w'];
            $h = (int) $g['h'];
            $x2 = $x + $w;
            $y2 = $y + $h;
            $pad = 24;

            // North exterior wall y=60
            if ($y === 60 && $w >= 90) {
                $wins[] = ['x1' => $x + $pad, 'y1' => 60, 'x2' => $x2 - $pad, 'y2' => 60, 'orient' => 'h', 'side' => 'north', 'label' => ''];
            }
            // East exterior wall x=940
            if ($x2 === 940 && $h >= 90) {
                $wins[] = ['x1' => 940, 'y1' => $y + $pad, 'x2' => 940, 'y2' => $y2 - $pad, 'orient' => 'v', 'side' => 'east', 'label' => ''];
            }
            // South exterior wall y=1180
            if ($y2 === 1180 && $w >= 90) {
                $wins[] = ['x1' => $x + $pad, 'y1' => 1180, 'x2' => $x2 - $pad, 'y2' => 1180, 'orient' => 'h', 'side' => 'south', 'label' => ''];
            }
            // West stem exterior wall facing Tanah Kosong: x=405 where y>=535 (or partially below 535)
            if ($x === 405 && $y2 > 570) {
                $wy1 = ($y >= 535) ? ($y + $pad) : 548;
                $wy2 = $y2 - $pad;
                if ($wy2 - $wy1 >= 36) {
                    $wins[] = ['x1' => 405, 'y1' => $wy1, 'x2' => 405, 'y2' => $wy2, 'orient' => 'v', 'side' => 'west', 'label' => ''];
                }
            }
        }
        return $wins;
    };

    /**
     * Lift + Toilet Core Builder.
     * - Floor 1: Toilet Pria [395..515], Toilet Wanita [515..635], Gap/Lorong [635..715] before Ruang 2105 [715..940].
     * - Floor 2: Toilet Pria [395..545], Toilet Wanita [545..695] aligned with Void/Room at x=695.
     * - Floors 3..11: Double swing divider at x=405, Toilet Pria [405..530], Toilet Wanita [530..655] aligned with Class column [405..655].
     * - Floor 12: Toilet Pria [395..665], Toilet Wanita [665..940].
     */
    $makeCoreWalls = static function (string $mode = 'std'): array {
        $base = [
            // Lift 1 [60..190, 60..240] — East door facing Lift Hall
            ['x1' => 190, 'y1' => 60,  'x2' => 190, 'y2' => 105, 'kind' => 'interior'],
            ['x1' => 190, 'y1' => 195, 'x2' => 190, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 60,  'y1' => 240, 'x2' => 190, 'y2' => 240, 'kind' => 'interior'],

            // Lift 2 [265..395, 60..240] — West door facing Lift Hall
            ['x1' => 265, 'y1' => 60,  'x2' => 265, 'y2' => 105, 'kind' => 'interior'],
            ['x1' => 265, 'y1' => 195, 'x2' => 265, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 265, 'y1' => 240, 'x2' => 395, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 395, 'y1' => 60,  'x2' => 395, 'y2' => 240, 'kind' => 'interior'],
        ];

        if ($mode === 'lt1') {
            return array_merge($base, [
                // Toilet Pria [395..515] & Toilet Wanita [515..635], leaving open gap corridor [635..715] before Ruang 2105!
                ['x1' => 515, 'y1' => 60,  'x2' => 515, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 635, 'y1' => 60,  'x2' => 635, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 395, 'y1' => 240, 'x2' => 440, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 490, 'y1' => 240, 'x2' => 560, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 610, 'y1' => 240, 'x2' => 635, 'y2' => 240, 'kind' => 'interior'],
            ]);
        }

        if ($mode === 'lt2') {
            return array_merge($base, [
                // Widened Toilets [395..545] & [545..695] aligned with East Wing wall x=695
                ['x1' => 545, 'y1' => 60,  'x2' => 545, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 60,  'x2' => 695, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 395, 'y1' => 240, 'x2' => 450, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 505, 'y1' => 240, 'x2' => 595, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 650, 'y1' => 240, 'x2' => 695, 'y2' => 240, 'kind' => 'interior'],
            ]);
        }

        if ($mode === 'lt12') {
            return array_merge($base, [
                ['x1' => 665, 'y1' => 60,  'x2' => 665, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 395, 'y1' => 240, 'x2' => 585, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 640, 'y1' => 240, 'x2' => 860, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 915, 'y1' => 240, 'x2' => 940, 'y2' => 240, 'kind' => 'interior'],
            ]);
        }

        // Standard Lt 3..11 matching Skema Baru diagram:
        // Vertical partition wall x=405 with Double Swing Doors (y=262..358) separating Lift/Stair Lobby from Class Corridor!
        // Toilets [405..530] & [530..655] align seamlessly above Kelas 1..4 [405..655].
        return array_merge($base, [
            ['x1' => 395, 'y1' => 240, 'x2' => 405, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 405, 'y1' => 60,  'x2' => 405, 'y2' => 262, 'kind' => 'interior'],
            ['x1' => 405, 'y1' => 358, 'x2' => 405, 'y2' => 385, 'kind' => 'interior'],
            ['x1' => 530, 'y1' => 60,  'x2' => 530, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 655, 'y1' => 60,  'x2' => 655, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 405, 'y1' => 240, 'x2' => 440, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 492, 'y1' => 240, 'x2' => 565, 'y2' => 240, 'kind' => 'interior'],
            ['x1' => 617, 'y1' => 240, 'x2' => 655, 'y2' => 240, 'kind' => 'interior'],
        ]);
    };

    $makeCoreDoors = static function (string $mode = 'std'): array {
        if ($mode === 'lt1') {
            return [
                ['x' => 440, 'y' => 240, 'r' => 48, 'dir' => 'ne'],
                ['x' => 560, 'y' => 240, 'r' => 48, 'dir' => 'ne'],
            ];
        }
        if ($mode === 'lt2') {
            return [
                ['x' => 450, 'y' => 240, 'r' => 50, 'dir' => 'ne'],
                ['x' => 595, 'y' => 240, 'r' => 50, 'dir' => 'ne'],
            ];
        }
        if ($mode === 'lt12') {
            return [
                ['x' => 585, 'y' => 240, 'r' => 52, 'dir' => 'ne'],
                ['x' => 860, 'y' => 240, 'r' => 52, 'dir' => 'ne'],
            ];
        }
        return [
            ['x' => 405, 'y' => 262, 'r' => 46, 'dir' => 'sw'],  // Double swing upper leaf
            ['x' => 405, 'y' => 358, 'r' => 46, 'dir' => 'wnw'], // Double swing lower leaf
            ['x' => 440, 'y' => 240, 'r' => 48, 'dir' => 'ne'],  // Toilet Pria door
            ['x' => 565, 'y' => 240, 'r' => 48, 'dir' => 'ne'],  // Toilet Wanita door
        ];
    };

    $makeCoreRooms = static function (int $flNum, string $mode = 'std'): array {
        $p = "K2-{$flNum}";
        $rooms = [
            [
                'code' => "{$p}L1",
                'name' => 'Lift 1 (Barat)',
                'category' => 'elevator',
                'status' => 'available',
                'desc' => 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.',
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 60, 'w' => 130, 'h' => 180],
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

        if ($mode === 'lt1') {
            $rooms[] = [
                'code' => "{$p}T1",
                'name' => 'Toilet Pria',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Toilet Pria di sebelah timur Lift 2.',
                'geom' => ['type' => 'rect', 'x' => 395, 'y' => 60, 'w' => 120, 'h' => 180],
                'meta' => ['gender' => 'male'],
            ];
            $rooms[] = [
                'code' => "{$p}T2",
                'name' => 'Toilet Wanita',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Toilet Wanita di sebelah lorong pemisah menuju Ruangan 2105.',
                'geom' => ['type' => 'rect', 'x' => 515, 'y' => 60, 'w' => 120, 'h' => 180],
                'meta' => ['gender' => 'female'],
            ];
        } elseif ($mode === 'lt2') {
            $rooms[] = [
                'code' => "{$p}T1",
                'name' => 'Toilet Pria',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Toilet Pria Lantai 2.',
                'geom' => ['type' => 'rect', 'x' => 395, 'y' => 60, 'w' => 150, 'h' => 180],
                'meta' => ['gender' => 'male'],
            ];
            $rooms[] = [
                'code' => "{$p}T2",
                'name' => 'Toilet Wanita',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Toilet Wanita Lantai 2.',
                'geom' => ['type' => 'rect', 'x' => 545, 'y' => 60, 'w' => 150, 'h' => 180],
                'meta' => ['gender' => 'female'],
            ];
        } elseif ($mode === 'lt12') {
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
                'desc' => 'Toilet Pria di sebelah timur pintu ganda.',
                'geom' => ['type' => 'rect', 'x' => 405, 'y' => 60, 'w' => 125, 'h' => 180],
                'meta' => ['gender' => 'male'],
            ];
            $rooms[] = [
                'code' => "{$p}T2",
                'name' => 'Toilet Wanita',
                'category' => 'toilet',
                'status' => 'available',
                'desc' => 'Toilet Wanita bersebelahan dengan koridor utama.',
                'geom' => ['type' => 'rect', 'x' => 530, 'y' => 60, 'w' => 125, 'h' => 180],
                'meta' => ['gender' => 'female'],
            ];
        }

        return $rooms;
    };

    // West Staircase spans [60..300, 385..535] leaving landing gap [300..405, 385..535] before East face x=405!
    $westStairGeom = [
        'x' => 60, 'y' => 385, 'w' => 240, 'h' => 150,
        'steps' => 9, 'upperDir' => 'right', 'lowerDir' => 'left',
        'orient' => 'h', 'label' => 'Tangga Barat',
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
    // LANTAI 1
    // - Toilet [395..635] + Gap/Lorong [635..715] + Ruang 2105 [715..940, 60..385] (pintu samping & jendela ke koridor)
    // - Tangga Barat [60..300, 385..535] terhubung penuh dinding selatan y=535 ke Pos Security [405..565, 385..535]
    // - Dua Pintu Masuk dari Lobi ke koridor gedung [585..690, y=385]
    // -------------------------------------------------------------------------
    $lt1Rooms = array_merge($makeCoreRooms(1, 'lt1'), [
        [
            'code' => '2105',
            'name' => 'Ruangan Lantai 1 (2105)',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan sudut timur laut dengan lorong di sebelah Toilet, pintu samping barat, jendela menghadap koridor, serta rapat ke dinding lobi selatan.',
            'geom' => ['type' => 'rect', 'x' => 715, 'y' => 60, 'w' => 225, 'h' => 325],
            'meta' => ['has_corridor_window' => true],
        ],
        [
            'code' => 'K2-1SEC',
            'name' => 'Pos Security',
            'category' => 'security',
            'status' => 'available',
            'desc' => 'Pos keamanan Lantai 1 terhubung mulus ke dinding tangga selatan dan mengawasi akses dua pintu dari Lobi.',
            'geom' => ['type' => 'rect', 'x' => 405, 'y' => 385, 'w' => 160, 'h' => 150],
            'meta' => [],
        ],
        [
            'code' => 'K2-1ST1',
            'name' => 'Tangga Barat',
            'category' => 'staircase',
            'status' => 'available',
            'desc' => 'Tangga sisi barat dengan kaca tangga pada dinding selatannya.',
            'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 240, 'h' => 150],
            'meta' => [],
        ],
        [
            'code' => 'K2-1LOB',
            'name' => 'Lobi Utama Gedung 2',
            'category' => 'lobby',
            'status' => 'available',
            'desc' => 'Area Lobi Utama Lantai 1 dengan akses masuk dua pintu menuju koridor gedung.',
            'geom' => ['type' => 'rect', 'x' => 405, 'y' => 535, 'w' => 535, 'h' => 645],
            'meta' => [],
        ],
    ]);
    $lt1Windows = array_merge($baseWindows, $buildRoomExteriorWindows($lt1Rooms), [
        // Jendela Ruang 2105 menghadap langsung ke koridor/lorong di sebelah baratnya (x=715, y=225..360)
        ['x1' => 715, 'y1' => 225, 'x2' => 715, 'y2' => 360, 'orient' => 'v', 'side' => 'west', 'kind' => 'interior_window', 'label' => 'Jendela Koridor'],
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
            'windows' => $lt1Windows,
            'liftFacingDoors' => true,
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 655, 'h' => 145],
                ['x' => 635, 'y' => 60,  'w' => 80,  'h' => 325], // Lorong gap di antara Toilet & 2105
                ['x' => 300, 'y' => 385, 'w' => 105, 'h' => 150], // Landing depan Tangga Barat
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls('lt1'), [
                // Pembatas atas tangga Barat [60..300] (sisakan akses 300..405 menuju koridor lift)
                ['x1' => 60,  'y1' => 385, 'x2' => 300, 'y2' => 385, 'kind' => 'interior'],
                // Ruang 2105 [715..940, 60..385]: pintu samping (y=115..170), jendela koridor (y=225..360), rapat selatan y=385!
                ['x1' => 715, 'y1' => 60,  'x2' => 715, 'y2' => 115, 'kind' => 'interior'],
                ['x1' => 715, 'y1' => 170, 'x2' => 715, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 715, 'y1' => 385, 'x2' => 940, 'y2' => 385, 'kind' => 'interior'],
                // Pos Security [405..565, 385..535] + Dua Pintu Lobi->Gedung di [585..690, y=385]!
                ['x1' => 405, 'y1' => 385, 'x2' => 460, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 510, 'y1' => 385, 'x2' => 590, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 686, 'y1' => 385, 'x2' => 715, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 405, 'y1' => 385, 'x2' => 405, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 385, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 405, 'y1' => 535, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors('lt1'), [
                ['x' => 715, 'y' => 115, 'r' => 52, 'dir' => 'se'], // Side door 2105
                ['x' => 460, 'y' => 385, 'r' => 48, 'dir' => 'ne'], // Door Pos Security
                ['x' => 590, 'y' => 385, 'r' => 48, 'dir' => 'ne'], // Lobi -> Gedung Double Door Left
                ['x' => 686, 'y' => 385, 'r' => 48, 'dir' => 'nw'], // Lobi -> Gedung Double Door Right
            ]),
            'stairs' => [$westStairGeom],
            'entrances' => [
                ['x1' => 570, 'y1' => 1180, 'x2' => 770, 'y2' => 1180, 'label' => 'PINTU MASUK UTAMA'],
            ],
        ],
        'rooms' => $lt1Rooms,
    ];

    // -------------------------------------------------------------------------
    // LANTAI 2
    // - Ruangan Tengah Lantai 2 TIDAK dipanjangkan [405..565, 385..535]; sudut barat-selatan (405,535) tersambung penuh dengan tembok Tangga Barat (60..405, y=535)
    // - Selasar Lantai Dua [405..695] dengan Void Atrium [695..940] dibatasi garis putus-putus pagar pengaman (railings)
    // -------------------------------------------------------------------------
    $lt2Rooms = array_merge($makeCoreRooms(2, 'lt2'), [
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
            'desc' => 'Ruangan tengah berproporsi kompak dengan sudut selatan-baratnya terhubung langsung ke tembok Tangga Barat.',
            'geom' => ['type' => 'rect', 'x' => 405, 'y' => 385, 'w' => 160, 'h' => 150],
            'meta' => [],
        ],
        [
            'code' => 'K2-2VOID',
            'name' => 'Void Atrium (Pandangan ke Lobi)',
            'category' => 'lobby',
            'status' => 'available',
            'desc' => 'Bukaan void berpagar pengaman memungkinkan pandangan langsung dari Selasar Lantai 2 menuju Lobi Lantai 1.',
            'geom' => ['type' => 'rect', 'x' => 695, 'y' => 385, 'w' => 245, 'h' => 795],
            'meta' => ['is_void' => true],
        ],
        [
            'code' => 'K2-2ST1',
            'name' => 'Tangga Barat',
            'category' => 'staircase',
            'status' => 'available',
            'desc' => 'Tangga sisi barat dengan dinding kaca di sisi selatan.',
            'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 240, 'h' => 150],
            'meta' => [],
        ],
        [
            'code' => 'K2-2HAL',
            'name' => 'Selasar Lantai Dua',
            'category' => 'corridor',
            'status' => 'available',
            'desc' => 'Selasar terbuka berpagar pengaman di tepi Void Atrium menghadap area Lobi Lantai 1.',
            'geom' => ['type' => 'rect', 'x' => 405, 'y' => 535, 'w' => 290, 'h' => 645],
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
                ['x' => 300, 'y' => 385, 'w' => 105, 'h' => 150], // Landing depan Tangga Barat
                ['x' => 565, 'y' => 385, 'w' => 130, 'h' => 150],
                ['x' => 405, 'y' => 535, 'w' => 290, 'h' => 645],
            ],
            'railings' => [
                ['x1' => 695, 'y1' => 385, 'x2' => 695, 'y2' => 1180, 'label' => 'Pagar Void'],
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls('lt2'), [
                ['x1' => 60,  'y1' => 385, 'x2' => 300, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 60,  'x2' => 695, 'y2' => 280, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 340, 'x2' => 695, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 695, 'y1' => 385, 'x2' => 940, 'y2' => 385, 'kind' => 'interior'],
                // Ruangan Tengah Lantai 2 [405..565, 385..535] - hanya 1 sudut bawah terhubung ke garis L tangga!
                ['x1' => 405, 'y1' => 385, 'x2' => 460, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 510, 'y1' => 385, 'x2' => 565, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 405, 'y1' => 385, 'x2' => 405, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 565, 'y1' => 385, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
                ['x1' => 405, 'y1' => 535, 'x2' => 565, 'y2' => 535, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors('lt2'), [
                ['x' => 695, 'y' => 280, 'r' => 52, 'dir' => 'se'],
                ['x' => 460, 'y' => 385, 'r' => 48, 'dir' => 'ne'],
            ]),
            'stairs' => [$westStairGeom],
            'entrances' => [],
        ],
        'rooms' => $lt2Rooms,
    ];

    // -------------------------------------------------------------------------
    // LANTAI 3 — L-grid Terpadu (depan Tangga ada gap [300..405] sebelum Ruangan Barat [405..655, 385..1180])
    // - Jembatan Timur tepat antara Musholla & Ruangan Timur
    // - Sekdos di Barat berhadapan dengan Perpustakaan; Praktikum di sebelah Perpus
    // -------------------------------------------------------------------------
    $lt3Rooms = array_merge($makeCoreRooms(3, 'std'), [
        [
            'code' => '2305',
            'name' => 'Ruangan (2305)',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan di seberang gap Tangga Barat dan bersebelahan dengan Sekretariat Dosen (Sekdos).',
            'geom' => ['type' => 'rect', 'x' => 405, 'y' => 385, 'w' => 250, 'h' => 199],
            'meta' => [],
        ],
        [
            'code' => 'K2-3SEK',
            'name' => 'Sekretariat Dosen (Sekdos)',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Sekretariat Dosen di sisi barat tepat di seberang Perpustakaan.',
            'geom' => ['type' => 'rect', 'x' => 405, 'y' => 584, 'w' => 250, 'h' => 199],
            'meta' => [],
        ],
        [
            'code' => 'K2-303',
            'name' => 'Ruangan Barat 3',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan non-kelas ketiga di sisi barat Lantai 3.',
            'geom' => ['type' => 'rect', 'x' => 405, 'y' => 783, 'w' => 250, 'h' => 198],
            'meta' => [],
        ],
        [
            'code' => 'K2-304',
            'name' => 'Ruangan Barat 4',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan non-kelas keempat di ujung selatan sisi barat Lantai 3.',
            'geom' => ['type' => 'rect', 'x' => 405, 'y' => 981, 'w' => 250, 'h' => 199],
            'meta' => [],
        ],
        [
            'code' => 'K2-3MSH',
            'name' => 'Musholla Lantai 3',
            'category' => 'prayer_room',
            'status' => 'available',
            'desc' => 'Musholla di sudut timur laut di sebelah utara Jembatan Lantai 3.',
            'geom' => ['type' => 'rect', 'x' => 745, 'y' => 60, 'w' => 195, 'h' => 180],
            'meta' => [],
        ],
        [
            'code' => 'K2-3JMB',
            'name' => 'Jembatan Penghubung Lantai 3',
            'category' => 'corridor',
            'status' => 'available',
            'desc' => 'Jembatan penghubung di sisi Timur tepat antara Musholla dan Ruangan Timur.',
            'geom' => ['type' => 'rect', 'x' => 745, 'y' => 240, 'w' => 195, 'h' => 120],
            'meta' => ['bridge' => true],
        ],
        [
            'code' => 'K2-305',
            'name' => 'Ruangan Timur',
            'category' => 'office',
            'status' => 'available',
            'desc' => 'Ruangan timur di sisi selatan Jembatan Lantai 3.',
            'geom' => ['type' => 'rect', 'x' => 745, 'y' => 360, 'w' => 195, 'h' => 240],
            'meta' => [],
        ],
        [
            'code' => 'K2-3LIB',
            'name' => 'Perpustakaan (Perpus)',
            'category' => 'library',
            'status' => 'available',
            'desc' => 'Perpustakaan tepat di seberang Sekdos dan sebelah Ruang Praktikum.',
            'geom' => ['type' => 'rect', 'x' => 745, 'y' => 600, 'w' => 195, 'h' => 290],
            'meta' => [],
        ],
        [
            'code' => 'K2-3PRK',
            'name' => 'Ruang Praktikum',
            'category' => 'laboratory',
            'status' => 'available',
            'desc' => 'Ruang Praktikum tepat di samping Perpustakaan.',
            'geom' => ['type' => 'rect', 'x' => 745, 'y' => 890, 'w' => 195, 'h' => 290],
            'meta' => [],
        ],
        [
            'code' => 'K2-3ST1',
            'name' => 'Tangga Barat',
            'category' => 'staircase',
            'status' => 'available',
            'desc' => 'Tangga sisi barat dengan kaca tangga pada dinding selatan.',
            'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 240, 'h' => 150],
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
                'x' => 940, 'y' => 252, 'w' => 52, 'h' => 96,
                'side' => 'east',
                'label' => 'JEMBATAN LT. 3',
            ],
            'corridors' => [
                ['x' => 60,  'y' => 240, 'w' => 345, 'h' => 145], // Lobby Lift [60..405]
                ['x' => 300, 'y' => 385, 'w' => 105, 'h' => 150], // Landing Gap depan Tangga
                ['x' => 405, 'y' => 240, 'w' => 250, 'h' => 145], // Koridor Toilet
                ['x' => 655, 'y' => 60,  'w' => 90,  'h' => 1120], // Koridor Utama Vertikal
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls('std'), [
                ['x1' => 60,  'y1' => 385, 'x2' => 300, 'y2' => 385, 'kind' => 'interior'], // Pembatas atas tangga Barat
                // Barat 4 rooms flush L-wall x=405..655, y=385..1180
                ['x1' => 405, 'y1' => 385, 'x2' => 655, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 405, 'y1' => 385, 'x2' => 405, 'y2' => 535, 'kind' => 'structural'], // Wall in front of stairs across gap!
                ['x1' => 405, 'y1' => 584, 'x2' => 655, 'y2' => 584, 'kind' => 'interior'],
                ['x1' => 405, 'y1' => 783, 'x2' => 655, 'y2' => 783, 'kind' => 'interior'],
                ['x1' => 405, 'y1' => 981, 'x2' => 655, 'y2' => 981, 'kind' => 'interior'],
                ['x1' => 655, 'y1' => 385, 'x2' => 655, 'y2' => 415, 'kind' => 'interior'],
                ['x1' => 655, 'y1' => 468, 'x2' => 655, 'y2' => 614, 'kind' => 'interior'],
                ['x1' => 655, 'y1' => 667, 'x2' => 655, 'y2' => 813, 'kind' => 'interior'],
                ['x1' => 655, 'y1' => 866, 'x2' => 655, 'y2' => 1011, 'kind' => 'interior'],
                ['x1' => 655, 'y1' => 1064, 'x2' => 655, 'y2' => 1180, 'kind' => 'interior'],
                // Timur wing [745..940, 60..1180]
                ['x1' => 745, 'y1' => 60,  'x2' => 745, 'y2' => 125, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 180, 'x2' => 745, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 240, 'x2' => 940, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 360, 'x2' => 940, 'y2' => 360, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 600, 'x2' => 940, 'y2' => 600, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 890, 'x2' => 940, 'y2' => 890, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 360, 'x2' => 745, 'y2' => 440, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 495, 'x2' => 745, 'y2' => 680, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 735, 'x2' => 745, 'y2' => 970, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 1025, 'x2' => 745, 'y2' => 1180, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors('std'), [
                ['x' => 745, 'y' => 125, 'r' => 50, 'dir' => 'se'],
                ['x' => 655, 'y' => 415, 'r' => 48, 'dir' => 'sw'],
                ['x' => 655, 'y' => 614, 'r' => 48, 'dir' => 'sw'],
                ['x' => 655, 'y' => 813, 'r' => 48, 'dir' => 'sw'],
                ['x' => 655, 'y' => 1011, 'r' => 48, 'dir' => 'sw'],
                ['x' => 745, 'y' => 440, 'r' => 50, 'dir' => 'se'],
                ['x' => 745, 'y' => 680, 'r' => 50, 'dir' => 'se'],
                ['x' => 745, 'y' => 970, 'r' => 50, 'dir' => 'se'],
            ]),
            'stairs' => [$westStairGeom],
            'entrances' => [],
        ],
        'rooms' => $lt3Rooms,
    ];

    // -------------------------------------------------------------------------
    // LANTAI 4–11 (SKEMA BARU untuk 4–11 kecuali 6):
    // - Lantai 4,5,7,8,9,10,11: 4 Kelas Barat [405..655, 385..1180] + 5 Kelas Timur [745..940, 60..1045] + Tangga Tenggara [745..940, 1045..1180] + Tangga Barat [60..300, 385..535]
    // - Lantai 6 (kecuali 6): 4 Kelas Barat [405..655, 385..1180] + 4 Kelas Timur + Jembatan Timur [745..940, 60..1180]
    // -------------------------------------------------------------------------
    for ($f = 4; $f <= 11; $f++) {
        $hasBridge = ($f === 6);

        // West column (4 identical classes aligned cleanly to L-wall x=405, directly ahead of Tangga gap!)
        $westWalls = [
            ['x1' => 60,  'y1' => 385, 'x2' => 300, 'y2' => 385, 'kind' => 'interior'], // Pembatas atas tangga Barat
            ['x1' => 405, 'y1' => 385, 'x2' => 655, 'y2' => 385, 'kind' => 'interior'], // Dinding atas Kelas 1
            ['x1' => 405, 'y1' => 385, 'x2' => 405, 'y2' => 535, 'kind' => 'structural'], // Dinding depan tangga membentuk L!
        ];
        $westDoors = [];
        $westRooms = [];
        $westHeights = [199, 199, 198, 199];
        $curY = 385;
        for ($wIdx = 1; $wIdx <= 4; $wIdx++) {
            $yTop = $curY;
            $yBot = $yTop + $westHeights[$wIdx - 1];
            $curY = $yBot;
            if ($wIdx < 4) {
                $westWalls[] = ['x1' => 405, 'y1' => $yBot, 'x2' => 655, 'y2' => $yBot, 'kind' => 'interior'];
            }
            $doorY = $yTop + 34;
            $westWalls[] = ['x1' => 655, 'y1' => $yTop, 'x2' => 655, 'y2' => $doorY, 'kind' => 'interior'];
            $westWalls[] = ['x1' => 655, 'y1' => $doorY + 50, 'x2' => 655, 'y2' => $yBot, 'kind' => 'interior'];
            $westDoors[] = ['x' => 655, 'y' => $doorY, 'r' => 48, 'dir' => 'sw'];

            $rCode = sprintf('K2-%d0%d', $f, $wIdx);
            $westRooms[] = [
                'code' => $rCode,
                'name' => "Kelas {$rCode}",
                'category' => 'classroom',
                'status' => 'available',
                'desc' => "Ruang kelas sisi barat Lantai {$f} (unit {$wIdx} dari 4 kelas barat).",
                'geom' => ['type' => 'rect', 'x' => 405, 'y' => $yTop, 'w' => 250, 'h' => $yBot - $yTop],
                'meta' => [],
            ];
        }

        // East column
        $eastWalls = [];
        $eastDoors = [];
        $eastRooms = [];
        $floorStairs = [$westStairGeom];

        if ($hasBridge) {
            // Lantai 6: K2-605 north of Bridge + Bridge + K2-606..608 south of Bridge
            $eastWalls = [
                ['x1' => 745, 'y1' => 60,  'x2' => 745, 'y2' => 125, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 180, 'x2' => 745, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 240, 'x2' => 940, 'y2' => 240, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 360, 'x2' => 940, 'y2' => 360, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 633, 'x2' => 940, 'y2' => 633, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 906, 'x2' => 940, 'y2' => 906, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 360, 'x2' => 745, 'y2' => 430, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 485, 'x2' => 745, 'y2' => 700, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 755, 'x2' => 745, 'y2' => 975, 'kind' => 'interior'],
                ['x1' => 745, 'y1' => 1030, 'x2' => 745, 'y2' => 1180, 'kind' => 'interior'],
            ];
            $eastDoors = [
                ['x' => 745, 'y' => 125, 'r' => 50, 'dir' => 'se'],
                ['x' => 745, 'y' => 430, 'r' => 50, 'dir' => 'se'],
                ['x' => 745, 'y' => 700, 'r' => 50, 'dir' => 'se'],
                ['x' => 745, 'y' => 975, 'r' => 50, 'dir' => 'se'],
            ];
            $eastRooms = [
                ['code' => 'K2-605', 'name' => 'Kelas K2-605', 'category' => 'classroom', 'status' => 'available', 'desc' => 'Ruang kelas sisi timur laut di utara Jembatan Lantai 6.', 'geom' => ['type' => 'rect', 'x' => 745, 'y' => 60, 'w' => 195, 'h' => 180], 'meta' => []],
                ['code' => 'K2-6JMB', 'name' => 'Jembatan Penghubung Lantai 6', 'category' => 'corridor', 'status' => 'available', 'desc' => 'Jembatan penghubung di sisi Timur Lantai 6.', 'geom' => ['type' => 'rect', 'x' => 745, 'y' => 240, 'w' => 195, 'h' => 120], 'meta' => ['bridge' => true]],
                ['code' => 'K2-606', 'name' => 'Kelas K2-606', 'category' => 'classroom', 'status' => 'available', 'desc' => 'Ruang kelas sisi timur tepat di selatan Jembatan Lantai 6.', 'geom' => ['type' => 'rect', 'x' => 745, 'y' => 360, 'w' => 195, 'h' => 273], 'meta' => []],
                ['code' => 'K2-607', 'name' => 'Kelas K2-607', 'category' => 'classroom', 'status' => 'available', 'desc' => 'Ruang kelas sisi timur tengah Lantai 6.', 'geom' => ['type' => 'rect', 'x' => 745, 'y' => 633, 'w' => 195, 'h' => 273], 'meta' => []],
                ['code' => 'K2-608', 'name' => 'Kelas K2-608', 'category' => 'classroom', 'status' => 'available', 'desc' => 'Ruang kelas sisi timur selatan Lantai 6.', 'geom' => ['type' => 'rect', 'x' => 745, 'y' => 906, 'w' => 195, 'h' => 274], 'meta' => []],
            ];
        } else {
            // 5 East Classrooms (Kelas 5..9: y=60..1045) + South-East Tangga [745..940, 1045..1180] matching user diagram!
            $eastHeights = [200, 200, 200, 200, 185];
            $curEY = 60;
            for ($eIdx = 0; $eIdx < 5; $eIdx++) {
                $yTop = $curEY;
                $yBot = $yTop + $eastHeights[$eIdx];
                $curEY = $yBot;
                $eastWalls[] = ['x1' => 745, 'y1' => $yBot, 'x2' => 940, 'y2' => $yBot, 'kind' => 'interior'];
                $doorY = $yTop + 115;
                if ($eIdx === 4) {
                    $doorY = $yTop + 105;
                }
                $eastWalls[] = ['x1' => 745, 'y1' => $yTop, 'x2' => 745, 'y2' => $doorY, 'kind' => 'interior'];
                $eastWalls[] = ['x1' => 745, 'y1' => $doorY + 50, 'x2' => 745, 'y2' => $yBot, 'kind' => 'interior'];
                $eastDoors[] = ['x' => 745, 'y' => $doorY, 'r' => 48, 'dir' => 'se'];

                $num = 5 + $eIdx;
                $code = sprintf('K2-%d0%d', $f, $num);
                if ($f === 7 && $eIdx === 0) $code = 'K275';
                if ($f === 7 && $eIdx === 1) $code = 'K276';

                $eastRooms[] = [
                    'code' => $code,
                    'name' => "Kelas {$code}",
                    'category' => 'classroom',
                    'status' => 'available',
                    'desc' => "Ruang kelas sisi timur Lantai {$f} (unit " . ($eIdx + 1) . ' dari 5 kelas timur).',
                    'geom' => ['type' => 'rect', 'x' => 745, 'y' => $yTop, 'w' => 195, 'h' => $yBot - $yTop],
                    'meta' => [],
                ];
            }

            // South-East Secondary Staircase [745..940, 1045..1180]
            $eastRooms[] = [
                'code' => "K2-{$f}ST2",
                'name' => 'Tangga Tenggara',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => "Tangga sisi tenggara di ujung selatan koridor kelas Lantai {$f}.",
                'geom' => ['type' => 'rect', 'x' => 745, 'y' => 1045, 'w' => 195, 'h' => 135],
                'meta' => [],
            ];
            $floorStairs[] = [
                'x' => 745, 'y' => 1045, 'w' => 195, 'h' => 135,
                'steps' => 8, 'orient' => 'v', 'label' => 'Tangga Tenggara',
            ];
        }

        $allRooms = array_merge(
            $makeCoreRooms($f, 'std'),
            $westRooms,
            $eastRooms,
            [[
                'code' => "K2-{$f}ST1",
                'name' => 'Tangga Barat',
                'category' => 'staircase',
                'status' => 'available',
                'desc' => "Tangga sirkulasi dua arah sisi barat Lantai {$f} berkaca selatan.",
                'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 240, 'h' => 150],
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
                ['x' => 60,  'y' => 240, 'w' => 345, 'h' => 145], // Lift hall lobby
                ['x' => 300, 'y' => 385, 'w' => 105, 'h' => 150], // Landing gap depan Tangga Barat
                ['x' => 405, 'y' => 240, 'w' => 250, 'h' => 145], // Horizontal corridor beside Toilets
                ['x' => 655, 'y' => 60,  'w' => 90,  'h' => 1120], // Vertical central corridor
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls('std'), $westWalls, $eastWalls),
            'doors' => array_merge($makeCoreDoors('std'), $westDoors, $eastDoors),
            'stairs' => $floorStairs,
            'entrances' => [],
        ];

        if ($hasBridge) {
            $geomArr['skybridge'] = [
                'x' => 940, 'y' => 252, 'w' => 52, 'h' => 96,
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
    // LANTAI 12 — Auditorium Utama & Panggung di atas grid L-terbalik konsisten x=405
    // -------------------------------------------------------------------------
    $lt12Rooms = array_merge($makeCoreRooms(12, 'lt12'), [
        [
            'code' => 'K2-1201',
            'name' => 'Auditorium Utama Gedung 2',
            'category' => 'auditorium',
            'status' => 'available',
            'desc' => 'Ruang Auditorium utama berkapasitas besar di Lantai 12.',
            'geom' => ['type' => 'rect', 'x' => 495, 'y' => 340, 'w' => 445, 'h' => 580],
            'meta' => [],
        ],
        [
            'code' => 'K2-1202',
            'name' => 'Panggung Auditorium',
            'category' => 'stage',
            'status' => 'available',
            'desc' => 'Area Panggung utama Auditorium di sisi selatan Lantai 12.',
            'geom' => ['type' => 'rect', 'x' => 495, 'y' => 920, 'w' => 445, 'h' => 260],
            'meta' => [],
        ],
        [
            'code' => 'K2-12ST1',
            'name' => 'Tangga Barat',
            'category' => 'staircase',
            'status' => 'available',
            'desc' => 'Tangga akses sisi barat Lantai 12 dengan kaca dinding selatan.',
            'geom' => ['type' => 'rect', 'x' => 60, 'y' => 385, 'w' => 240, 'h' => 150],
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
                ['x' => 300, 'y' => 340, 'w' => 105, 'h' => 195],
                ['x' => 405, 'y' => 340, 'w' => 90,  'h' => 840],
            ],
            'walls' => array_merge($perimeterWalls, $makeCoreWalls('lt12'), [
                ['x1' => 60,  'y1' => 385, 'x2' => 300, 'y2' => 385, 'kind' => 'interior'],
                ['x1' => 495, 'y1' => 340, 'x2' => 540, 'y2' => 340, 'kind' => 'interior'],
                ['x1' => 600, 'y1' => 340, 'x2' => 940, 'y2' => 340, 'kind' => 'interior'],
                ['x1' => 495, 'y1' => 340, 'x2' => 495, 'y2' => 420, 'kind' => 'interior'],
                ['x1' => 495, 'y1' => 480, 'x2' => 495, 'y2' => 1180, 'kind' => 'interior'],
                ['x1' => 495, 'y1' => 920, 'x2' => 940, 'y2' => 920, 'kind' => 'interior'],
            ]),
            'doors' => array_merge($makeCoreDoors('lt12'), [
                ['x' => 540, 'y' => 340, 'r' => 54, 'dir' => 'nw'],
                ['x' => 495, 'y' => 420, 'r' => 54, 'dir' => 'se'],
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
