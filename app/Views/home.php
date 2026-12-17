<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Watchly · Pemantau status website</title>
    <meta name="description" content="Watchly memantau status website dan mengirim notifikasi Telegram saat ada gangguan.">
    <link rel="stylesheet" href="assets/app.css">
</head>

<body class="min-h-screen grid place-items-center bg-slate-900 text-slate-200">
    <main class="max-w-md space-y-5 p-6 text-center">
        <h1 class="text-4xl font-bold">Watchly</h1>
        <p class="text-slate-400">Memantau status website secara berkala, dan memberi tahu lewat Telegram saat ada yang bermasalah.</p>
        <a href="?page=<?= Auth::check() ? 'dashboard' : 'login' ?>"
            class="inline-block rounded-lg bg-green-500 px-6 py-3 font-semibold text-slate-900">
            <?= Auth::check() ? 'Dashboard' : 'Masuk' ?>
        </a>
        <p class="text-sm text-slate-500">
            Dibuat oleh
            <a href="https://wahyumahmudi.com/" class="text-sky-400 hover:underline">Wahyu Mahmudiyanto</a>
        </p>
    </main>
</body>

</html>