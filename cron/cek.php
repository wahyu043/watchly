<?php

declare(strict_types=1);

$root   = dirname(__DIR__);
$config = require $root . '/config/config.php';
require $root . '/app/Models/Database.php';
require $root . '/app/Services/DomainChecker.php';
require $root . '/app/Services/Telegram.php';
require $root . '/app/Services/Monitor.php';

// lock: kalau cron sebelumnya belum selesai, berhenti
$lock = fopen($root . '/storage/cek.lock', 'c');
if (!flock($lock, LOCK_EX | LOCK_NB)) {
    exit;
}

$db      = Database::connect($config['db_path']);
$domains = $db->query('SELECT * FROM domains WHERE is_active = 1')->fetchAll();
$results = (new DomainChecker($config['timeout']))->checkAll($domains);
$monitor = new Monitor($db, new Telegram($config['telegram_token'], $config['telegram_chat_id']), $config);

foreach ($domains as $d) {
    $r = $results[$d['id']];
    $monitor->process($d, $r);
    printf("%-4s %-20s %4s %6d ms %s\n", $r['ok'] ? 'OK' : 'FAIL', $d['name'], $r['http_code'] ?? '-', $r['response_ms'], $r['error'] ?? '');
}

$monitor->cleanup();
