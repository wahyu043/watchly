<?php
// Migrasi sekali jalan: tambah kategori 'klien' dan 'tools'.
// Hapus file ini dari server setelah sukses.

$base    = dirname(__DIR__);
$dbFile  = $base . '/storage/watchly.sqlite';
$sqlFile = $base . '/database/migrasi-001-kategori.sql';
$logFile = $base . '/storage/cron.log';

function catat(string $logFile, string $pesan): void
{
    file_put_contents($logFile, date('Y-m-d H:i:s') . " [migrasi-001] $pesan\n", FILE_APPEND);
}

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA busy_timeout = 30000');

    $def = (string) $pdo->query("SELECT sql FROM sqlite_master WHERE name = 'domains'")->fetchColumn();
    if (str_contains($def, "'klien'")) {
        catat($logFile, 'dilewati: tabel domains sudah bermigrasi');
        exit;
    }

    $d1 = (int) $pdo->query('SELECT COUNT(*) FROM domains')->fetchColumn();
    $c1 = (int) $pdo->query('SELECT COUNT(*) FROM checks')->fetchColumn();

    $backup = $base . '/storage/watchly.sqlite.bak-' . date('Ymd-His');
    if (!copy($dbFile, $backup)) {
        throw new RuntimeException('backup gagal');
    }

    $pdo->exec(file_get_contents($sqlFile));

    $d2 = (int) $pdo->query('SELECT COUNT(*) FROM domains')->fetchColumn();
    $c2 = (int) $pdo->query('SELECT COUNT(*) FROM checks')->fetchColumn();
    $ok = $d1 === $d2 && $c1 === $c2;

    catat($logFile, ($ok ? 'SUKSES' : 'PERIKSA') . " domains $d1->$d2, checks $c1->$c2, backup " . basename($backup));
} catch (Throwable $e) {
    catat($logFile, 'GAGAL: ' . $e->getMessage());
}
