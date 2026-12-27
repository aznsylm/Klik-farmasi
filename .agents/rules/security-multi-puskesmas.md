---
trigger: always_on
description: Aturan wajib keamanan, hak akses multi-role, dan arsitektur multi-puskesmas dinamis pada Klik Farmasi.
---

# Security & Multi-Puskesmas Guard — Klik Farmasi

## 1. Isolasi Hak Akses & Anti-IDOR
- **Admin Puskesmas** hanya boleh membaca/mengubah/menghapus data user dengan `role = 'pasien'` yang berasal dari puskesmasnya sendiri. Dilarang melakukan `User::findOrFail($id)` mentah di endpoint Admin.
- **Super Admin** memiliki akses lintas semua puskesmas (CRUD Puskesmas, CRUD Admin, serta monitoring Pasien & konten). Akun `superadmin` tidak boleh bisa diubah/dihapus/di-downgrade lewat form user biasa.
- **Pasien** hanya boleh mengakses/mengubah data miliknya sendiri (`auth()->id()`), dan wajib melewati middleware `profile.completed`.

## 2. Multi-Puskesmas Dinamis (Tanpa Hardcode)
- **Dilarang hardcode slug puskesmas** (seperti `=== 'godean_2'`, `'kalasan'`, `'umbulharjo'`) di controller, model, atau view.
- Gunakan tabel `puskesmas` (`Puskesmas::active()`) untuk dropdown pilihan puskesmas, dan gunakan `$user->isSuplemenMode()` (berbasis kolom `mode_pengingat`) untuk membedakan aturan obat vs suplemen.

## 3. Autentikasi & Validasi Input
- `/login` khusus **Pasien / Masyarakat (Google OAuth)** tanpa `/register` dan tanpa Kode Pendaftaran.
- `/portal-nakes/login` khusus **Admin & Super Admin (Email/WA + Password)** dengan rate limiting (`throttle`) dan menolak akun `pasien`.
- Setiap input nomor WhatsApp wajib dinormalisasi ke format `62xxx` **sebelum** validasi `unique:users,nomor_hp`.
- Setiap konten HTML rich-text yang ditampilkan dengan `{!! !!}` wajib disanitasi terlebih dahulu melalui `App\Support\HtmlSanitizer::clean()`.
- Untuk excerpt teks di kartu/daftar, selalu gunakan `{{ Str::words(strip_tags(...), ...) }}`, bukan `{!! Str::words(...) !!}`.
