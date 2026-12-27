---
trigger: always_on
description: Standar wajib desain responsif mobile-first dan ramah lansia untuk seluruh halaman publik (Medicio BS5) dan dashboard (AdminLTE BS4) di Klik Farmasi.
---

# Mobile-First & Responsive UI Rule — Klik Farmasi

Mayoritas pasien, pendamping keluarga, dan kader mengakses Klik Farmasi dari **ponsel (360px–430px)**. Setiap pembuatan atau perubahan view Blade wajib memenuhi standar berikut:

## 1. Anti-Overflow & Ukuran Sentuh Ramah Lansia
- **Dilarang horizontal scroll tak disengaja** pada halaman (`max-width: 100%`, gambar `img-fluid`, teks panjang pakai `text-break` / `word-wrap: break-word`).
- **Target sentuh minimal `44px × 44px`** untuk tombol aksi utama, pilihan kuis/radio, dan item menu mobile.
- **Ukuran teks terbaca nyaman di HP:** teks isi minimal `14px–15px` (`0.9rem–0.95rem`), kontras tinggi terhadap latar.

## 2. Pola Layout Responsif (Desktop vs Mobile)
- **Tombol & Aksi Header:** Di layar `<768px`, gunakan flex-wrap + tombol full-width (`w-100 w-md-auto` di BS5 atau `btn-block` dalam kolom grid di BS4) agar tidak saling menumpuk.
- **Tabel Data:** Wajib dibungkus `.table-responsive` (atau ubah menjadi tampilan kartu ringkas di mobile untuk data pasien/riwayat TD & ESO).
- **Pagination:** Wajib `onEachSide(1)` agar nomor halaman tidak meluber di layar sempit.
- **Modal:** Wajib memiliki `.modal-body` scrollable (`max-height: 65vh; overflow-y: auto;`) agar tombol Simpan/Batal di footer modal selalu terjangkau di HP.
- **Media & Grafik:**
  - Video embed wajib rasio responsif (`ratio ratio-16x9` di BS5 / `embed-responsive embed-responsive-16by9` di BS4) + sediakan tautan cadangan di bawahnya.
  - Grafik Chart.js wajib berada di container dengan tinggi tetap (`height: 240px–280px; position: relative;`), `responsive: true`, `maintainAspectRatio: false`, dan `maxTicksLimit` adaptif (≤6 label di layar sempit).
- **Navigasi & Dropdown Mobile:** Submenu dropdown (Artikel, Tanya Jawab, Berita, Petunjuk, Tim, Kelas Hipertensi) wajib mudah dibuka/ditutup dengan satu sentuhan tanpa hover.
