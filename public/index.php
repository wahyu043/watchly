<?php

declare(strict_types=1);

require __DIR__ . '/../app/Models/Database.php';
require __DIR__ . '/../app/Services/Auth.php';
require __DIR__ . '/../app/Models/Domain.php';

$config = require __DIR__ . '/../config/config.php';

Auth::start();

$page   = $_GET['page'] ?? 'home';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($isPost && !Auth::verifyCsrf($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit('Sesi kedaluwarsa, muat ulang halaman.');
}

if ($page === 'login') {
    if (Auth::check()) {
        header('Location: ?page=dashboard');
        exit;
    }

    $error = null;

    if ($isPost) {
        $pdo = Database::connect($config['db_path']);
        $ok  = Auth::attempt(
            $pdo,
            trim((string) ($_POST['username'] ?? '')),
            (string) ($_POST['password'] ?? '')
        );

        if ($ok) {
            header('Location: ?page=dashboard');
            exit;
        }

        $error = Auth::isLocked()
            ? 'Terlalu banyak percobaan. Coba lagi 15 menit.'
            : 'Username atau password salah.';
    }

    require __DIR__ . '/../app/Views/login.php';
    exit;
}

if ($page === 'logout' && $isPost) {
    Auth::logout();
    header('Location: ./');
    exit;
}

if ($page === 'domain' || $page === 'domain-delete') {
    if (!Auth::check()) {
        header('Location: ?page=login');
        exit;
    }

    $pdo = Database::connect($config['db_path']);
    $id  = (int) ($_GET['id'] ?? 0);
    $old = $id ? Domain::find($pdo, $id) : null;

    if ($id && !$old) {
        http_response_code(404);
        exit('Domain tidak ditemukan.');
    }

    if ($page === 'domain-delete') {
        if ($isPost && $old) {
            Domain::delete($pdo, $id);
        }
        header('Location: ?page=dashboard');
        exit;
    }

    $error = null;
    $data  = $old ?? ['name' => '', 'url' => '', 'category' => 'kantor', 'is_active' => 1];

    if ($isPost) {
        $data = [
            'name'      => trim((string) ($_POST['name'] ?? '')),
            'url'       => trim((string) ($_POST['url'] ?? '')),
            'category'  => in_array($_POST['category'] ?? '', ['kantor', 'pribadi', 'klien', 'tools'], true)
                ? $_POST['category'] : 'kantor',
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (
            $data['name'] === '' || !filter_var($data['url'], FILTER_VALIDATE_URL)
            || !preg_match('#^https?://#i', $data['url'])
        ) {
            $error = 'Isi nama dan URL lengkap (http:// atau https://).';
        } else {
            try {
                Domain::save($pdo, $old, $data);
                header('Location: ?page=dashboard');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $error = 'URL itu sudah terdaftar.';
            }
        }
    }

    require __DIR__ . '/../app/Views/domain-form.php';
    exit;
}

if ($page === 'dashboard') {
    if (!Auth::check()) {
        header('Location: ?page=login');
        exit;
    }

    $pdo = Database::connect($config['db_path']);
    $domains = $pdo->query(
        'SELECT * FROM domains ORDER BY is_down DESC, category, name'
    )->fetchAll();

    require __DIR__ . '/../app/Views/dashboard.php';
    exit;
}

require __DIR__ . '/../app/Views/home.php';
