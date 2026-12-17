# Watchly

Dashboard sederhana untuk memantau status website, dengan notifikasi Telegram saat ada gangguan.

## Fitur
- Cek otomatis via cron (kode HTTP dan response time)
- Notifikasi Telegram: DOWN, pengingat, dan PULIH
- Dashboard dengan login, plus tambah/edit/hapus domain

## Teknologi
PHP 8.3 native, SQLite, cURL, Tailwind CSS v4

## Instalasi
```bash
git clone <url-repo> watchly && cd watchly
cp config/config.example.php config/config.php   # isi token Telegram
mkdir -p storage
sqlite3 storage/watchly.sqlite < database/schema.sql
php cron/buat-user.php
php -S localhost:8000 -t public
```

## Cron (tiap 5 menit)
```
*/5 * * * * php /path/ke/watchly/cron/cek.php
```

## Build CSS
```bash
npm install
npx @tailwindcss/cli -i resources/app.css -o public/assets/app.css --minify
```

## Deploy (shared hosting)
Isi folder `public/` ke `public_html`, folder lain sejajar di luarnya.

## Pembuat
[Wahyu Mahmudiyanto](https://wahyumahmudi.com/)