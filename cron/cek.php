<?php

declare(strict_types=1);

$root   = dirname(__DIR__);
$config = require $root . '/config/config.php';
require $root . '/app/Models/Database.php';
require $root . '/app/Services/DomainChecker.php';

$db      = Database::connect($config['db_path']);
$domains = $db->query('SELECT id, name, url FROM domains WHERE is_active = 1')->fetchAll();
$results = (new DomainChecker($config['timeout']))->checkAll($domains);

foreach ($domains as $d) {
    $r = $results[$d['id']];
    printf("%-4s %-20s %4s %6d ms %s\n", $r['ok'] ? 'OK' : 'FAIL', $d['name'], $r['http_code'] ?? '-', $r['response_ms'], $r['error'] ?? '');
}
