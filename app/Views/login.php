<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Masuk · Watchly</title>
    <link rel="stylesheet" href="assets/app.css">
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
</head>

<body class="min-h-screen grid place-items-center bg-slate-900 text-slate-200">
    <form method="post" action="?page=login" class="w-full max-w-xs space-y-3 px-4">
        <h1 class="text-2xl font-bold">Watchly</h1>

        <?php if ($error): ?>
            <p class="text-sm text-red-400"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <input type="hidden" name="csrf" value="<?= htmlspecialchars(Auth::csrfToken()) ?>">

        <input name="username" placeholder="Username" autocomplete="username" required
            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3">

        <input name="password" type="password" placeholder="Password" autocomplete="current-password" required
            class="w-full rounded-lg border border-slate-700 bg-slate-800 p-3">

        <button class="w-full cursor-pointer rounded-lg bg-green-500 p-3 font-semibold text-slate-900 hover:bg-green-400">
            Masuk
        </button>
    </form>
</body>

</html>