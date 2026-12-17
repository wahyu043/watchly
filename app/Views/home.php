<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Watchly · Pemantau status website</title>
    <link rel="canonical" href="https://watchly.wahyumahmudi.com/">
    <link rel="stylesheet" href="assets/app.css">
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <meta name="description" content="Watchly memantau status website dan mengirim notifikasi Telegram saat ada gangguan.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Watchly · Pemantau status website">
    <meta property="og:url" content="https://watchly.wahyumahmudi.com/">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image" content="https://watchly.wahyumahmudi.com/assets/og.png">
    <meta name="twitter:card" content="summary_large_image">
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