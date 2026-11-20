<?php
/**
 * TitikTemu Database Seed Runner Script
 * Imports schema and seed data into MySQL/MariaDB database.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/public/bootstrap.php';

use App\Core\Database;

echo "========================================================\n";
echo " TitikTemu Database Setup & Seed Runner\n";
echo "========================================================\n\n";

try {
    $db = Database::getConnection();
    echo "[1/3] Connected to database successfully.\n";

    $sqlPath = dirname(__DIR__) . '/database/titiktemu.sql';
    if (!file_exists($sqlPath)) {
        throw new RuntimeException("File database/titiktemu.sql tidak ditemukan.");
    }

    echo "[2/3] Executing database/titiktemu.sql...\n";
    $sql = file_get_contents($sqlPath);

    // Execute queries
    $db->exec($sql);
    echo "[3/3] Database schema & seed data imported successfully!\n\n";

    echo "Demo Accounts Available:\n";
    echo "  - Administrator : admin@titiktemu.test (password: admin123)\n";
    echo "  - Student 1     : student@titiktemu.test (password: student123)\n";
    echo "  - Student 2     : budi@titiktemu.test (password: budi123)\n";
    echo "  - Student 3     : siti@titiktemu.test (password: siti123)\n\n";
    echo "Done.\n";
} catch (Throwable $e) {
    echo "[ERROR] " . $e->getMessage() . "\n";
    exit(1);
}
