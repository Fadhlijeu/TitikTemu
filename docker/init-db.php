<?php
// Imports database/titiktemu.sql on first boot, only when the `users` table is missing.
$c = require __DIR__ . '/../config/database.php';
for ($i = 0; $i < 30; $i++) {
    try {
        $pdo = new PDO("mysql:host={$c['host']};port={$c['port']};dbname={$c['database']};charset=utf8mb4",
            $c['username'], $c['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => true]);
        break;
    } catch (PDOException $e) {
        fwrite(STDERR, "[init-db] waiting for database: " . $e->getMessage() . "\n");
        sleep(2);
    }
}
if (!isset($pdo)) { fwrite(STDERR, "[init-db] database unreachable, skipping\n"); exit(0); }
if ($pdo->query("SHOW TABLES LIKE 'users'")->fetch()) { echo "[init-db] schema present, skipping\n"; exit(0); }
$sql = file_get_contents(__DIR__ . '/../database/titiktemu.sql');
$sql = preg_replace('/^(CREATE DATABASE|USE) .*$/mi', '', $sql);
$pdo->exec($sql);
echo "[init-db] imported database/titiktemu.sql\n";
