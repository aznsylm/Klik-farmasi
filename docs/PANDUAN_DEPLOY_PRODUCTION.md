# Panduan Setup & Deploy Production — Klik Farmasi v2.1

Dokumen ini berisi daftar lengkap hal yang perlu disesuaikan saat memindahkan **Klik Farmasi** dari lingkungan lokal (Laragon) ke server hosting production.

---

## 1. Prasyarat Server Hosting

Pastikan server/cPanel memenuhi syarat berikut:
- **PHP:** 8.2 atau 8.3 (disarankan 8.3) dengan ekstensi aktif: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `gd`, `curl`, `bcmath`.
- **Database:** MySQL 8.0+ / MariaDB 10.6+.
- **SSL / HTTPS:** Wajib aktif (`https://domain-kamu.com`) — **Google OAuth tidak akan berjalan tanpa HTTPS**.
- **Document Root:** Arahkan domain ke folder **`/public`** (bukan root project).
  - *Catatan Shared Hosting/cPanel:* Jika domain utama terpaksa mengarah ke `public_html`, letakkan seluruh source Laravel di luar `public_html` (mis. `/home/user/klik-farmasi`), lalu salin isi folder `public/` ke `public_html/` dan sesuaikan path `vendor/autoload.php` & `bootstrap/app.php` di `public_html/index.php`.

---

## 2. Konfigurasi `.env` di Production

Salin `.env.example` menjadi `.env` di server hosting, lalu ubah nilai berikut (jangan salin mentah `.env` lokal):

```env
APP_NAME="Klik Farmasi"
APP_ENV=production
APP_KEY=base64:ISI_DENGAN_HASIL_KEY_GENERATE_ATAU_KEY_LAMA
APP_DEBUG=false
APP_URL=https://domain-kamu.com
APP_TIMEZONE=Asia/Jakarta

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_db_hosting
DB_USERNAME=user_db_hosting
DB_PASSWORD=password_db_hosting

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database

# Google OAuth (WAJIB HTTPS sesuai domain production)
GOOGLE_CLIENT_ID=isi_client_id_dari_google_cloud
GOOGLE_CLIENT_SECRET=isi_client_secret_dari_google_cloud
GOOGLE_REDIRECT_URI=https://domain-kamu.com/auth/google/callback

# Google Analytics 4 (Tracking gtag.js + Strip Statistik Footer)
GA4_MEASUREMENT_ID=G-SFJ5T3VTKS
GA4_PROPERTY_ID=558013408
GA4_CREDENTIALS_PATH=storage/app/klik-farmasi-4c16d61d3531.json
GA4_CACHE_HOURS=24

# Fonnte WhatsApp API (Opsional, bila fitur pengingat otomatis diaktifkan lagi nanti)
FONNTE_API_URL=https://api.fonnte.com/send
FONNTE_TOKEN=
```

> **Penting:**
> - Pastikan `APP_ENV=production` dan `APP_DEBUG=false` agar pesan error teknis tidak bocor ke publik.
> - Pastikan `APP_URL` dan `GOOGLE_REDIRECT_URI` memakai **`https://`** tanpa garis miring (`/`) di akhir `APP_URL`.

---

## 3. Penyesuaian Google Cloud Console (Login Google Pasien)

