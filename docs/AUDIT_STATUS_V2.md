# Audit & Status Pengembangan Klik Farmasi v2.0

**Tanggal Audit:** 22 Desember 2026  
**Ruang Lingkup:** Perbandingan v1 → v2, progres aktual fitur **Kelas Hipertensi & Sahabat Hipertensi**, Multi-Puskesmas, Google OAuth, Google Analytics 4, serta daftar lengkap gap & temuan teknis sebelum menyusun PRD v2.1+.

---

## 1. Ringkasan Eksekutif (Posisi Sistem Saat Ini)

| Modul v2.0 | Status | Estimasi Progres | Ringkasan |
|---|---|---:|---|
| **1. Kelas Hipertensi (Bln 1–6)** | Berjalan (Core MVP) | **85%** | Alur belajar bertahap, kunci server-side, 4 lencana, & wizard kuis 3 langkah sudah jalan. Kurang: CRUD kurikulum di Admin & media video/poster asli. |
| **2. Sahabat Hipertensi (Bln 6–12) & ESO** | Berjalan (Core MVP) | **90%** | Grafik TD + target `<140/90`, grafik ESO, form Bln 6–12, export `.CSV`, & laporan cetak sudah jalan. |
| **3. Multi-Puskesmas Dinamis** | Berjalan (Perlu bersih hardcode view lama) | **80%** | Tabel `puskesmas`, CRUD Super Admin, & backend sudah dinamis. Masih ada sisa hardcode `'godean_2'`/`'kalasan'` di 4 file view v1. |
| **4. Autentikasi Google OAuth & Portal Nakes** | Berjalan Penuh | **95%** | `/login` (Google), `/lengkapi-profil`, `/portal-nakes/login` aktif; `/register` & Kode Pendaftaran sudah dimatikan. Kurang: halaman `/privacy-policy` & `/terms` untuk production. |
| **5. Google Analytics 4 (Tracking + Footer)** | Siap Pakai (Menunggu Kredensial GA4) | **90%** | `gtag.js` & `GoogleAnalyticsService` (cache 24 jam + fallback) sudah terpasang; tinggal isi `GA_*` & JSON Service Account. |
| **6. Keamanan, Anti-Slop & Dual-Theme** | Berjalan | **85%** | Celah IDOR kritis sudah ditutup, `.agents/rules` & `skills` aktif. Masih ada beberapa file yatim v1 & `$request->all()` di 2 controller. |

---

## 2. Audit Detail Fitur Utama v2: Kelas Hipertensi & Sahabat Hipertensi

### A. Yang SUDAH Dibangun & Berfungsi
1. **Struktur Database & Model:**
   - Migrasi `2026_12_15_000003_create_kelas_hipertensi_and_eso_tables.php`:
     - `kelas_months` (6 bulan + soal kuis JSON)
     - `kelas_weeks` (14 periode/minggu: poster, artikel, QnA, video, jadwal, flag `is_warmup`)
     - `kelas_progress` (progres per langkah + pilihan tebakan `MITOS`/`FAKTA`)
     - `kelas_month_completions` (kelulusan bulan, skor 0–100, ringkasan TD & ESO)
     - `eso_records` (monitoring keluhan efek samping obat, checklist gejala JSON, keluhan lain, status konsumsi herbal)
     - Perluasan `catatan_tekanan_darah`: tambah `lokasi_ukur`, `periode`, dan `sumber` fleksibel (`kelas_hipertensi`, `sahabat_hipertensi`).
   - Seeder lengkap `database/seeders/KelasHipertensiSeeder.php` (6 Bulan / 14 Periode sesuai prototype).
2. **Akses & Tampilan Dual-Theme:**
   - **Guest (`/kelas-hipertensi`):** Halaman preview kurikulum 6 bulan memakai `layouts.medicio` (`pages/kelas-hipertensi-preview.blade.php`) + CTA **Masuk dengan Google**. Jika pasien yang sudah login membuka URL ini, otomatis dialihkan ke `/pasien/kelas-hipertensi`.
   - **Pasien (`/pasien/kelas-hipertensi` & `/pasien/sahabat-hipertensi`):** Menyatu di dalam Dashboard Pasien (`layouts.pasien` / AdminLTE 3 + Bootstrap 4.6) lengkap dengan menu sidebar.
