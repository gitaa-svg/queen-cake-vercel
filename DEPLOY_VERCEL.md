# Deploy Queen Cake ke Vercel (Laravel)

## Ringkasan arsitektur
- Framework: Laravel 13 (PHP ^8.3) + Blade, Vite/Tailwind build assets.
- Runtime Vercel: `vercel-php@0.9.0` (serverless, filesystem read-only).
- Entry point serverless: `api/index.php`.
- DB produksi: **MySQL managed eksternal** (disarankan TiDB Serverless / Aiven MySQL) karena Vercel tidak menyediakan MySQL.
- Aset frontend: sudah di-build ke `public/build` (Vite manifest) dan diroute langsung oleh `vercel.json`.

## Kenapa bukan MySQL di Vercel / bukan XAMPP lokal
- Vercel tidak punya MySQL bawaan dan filesystem-nya ephemeral (hilang tiap deploy/cold start).
- XAMPP di laptop lokal tidak bisa jadi DB produksi publik yang andal tanpa IP publik + uptime 24/7.
- Migrasi 005 memakai VIEW/TRIGGER/PROCEDURE MySQL, jadi opsi paling aman = MySQL cloud yang kompatibel (TiDB Serverless/MySQL 8 / Aiven). Migrasi ke Postgres/Neon butuh penulisan ulang migration 005 (SQL MySQL-specific).

## 1) Siapkan database MySQL cloud (disarankan TiDB Serverless)
1. Buat cluster MySQL (TiDB Serverless / Aiven). Catat host, port, database, user, password.
2. Aktifkan TLS/SSL. Unduh CA certificate.
3. Ganti isi `api/ca.pem` dengan CA cert provider Anda (file placeholder sudah disiapkan).
4. Import schema + data dari mesin lokal (XAMPP) lalu jalankan migrasi:
   - Opsi A (paling aman, bawa data lama): export dari lokal lalu import ke cloud.
     ```powershell
     # dari mesin lokal yang punya mysqldump (XAMPP):
     # mysqldump -u root -p queen_cake > queen_cake_dump.sql
     # lalu import ke cloud (sesuaikan host/user/db):
     # mysql --ssl-mode=REQUIRED -h <HOST> -P <PORT> -u <USER> -p <DB> < queen_cake_dump.sql
     ```
   - Opsi B (schema saja, tanpa data lama): jalankan migration ke DB cloud dari lokal:
     ```powershell
     # set env DB_* ke cloud sementara, lalu:
     php artisan migrate --force
     ```
5. Pastikan migration 005 (view/trigger/procedure) sukses (butuh privilege CREATE VIEW/TRIGGER/PROCEDURE).

## 2) Konfigurasi project untuk Vercel (sudah disiapkan di repo)
- `vercel.json` : runtime `vercel-php@0.9.0`, routing `/build` & `/images` ke `public/`, sisanya ke `api/index.php`, env default serverless (`SESSION_DRIVER=cookie`, `CACHE_STORE=array`, `LOG_CHANNEL=stderr`, view/cache ke `/tmp`).
- `api/index.php` : entry point; membuat direktori `/tmp` yang dibutuhkan Laravel.
- `api/ca.pem` : placeholder CA cert untuk koneksi MySQL TLS (ganti dengan cert provider).
- `app/Providers/AppServiceProvider.php` : memaksa HTTPS di produksi (mencegah mixed-content) dan menghormati `APP_URL`.
- `config/database.php` : opsi `MYSQL_ATTR_SSL_CA` + `MYSQL_ATTR_SSL_VERIFY_SERVER_CERT` untuk MySQL cloud.
- `.env.vercel.example` : template env produksi Vercel.
- `.vercelignore` : mengecualikan file yang tidak perlu diupload.

## 3) Environment Variables di Dashboard Vercel (WAJIB)
Set di Project Settings -> Environment Variables (Production):
- `APP_NAME` = `Queen Cake`
- `APP_ENV` = `production`
- `APP_KEY` = `base64:...` (generate: `php artisan key:generate --show`)
- `APP_DEBUG` = `false`
- `APP_URL` = `https://<nama-project>.vercel.app`
- `APP_LOCALE` = `id`
- `LOG_CHANNEL` = `stderr`
- `LOG_LEVEL` = `warning`
- `DB_CONNECTION` = `mysql`
- `DB_HOST` = `<host mysql cloud>`
- `DB_PORT` = `3306` (atau port provider)
- `DB_DATABASE` = `<nama db>`
- `DB_USERNAME` = `<user>`
- `DB_PASSWORD` = `<password>`
- `MYSQL_ATTR_SSL_CA` = `/var/task/api/ca.pem`
- `MYSQL_ATTR_SSL_VERIFY_SERVER_CERT` = `true`
- `SESSION_DRIVER` = `cookie`
- `SESSION_SECURE_COOKIE` = `true`
- `CACHE_STORE` = `array`
- `QUEUE_CONNECTION` = `sync`
- `FILESYSTEM_DISK` = `public`
- `QUEEN_CAKE_WHATSAPP_NUMBER` = `62xxxxxxxxxxx`

Catatan: jangan pakai `SESSION_DRIVER=database` / `CACHE_STORE=database` di Vercel (lambat & cold-start), dan `file` cache tidak persisten.

## 4) Upload file (foto produk) — PENTING
- Kode saat ini menyimpan upload ke `public/images/produk` (filesystem lokal). Di Vercel ini **tidak persisten** (hilang saat redeploy/cold start) dan folder bisa tidak writable.
- Solusi produksi: pindahkan disk upload ke S3-compatible (AWS S3 / Cloudflare R2 / Supabase Storage S3). Sudah disiapkan di config: set `FILESYSTEM_DISK=s3` + variabel `AWS_*`/`AWS_ENDPOINT`.
- Untuk sekarang (tanpa refactor kode): pastikan foto produk yang dipakai sudah ada di repo `public/images/produk` (sudah), dan hindari upload foto baru lewat admin saat di Vercel sampai storage eksternal dipasang.

## 5) Deploy
1. Push repo ke GitHub/GitLab.
2. Import project di Vercel, framework preset: **Other**.
3. Build & Output Settings:
   - Build Command: `npm run build` (atau biarkan Vercel; `public/build` sudah ada di repo)
   - Output Directory: kosongkan (tidak dipakai, routing via `vercel.json`)
   - Install Command: `npm ci` (opsional) dan `composer install --no-dev --optimize-autoloader` dijalankan oleh runtime vercel-php.
4. Pastikan env vars di langkah 3 sudah diisi, lalu Deploy.
5. Verifikasi: buka `/` (katalog), `/login`, `/lacak-pesanan`.

## 6) Catatan lokal (XAMPP) — tetap aman
- `.env` lokal Anda **tidak diubah**. Default lokal tetap MySQL XAMPP (`DB_HOST=127.0.0.1`, session database).
- `vercel.json` hanya dipakai Vercel; tidak memengaruhi `php artisan serve` / Apache XAMPP.
- `APP_URL` lokal tetap `http://127.0.0.1:8000`.

## 7) Batasan serverless yang perlu diketahui
- Tidak ada proses long-running/cron. Route/aksi yang memanggil logic berat jalan per-request (OK untuk skala kecil).
- `storage` tidak persisten -> jangan andalkan file session/log/cache lokal (sudah diarahkan ke cookie/array/stderr/tmp).
- Cold start pertama bisa lebih lambat.
