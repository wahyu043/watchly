<?php $input = 'w-full rounded-lg border border-slate-700 bg-slate-800 p-3'; ?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Domain · Watchly</title>
    <link rel="stylesheet" href="assets/app.css">
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
</head>

<body class="min-h-screen bg-slate-900 text-slate-200">
    <main class="mx-auto max-w-md space-y-4 p-4">
        <h1 class="text-2xl font-bold"><?= $old ? 'Edit' : 'Tambah' ?> domain</h1>
        <?php if ($error): ?><p class="text-sm text-red-400"><?= htmlspecialchars($error) ?></p><?php endif; ?>

        <form method="post" action="?page=domain&id=<?= $id ?>" class="space-y-3">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(Auth::csrfToken()) ?>">
            <input name="name" value="<?= htmlspecialchars($data['name']) ?>" placeholder="Nama" required class="<?= $input ?>">
            <input name="url" type="url" value="<?= htmlspecialchars($data['url']) ?>" placeholder="https://..." required class="<?= $input ?>">
            <select name="category" class="<?= $input ?>">
                <?php foreach (['kantor', 'pribadi', 'klien', 'tools'] as $c): ?>
                    <option value="<?= $c ?>" <?= $data['category'] === $c ? 'selected' : '' ?>><?= $c ?></option>
                <?php endforeach; ?>
            </select>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" <?= $data['is_active'] ? 'checked' : '' ?>> Aktif dipantau
            </label>
            <button class="w-full cursor-pointer rounded-lg bg-green-500 p-3 font-semibold text-slate-900">Simpan</button>
            <a href="?page=dashboard" class="block text-center text-sm text-slate-400">Batal</a>
        </form>

        <?php if ($old): ?>
            <form method="post" action="?page=domain-delete&id=<?= $id ?>"
                onsubmit="return confirm('Hapus domain ini beserta riwayatnya?')">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars(Auth::csrfToken()) ?>">
                <button class="cursor-pointer text-sm text-red-400 hover:underline">Hapus domain</button>
            </form>
        <?php endif; ?>
    </main>
</body>

</html>