3. **Logika Inti Kelas Hipertensi (`KelasHipertensiController`):**
   - **Pola Pemanasan Minggu ke-1:** 3 langkah ringan (Poster → Mitos/Fakta → Video, tanpa artikel panjang).
   - **Kunci Bertahap Server-Side:** Langkah terbuka berurutan → Minggu `N+1` terbuka setelah Minggu `N` 100% selesai → Kuis Pindah Bulan terbuka setelah seluruh minggu bulan tersebut 100% selesai → Bulan `M+1` terbuka setelah lulus Kuis Bulan `M`.
   - **Wizard Kuis 3 Langkah:** (1) 3 Soal Evaluasi, (2) Follow-Up TD + Tanggal + Lokasi Ukur (`Mandiri di Rumah` / `Puskesmas/Klinik` / `Apotek`), (3) Monitoring ESO (5 gejala + lainnya + konsumsi jamu/herbal Ya/Tidak).
   - **4 Lencana Keluarga:** *Pendamping Pemula*, *Ahli Mitos-Fakta*, *Sahabat Tensi*, *Keluarga Mandiri*.
4. **Sahabat Hipertensi (Bulan 6–12) & Export:**
   - Grafik Garis TD (Chart.js, 30 data terakhir + garis target `140` & `90 mmHg`).
   - Grafik Batang Kejadian ESO per Periode (`Bulan 1`–`Bulan 6` + `Bln 6–12`).
   - Form input berkala fase Bulan 6–12 (otomatis aktif jika lulus Bulan 6 atau pasien lama dengan riwayat TD).
   - **Unduh Excel (`.CSV`)** UTF-8 BOM & **Laporan Siap Cetak** (`pages/kelas-laporan-cetak.blade.php`).
5. **Monitoring di Panel Admin:**
   - Kartu **Progres Kelas Hipertensi & Monitoring ESO** sudah tampil di halaman Detail Pasien (`resources/views/admin/pasien/detail.blade.php`).

### B. Yang BELUM Ada / Gap Menuju PRD v2.1+
| # | Gap / Kekurangan | Dampak | Rekomendasi untuk PRD Berikutnya |
|---|---|---|---|
| 1 | **Belum ada CRUD Kurikulum Kelas di Admin/Super Admin** | Perubahan judul, poster, artikel, QnA, video, atau soal kuis masih harus lewat edit file Seeder. | Tambah menu **Kelola Kurikulum Kelas Hipertensi** (minimal di Super Admin) untuk edit materi tiap bulan/minggu. |
| 2 | **Video & Poster Masih Simulasi/Teks** | Langkah Video hanya menampilkan kotak banner statis (belum ada URL YouTube/MP4), dan Poster berupa kartu teks tanpa gambar/ilustrasi visual upload-an. | Tambah kolom `video_url` (embed YouTube/MP4) & dukungan upload gambar poster `.webp` per minggu. |
| 3 | **Belum Ada Rekap Agregat & Export Penelitian (Admin/Super Admin)** | Admin/Peneliti hanya bisa melihat progres & ESO per 1 pasien; belum bisa melihat rekap 1 puskesmas atau export Excel/CSV seluruh peserta untuk laporan penelitian/hibah. | Tambah halaman **Laporan Kelas & ESO** di Admin/Super Admin (filter puskesmas, persentase kelulusan Bulan 1–6, distribusi gejala ESO, tombol Export CSV agregat). |
| 4 | **Belum Ada Pengingat WA Khusus Kelas Hipertensi** | Cron WA saat ini hanya mengirim pengingat minum obat (`pengingat:kirim-obat`), belum mendorong peserta yang macet di minggu tertentu. | Tambah tombol *Kirim/Salin Pengingat WA Kelas* di detail pasien Admin (atau cron mingguan opsional). |
| 5 | **Filter Rentang Waktu di Grafik Sahabat Hipertensi** | Grafik TD di Sahabat Hipertensi saat ini memotong otomatis 30 catatan terakhir tanpa tombol pilih rentang (30 Hari / 3 Bulan / 1 Tahun). | Tambah selector rentang waktu grafik seperti standar data 1 tahun. |
| 6 | **Kuis Pindah Bulan Masih 1 Set Soal Sama untuk Bulan 1–6** | Di `KelasHipertensiSeeder`, ke-6 bulan memakai `$defaultQuiz` yang sama (3 pertanyaan generik). | Siapkan soal evaluasi spesifik sesuai tema masing-masing Bulan 1 s/d Bulan 6. |

---

## 3. Audit Teknis Seluruh Sistem (Temuan Sisa v1 & Anti-Slop)

