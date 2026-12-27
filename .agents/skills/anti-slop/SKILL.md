---
name: anti-slop
description: >-
  Use this skill when auditing, reviewing, or cleaning up code and Blade UI in Klik Farmasi
  to eliminate AI slop, dead routes/views, generic styling, N+1 queries, or Bootstrap 4/5 mismatches.
---

# Anti-Slop Audit & Cleanup Procedure

Gunakan prosedur ini saat diminta membersihkan atau meninjau ulang kualitas kode & UI:

## Langkah Audit
1. **Cek File Berubah:** Jalankan `git status -s` dan `git diff --stat` untuk membatasi ruang lingkup audit.
2. **Audit Kode Backend:**
   - Cari `$request->all()` yang belum diganti `$validated`.
   - Cari `User::findOrFail(` di controller Admin yang belum memfilter `role = 'pasien'` & `puskesmas`.
   - Cari hardcode string `'godean_2'`, `'kalasan'`, atau `'umbulharjo'` di controller/view.
   - Cek loop query N+1 pada halaman `index()` yang seharusnya memakai `with()` / `withCount()` + `paginate()`.
3. **Audit Blade & UI:**
   - Pastikan view `layouts.medicio` hanya memakai class BS5 + `@push('head'|'scripts')`, dan view `layouts.pasien`/`admin`/`superadmin` hanya memakai class BS4 + `@section('additional_css'|'additional_scripts')`.
   - Pastikan tidak ada `{!! Str::words(...) !!}` tanpa `strip_tags` dan tidak ada `@json(...)` multi-baris dengan arrow function.
   - Pastikan tidak ada styling generik AI (warna ungu/neon di luar `#0b5e91` & `#baa971`, badge/kartu berlebihan, teks filler).
4. **Laporkan Temuan Ringkas:** Kelompokkan temuan berdasarkan prioritas (`Kritis`, `Tinggi`, `Sedang`) lengkap dengan tautan file dan baris sebelum melakukan perbaikan.
