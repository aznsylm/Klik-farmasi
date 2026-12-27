---
trigger: always_on
description: Aturan konsistensi dual-theme Klik Farmasi agar class Bootstrap 5 (Medicio) dan Bootstrap 4.6 (AdminLTE Dashboard) tidak pernah bentrok.
---

# UI Dual-Theme Consistency — Klik Farmasi

Project ini memakai dua kerangka layout yang berbeda versi Bootstrap. Pastikan setiap view mematuhi konvensi layout-nya:

## 1. Halaman Publik, Auth & Preview → `layouts.medicio` (Bootstrap 5)
- Berlaku untuk: Beranda, Artikel, FAQ, Unduhan, Berita, Petunjuk, Tim, Pengingat, Preview Kelas (`/kelas-hipertensi`), `/login`, `/lengkapi-profil`.
- Gunakan `@push('head')` dan `@push('scripts')`.
- Gunakan utility Bootstrap 5 (`ms-*`, `me-*`, `ps-*`, `pe-*`, `fw-bold`, `form-select`, `btn-close`, `data-bs-dismiss`, `pagination::bootstrap-5`).

## 2. Dashboard Pasien, Admin & Super Admin → `layouts.pasien` / `layouts.admin` / `layouts.superadmin` (AdminLTE 3 + Bootstrap 4.6)
- Berlaku untuk semua route `/pasien/*`, `/admin/*`, dan `/superadmin/*`.
- Gunakan `@section('additional_css')` dan `@section('additional_scripts')` (jangan `@push('scripts')` karena tidak di-yield di layout AdminLTE).
- Gunakan utility Bootstrap 4 (`ml-*`, `mr-*`, `pl-*`, `pr-*`, `font-weight-bold`, `form-control`, `data-dismiss="alert"`, `pagination::bootstrap-4`).
- Nomor urut tabel ber-pagination wajib memakai `$items->firstItem() + $loop->index` (bukan `$loop->iteration`).

## 3. Blade & Print Safety
- Jangan menulis ekspresi PHP multi-baris yang mengandung koma di dalam direktif `@json(...)`. Siapkan variabel di blok `@php ... @endphp` lalu panggil `@json($var)`.
- Tabel pada halaman cetak/PDF wajib memakai `thead { display: table-header-group; }` dan `tr { page-break-inside: avoid; }`.
