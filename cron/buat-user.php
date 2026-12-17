<?php

declare(strict_types=1);

// Hanya boleh dijalankan dari terminal
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require __DIR__ . '/../app/Models/Database.php';

$pdo = Database::connect(__DIR__ . '/../storage/watchly.sqlite');

echo 'Username: ';
$username = trim((string) fgets(STDIN));

echo 'Password (tidak tampil): ';
shell_exec('stty -echo');
$password = rtrim((string) fgets(STDIN), "\r\n");
shell_exec('stty echo');
echo PHP_EOL;

if ($username === '' || strlen($password) < 12) {
    echo "Username wajib diisi, password minimal 12 karakter.\n";
    exit(1);
}

$stmt = $pdo->prepare(
    'INSERT INTO users (username, password_hash) VALUES (?, ?)
     ON CONFLICT(username) DO UPDATE SET password_hash = excluded.password_hash'
);
$stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);

echo "Akun '$username' tersimpan.\n";