Buka [Google Cloud Console](https://console.cloud.google.com/) → **APIs & Services → Credentials → OAuth 2.0 Client ID**:

1. **Authorized JavaScript origins:** Tambahkan:
   ```text
   https://domain-kamu.com
   ```
2. **Authorized redirect URIs:** Tambahkan:
   ```text
   https://domain-kamu.com/auth/google/callback
   ```
3. **OAuth Consent Screen (Audience):**
   - Pastikan status sudah **In Production** (*Published*) agar semua akun Gmail masyarakat/pasien bisa langsung login tanpa harus didaftarkan ke *Test Users*.
   - Pastikan **App Domain** mencantumkan:
     - Home page: `https://domain-kamu.com`
     - Privacy policy: `https://domain-kamu.com/privacy-policy`
     - Terms of service: `https://domain-kamu.com/terms`

---

## 4. Penyesuaian Google Analytics 4 (Tracking & Statistik Footer)

1. Package `google/analytics-data` sudah terdaftar di `composer.json` (otomatis terinstal saat `composer install --no-dev`).
2. Unggah file kredensial Service Account secara manual (lewat File Manager / SFTP, **jangan** di-commit ke Git) ke:
   ```text
   storage/app/klik-farmasi-4c16d61d3531.json
   ```
3. Pastikan email Service Account **`klikfarmasi-ga4-reader@klik-farmasi.iam.gserviceaccount.com`** sudah ditambahkan sebagai **Viewer** di **Google Analytics → Admin → Property access management** (hapus centang *Notify new users by email* saat menambahkan).
4. Pastikan variabel `GA4_MEASUREMENT_ID=G-SFJ5T3VTKS`, `GA4_PROPERTY_ID=558013408`, dan `GA4_CREDENTIALS_PATH=storage/app/klik-farmasi-4c16d61d3531.json` sudah terisi di `.env` production, lalu jalankan `php artisan cache:clear`.
   - *Catatan:* Strip statistik di footer otomatis **tersembunyi** bila kredensial/akses GA4 belum aktif, dan otomatis **muncul dengan data asli** begitu koneksi GA4 berhasil.

---

## 5. Langkah Deploy & Migrasi di Server (SSH / Terminal cPanel)

### A. Tarik Kode & Instal Dependensi
```bash
git pull origin main
composer install --no-dev --optimize-autoloader
```

### B. Kunci Aplikasi & Migrasi Database
> **PERINGATAN KERAS:** Jika meng-upgrade database produksi yang sudah ada datanya, **JANGAN PERNAH** menjalankan `php artisan migrate:fresh` atau `migrate:refresh`. Selalu backup database (`.sql`) terlebih dahulu!
> **Catatan Database Baru Kosong:** Jika deploy ke database baru yang benar-benar kosong, **impor terlebih dahulu file dump SQL struktur/data dasar** (`klif1912_laravel.sql`) melalui phpMyAdmin sebelum menjalankan `php artisan migrate --force`, karena beberapa file migrasi lama v1 melakukan `ALTER TABLE` pada tabel dasar v1 (`articles`, `users`, dll.).

```bash
# Hanya jika APP_KEY di .env masih kosong:
php artisan key:generate

# Jalankan migrasi secara aman (non-destruktif):
php artisan migrate --force
```

### C. Seed Kurikulum Awal (Khusus Database Baru / Tabel Kurikulum Masih Kosong)
```bash
php artisan db:seed --class=KelasHipertensiSeeder --force
```
*(Jalankan **hanya** bila tabel `kelas_months` & `kelas_weeks` masih kosong.)*

### D. Storage Link & Hak Akses Folder
```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```
> *Jika `storage:link` diblokir di shared hosting tanpa `symlink()`*, buat symlink lewat cronjob sekali jalan atau minta support hosting menghubungkan `public/storage` → `storage/app/public`.

### E. Optimasi Cache Production
```bash
php artisan optimize:clear
php artisan optimize
```
*(Setiap kali mengubah `.env` di production, jalankan ulang `php artisan config:clear && php artisan optimize`.)*

---

## 6. Penyiapan Akun Staff & Data Awal Production

1. **Akun Super Admin:**
   - Jika database baru, buat Super Admin lewat:
     ```bash
     php artisan make:superadmin
     ```
     (atau pastikan akun Super Admin di database lama sudah memakai **password kuat**, bukan `password123`).
2. **Data Puskesmas & Admin Unit:**
   - Masuk melalui **`https://domain-kamu.com/portal-nakes/login`**.
   - Buka menu **Kelola Puskesmas** → pastikan nama puskesmas, mode pengingat (`Obat` / `Suplemen` / `Obat & Suplemen`), dan nomor WhatsApp konsultasi masing-masing puskesmas sudah benar & berstatus **Aktif**.
   - Buka menu **Data Staf** → buat akun **Admin Puskesmas** (sesuai unit) dan **Mahasiswa Peneliti** dengan password kuat.
3. **Unggah Poster Kurikulum Asli:**
   - Masuk ke menu **Kurikulum Kelas** → buka tiap bulan → klik Edit Minggu untuk mengunggah gambar poster potret desain asli (maks 4 MB, JPG/PNG/WEBP) dan sesuaikan urutan/komponen minggu melalui tombol ikon **Setting (roda gigi)**.

---

## 7. Checklist Verifikasi Pasca-Deploy

Setelah deploy selesai, uji cepat 7 hal berikut di browser (HP & laptop):

- [ ] **Halaman Publik (`/`):** Beranda, Artikel, Informasi (Tanya Jawab, Unduhan, Berita, Petunjuk, Tim), `/kelas-hipertensi`, `/privacy-policy`, `/terms` tampil tanpa error.
- [ ] **Login Google Pasien (`/login`):** Coba login pakai akun Gmail biasa → diarahkan ke `/lengkapi-profil` → isi Data Awal → otomatis masuk Kelas Hipertensi Bulan 1.
- [ ] **Portal Nakes (`/portal-nakes/login`):** Pastikan akun `pasien` ditolak, sedangkan Super Admin, Mahasiswa Peneliti, dan Admin Puskesmas bisa masuk normal.
- [ ] **Isolasi Multi-Puskesmas:** Admin Puskesmas hanya melihat pasien puskesmasnya sendiri.
- [ ] **Kelompok Pasien (RCT):** Pasien `Kontrol` tidak melihat menu Kelas Hipertensi dan diblokir bila membuka `/pasien/kelas-hipertensi`; filter **`Khusus Responden Riset`** di `Status Kelas & Ekspor` hanya mengekspor `Intervensi + Kontrol`.
- [ ] **Upload Gambar & PDF:** Coba unggah 1 poster di Kurikulum Kelas (pastikan tampil di `/pasien/kelas-hipertensi` dan bisa diperbesar) serta coba cetak **Rapor 12 Bulan** dan **Unduh PDF Tensi**.
- [ ] **Route Lama / Dev Tidak Aktif:** Pastikan `/register` dan `/dev-login` mengembalikan halaman **404**.
- [ ] **PWA & Offline Fallback:** Buka di Chrome Android / Safari iOS (wajib HTTPS) → pastikan ikon aplikasi (`public/assets/pwa/icon-192.png` / `icon-512.png`) muncul rapi, bisa *Add to Home Screen*, dan saat koneksi dimatikan tampil halaman `/offline.html`.
- [ ] **Performa PageSpeed & GTmetrix:** Pastikan `php artisan optimize` sudah dijalankan dan `public/.htaccess` ter-upload (Gzip `mod_deflate` + `Cache-Control: public, max-age=31536000, immutable` aktif), lalu uji ulang di [PageSpeed Insights](https://pagespeed.web.dev/) & [GTmetrix](https://gtmetrix.com/).
- [ ] **Google Analytics 4:** Cek **GA4 → Reports → Realtime** untuk memastikan kunjungan tercatat via `G-SFJ5T3VTKS`, dan pastikan strip statistik footer tampil dengan data asli setelah Service Account diberi akses Viewer + `php artisan cache:clear`.

---

## 8. Troubleshooting Umum di Hosting

| Masalah | Penyebab | Solusi |
|---|---|---|
| `redirect_uri_mismatch` saat Login Google | URL di `.env` tidak sama persis dengan Google Cloud Console | Samakan `GOOGLE_REDIRECT_URI` (HTTPS, tanpa typo) di `.env` dan Google Console, lalu jalankan `php artisan config:clear`. |
| Gambar poster/artikel pecah (404) | `public/storage` belum terhubung | Jalankan `php artisan storage:link` dan pastikan `APP_URL` sudah HTTPS domain asli. |
| Error `419 Page Expired` saat submit form | Cookie session bermasalah di HTTPS | Pastikan `APP_URL=https://...`, `SESSION_SECURE_COOKIE=true`, dan jalankan `php artisan config:clear`. |
| Error `Permission denied` di `storage/logs` | Izin folder kurang | Jalankan `chmod -R 775 storage bootstrap/cache`. |
