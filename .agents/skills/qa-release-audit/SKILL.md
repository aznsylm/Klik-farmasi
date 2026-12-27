---
name: qa-release-audit
description: >-
  Use this skill when performing a QA test pass, pre-deploy audit, or verifying multi-role access
  (Guest, Pasien Google OAuth, Admin Puskesmas, Super Admin) and database migration safety in Klik Farmasi.
---

# QA & Release Audit — Klik Farmasi

Gunakan checklist ini sebelum rilis atau setelah perubahan fitur besar:

## 1. Verifikasi Per Role
- **Guest:**
  - `/`, `/artikel/*`, `/tanya-jawab/*`, `/unduhan`, `/berita`, `/kelas-hipertensi` tampil normal tanpa error 500.
  - `/register` dan `/admin/kode-pendaftaran` tidak aktif (404).
  - `/login` hanya menampilkan Login Google; `/portal-nakes/login` menolak akun `pasien`.
- **Pasien (Google OAuth):**
  - User baru otomatis diarahkan ke `/lengkapi-profil` sebelum bisa membuka `/pasien/*`.
  - `/pasien/kelas-hipertensi`: aturan kunci bertahap (langkah → minggu → kuis bulan → bulan berikutnya) tervalidasi di backend.
  - `/pasien/sahabat-hipertensi`: grafik TD & ESO tampil rapi, form Bln 6–12 menyimpan data, unduh `.CSV` & Laporan Cetak bekerja.
- **Admin Puskesmas:**
  - Hanya melihat & mengubah pasien di puskesmasnya sendiri (akses ID pasien puskesmas lain/Admin/SuperAdmin ditolak 403/404).
- **Super Admin:**
  - CRUD Puskesmas (`/superadmin/puskesmas`), CRUD Admin, serta monitoring Pasien & konten lintas semua puskesmas berfungsi.

## 2. Verifikasi Keamanan & Migrasi
- Pastikan migrasi baru bersifat **non-destruktif** terhadap data lama di `klif1912_laravel` (tidak pernah memakai `migrate:fresh` di produksi).
- Cek tidak ada kredensial rahasia (`.env`, `storage/app/analytics/service-account.json`) yang masuk ke `git status`.
- Jalankan `php artisan optimize:clear` setelah perubahan route, config, atau view.
