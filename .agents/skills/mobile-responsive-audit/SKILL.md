---
name: mobile-responsive-audit
description: >-
  Use this skill when auditing or fixing mobile responsiveness (360px-430px viewports)
  across Medicio Bootstrap 5 pages and AdminLTE Bootstrap 4 dashboards in Klik Farmasi.
---

# Mobile Responsive Audit — Klik Farmasi

Gunakan checklist ini saat meninjau atau memperbaiki tampilan mobile (fokus 360px–430px):

## Langkah Audit
1. **Cek Overflow & Grid:**
   - Pastikan tidak ada elemen dengan `width` fixed > `320px` (mis. `style="width: 500px"` atau tabel tanpa `.table-responsive`).
   - Pastikan grid kartu memakai breakpoint mobile (`col-12` / `col-6` sesuai kebutuhan, bukan `col-md-*` tanpa fallback rapi).
2. **Cek Interaksi Sentuh & Form:**
   - Tombol aksi, opsi kuis PG, dan pilihan `Ya / Tidak / Tidak Yakin` harus memiliki area klik ≥44px dan tidak saling berdempetan.
   - Input form (Sistol, Diastol, No. WA, Tanggal) memakai tipe input yang tepat (`type="number"`, `type="tel"`, `type="date"`, `inputmode="numeric"`).
3. **Cek Media, Grafik & Modal:**
   - Video embed responsif 16:9 + ada tautan alternatif jika embed gagal dimuat di browser HP.
   - Modal tidak terpotong di layar pendek (`max-height: 65vh; overflow-y: auto`).
   - Grafik Chart.js tidak memadatkan label sumbu X (`maxTicksLimit` + `autoSkip: true`).
4. **Cek Dual-Theme Compatibility:**
   - Pastikan utility responsif sesuai versi Bootstrap layout-nya (`w-md-auto` / `ratio` di Medicio BS5 vs grid/utility BS4 di AdminLTE).
