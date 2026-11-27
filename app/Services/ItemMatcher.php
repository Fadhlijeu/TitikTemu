<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Location;
use App\Models\SearchSynonym;
use PDO;

class ItemMatcher
{
    public const MIN_SCORE_THRESHOLD = 35;

    private const STOPWORDS = [
        'yang', 'dan', 'atau', 'di', 'ke', 'dari', 'untuk', 'dengan', 'pada',
        'ada', 'ini', 'itu', 'hilang', 'ditemukan', 'temuan', 'barang', 'area',
        'lantai', 'ruang', 'sekitar', 'dalam', 'warna', 'milik', 'saya', 'nya',
    ];

    public static function findMatchesForReport(array $report, int $limit = 5): array
    {
        $limit = max(1, min(50, $limit));
        $reportType = (string)($report['report_type'] ?? '');
        if ($reportType !== 'lost' && $reportType !== 'found') {
            return [];
        }

        $oppositeType = $reportType === 'lost' ? 'found' : 'lost';
        $reportId = (int)($report['id'] ?? 0);
        $ownerId = (int)($report['user_id'] ?? 0);

        if (empty($report['location_building']) && !empty($report['location_id'])) {
            $loc = Location::findById((int)$report['location_id']);
            if ($loc) {
                $report['location_building'] = $loc['building'];
            }
        }

        $db = Database::getConnection();
        $stmt = $db->prepare(
            "SELECT r.id, r.user_id, r.category_id, r.location_id, r.report_type,
                    r.title, r.description, r.brand, r.color, r.event_date, r.event_time,
                    r.status, r.reference_code, r.created_at,
                    c.name as category_name, c.slug as category_slug, c.icon as category_icon,
                    l.name as location_name, l.building as location_building,
                    (SELECT image_path FROM report_images WHERE report_id = r.id ORDER BY sort_order ASC, id ASC LIMIT 1) as primary_image
             FROM reports r
             JOIN categories c ON c.id = r.category_id
             JOIN locations l ON l.id = r.location_id
             WHERE r.report_type = ?
               AND r.status IN ('published', 'claim_pending')
               AND r.id != ?
               AND r.user_id != ?
             ORDER BY r.created_at DESC, r.id DESC
             LIMIT 100"
        );
        $stmt->execute([$oppositeType, $reportId, $ownerId]);
        $candidates = $stmt->fetchAll();

        if (empty($candidates)) {
            return [];
        }

        $synonymPairs = [];
        try {
            $synonymPairs = SearchSynonym::getAll();
        } catch (\Throwable $e) {
            $synonymPairs = [];
        }

        $matches = [];
        foreach ($candidates as $cand) {
            $scored = self::scorePair($report, $cand, $synonymPairs);
            if ($scored['score'] < self::MIN_SCORE_THRESHOLD) {
                continue;
            }

            if (empty($cand['primary_image'])) {
                $cand['primary_image'] = 'assets/images/placeholder.svg';
            }
            $cand['match_score'] = $scored['score'];
            $cand['match_reasons'] = $scored['reasons'];
            $matches[] = $cand;
        }

        usort($matches, static function (array $a, array $b): int {
            $scoreCmp = ($b['match_score'] ?? 0) <=> ($a['match_score'] ?? 0);
            if ($scoreCmp !== 0) {
                return $scoreCmp;
            }
            $dateCmp = strcmp((string)($b['event_date'] ?? ''), (string)($a['event_date'] ?? ''));
            if ($dateCmp !== 0) {
                return $dateCmp;
            }
            return ((int)($b['id'] ?? 0)) <=> ((int)($a['id'] ?? 0));
        });

        return array_slice($matches, 0, $limit);
    }

