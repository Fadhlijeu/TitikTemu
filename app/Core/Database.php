<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;
    private static bool $p2pSchemaEnsured = false;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $configPath = dirname(__DIR__, 2) . '/config/database.php';
            if (!file_exists($configPath)) {
                $configPath = dirname(__DIR__, 2) . '/config/database.example.php';
            }
            $config = require $configPath;

            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $config['host'],
                $config['port'],
                $config['database'],
                $config['charset']
            );

            try {
                self::$instance = new PDO(
                    $dsn,
                    $config['username'],
                    $config['password'],
                    $config['options']
                );
            } catch (PDOException $e) {
                // Log technical error securely, avoid exposing DB credentials
                error_log('[TitikTemu Database Error] ' . $e->getMessage());
                throw new PDOException('Tidak dapat terhubung ke database. Pastikan database MySQL aktif dan terkonfigurasi dengan benar.');
            }
        }

        return self::$instance;
    }

    public static function setConnection(PDO $pdo): void
    {
        self::$instance = $pdo;
    }

    public static function beginTransaction(): bool
    {
        return self::getConnection()->beginTransaction();
    }

    public static function commit(): bool
    {
        return self::getConnection()->commit();
    }

    public static function rollBack(): bool
    {
        return self::getConnection()->rollBack();
    }

    /**
     * Idempotently upgrade legacy MySQL schemas (e.g., persistent Railway volumes)
     * so P2P handover columns and enum values are always present.
     */
    public static function ensureP2PSchema(?PDO $pdo = null): void
    {
        if (self::$p2pSchemaEnsured && $pdo === null) {
            return;
        }

        $conn = $pdo ?? self::getConnection();
        try {
            if ($conn->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'mysql') {
                self::$p2pSchemaEnsured = true;
                return;
            }
            $hasClaims = (bool)$conn->query("SHOW TABLES LIKE 'claims'")->fetch();
            if ($hasClaims) {
                $colStmt = $conn->query('SHOW COLUMNS FROM claims');
                $cols = [];
                foreach ($colStmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
                    $cols[strtolower((string)$col['Field'])] = $col;
                }

                if (!isset($cols['interaction_type'])) {
                    $conn->exec("ALTER TABLE claims ADD COLUMN interaction_type ENUM('claim', 'found_offer') NOT NULL DEFAULT 'claim' AFTER claimant_id");
                }

                $statusType = (string)($cols['status']['Type'] ?? '');
                if (!str_contains($statusType, 'handover_pending')) {
                    $conn->exec("ALTER TABLE claims MODIFY COLUMN status ENUM('pending', 'handover_pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending'");
                }

                if (!isset($cols['reporter_confirmed_at'])) {
                    $conn->exec('ALTER TABLE claims ADD COLUMN reporter_confirmed_at DATETIME DEFAULT NULL AFTER status');
                }

                if (!isset($cols['claimant_confirmed_at'])) {
                    $conn->exec('ALTER TABLE claims ADD COLUMN claimant_confirmed_at DATETIME DEFAULT NULL AFTER reporter_confirmed_at');
                }
            }

            $conn->exec('DROP TABLE IF EXISTS campus_rooms, campus_floors, campus_buildings');
            self::$p2pSchemaEnsured = true;
        } catch (\Throwable $e) {
            error_log('[TitikTemu Schema Migrate Error] ' . $e->getMessage());
        }
    }
}
