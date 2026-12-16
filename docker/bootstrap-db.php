<?php

declare(strict_types=1);

/**
 * Skrip bootstrap database produksi (TiDB Cloud Starter / MySQL).
 * HANYA mengimpor skema & data awal satu kali jika tabel `paket` belum ada.
 * Tidak pernah menghapus atau menimpa tabel yang sudah ada.
 */
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$db = getenv('DB_DATABASE') ?: 'db_haji_umroh';
$user = getenv('DB_USERNAME') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';
$sslCa = getenv('MYSQL_ATTR_SSL_CA') ?: '';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
];

if ($sslCa !== '' && file_exists($sslCa)) {
    $sslKey = defined('Pdo\Mysql::ATTR_SSL_CA') ? Pdo\Mysql::ATTR_SSL_CA : PDO::MYSQL_ATTR_SSL_CA;
    $options[$sslKey] = $sslCa;
}

// 1. Pastikan database tujuan tersedia dengan collation utf8mb4_unicode_ci
$dsnServer = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $host, $port);
$pdoServer = new PDO($dsnServer, $user, $pass, $options);
$safeDb = str_replace('`', '``', $db);
$pdoServer->exec("CREATE DATABASE IF NOT EXISTS `{$safeDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
unset($pdoServer);

// 2. Hubungkan ke database tujuan dan cek apakah tabel awal sudah ada
$dsnDb = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $db);
$pdo = new PDO($dsnDb, $user, $pass, $options);

$stmt = $pdo->query("SHOW TABLES LIKE 'paket'");
if ($stmt !== false && $stmt->fetch() !== false) {
    echo "[bootstrap-db] Tabel `paket` sudah ada di database `{$db}`; melewati impor SQL awal.\n";
    exit(0);
}

$sqlPath = dirname(__DIR__).'/database/sql/db_haji_umroh_tidb.sql';
if (! is_file($sqlPath)) {
    fwrite(STDERR, "[bootstrap-db] Berkas SQL tidak ditemukan: {$sqlPath}\n");
    exit(1);
}

echo "[bootstrap-db] Database `{$db}` masih kosong. Mengimpor skema & 13 tabel awal...\n";
$rawSql = (string) file_get_contents($sqlPath);

// Pisahkan komentar baris dan eksekusi statement satu per satu agar kompatibel penuh dengan TiDB
$lines = preg_split('/\R/', $rawSql) ?: [];
$cleanLines = [];
foreach ($lines as $line) {
    $trimmed = ltrim($line);
    if ($trimmed === '' || str_starts_with($trimmed, '--')) {
        continue;
    }
    $cleanLines[] = $line;
}

$statements = explode(";\n", implode("\n", $cleanLines));
foreach ($statements as $sql) {
    $sql = trim($sql);
    if ($sql === '') {
        continue;
    }
    $pdo->exec($sql);
}

echo "[bootstrap-db] Impor 13 tabel awal selesai dengan sukses.\n";
