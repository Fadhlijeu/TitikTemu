<?php

namespace App\Models;

use App\Core\Database;

class SearchSynonym
{
    public static function getAll(): array
    {
        $stmt = Database::getConnection()->query('SELECT * FROM search_synonyms ORDER BY canonical_term ASC');
        return $stmt->fetchAll();
    }

    /**
     * Expand keyword terms using the manually curated synonym dictionary.
     * Deterministic rule-based matching. (No AI / No ML).
     */
    public static function expandTerms(string $keyword): array
    {
        $keyword = trim(strtolower($keyword));
        if ($keyword === '') {
            return [];
        }

        $terms = preg_split('/\s+/', $keyword);
        $expanded = $terms;

        try {
            $stmt = Database::getConnection()->query('SELECT canonical_term, alias_term FROM search_synonyms');
            $pairs = $stmt->fetchAll();

            foreach ($terms as $term) {
                foreach ($pairs as $pair) {
                    $c = strtolower($pair['canonical_term']);
                    $a = strtolower($pair['alias_term']);

                    if ($term === $c && !in_array($a, $expanded, true)) {
                        $expanded[] = $a;
                    } elseif ($term === $a && !in_array($c, $expanded, true)) {
                        $expanded[] = $c;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Graceful fallback to original terms if table query fails
        }

        return array_unique($expanded);
    }
}
