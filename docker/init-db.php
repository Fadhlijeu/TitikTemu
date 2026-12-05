<?php
// Initializes database/titiktemu.sql on first boot and idempotently upgrades legacy schemas (Railway).
require_once __DIR__ . '/../app/Core/Database.php';

$c = require __DIR__ . '/../config/database.php';
for ($i = 0; $i < 30; $i++) {
    try {
        $pdo = new PDO(
            "mysql:host={$c['host']};port={$c['port']};dbname={$c['database']};charset=utf8mb4",
            $c['username'],
            $c['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => true]
        );
        break;
    } catch (PDOException $e) {
        fwrite(STDERR, "[init-db] waiting for database: " . $e->getMessage() . "\n");
        sleep(2);
    }
}

if (!isset($pdo)) {
    fwrite(STDERR, "[init-db] database unreachable, skipping\n");
    exit(0);
}

$rootDir = dirname(__DIR__);
foreach ([
    $rootDir . '/public/uploads/reports',
    $rootDir . '/public/uploads/claims',
    $rootDir . '/storage/logs',
] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

if (!$pdo->query("SHOW TABLES LIKE 'users'")->fetch()) {
    $sql = file_get_contents($rootDir . '/database/titiktemu.sql');
    $sql = preg_replace('/^(CREATE DATABASE|USE) .*$/mi', '', $sql);
    $pdo->exec($sql);
    echo "[init-db] imported database/titiktemu.sql\n";
} else {
    echo "[init-db] schema present, verifying P2P migrations...\n";
}

\App\Core\Database::ensureP2PSchema($pdo);
echo "[init-db] schema ready.\n";