    /**
     * @return array{score: int, reasons: string[]}
     */
    public static function scorePair(array $source, array $candidate, array $synonymPairs = []): array
    {
        $score = 0;
        $reasons = [];

        // 1. Category match (+30)
        $srcCat = (int)($source['category_id'] ?? 0);
        $candCat = (int)($candidate['category_id'] ?? 0);
        if ($srcCat > 0 && $srcCat === $candCat) {
            $score += 30;
            $reasons[] = 'Kategori sama';
        }

        // 2. Exact location (+25) or same building (+12)
        $srcLoc = (int)($source['location_id'] ?? 0);
        $candLoc = (int)($candidate['location_id'] ?? 0);
        if ($srcLoc > 0 && $srcLoc === $candLoc) {
            $score += 25;
            $reasons[] = 'Lokasi sama';
        } else {
            $srcBld = mb_strtolower(trim((string)($source['location_building'] ?? '')), 'UTF-8');
            $candBld = mb_strtolower(trim((string)($candidate['location_building'] ?? '')), 'UTF-8');
            if ($srcBld !== '' && $candBld !== '' && $srcBld === $candBld) {
                $score += 12;
                $reasons[] = 'Gedung sama';
            }
        }

        // 3. Brand match (+20)
        $srcBrand = mb_strtolower(trim((string)($source['brand'] ?? '')), 'UTF-8');
        $candBrand = mb_strtolower(trim((string)($candidate['brand'] ?? '')), 'UTF-8');
        if ($srcBrand !== '' && $candBrand !== '') {
            $brandMatched = ($srcBrand === $candBrand)
                || (mb_strlen($srcBrand, 'UTF-8') >= 3 && mb_strlen($candBrand, 'UTF-8') >= 3
                    && (str_contains($srcBrand, $candBrand) || str_contains($candBrand, $srcBrand)));
            if ($brandMatched) {
                $score += 20;
                $reasons[] = 'Merek cocok';
            }
        }

        // 4. Color similarity (+10)
        $srcColors = self::tokenizeColors((string)($source['color'] ?? ''));
        $candColors = self::tokenizeColors((string)($candidate['color'] ?? ''));
        if (!empty($srcColors) && !empty($candColors) && !empty(array_intersect($srcColors, $candColors))) {
            $score += 10;
            $reasons[] = 'Warna mirip';
        }

        // 5. Keyword + Synonym overlap (+15 for >=2 hits, +8 for 1 hit)
        $srcTokens = self::tokenizeText(
            trim((string)($source['title'] ?? '') . ' ' . (string)($source['description'] ?? '') . ' ' . (string)($source['brand'] ?? ''))
        );
        $candTokens = self::tokenizeText(
            trim((string)($candidate['title'] ?? '') . ' ' . (string)($candidate['description'] ?? '') . ' ' . (string)($candidate['brand'] ?? ''))
        );

        if (!empty($srcTokens) && !empty($candTokens)) {
            $expandedSrc = self::expandTokensWithSynonyms($srcTokens, $synonymPairs);
            $hits = array_intersect($expandedSrc, $candTokens);
            $hitCount = count(array_unique($hits));
            if ($hitCount >= 2) {
                $score += 15;
                $reasons[] = 'Kata kunci cocok';
            } elseif ($hitCount === 1) {
                $score += 8;
                $reasons[] = 'Kata kunci cocok';
            }
        }

        // 6. Date proximity (+1..+10 within 7 days)
        $srcDateStr = trim((string)($source['event_date'] ?? ''));
        $candDateStr = trim((string)($candidate['event_date'] ?? ''));
        if ($srcDateStr !== '' && $candDateStr !== '') {
            $srcDate = \DateTimeImmutable::createFromFormat('!Y-m-d', $srcDateStr);
            $candDate = \DateTimeImmutable::createFromFormat('!Y-m-d', $candDateStr);
            if ($srcDate !== false && $candDate !== false) {
                $daysDiff = abs((int)$srcDate->diff($candDate)->days);
                if ($daysDiff <= 7) {
                    $score += (int)round(10 * (1 - ($daysDiff / 8)));
                    $reasons[] = $daysDiff === 0 ? 'Tanggal kejadian sama' : 'Waktu kejadian berdekatan';
                }
            }
        }

        return [
            'score'   => $score,
            'reasons' => $reasons,
        ];
    }

    private static function tokenizeColors(string $color): array
    {
        $lower = mb_strtolower(trim($color), 'UTF-8');
        if ($lower === '') {
            return [];
        }
        $parts = preg_split('/[\s,\/&]+/u', $lower, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $filtered = [];
        foreach ($parts as $part) {
            if ($part === 'dan' || $part === 'atau' || $part === '&' || mb_strlen($part, 'UTF-8') < 2) {
                continue;
            }
            $filtered[] = $part;
        }
        return array_values(array_unique($filtered));
    }

    private static function tokenizeText(string $text): array
    {
        $lower = mb_strtolower($text, 'UTF-8');
        if ($lower === '') {
            return [];
        }
        $parts = preg_split('/[^\p{L}\p{N}]+/u', $lower, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $tokens = [];
        foreach ($parts as $part) {
            if (mb_strlen($part, 'UTF-8') < 3 || in_array($part, self::STOPWORDS, true)) {
                continue;
            }
            $tokens[] = $part;
        }
        return array_values(array_unique($tokens));
    }

    private static function expandTokensWithSynonyms(array $tokens, array $synonymPairs): array
    {
        if (empty($synonymPairs)) {
            return $tokens;
        }

        $expanded = $tokens;
        foreach ($tokens as $token) {
            foreach ($synonymPairs as $pair) {
                $canonical = mb_strtolower(trim((string)($pair['canonical_term'] ?? '')), 'UTF-8');
                $alias = mb_strtolower(trim((string)($pair['alias_term'] ?? '')), 'UTF-8');
                if ($canonical === '' || $alias === '') {
                    continue;
                }
                if ($token === $canonical && !in_array($alias, $expanded, true)) {
                    $expanded[] = $alias;
                } elseif ($token === $alias && !in_array($canonical, $expanded, true)) {
                    $expanded[] = $canonical;
                }
            }
        }
        return $expanded;
    }
}
