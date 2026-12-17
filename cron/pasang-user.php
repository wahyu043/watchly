<?php

declare(strict_types=1);

$root   = dirname(__DIR__);
$config = require $root . '/config/config.php';
require $root . '/app/Models/Database.php';

$file = $root . '/storage/user-baru.json';
if (!is_file($file)) {
    exit("Tidak ada user-baru.json\n");
}

$rows = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
$stmt = Database::connect($config['db_path'])->prepare(
    'INSERT INTO users (username, password_hash) VALUES (?, ?)
     ON CONFLICT(username) DO UPDATE SET password_hash = excluded.password_hash'
);

foreach ($rows as $u) {
    $stmt->execute([$u['username'], $u['password_hash']]);
}

unlink($file); // langsung dihapus setelah dipakai
echo "Akun terpasang\n";
