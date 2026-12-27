---
trigger: always_on
description: Standar Anti-Slop untuk menjaga kualitas kode Laravel dan desain UI klinis Klik Farmasi agar bersih, spesifik, dan bebas pola generik AI.
---

# Anti-Slop Rule — Klik Farmasi

Terapkan standar ini di setiap pembuatan atau perubahan kode, UI, dan teks pada project Klik Farmasi:

## 1. Anti-Slop Kode (PHP / Laravel / JS)
- **Jangan buat kode mati:** Tidak boleh ada route test (`/test-*`), controller/view yatim yang tidak terpakai, atau import yang tidak dipakai.
- **Jangan duplikasi logic:** Gunakan helper/model method terpusat (mis. `User::isSuplemenMode()`, `HtmlSanitizer::clean()`, `findAuthorizedPasien()`).
- **Komentar hanya untuk "kenapa", bukan "apa":** Hindari komentar basa-basi seperti `// Get all users` di atas `User::all()`.
- **Hindari `$request->all()` untuk mass assignment:** Selalu pakai `$validated` atau `$request->only([...])`.
- **Cegah query N+1:** Gunakan `with()`, `withCount()`, dan `paginate()` langsung di database; jangan lakukan `->get()` lalu loop query tambahan.

## 2. Anti-Slop UI & Desain (Klinis & Ramah Keluarga/Lansia)
- **Wajib gunakan palet resmi Klik Farmasi (100% Solid, Tanpa Gradient):** Primary Medical Teal `#0F766E` (hover/gelap `#115E59`, tint `#F0FDFA`), Accent Warm Amber `#D97706` (hover `#B45309`, tint `#FFFBEB`), latar bersih `#F8FAFC` / `#FFFFFF`, teks utama `#0F172A`. **Dilarang** memakai `linear-gradient` maupun warna neon/ungu generik AI.
- **Hirarki bersih & tenang:** Hindari tumpukan badge, shadow berlebihan, animasi memantul yang mengganggu, atau kartu bertingkat tanpa tujuan jelas.
- **Bahasa Indonesia klinis yang hangat & mudah dipahami:** Hindari teks filler/marketing klise dan hindari narasi/teks berlebihan.
- **Ikon standar (Non-AI) & Tombol CRUD Icon-Only:**
  - **Dilarang memakai ikon/emoji bergaya AI** (`sparkles`, `magic/wand`, `stars`, `robot`, atau emoji `✨`/`🔓`/`✅` pada badge/tombol). Gunakan ikon umum standar dari Bootstrap Icons / Font Awesome (`plus`, `eye`, `edit`, `trash`, `heartbeat`, `pills`, `book`, `hospital`, `download`, `print`).
  - **Tombol CRUD (Tambah, Detail, Edit, Hapus) cukup ikon saja tanpa teks** agar tabel & toolbar rapi, wajib menyertakan atribut `title="..."` dan `aria-label="..."`.
- **Tahan uji data sedikit (0–3) maupun banyak (150+ / 1 tahun):** Selalu sediakan empty-state yang rapi, pagination `onEachSide(1)`, modal scrollable (`max-height: 60vh; overflow-y: auto`), dan grafik dengan `maxTicksLimit` adaptif.