### A. Sisa Hardcode Puskesmas (Melanggar Aturan Multi-Puskesmas Dinamis)
Meskipun backend (`User::isSuplemenMode()`, `User::puskesmasName()`, `PuskesmasController`) sudah dinamis, **4 file view v1** masih mengecek slug secara manual:

| File | Baris | Masalah |
|---|---|---|
| `resources/views/pasien/obat.blade.php` | 9, 15, 39, 74, 80, 138, 147, 166, 231, 234, 238 | **11 titik** masih mengecek `Auth::user()->puskesmas === 'godean_2'`. Jika Super Admin membuat puskesmas baru dengan mode `suplemen`, tampilan tetap menampilkan label "Obat". |
| `resources/views/pages/pengingat-medicio.blade.php` | 181, 221, 337 | Masih mengecek `auth()->user()->puskesmas === 'godean_2'` (harus diganti `auth()->user()->isSuplemenMode()`). |
| `resources/views/layouts/pasien.blade.php` | 319–340 | Modal profil pasien masih hardcode `if (puskesmas == 'kalasan'/'godean_2'/'umbulharjo')` (harus pakai `Auth::user()->puskesmasName()`). |
| `resources/views/admin/pasien/index.blade.php` | 13–19 | Header masih hardcode 3 puskesmas + **belum ada dropdown filter Puskesmas di UI** untuk Super Admin (padahal backend `AdminController::index` sudah mendukung parameter `?puskesmas=`). |

### B. Dead Code / File Yatim dari v1 (Belum Dihapus)
- `resources/views/auth/register.blade.php` *(route `/register` sudah dihapus)*
- `app/Http/Controllers/Admin/KodePendaftaranController.php` & `resources/views/admin/kode-pendaftaran/` *(fitur Kode Pendaftaran sudah dihilangkan)*
- `app/Http/Controllers/ProfileController.php` & `app/Http/Requests/ProfileUpdateRequest.php` *(route `/profile` sudah dihapus)*

### C. Kepatuhan Kode & UI Lainnya
1. **Mass Assignment (`$request->all()`):** Masih tersisa di `Admin/DownloadController.php` (baris 47, 75) dan `Admin/NewsController.php` (baris 32, 52) — perlu diganti `$validated`.
2. **Halaman Legal untuk Production Google OAuth:** Route & view `/privacy-policy` dan `/terms` belum dibuat (sekarang di Google Branding mengarah ke URL tersebut).
3. **Pencarian (Search) untuk Data Besar (150+ item):** Halaman publik (Artikel, FAQ, Unduhan, Berita) dan 5 tabel CRUD Konten Admin belum memiliki kotak pencarian.
4. **Nomor Urut Tabel Pagination Admin Lainnya:** `admin/articles/index.blade.php` sudah diperbaiki ke `$articles->firstItem() + $loop->index`; perlu dicek/diseragamkan pada `berita`, `faqs`, `downloads`, dan `testimonials`.

---

## 4. Rekomendasi Fokus PRD v2.1 (Urutan Prioritas)

Agar pengembangan v2 tetap terukur dan tidak melebar, berikut 3 blok utama yang paling ideal masuk ke **PRD v2.1**:

1. **Blok A — Pembersihan Fondasi v2 (Quick Win):**
   - Hilangkan seluruh sisa hardcode `godean_2`/`kalasan`/`umbulharjo` di 4 view lama + tambah filter dropdown Puskesmas di `admin/pasien/index` & `superadmin/admin` untuk Super Admin.
   - Hapus file yatim v1 (`register.blade.php`, `KodePendaftaranController`, `ProfileController`), ganti `$request->all()` di `DownloadController` & `NewsController`.
   - Buat halaman statis `/privacy-policy` & `/terms` (`layouts.medicio`) untuk kesiapan produksi Google OAuth.
2. **Blok B — Penyempurnaan Modul Kelas Hipertensi (Core v2):**
   - CRUD Kurikulum Kelas Hipertensi di Super Admin (termasuk URL Video YouTube/MP4 asli, upload gambar Poster, dan soal Kuis spesifik per Bulan 1–6).
   - Halaman **Rekap & Export Penelitian (Kelas + ESO)** untuk Admin Puskesmas & Super Admin (filter puskesmas, statistik kelulusan, distribusi keluhan ESO & herbal, Export CSV agregat).
   - Selector rentang waktu di Grafik Sahabat Hipertensi.
3. **Blok C — Pengalaman Pengguna Skala Besar:**
   - Kotak pencarian ringan pada konten publik & tabel admin konten + penyeragaman nomor urut pagination.
