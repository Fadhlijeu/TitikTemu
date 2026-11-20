<?php
/**
 * TitikTemu Database Seed Runner Script
 * Automatically connects to MySQL, creates titiktemu_db, and imports schema & seed.
 */

declare(strict_types=1);

$configPath = dirname(__DIR__) . '/config/database.php';
if (!file_exists($configPath)) {
    $configPath = dirname(__DIR__) . '/config/database.example.php';
}
$config = require $configPath;

echo "========================================================\n";
echo " TitikTemu Database Setup & Seed Runner\n";
echo "========================================================\n\n";

try {
    echo "[1/4] Connecting to MySQL Server ({$config['host']}:{$config['port']})...\n";
    
    // Connect to MySQL server without specific database first
    $dsnNoDb = sprintf('mysql:host=%s;port=%d;charset=%s', $config['host'], $config['port'], $config['charset']);
    $pdo = new PDO($dsnNoDb, $config['username'], $config['password'], $config['options']);

    echo "[2/4] Ensuring database '{$config['database']}' exists...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['database']}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    $pdo->exec("USE `{$config['database']}`;");

    $sqlPath = dirname(__DIR__) . '/database/titiktemu.sql';
    if (!file_exists($sqlPath)) {
        throw new RuntimeException("File database/titiktemu.sql tidak ditemukan.");
    }

    echo "[3/4] Importing schema & seed data from database/titiktemu.sql...\n";
    $sql = file_get_contents($sqlPath);
    $pdo->exec($sql);

    echo "[4/4] Setup completed successfully!\n\n";

    echo "========================================================\n";
    echo " DEMO CREDENTIALS:\n";
    echo "========================================================\n";
    echo "  - Administrator : admin@titiktemu.test (password: admin123)\n";
    echo "  - Mahasiswa 1   : student@titiktemu.test (password: student123)\n";
    echo "  - Mahasiswa 2   : budi@titiktemu.test (password: budi123)\n";
    echo "  - Mahasiswa 3   : siti@titiktemu.test (password: siti123)\n\n";
    echo "Database '{$config['database']}' is ready.\n";
} catch (Throwable $e) {
    echo "[ERROR] " . $e->getMessage() . "\n";
    exit(1);
}
