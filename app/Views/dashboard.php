<?php
$active = array_filter($domains, fn($d) => $d['is_active']);
$down   = count(array_filter($active, fn($d) => $d['is_down']));
$up     = count(array_filter($active, fn($d) => !$d['is_down'] && $d['last_checked_at']));
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta http-equiv="refresh" content="60">
    <title>Dashboard · Watchly</title>
    <link rel="stylesheet" href="assets/app.css">
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
</head>

<body class="min-h-screen bg-slate-900 text-slate-200">
    <main class="mx-auto max-w-4xl space-y-6 p-4">
        <header class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Watchly</h1>
            <form method="post" action="?page=logout">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars(Auth::csrfToken()) ?>">
                <button class="cursor-pointer rounded-lg bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Keluar</button>
            </form>
        </header>

        <a href="?page=domain" class="inline-block rounded-lg bg-green-500 px-4 py-2 text-sm font-semibold text-slate-900">+ Tambah domain</a>
        <div class="grid grid-cols-3 gap-3 text-center">
            <div class="rounded-xl bg-slate-800 p-4">
                <p class="text-3xl font-bold"><?= count($active) ?></p>Dipantau
            </div>
            <div class="rounded-xl bg-slate-800 p-4">
                <p class="text-3xl font-bold text-green-400"><?= $up ?></p>UP
            </div>
            <div class="rounded-xl bg-slate-800 p-4">
                <p class="text-3xl font-bold text-red-400"><?= $down ?></p>DOWN
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl bg-slate-800">
            <table class="w-full text-left text-sm">
                <thead class="text-slate-400">
                    <tr>
                        <th class="p-3">Domain</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">HTTP</th>
                        <th class="p-3">Respons</th>
                        <th class="p-3">Cek terakhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($domains as $d):
                        [$label, $color] = match (true) {
                            !$d['is_active']       => ['Nonaktif', 'text-slate-500'],
                            !$d['last_checked_at'] => ['Belum dicek', 'text-slate-400'],
                            (bool) $d['is_down']   => ['DOWN', 'text-red-400'],
                            $d['fail_count'] > 0   => ['Gangguan', 'text-yellow-400'],
                            default                => ['UP', 'text-green-400'],
                        };
                    ?>
                        <tr class="border-t border-slate-700">
                            <td class="p-3">
                                <a href="<?= htmlspecialchars($d['url']) ?>" target="_blank" rel="noopener" class="font-medium hover:underline"><?= htmlspecialchars($d['name']) ?></a>
                                <p class="text-xs text-slate-500">
                                    <?= htmlspecialchars($d['category']) ?> ·
                                    <a href="?page=domain&id=<?= (int) $d['id'] ?>" class="text-sky-400">Edit</a>
                                </p>
                            </td>
                            <td class="p-3 font-semibold <?= $color ?>"><?= $label ?></td>
                            <td class="p-3"><?= $d['last_http_code'] ?: '-' ?></td>
                            <td class="p-3"><?= $d['last_response_ms'] !== null ? (int) $d['last_response_ms'] . ' ms' : '-' ?></td>
                            <td class="p-3 whitespace-nowrap">
                                <?= $d['last_checked_at']
                                    ? (new DateTimeImmutable($d['last_checked_at'], new DateTimeZone('UTC')))
                                    ->setTimezone(new DateTimeZone('Asia/Jakarta'))
                                    ->format('d M H:i') . ' WIB'
                                    : '-' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>