# Product Requirements Document (PRD) — FINAL
## Klik Farmasi v2.1: Kelas Hipertensi Keluarga, Riset RCT, Multi-Puskesmas & Standar UI/UX Ramah Awam

| Metadata | Detail |
|---|---|
| **Produk** | Klik Farmasi — Platform Manajemen Hipertensi & Pemberdayaan Keluarga |
| **Pemilik Hak Cipta** | Kelompok Peneliti & Program Studi S1 Farmasi, Universitas Alma Ata |
| **Versi Dokumen** | **v2.1 (FINAL — Siap Implementasi)** |
| **Baseline** | `docs/AUDIT_STATUS_V2.md` + 12 Rekomendasi Pengembangan Klien (Puskesmas Kalasan / RCT) |
| **Standar Teknis** | `.agents/rules/anti-slop.md`, `security-multi-puskesmas.md`, `ui-dual-theme.md`, `mobile-responsive.md` |
| **Stack & Library** | Laravel 12, MySQL, Blade, Bootstrap 5 (`layouts.medicio`) & AdminLTE 3 / Bootstrap 4.6 (`layouts.pasien`/`admin`/`superadmin`), Chart.js 4, Laravel Socialite, Google Analytics 4 |

---

## 1. Tujuan & Prinsip Desain v2.1

### 1.1 Tujuan Pengembangan
Menyempurnakan Klik Farmasi v2.0 agar **siap digunakan untuk pelaksanaan penelitian RCT (Randomized Controlled Trial) dan layanan masyarakat nyata di berbagai Puskesmas** dengan efisiensi tinggi, keamanan data klinis ketat, dan tampilan super sederhana bagi pengguna awam/lansia.

### 1.2 Prinsip UI/UX Ramah Orang Awam & Mobile-First (`360px–430px`)
1. **Ringkas & Anti-Teks Berlebihan:** Setiap layar fokus pada **1 aksi utama**. Hindari paragraf panjang, jargon teknis, atau tumpukan kartu/badge yang membingungkan keluarga/lansia maupun admin puskesmas.
2. **Alur Lurus Tanpa Kebingungan:** Gunakan stepper langkah yang jelas, tombol besar (`min-height: 44px`), kontras tinggi pada palet resmi Klik Farmasi (**Navy `#0b5e91` / `#083d5e`**, **Gold `#baa971` / `#c4a459`**, latar `#f4f8fb` / `#ffffff`), dan bahasa Indonesia klinis yang hangat.
3. **Standar Ikon & Tombol CRUD Bersih (Anti-AI Icon):**
   - **Dilarang memakai ikon/emoji bergaya AI** (seperti `sparkles`, `magic/wand`, `stars`, `robot`, atau emoji `✨`/`🔓`/`✅` di label/tombol). Gunakan hanya ikon standar umum yang familiar dari Bootstrap Icons / Font Awesome (`plus`, `eye`, `edit/pen`, `trash`, `heartbeat`, `pills`, `book`, `hospital`, `download`, `print`).
   - **Tombol CRUD (Tambah, Detail, Edit, Hapus) cukup ikon saja tanpa teks** di tabel & toolbar agar tampilan ringkas dan rapi, wajib dilengkapi atribut `title="..."` dan `aria-label="..."` agar tetap mudah dipahami saat diarahkan kursor maupun oleh screen reader.
4. **Performa Ringan & Aman:** Tidak menambah framework JS berat yang tidak perlu; seluruh query daftar memakai `with()`/`withCount()`/`paginate()` langsung di database; tidak butuh WA API berbayar untuk kelas maupun server streaming video sendiri.
5. **Rebranding Hak Cipta Resmi:** Menghapus seluruh kredit `Developed by Aizan Syalim` / `Aizan` di 4 footer layout (`medicio`, `pasien`, `admin`, `superadmin`) dan menggantinya dengan:  
   **`© Klik Farmasi — Program Studi S1 Farmasi, Universitas Alma Ata`**.  
   *(Catatan: kartu profil di `tim-pengelola-medicio.blade.php` dicatat terpisah untuk disesuaikan oleh tim peneliti).*

---

## 2. Arsitektur 5 Role & Matriks Hak Akses

Urutan hierarki akses: **`Guest` → `Pasien` → `Admin Puskesmas` → `Mahasiswa (Peneliti)` → `Super Admin`**.

| Fitur / Modul | Guest | Pasien / Keluarga | Admin Puskesmas | Mahasiswa (Peneliti) | Super Admin |
|---|:---:|:---:|:---:|:---:|:---:|
| Beranda, Artikel, FAQ, Unduhan, Berita, Petunjuk, Tim | ✅ | ✅ | ✅ | ✅ | ✅ |
| Login Google (`/login`) + Onboarding (`/lengkapi-profil`) | ✅ | ✅ *(wajib 1x)* | ❌ | ❌ | ❌ |
| Portal Login Staf (`/portal-nakes/login`) | ✅ | ❌ | ✅ | ✅ | ✅ |
| Form Baseline & Monitoring Bulanan (TD, Obat, Herbal, ESO) | ❌ | ✅ *(milik sendiri)* | 👁️ *(puskesmas sendiri)* | 👁️ *(lintas puskesmas)* | 👁️ *(semua)* |
| Kelas Hipertensi (Bln 1–6) | 👁️ *(preview)* | ✅ *(kecuali `kontrol`)* | — | 👁️ *(pratinjau)* | 👁️ *(pratinjau)* |
| Rapor Pemantauan 12 Bulan + Cetak PDF Browser | ❌ | ✅ *(milik sendiri)* | 👁️ *(puskesmas sendiri)* | 👁️ *(lintas puskesmas)* | 👁️ *(semua)* |
| CRUD Pasien, Obat, TD, & Catatan Tindak Lanjut Apoteker (ESO) | ❌ | ❌ | ✅ *(puskesmas sendiri)* | ✅ *(lintas puskesmas)* | ✅ *(semua)* |
| CRUD Konten Publik (Artikel, Berita, FAQ, Unduhan, Testimoni) | ❌ | ❌ | ✅ | ✅ | ✅ |
| Daftar Status Peserta Kelas (untuk Pengingat WA Manual) | ❌ | ❌ | ✅ *(puskesmas sendiri)* | ✅ *(lintas puskesmas)* | ✅ *(semua)* |
| Atur `kode_peserta` & `kelompok_rct` (`intervensi`/`kontrol`/`umum`) | ❌ | ❌ | ✅ *(puskesmas sendiri)* | ✅ *(lintas puskesmas)* | ✅ *(semua)* |
| **CRUD Kurikulum Kelas Hipertensi** (Draf/Publish, Versi, Soal, KKM) | ❌ | ❌ | ❌ | ✅ | ✅ |
| **Ekspor CSV Longitudinal Penelitian** (Anonim via `kode_peserta`) | ❌ | ❌ | ✅ *(puskesmas sendiri)* | ✅ *(lintas puskesmas)* | ✅ *(semua)* |
| **CRUD Puskesmas** & **CRUD Akun Staf** (Admin & Mahasiswa) | ❌ | ❌ | ❌ | ❌ | ✅ |

---

## 3. Alur Pengguna per Perspektif (User Journeys)

### 3.1 Perspektif Guest (Masyarakat Umum)
1. Membuka Beranda → navigasi atas ringkas dengan **dropdown** pada: *Artikel*, *Tanya Jawab*, *Berita*, *Petunjuk*, *Tim*, dan *Kelas Hipertensi* (mudah dibuka dengan 1 sentuhan di HP).
2. Mengklik **Masuk** (`/login`) → 1 tombol **Masuk dengan Google** (tanpa `/register`, tanpa Kode Pendaftaran).
3. Halaman legal `/privacy-policy` dan `/terms` tersedia di footer (memenuhi syarat Google OAuth production).

### 3.2 Perspektif Pasien / Pendamping Keluarga (Mobile-First)
1. **Onboarding 1x (`/lengkapi-profil`):** Isi Nama, No. WA (`62xxx`), Usia, Jenis Kelamin, dan pilih Puskesmas (dinamis dari tabel `puskesmas`, atau *Umum / Mandiri*). Sistem otomatis membuat `kode_peserta` unik (mis. `KF-0001`) dan `kelompok_rct = 'umum'`.
2. **Disclaimer Klinis:** Banner ringkas & jelas di Dashboard/Monitoring: *"Klik Farmasi bukan layanan gawat darurat. Jika tekanan darah ≥180/120 mmHg atau muncul keluhan berat, segera ke IGD / hubungi tim kesehatan via WA."*
3. **Jika `kelompok_rct === 'kontrol'`:** Menu Kelas Hipertensi tampil terkunci sopan (*"Anda terdaftar dalam kelompok pemantauan rutin"*). Pasien tetap mengakses Pengingat Obat, Monitoring Bulanan, dan Rapor 12 Bulan.
4. **Jika `kelompok_rct` = `intervensi` atau `umum` — Alur Kelas & Monitoring Terpadu:**
   - **Langkah 0 — Form Baseline Wajib:** Sebelum membuka Minggu ke-1, pasien diarahkan mengisi **Monitoring Baseline** (TD, tanggal ukur, sumber ukur, obat antihipertensi, herbal/jamu, dugaan ESO). Jika data belum ada, pasien tidak dipaksa mengarang — ada info bantuan tim peneliti.
   - **Kelas Hipertensi (Bulan 1–6):**
     - Materi dikunci berurutan. Tombol *"Selesai"* baru aktif setelah materi dibuka/dibaca (artikel: setelah mencapai bagian bawah / klik baca tuntas; poster & mitos-fakta: konfirmasi setelah konten dibuka; video: embed 16:9 + **tautan alternatif** + konfirmasi isi video).
     - Setelah seluruh minggu di bulan tersebut 100% selesai → terbuka **Evaluasi Pindah Bulan** (3–5 soal PG).
     - **Aturan Kelulusan Fleksibel:** Menggunakan `passing_score` per bulan (default **`0`** = asal selesai langsung terbuka; dapat diatur oleh Super Admin/Mahasiswa mis. `60` atau `70`). Peserta mendapat umpan balik & boleh mengulang; sistem menyimpan **skor percobaan pertama**, **skor terbaik/terakhir**, **jumlah pengulangan**, dan **tanggal selesai**.
     - Setelah selesai Bulan 1 (4 minggu pertama) → isi **Monitoring Akhir Bulan 1**. Mulai Bulan 2 s/d Bulan 12 cukup 1x setiap akhir periode/bulan (Baseline tidak diulang).
5. **1 Formulir Monitoring Bulanan Berulang (Baseline → Bulan 12):**
   - Menggabungkan: **Periode** (`Baseline`, `Bulan 1`..`Bulan 12`), **Tanggal Pemeriksaan** (terpisah dari *Tanggal Input*), **Sumber Pengukuran** (`Mandiri di Rumah`, `Resmi Puskesmas/Klinik`, `Apotek`), **TD Sistolik/Diastolik (mmHg)**, **Obat yang Digunakan & Perubahan Terapi**, **Herbal/Jamu** (`Ya / Tidak / Tidak Yakin` — jika `Ya`: nama/jenis, jumlah/dosis, frekuensi, cara pengolahan, tujuan), dan **Dugaan ESO** (`Ada / Tidak Ada / Tidak Yakin` — jika `Ada`: checklist keluhan + lainnya, waktu muncul, obat/herbal terduga).
   - **Status Periode:** Periode yang belum diisi tampil berlabel **`Belum diisi`** (berbeda tegas dari `Tidak ada keluhan`, tidak pernah diisi angka `0`).
6. **Rapor Pemantauan Kesehatan 12 Bulan (`/pasien/rapor` — menggantikan/menyempurnakan Sahabat Hipertensi):**
   - **1 Riwayat Kumulatif Utuh** (menggabungkan Bulan 1–6 & 7–12 dalam 1 penyimpanan & 1 tampilan).
   - Filter tampilan periode: **`Semua (Baseline–Bln 12)`** | **`Bulan 1–6`** | **`Bulan 7–12`** *(filter hanya mengubah tampilan, tidak menghapus data)*.
   - **Isi Rapor:** Kode Peserta, rentang tanggal, **Grafik Garis TD Sistolik/Diastolik** (titik awal = Baseline, garis target `140/90`), **Tabel Informasi Obat, Herbal/Jamu, Dugaan ESO & Tindak Lanjut Apoteker** *(tidak lagi memakai grafik batang ESO)*.
   - Tombol **Cetak / Simpan PDF via Browser** (`window.print()`) dengan tampilan print yang bersih.

### 3.3 Perspektif Admin Puskesmas (Apoteker / Nakes)
- Login di `/portal-nakes/login` → terisolasi ketat pada `puskesmas_id` miliknya.
- Melihat **Daftar Status Peserta Kelas** (Nama, Kode Peserta, Kelompok RCT, Tahap Aktif, Status `Belum Mulai / Dalam Proses / Selesai`, Tanggal Aktivitas Terakhir) + tombol buka WA manual.
- Mengisi **Catatan Tindak Lanjut Apoteker** pada setiap laporan **Dugaan ESO** pasien di puskesmasnya.
- Mengedit `kode_peserta` & `kelompok_rct` pasien di puskesmasnya.
- Mengunduh **Ekspor CSV Longitudinal** khusus pasien puskesmasnya (berbasis `kode_peserta`).
- Mengelola konten publik (Artikel, Berita, FAQ, Unduhan, Testimoni) + data pasien/obat/TD.

### 3.4 Perspektif Mahasiswa (Peneliti)
- Login di `/portal-nakes/login` (menggunakan `layouts.admin` dengan menu khusus Peneliti).
- Memiliki seluruh akses Admin **lintas semua puskesmas** (dengan filter dropdown per puskesmas & per `kelompok_rct`).
- **Daftar Status Peserta Kelas** lengkap lintas puskesmas untuk menghubungi peserta secara manual via WA sesuai jadwal intervensi seragam.
- **CRUD Kurikulum Kelas Hipertensi:** Tambah/edit/urutkan materi tiap tahap (Poster gambar/teks, Artikel, Mitos-Fakta, Judul + Deskripsi + Tautan Embed Video + Tautan Alternatif, Soal & Kunci Evaluasi, `passing_score`), status **`Draf` / `Publikasi`**, serta **catatan versi & tanggal publikasi** otomatis.
- **Ekspor Data Penelitian (2 File CSV Siap Excel/SPSS):**
  1. `Longitudinal_Monitoring_TD_ESO.csv` — 1 baris per `kode_peserta` per periode (`kode_peserta`, `kelompok_rct`, `puskesmas`, `periode`, `tanggal_pemeriksaan`, `tanggal_input`, `sumber_td`, `sistol`, `diastol`, `obat_digunakan`, `perubahan_terapi`, `status_herbal`, `detail_herbal`, `status_eso`, `gejala_eso`, `waktu_muncul_eso`, `diduga_terkait`, `tindak_lanjut_apoteker`, `status_kelas`).
  2. `Progres_Evaluasi_Kelas.csv` — 1 baris per `kode_peserta` per bulan (`kode_peserta`, `kelompok_rct`, `bulan`, `status`, `tanggal_selesai`, `skor_percobaan_pertama`, `skor_terakhir`, `jumlah_pengulangan`).
- **Tidak bisa** mengakses CRUD Puskesmas & CRUD Akun Staf.

### 3.5 Perspektif Super Admin
- Memiliki **seluruh akses Mahasiswa & Admin** lintas semua puskesmas.
- **Khusus Super Admin:** CRUD Puskesmas (termasuk `mode_pengingat` & salin link QR `/login?puskesmas={slug}`) dan CRUD Akun Staf (**Admin Puskesmas** & **Mahasiswa Peneliti**).

---

## 4. Pembaruan Skema Database (Non-Destruktif)

Seluruh perubahan bersifat `ALTER` / `CREATE` baru agar data lama di `klif1912_laravel` **100% aman**:

| Tabel | Perubahan | Kolom Kunci |
|---|---|---|
| `users` | Alter | Tambah `kode_peserta` (`string(30) unique nullable`), `kelompok_rct` (`enum('umum','intervensi','kontrol') default 'umum'`), perluas `role` mendukung `'mahasiswa'`. Auto-backfill `kode_peserta` untuk pasien lama. |
| `kelas_months` | Alter | Tambah `passing_score` (`unsignedTinyInteger default 0`), `status` (`enum('draft','published') default 'published'`), `version_label` (`string(30) default 'v1.0'`), `published_at` (`timestamp nullable`). |
| `kelas_weeks` | Alter | Tambah `status` (`enum('draft','published') default 'published'`), `version_label` (`string(30) default 'v1.0'`), `published_at` (`timestamp nullable`). Kolom `video` JSON mendukung `title`, `description`, `embed_url`, `fallback_url`, `duration`, `check_question`. |
| `kelas_month_completions` | Alter | Tambah `first_attempt_score` (`unsignedTinyInteger nullable`), `attempt_count` (`unsignedSmallInteger default 1`), `passed` (`boolean default true`). |
| `monitoring_bulanan` *(atau penyatuan `catatan_tekanan_darah` + `eso_records`)* | Baru (Terpadu) | `id`, `user_id`, `periode` (`baseline`, `bulan_1`..`bulan_12`), `tanggal_pemeriksaan` (`date`), `tanggal_input` (`timestamp`), `sumber_pengukuran` (`mandiri`/`puskesmas`/`apotek`), `sistol`, `diastol`, `obat_digunakan` (`text`), `perubahan_terapi` (`text`), `herbal_status` (`ya`/`tidak`/`tidak_yakin`), `herbal_detail` (`json`: nama, dosis, frekuensi, pengolahan, tujuan), `eso_status` (`ada`/`tidak_ada`/`tidak_yakin`), `eso_symptoms` (`json`), `eso_other`, `eso_onset` (`string`), `eso_suspected_agent` (`string`), `tindak_lanjut_apoteker` (`text`), `tindak_lanjut_by` (`user_id nullable`), `tindak_lanjut_at` (`timestamp nullable`). *Sinkron otomatis ke `catatan_tekanan_darah` agar grafik & statistik lama tetap utuh!* |
| `clinical_audit_logs` | Baru | `id`, `actor_id`, `subject_user_id`, `action`, `model_type`, `model_id`, `changes` (`json`), `created_at` — mencatat perubahan data klinis oleh staf (Poin #12 Klien). |

---

## 5. Rencana Tahapan Implementasi Terukur (v2.1)

| Fase | Fokus Pekerjaan | Output yang Langsung Bisa Diuji |
|---|---|---|
| **Fase A** | **Pembersihan Fondasi v2, Rebranding & Legal** | Hapus kredit `Aizan` di 4 footer layout → ganti hak cipta UAA; bersihkan seluruh hardcode `godean_2`/`kalasan`/`umbulharjo` di 4 view lama; hapus file yatim v1 (`register.blade.php`, `KodePendaftaranController`, `ProfileController`); ganti `$request->all()` di `DownloadController` & `NewsController`; tambah filter Puskesmas di `admin/pasien`; buat `/privacy-policy` & `/terms`; tambah dropdown menu **Berita, Petunjuk, Tim**. |
| **Fase B** | **Role Mahasiswa, RCT (`kode_peserta`, `kelompok_rct`) & Migrasi Monitoring Terpadu** | Migrasi DB non-destruktif (`users`, `kelas_*`, `monitoring_bulanan`, `clinical_audit_logs`); tambah role `mahasiswa` di Super Admin & `Portal Nakes`; kunci Kelas untuk kelompok `kontrol`; auto-generate & edit `kode_peserta`. |
| **Fase C** | **Baseline Wajib, 1 Form Monitoring Bulanan & Rapor Kumulatif 12 Bulan** | Pop-up/halaman Baseline sebelum Minggu 1; 1 formulir berulang (TD, tanggal ukur vs input, sumber, obat, herbal 3-opsi + detail, dugaan ESO 3-opsi + onset/terduga); Rapor Kumulatif 12 Bulan (Grafik TD + **Tabel Informasi** Obat/Herbal/ESO/Tindak Lanjut, filter `Semua / Bln 1–6 / Bln 7–12`, Cetak PDF browser, status `Belum diisi` ≠ `Tidak ada keluhan`, disclaimer non-IGD). |
| **Fase D** | **Validasi Materi, Evaluasi Fleksibel & CRUD Kurikulum Ber-Versi** | Kunci tombol selesai sampai materi dibuka/dibaca + video embed 16:9 & tautan alternatif; simpan `first_attempt_score` & `attempt_count` + `passing_score` (default `0`); halaman CRUD Kurikulum Kelas (draf/publish, urutan, versi, soal & kunci) untuk Super Admin & Mahasiswa. |
| **Fase E** | **Dashboard Riset (Daftar Status WA Manual, Tindak Lanjut Apoteker, CSV SPSS) & QA Mobile** | Halaman **Daftar Status Peserta Kelas** (`belum mulai`/`dalam proses`/`selesai` + aktivitas terakhir); form **Tindak Lanjut Apoteker** pada Dugaan ESO + `clinical_audit_logs`; **2 Ekspor CSV Longitudinal Penelitian** (anonim pakai `kode_peserta`); kotak search di konten publik/admin; serta audit akhir mobile `360px–430px` di semua 5 role. |

---

## 6. Kriteria Penerimaan Akhir (QA Sign-Off)
- [ ] Tidak ada lagi tulisan `Developed by Aizan` di seluruh footer; atribusi resmi Universitas Alma Ata tampil rapi.
- [ ] Tidak ada lagi hardcode `godean_2`/`kalasan`/`umbulharjo` di view maupun controller.
- [ ] 5 Role (`Guest`, `Pasien`, `Admin`, `Mahasiswa`, `Super Admin`) teruji: akses lintas puskesmas Admin ditolak; Mahasiswa tidak bisa hapus Puskesmas/Admin; pasien `kontrol` tidak bisa membuka Kelas Hipertensi.
- [ ] Pasien wajib isi **Baseline** sebelum mulai Minggu 1; periode belum diisi berlabel *Belum diisi* (bukan `0`).
- [ ] Herbal & Dugaan ESO tampil sebagai **Tabel Informasi** (3 opsi `Ya/Tidak/Tidak Yakin` & `Ada/Tidak Ada/Tidak Yakin`), bukan grafik batang, lengkap dengan tindak lanjut apoteker.
- [ ] Rapor 12 Bulan menggabungkan Bln 1–6 & 7–12 dengan filter periode dan rapi saat dicetak ke PDF via browser.
- [ ] Ekspor CSV Penelitian menggunakan `kode_peserta` (tanpa identitas langsung) dan rapi dibuka di Excel/SPSS.
- [ ] Seluruh halaman utama lolos uji responsif mobile (`360px–430px`) tanpa horizontal overflow.
- [ ] Tidak ada ikon/emoji bergaya AI (`sparkles`, `stars`, `✨`, dll.), dan tombol CRUD (Tambah, Detail, Edit, Hapus) tampil bersih menggunakan ikon saja + `title` & `aria-label`.


---

## 11. Catatan Audit QA & Backlog Perbaikan (v2.1.1)

Bagian ini menampung seluruh temuan bug, celah logika, dan validasi form hasil pengujian menyeluruh sebelum dieksekusi sekaligus dalam 1 batch perbaikan.

### 11.1. Audit Fitur `mode_pengingat` (Multi-POV)

| POV / Peran | Kondisi Saat Ini | Temuan / Celah | Rencana Perbaikan |
| :--- | :--- | :--- | :--- |
| **Super Admin** (`PuskesmasController` & `superadmin/puskesmas/index.blade.php`) | Bisa memilih 3 opsi: `obat`, `suplemen`, `keduanya`, dan mengisi `nomor_wa_konsultasi` serta toggle `Aktif`. | 1. Mode **`keduanya`** belum punya cabang logika khusus di model/controller/view (masih diperlakukan sama persis seperti `obat`).<br>2. Bug **toggle `Aktif`** pada Modal Edit: `$request->boolean('is_active', true)` memakai default `true` sehingga menonaktifkan switch lewat modal Edit tidak tersimpan.<br>3. `nomor_wa_konsultasi` yang diinput Super Admin **belum ditampilkan** di halaman Konsultasi Pasien (`pasien/konsultasi.blade.php` masih hardcode 5 kontak statis). | 1. Putuskan & selaraskan mode `keduanya` (tampilkan input Obat + Suplemen opsional minimal 1 terisi) ATAU sederhanakan jadi 2 mode (`obat` & `suplemen`).<br>2. Ubah ke `$request->boolean('is_active')` (default `false` bila checkbox tidak dikirim).<br>3. Tampilkan kartu kontak WA Puskesmas pasien secara dinamis dari `puskesmas->nomor_wa_konsultasi` di `pasien/konsultasi.blade.php`. |
| **Admin Puskesmas & Mahasiswa Peneliti** (`DetailObatController`, `admin/pasien/detail.blade.php`) | Menambah/mengedit obat/suplemen pasien dengan syarat berbeda berdasarkan `isSuplemenMode()`. | 1. **BUG KRITIS di `DetailObatController::update()` baris 96:** variabel `$user->puskesmas` tidak terdefinisi (`Undefined variable $user`) sehingga edit obat/suplemen dari Admin akan error `500`!<br>2. Jika puskesmas memakai mode `keduanya`, form & validasi Admin belum mendukung pengisian keduanya secara fleksibel. | 1. Ganti `$user->puskesmas` dengan `$obat->pengingatObat?->user?->puskesmas`.<br>2. Sesuaikan validasi `DetailObatController::store()` & `update()` mengikuti keputusan mode `keduanya`. |
| **Pasien** (`PengingatObatController`, `pages/pengingat-medicio.blade.php`, `pasien/obat.blade.php`, `layouts/pasien.blade.php`) | Label UI dan validasi wajib `namaObat` vs `suplemen` menyesuaikan `isSuplemenMode()`. | 1. Untuk mode `obat` dan `suplemen` sudah konsisten, tetapi pada mode `keduanya` pasien tidak melihat label & validasi gabungan (tetap dianggap mode `obat`).<br>2. Di `pasien/konsultasi.blade.php` masih ada card `bg-gradient-success` dan belum menampilkan WA Puskesmas milik pasien. | 1. Selaraskan `PengingatObatController::store()`, `pengingat-medicio.blade.php`, dan `pasien/obat.blade.php` dengan mode `keduanya` (atau 2 mode).<br>2. Ganti `bg-gradient-success` ke solid `#0F766E` & tampilkan WA konsultasi Puskesmas pasien. |
| **WA Scheduler** (`KirimPengingatObatCommand`) | Mengirim pesan WA 10 menit sebelum jadwal dengan memanggil `buatPesanPengingatObat($obat->nama_obat, $obat->waktu_minum, $obat->suplemen)`. | Command sudah meneruskan `nama_obat` dan `suplemen` ke service WA, namun perlu memastikan log/pesan tidak menampilkan teks kosong (`-` atau `null`) bila pasien mode `suplemen` hanya mengisi kolom `suplemen`. | Pastikan fallback nama item di log & pesan WA menggunakan `$obat->nama_obat ?: $obat->suplemen`. |

---

### 11.2. Audit Validasi Form yang Belum Ketat (Seluruh Sistem)

| Form / Modul | File Terkait | Temuan Validasi Lemah | Rencana Perbaikan |
| :--- | :--- | :--- | :--- |
| **Tambah & Edit Puskesmas** | `SuperAdmin/PuskesmasController.php`, `superadmin/puskesmas/index.blade.php` | - `nomor_wa_konsultasi` di HTML `type="text"` (bisa ketik huruf), di backend hanya `nullable\|string\|max:25` lalu huruf dibuang diam-diam jadi `null` tanpa pesan error.<br>- `name` belum ada `min:3` & `trim`.<br>- `is_active` pada Edit gagal jadi `false` karena default `true`. | - HTML: `type="tel" inputmode="numeric" pattern="[0-9+]*" maxlength="15"` + filter angka JS.<br>- Backend: trim & validasi format WA (`regex:/^(0\|62\|\+62)?8[0-9]{7,13}$/`) sebelum normalisasi `62xxx`.<br>- `name`: `required\|string\|min:3\|max:120`. |
| **Tambah & Edit Admin / Mahasiswa / Pasien (Super Admin)** | `SuperAdminController.php`, `components/superadmin/modal-tambah-user.blade.php` | - `nomor_hp` hanya `required\|string\|max:15\|unique:users,nomor_hp` → **bisa diisi huruf**, dan **belum dinormalisasi `62xxx` sebelum cek `unique`** (melanggar aturan normalisasi WA!).<br>- Untuk role `mahasiswa`, kolom `puskesmas` masih `required` padahal mahasiswa peneliti bersifat lintas semua puskesmas. | - Normalisasi `nomor_hp` ke `62xxx` + validasi `regex:/^62[0-9]{8,13}$/` sebelum `unique` di `storeUser()` & `updateUser()`.<br>- Jadikan `puskesmas` opsional (`nullable`) saat `role === 'mahasiswa'`.<br>- HTML `nomor_hp`: `type="tel" inputmode="numeric"`. |
| **Tambah & Edit Pasien (Admin)** | `AdminController.php`, `admin/pasien/index.blade.php` | - Di `addPasien()` normalisasi `62` dilakukan **setelah** validasi `unique`, dan `nomor_hp` di form modal perlu dicek `type="tel" inputmode="numeric"` agar tidak bisa input huruf. | - Pindahkan normalisasi `62xxx` **sebelum** `$request->validate()` di `addPasien()` dan pastikan validasi regex angka ketat. |
| **Input Tekanan Darah** | `TekananDarahController.php`, `PengingatObatController.php`, `MonitoringBulananController.php` | - Rentang validasi tidak seragam: `TekananDarahController` & `PengingatObatController` pakai `sistol: 50–250, diastol: 50–150`, sedangkan `MonitoringBulananController` & `KelasHipertensiController` pakai `sistol: 70–260, diastol: 40–160`.<br>- Belum ada validasi klinis bahwa **`sistol > diastol`** (user masih bisa input Sistol 80 / Diastol 120!). | - Seragamkan batas klinis (`sistol: 60–260`, `diastol: 40–160`) + tambahkan aturan **`sistol` harus lebih besar dari `diastol`** (`gt:diastol`) di semua endpoint TD. |
| **Detail Obat / Suplemen** | `DetailObatController.php` | - `waktu_minum` hanya `'required'` tanpa validasi format jam (`date_format:H:i` atau `H:i:s`).<br>- Bug `$user->puskesmas` undefined di `update()`. | - Validasi `waktu_minum` dengan format jam yang benar & perbaiki bug `$user`. |
| **Monitoring Bulanan Pasien** | `MonitoringBulananController.php` | - `tanggal_pemeriksaan` belum dibatasi `before_or_equal:today` (pasien bisa tidak sengaja memilih tanggal masa depan).<br>- Jika `sistol` diisi, `diastol` harus wajib diisi juga (dan sebaliknya), serta `sistol > diastol`. | - Tambahkan `before_or_equal:today`, `required_with:diastol` / `required_with:sistol`, dan `gt:diastol`. |
| **Lengkapi Profil Pasien** | `OnboardingController.php`, `auth/lengkapi-profil.blade.php` | - Backend sudah kuat (normalisasi `62xxx` sebelum `unique` + regex), namun di HTML `<input type="tel">` belum diberi `inputmode="numeric"` & filter angka ringan agar tidak bisa ketik huruf. | - Tambahkan `inputmode="numeric"` + filter karakter non-angka ringan di sisi klien. |


---

### 11.3. Audit Standardisasi Tombol Aksi Tabel (Seluruh Role)

**Masalah yang ditemukan:**
- Pada banyak tabel masih dipakai `.btn-group` yang menempelkan tombol tanpa jarak, dan ketika `<form class="d-inline">` diletakkan di dalam `.btn-group`, tinggi tombol Hapus (`btn-danger`) menjadi **tidak sejajar / belang** dibanding tombol Detail/Edit di sebelahnya.
- Ukuran tombol tidak seragam (`btn-sm` terlalu besar vs `btn-xs` yang rapi).

**Standar Acuan (seperti `/superadmin/puskesmas`):**
- **Dilarang** membungkus tombol aksi tabel dengan `.btn-group`.
- Gunakan wrapper fleksibel rapi dengan jarak seragam (mis. `d-inline-flex align-items-center` + jarak `gap`/margin `mr-1` antar tombol) dan ukuran seragam **`btn-xs`** (atau class utility `.btn-aksi` seragam `width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px;` agar kotak presisi & tinggi 100% sama baik `<a href>`, `<button>`, maupun `<form><button>`).
- Wajib ikon saja tanpa teks + atribut `title="..."` dan `aria-label="..."`.

**Daftar Lengkap 14 File yang Wajib Diseragamkan:**

| Role / Akses | File View | Kondisi Saat Ini | Perbaikan |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `resources/views/superadmin/admin.blade.php` | Masih pakai `.btn-group` + `btn-sm` (menempel & tinggi tidak sejajar). | Hapus `.btn-group`, ubah ke tombol aksi seragam `btn-xs` berjarak rapi. |
| **Super Admin** | `resources/views/superadmin/pasien.blade.php` | Masih pakai `.btn-group` + `btn-sm` (menempel & tinggi tidak sejajar). | Hapus `.btn-group`, ubah ke tombol aksi seragam `btn-xs` berjarak rapi. |
| **Super Admin** | `resources/views/superadmin/puskesmas/index.blade.php` | **Sudah jadi acuan terbaik (`btn-xs` terpisah)** — tinggal samakan presisi lebar/tinggi kotak via `.btn-aksi`. | Pertahankan pola & samakan dimensi kotak presisi. |
| **Admin / Mahasiswa / Super Admin** | `resources/views/admin/pasien/index.blade.php` | Masih pakai `.btn-group` + `btn-sm`. | Hapus `.btn-group`, ubah ke `btn-xs` terpisah rapi. |
| **Admin / Mahasiswa / Super Admin** | `resources/views/admin/pasien/detail.blade.php` | Tabel Obat & tombol aksi header kartu masih pakai `.btn-group` + `btn-sm` (9 tombol). | Seragamkan seluruh tombol aksi baris tabel & card-tools ke pola `btn-xs` berjarak rapi. |
| **Admin / Mahasiswa / Super Admin** | `resources/views/admin/riset/status-kelas.blade.php` | Tombol Detail & WhatsApp pakai `btn-sm` (belum seragam `btn-xs`). | Ubah ke tombol aksi `btn-xs` terpisah rapi. |
| **Mahasiswa / Super Admin** | `resources/views/admin/kurikulum/index.blade.php` | Tombol Kelola Minggu, Edit Bulan, & Toggle Status pakai `btn-sm`. | Ubah ke tombol aksi `btn-xs` terpisah rapi. |
| **Mahasiswa / Super Admin** | `resources/views/admin/kurikulum/weeks.blade.php` | Tombol Edit & Hapus Minggu pakai `btn-sm`. | Ubah ke tombol aksi `btn-xs` terpisah rapi. |
| **Admin / Mahasiswa / Super Admin** | `resources/views/admin/articles/index.blade.php` | Masih pakai `.btn-group` + `btn-sm` (tombol Hapus belang tingginya). | Hapus `.btn-group`, ubah ke `btn-xs` terpisah rapi. |
| **Admin / Mahasiswa / Super Admin** | `resources/views/admin/news/index.blade.php` | Masih pakai `.btn-group` + `btn-sm`. | Hapus `.btn-group`, ubah ke `btn-xs` terpisah rapi. |
| **Admin / Mahasiswa / Super Admin** | `resources/views/admin/faqs/index.blade.php` | Masih pakai `.btn-group` + `btn-sm`. | Hapus `.btn-group`, ubah ke `btn-xs` terpisah rapi. |
| **Admin / Mahasiswa / Super Admin** | `resources/views/admin/downloads/index.blade.php` | Masih pakai `.btn-group` + `btn-sm`. | Hapus `.btn-group`, ubah ke `btn-xs` terpisah rapi. |
| **Admin / Mahasiswa / Super Admin** | `resources/views/admin/testimonials/index.blade.php` | Masih pakai `.btn-group` + `btn-sm`. | Hapus `.btn-group`, ubah ke `btn-xs` terpisah rapi. |
| **Pasien** | `resources/views/pasien/tekanan-darah.blade.php` | Tombol aksi Edit riwayat TD pada tabel pakai `btn-sm`. | Ubah ke tombol aksi `btn-xs` seragam (tetap nyaman disentuh di mobile). |


---

### 11.4. Live Search di Seluruh Tabel Dashboard (Super Admin, Mahasiswa, Admin)

**Standar Teknis:**
- Semua tabel daftar pada dashboard mendukung **Live Search** (*debounce 300ms*, `fetch` AJAX mengganti isi `<tbody>` + pagination tanpa reload halaman dan tanpa kehilangan fokus kursor, serta sinkron dengan filter dropdown Puskesmas / Kelompok RCT / Status).
- Berlaku di **10 halaman dashboard**:
  - **Sudah ada kolom search (ubah ke Live Search):**
    1. `superadmin/puskesmas/index.blade.php`
    2. `superadmin/admin.blade.php`
    3. `superadmin/pasien.blade.php`
    4. `admin/pasien/index.blade.php`
    5. `admin/riset/status-kelas.blade.php`
  - **Belum ada kolom search (tambahkan Live Search + dukungan query di controller):**
    6. `admin/articles/index.blade.php` (`Admin/ArticleController`)
    7. `admin/news/index.blade.php` (`Admin/NewsController`)
    8. `admin/faqs/index.blade.php` (`Admin/FaqController`)
    9. `admin/downloads/index.blade.php` (`Admin/DownloadController`)
    10. `admin/testimonials/index.blade.php` (`Admin/TestimonialController`)

  - **Halaman Publik (Guest — masing-masing berisi banyak/150 item, saat ini BELUM ada search sama sekali):**
    11. `/artikel/hipertensi-kehamilan` (`pages/artikel-kehamilan-medicio.blade.php` + `PageController::artikelKehamilanMedicio`)
    12. `/artikel/hipertensi-non-kehamilan` (`pages/artikel-non-kehamilan-medicio.blade.php` + `PageController::artikelNonKehamilanMedicio`)
    13. `/tanya-jawab/hipertensi-kehamilan` (`pages/tanya-jawab-kehamilan-medicio.blade.php` + `PageController::tanyaJawabKehamilanMedicio`)
    14. `/tanya-jawab/hipertensi-non-kehamilan` (`pages/tanya-jawab-non-kehamilan-medicio.blade.php` + `PageController::tanyaJawabNonKehamilanMedicio`)
    15. `/unduhan` (`pages/unduhan-medicio.blade.php` + `PageController::unduhanMedicio`)
    16. `/berita` (`pages/berita-medicio.blade.php` + `PageController::beritaMedicio`)

---

### 11.5. Audit Tambahan (Sisa Gradient, Dashboard Pasien, & Dead Code)

1. **Sisa Class Gradient di Dashboard Pasien (3 file):**
   - `pasien/dashboard.blade.php` (`bg-gradient-primary`)
   - `pasien/konsultasi.blade.php` (`bg-gradient-success`)
   - `pasien/obat.blade.php` (`bg-gradient-*`)
   - **Perbaikan:** Ganti semua menjadi latar solid `#0F766E` (`bg-primary`) agar 100% sesuai palet Opsi 1 tanpa gradient.
2. **Konsistensi Dashboard Pasien (`pasien/dashboard.blade.php`):**
   - Label `"Jenis Obat"` & tombol `"Isi Pengingat Obat"` belum adaptif terhadap `isSuplemenMode()`.
   - Belum ada tombol pintas cepat ke **Monitoring Bulanan (Baseline)**, **Kelas Hipertensi**, dan **Rapor 12 Bulan** di kartu selamat datang / ringkasan atas.
3. **Dead Code v1 di `PageController.php`:**
   - Method non-Medicio lama (`beranda()`, `artikelKehamilan()`, `artikelNonKehamilan()`, `tanyaJawabKehamilan()`, `tanyaJawabNonKehamilan()`, `unduhan()`) sudah tidak dipakai oleh route aktif mana pun — bersihkan saat eksekusi batch v2.1.1 agar tidak menjadi kode mati.
4. **Checklist Uji Manual Pengguna (Sebelum Eksekusi Batch v2.1.1):**
   - Uji responsif mobile `360px–430px` pada alur Pasien (Login Google → Lengkapi Profil → Baseline → Kelas Hipertensi → Rapor 12 Bulan).
   - Uji isolasi akses lintas role (`Admin` ditolak di `/admin/kurikulum` & `/superadmin/*`; `Mahasiswa` ditolak di `/superadmin/*`).
   - Uji buka 2 file ekspor CSV SPSS di Microsoft Excel & cetak PDF Rapor 12 Bulan.


---

### 11.6. Audit Khusus Modal CRUD Super Admin (Tambah, Edit, Detail, Hapus)

Audit menyeluruh pada `/superadmin/puskesmas`, `/superadmin/admin`, `/superadmin/pasien`, serta komponen `components/superadmin/modal-*.blade.php` & `SuperAdminController.php`:

1. **Bug Kritis Struktural & JS pada Modal User (`admin.blade.php`, `pasien.blade.php`, `modal-scripts.blade.php`):**
   - **`@include` modal berada di luar `@endsection`** pada `superadmin/pasien.blade.php` (baris 154–159) → harus dipindah ke dalam `@section('content')` / `@section('additional_scripts')`.
   - **JS SyntaxError bila `usia` kosong (`null`) atau nama memakai tanda petik (`'`):** pemanggilan `onclick="showDetailModal(..., {{ $user->usia }}, ...)"` rusak saat `usia` bernilai `null` (mis. akun Mahasiswa atau pasien baru). **Perbaikan:** kirim data lewat atribut `data-user` JSON aman, bukan inline string.
   - **Role `mahasiswa` salah tampil sebagai `"Pasien"`** di Modal Detail & Edit (`role === 'admin' ? 'Admin' : 'Pasien'`), dan badge `#detailUserRoleBadge` tidak punya class warna sehingga teks tak terbaca.
   - **Hardcode nama puskesmas** (`kalasan`, `godean_2`, `umbulharjo`) masih ada di `modal-scripts.blade.php` baris 50–53 → harus memakai `$user->puskesmasName()` dinamis.
2. **Validasi Modal Tambah & Edit User (Frontend + Backend):**
   - `name`: `pattern="[A-Za-z\s]{2,50}"` menolak gelar medis (titik/koma seperti `apt. Nurul, M.Farm`) → ubah ke `[A-Za-z0-9\s.,'-]{2,100}`.
   - `nomor_hp`: di `SuperAdminController::storeUser()` & `updateUser()` masih `string|max:15|unique` (bisa huruf & belum normalisasi `62xxx` sebelum `unique`) → wajib normalisasi `62xxx` + regex `^62[0-9]{8,13}$` sebelum `unique`.
   - `puskesmas`: wajib menjadi **opsional / otomatis dinonaktifkan** saat peran yang dipilih adalah `Mahasiswa (Peneliti)` (karena akses lintas semua puskesmas).
   - Modal Edit Staf: izinkan Super Admin mengubah peran antara `Admin Puskesmas` ↔ `Mahasiswa (Peneliti)` dengan validasi aman (tetap blokir `superadmin`).
   - Semua `.modal-body` pada modal Tambah/Edit/Detail wajib scrollable (`max-height: 65vh; overflow-y: auto`).
   - Tombol Tambah di `superadmin/admin.blade.php` & `superadmin/pasien.blade.php` masih bertuliskan teks ("Tambah Admin"/"Tambah Pasien") → ubah ke tombol ikon-only `+` + `title`/`aria-label`.
3. **Kelengkapan Modal Detail:**
   - **Puskesmas:** Belum ada **Modal Detail Puskesmas** → tambahkan Modal Detail (Nama, Slug, Mode Pengingat, WA Konsultasi, Alamat, Jumlah Admin & Pasien, Status, Link Masuk Pasien).
   - **User (Admin/Mahasiswa/Pasien):** Modal Detail wajib menyesuaikan field peran (untuk Pasien tampilkan **Kode Peserta `KF-XXXX`** & **Kelompok RCT**; untuk Mahasiswa tampilkan akses **Lintas Semua Puskesmas**).
4. **Validasi & Modal Konfirmasi Hapus (Puskesmas, Admin/Mahasiswa, Pasien):**
   - Ganti `confirm()` bawaan browser dengan **Modal Konfirmasi Hapus** yang jelas (menampilkan nama target + dampak penghapusan).
   - **Puskesmas:** blokir hapus di UI & backend jika masih punya Admin atau Pasien terdaftar (sarankan nonaktifkan).
   - **User:** tambah guard di `SuperAdminController::deleteUser()` agar tidak bisa menghapus akun `superadmin` maupun akun sendiri (`auth()->id()`), dan tampilkan peringatan pada modal bila pasien memiliki riwayat data klinis (TD / Monitoring / Kelas Hipertensi).


---

### 11.7. Audit Menyeluruh Setiap Halaman Super Admin (Ikon, Narasi, Tata Letak, Mobile & Bug)

**Prinsip Profesional Super Admin (berlaku ke seluruh halaman):**
- **Ikon minimalis:** Hanya digunakan di **menu sidebar** dan **tombol aksi CRUD** (`+`, Detail, Edit, Hapus, Salin Link, Toggle Status). Hilangkan ikon dekoratif pada judul kartu, banner welcome, alert, empty state, tombol teks, serta avatar bulat di setiap baris tabel.
- **Tanpa narasi basa-basi:** Hapus kalimat penyambutan/motivasi berlebih; tampilkan label data yang ringkas, faktual, dan profesional.
- **Mobile-first (`360px–430px`):** Toolbar menyatu di header kartu (`flex-wrap`, search fleksibel tanpa `width` kaku), tombol aksi berjarak rapi dengan dimensi kotak seragam (`.btn-aksi`), modal scrollable (`max-height: 65vh`), dan kolom tabel dipadatkan (detail sekunder masuk ke Modal Detail).

| Halaman | Temuan Ikon & Narasi | Temuan Tata Letak & Mobile | Temuan Bug / Validasi |
| :--- | :--- | :--- | :--- |
| **`/superadmin/dashboard`** (`superadmin/dashboard.blade.php`) | - Banner welcome pakai `bg-gradient-primary`, ikon `fa-user-shield fa-3x`, dan kalimat basa-basi *"Kelola sistem dengan bijak."*.<br>- 3 `small-box` memakai ikon watermark besar.<br>- Breadcrumb masih berbahasa Inggris (`Home`) dengan tautan mati `#`.<br>- Label *"Total Administrator"* tidak mencakup Mahasiswa Peneliti. | - 3 tombol Aksi Cepat di `col-md-4` **tanpa margin bawah (`mb-2 mb-md-0`)** sehingga saling menempel di HP.<br>- Aksi Cepat belum menyertakan pintasan ke **Kelola Puskesmas** & **Status Kelas/Ekspor**. | - Memuat 2 modal `modal-tambah-user` yang masih mewarisi bug validasi `nomor_hp`, `name`, dan `puskesmas` wajib untuk Mahasiswa. |
| **`/superadmin/puskesmas`** (`superadmin/puskesmas/index.blade.php`) | - Opsi dropdown masih menyebut *"(seperti Godean 2)"* → ubah jadi *"Suplemen Kehamilan"*.<br>- Slug teknis tampil di bawah nama pada tabel utama → pindahkan ke Modal Detail agar tabel bersih.<br>- Ikon pada alert & tombol teks Simpan/Update dihilangkan. | - Input search memakai `style="width: 280px;"` (kaku di layar 360px) → ubah ke responsif penuh.<br>- `.modal-body` Tambah/Edit belum scrollable (`max-height: 65vh`). | - Belum ada **Modal Detail Puskesmas** & **Modal Konfirmasi Hapus**.<br>- Bug switch `Aktif` di Modal Edit tidak menyimpan status Nonaktif.<br>- Validasi `nomor_wa_konsultasi` masih terima huruf & `name` belum `min:3`. |
| **`/superadmin/admin`** (`superadmin/admin.blade.php`) | - Judul masih *"Daftar Admin"* padahal memuat **Admin Puskesmas & Mahasiswa Peneliti** → ubah ke *"Data Staf"* & tampilkan kolom **Peran**.<br>- Hilangkan ikon dekoratif di card header, empty state, tombol `Kembali`, dan avatar bulat di setiap baris. | - Toolbar terpecah 3 kolom dengan tombol `Kembali` mubazir & tombol `"Tambah Admin"` berteks → satukan ke header kartu (Live Search + Filter Puskesmas di kiri, tombol ikon `+` di kanan).<br>- Pindahkan kolom `Jenis Kelamin` & `Usia` ke Modal Detail agar tabel ringkas di HP.<br>- Hapus `.btn-group` + `btn-sm` (belang tingginya). | - **Crash JS** bila `usia` = `null` (akun Mahasiswa Peneliti) atau nama pakai `'`.<br>- Role `mahasiswa` salah tampil `"Pasien"` di Modal Detail/Edit.<br>- Hardcode nama puskesmas di `modal-scripts`.<br>- `puskesmas` masih wajib untuk Mahasiswa & `nomor_hp` belum validasi angka/normalisasi sebelum `unique`. |
| **`/superadmin/pasien`** (`superadmin/pasien.blade.php`) | - Judul *"Daftar Pasien"* → ubah ke *"Data Akun Pasien"* agar jelas bedanya dengan *Monitoring Pasien*.<br>- Hilangkan ikon dekoratif & avatar bulat baris tabel.<br>- Tampilkan **Kode Peserta (`KF-XXXX`)** & **Kelompok RCT** di tabel dan Modal Detail. | - Satukan toolbar ke header kartu (Live Search + Filter Puskesmas + tombol ikon `+`), hapus tombol `Kembali`.<br>- Hapus `.btn-group` + `btn-sm`, ganti `.btn-aksi` seragam. | - **Bug Kritis:** keempat `@include` modal berada **di luar `@endsection`** (baris 154–159).<br>- **Crash JS** bila `usia` = `null` (pasien baru sebelum lengkapi profil).<br>- Hapus user belum pakai Modal Konfirmasi dengan peringatan data klinis. |
| **Layout** (`layouts/superadmin.blade.php`) | - Label menu sidebar *"Data Admin"* → ubah ke *"Data Staf"*. | - Preloader animasi 3 titik menunda render awal di mobile → hapus/nonaktifkan agar halaman tampil instan.<br>- Tambahkan CSS global `.btn-aksi` & `.modal-body` scrollable agar konsisten di seluruh halaman Super Admin. | - Pastikan semua script modal dipush/diletakkan rapi di bawah jQuery/Bootstrap 4. |


---

### 11.8. Audit Menyeluruh Halaman Admin Puskesmas & Mahasiswa Peneliti (`/admin/*`)

Berlaku untuk seluruh halaman di bawah `layouts/admin.blade.php` (Admin Puskesmas: terisolasi per unit; Mahasiswa Peneliti: lintas puskesmas + Kurikulum Kelas):

| Halaman / Modul | Temuan Ikon, Narasi & Tata Letak | Temuan Bug, Validasi & Mobile | Peningkatan UX Modern |
| :--- | :--- | :--- | :--- |
| **`/admin/dashboard`** (`admin/dashboard.blade.php`) | - Judul statis *"Dashboard Admin"* → adaptif (`Dashboard Mahasiswa Peneliti` / `Dashboard Admin Puskesmas`).<br>- Hapus breadcrumb mati `Home` (`#`), ikon watermark 4 `small-box`, serta **6 kartu Features Grid** yang penuh ikon `fa-2x` dan narasi marketing panjang.<br>- Ganti dengan ringkasan angka klinis & pintasan cepat yang bersih. | - 4 kotak statistik TD pakai `col-md-3` (terlalu panjang di HP) → ubah ke `col-6 col-md-3` (grid 2×2 di HP).<br>- Pastikan 4 modal daftar pasien TD punya `.modal-body` scrollable `max-height: 65vh`. | - Tampilkan ringkasan **Dugaan ESO menunggu tindak lanjut** & pintasan langsung ke **Status Kelas / Ekspor SPSS**. |
| **`/admin/pasien`** (`admin/pasien/index.blade.php` + `modal-tambah-pasien.blade.php`) | - Hapus ikon card header, empty state `fa-3x`, dan avatar bulat tiap baris.<br>- Tampilkan kolom **Kode Peserta (`KF-XXXX`)** & **Kelompok RCT** (+ Puskesmas untuk Mahasiswa/Super Admin).<br>- Hapus `.btn-group` + `btn-sm` → ganti `.btn-aksi` seragam. | - **Bug Kritis JS:** `showEditPasienModal(..., {{ $user->usia }}, ...)` crash SyntaxError bila `usia` = `null` atau nama pakai `'` → ganti ke `data-user` JSON.<br>- Modal Tambah Pasien belum punya dropdown **Puskesmas** saat diakses Mahasiswa/Super Admin.<br>- `pattern="[A-Za-z\s]{2,50}"` menolak gelar/tanda baca; normalisasi `nomor_hp` di `addPasien()` masih setelah `unique`; `.modal-body` belum scrollable. | - **Live Search + Auto-Filter** (Puskesmas, Kelompok RCT) + tombol Reset.<br>- **Modal Konfirmasi Hapus** (gantikan `confirm()`).<br>- Anti double-submit pada form modal. |
| **`/admin/pasien/{id}`** (`admin/pasien/detail.blade.php`) | - Hapus ikon dekoratif judul kartu; seragamkan tombol aksi tabel Obat & card-tools ke `.btn-aksi`.<br>- Pastikan semua tabel & grafik TD responsif tanpa overflow di HP `360px`. | - **Bug Kritis (11.1):** `DetailObatController::update()` error `500` (`$user` undefined).<br>- Validasi input TD dari Admin: seragamkan `60–260 / 40–160` + `sistol > diastol`. | - Toast feedback & anti double-submit saat simpan **Tindak Lanjut Apoteker** dan **Kode Peserta/RCT**.<br>- Salin 1-klik pada `kode_peserta`. |
| **`/admin/riset/status-kelas`** (`admin/riset/status-kelas.blade.php` + `RisetController.php`) | - Seragamkan tombol aksi Detail & WhatsApp dari `btn-sm` ke `.btn-aksi`. | - **Bug Logic Pagination:** filter `status_kelas` saat ini dijalankan di PHP collection *setelah* `paginate(25)`, sehingga jumlah data per halaman bisa tidak akurat → pindahkan logika filter ke query DB sebelum `paginate()`. | - **Live Search + Auto-Filter** (tanpa klik tombol Filter) + Reset.<br>- **Salin 1-klik** Kode Peserta dengan feedback *"Tersalin"*. |
| **`/admin/kurikulum/*`** *(Mahasiswa & Super Admin)* | - Seragamkan tombol aksi di `index.blade.php` & `weeks.blade.php` dari `btn-sm` ke `.btn-aksi`. | - Ganti `confirm()` hapus minggu dengan **Modal Konfirmasi Hapus**.<br>- Auto-konversi tautan YouTube biasa (`watch?v=` / `youtu.be/`) menjadi URL `/embed/` di `KurikulumKelasController` agar tidak gagal tampil di pasien. | - Anti double-submit pada Simpan Bulan & Simpan Minggu + toast feedback. |
| **5 Modul Konten** (`articles`, `news`, `faqs`, `downloads`, `testimonials`) | - Hapus `.btn-group` + `btn-sm`, seragamkan ke `.btn-aksi`.<br>- Pastikan semua tombol Tambah ikon-only `+` + `title`/`aria-label`. | - Validasi URL pada `news.link` & `download.file_link`.<br>- Ganti `confirm()` hapus dengan **Modal Konfirmasi Hapus**. | - Tambahkan **Live Search** di kelima halaman tabel konten (150 data/modul) + anti double-submit. |
| **Layout** (`layouts/admin.blade.php`) | - Nonaktifkan preloader 3 titik agar instan di HP. | - Tambahkan CSS global `.btn-aksi` & `.modal-body` scrollable. | - **Badge indikator Dugaan ESO pending** di menu sidebar *Status Kelas & Ekspor*.<br>- Script global Toast & Anti Double-Submit. |


---

### 11.9. Audit Menyeluruh Dashboard Pasien (`/pasien/*`)

Berlaku untuk seluruh halaman di bawah `layouts/pasien.blade.php` (ramah keluarga & lansia, mobile-first `360px–430px`):

| Halaman / File | Temuan Ikon, Narasi & Visual | Temuan Bug, Validasi & Mobile | Peningkatan UX Modern |
| :--- | :--- | :--- | :--- |
| **Layout** (`layouts/pasien.blade.php`) | - Nonaktifkan preloader 3 titik agar halaman langsung tampil instan di HP. | - Tambahkan CSS global `.btn-aksi`, `.modal-body` scrollable (`max-height: 65vh`), dan `padding-bottom` di mobile untuk ruang Bottom Nav. | - **Bottom Navigation Bar khusus mobile (`<768px`)**: 4 pintasan tetap (*Beranda*, *Monitoring*, *Kelas*, *Rapor*) agar lansia tidak kesulitan membuka menu hamburger.<br>- Script global **Toast** & **Anti Double-Submit**. |
| **`/pasien/dashboard`** (`pasien/dashboard.blade.php`) | - Banner welcome masih memakai `bg-gradient-primary` → ganti solid `#0F766E`.<br>- Hapus ikon watermark besar pada 4 `small-box`. | - Label *"Jenis Obat"* & tombol *"Isi Pengingat Obat"* belum adaptif `isSuplemenMode()`. | - Tampilkan **Kode Peserta (`KF-XXXX`)** + pintasan 1-klik ke **Monitoring Bulanan**, **Kelas Hipertensi**, dan **Rapor 12 Bulan**. |
| **`/pasien/monitoring`** (`pasien/monitoring.blade.php`) | - Sudah bersih & tanpa gradient. | - `tanggal_pemeriksaan` belum dibatasi `max=today` (`before_or_equal:today`).<br>- `sistol` & `diastol` belum saling `required_with` + validasi klinis **`sistol > diastol`**. | - Anti double-submit pada tombol Simpan + toast konfirmasi. |
| **`/pasien/kelas-hipertensi`** (`pasien/kelas-hipertensi.blade.php`) | - Tautan laporan masih mengarah ke `pasien.sahabat.index` → arahkan konsisten ke **Rapor 12 Bulan** (`pasien.rapor.index`). | - Masih ada **6 `alert()` bawaan browser** → ganti ke Toast rapi.<br>- Tambah validasi `sistol > diastol` pada Langkah 2 Wizard Evaluasi. | - Anti double-submit pada *Tandai Selesai* & *Kirim Evaluasi*. |
| **`/pasien/kelas-terkunci`** (`pasien/kelas-terkunci.blade.php`) | - Tautan *"Lihat Rapor Pemantauan"* masih mengarah ke `pasien.sahabat.index` → arahkan ke `pasien.rapor.index` + tambah tombol ke `pasien.monitoring.index`. | - Sudah bersih & responsif. | - Tampilkan Kode Peserta dengan tombol salin 1-klik. |
| **`/pasien/tekanan-darah`** (`pasien/tekanan-darah.blade.php`) | - Hapus ikon dekoratif di judul kartu input; seragamkan tombol Edit tabel ke `.btn-aksi`. | - Masih ada **6 `alert()` bawaan browser** → ganti ke Toast.<br>- Validasi belum cek **`sistol > diastol`** & batas `60–260 / 40–160`.<br>- Tinggi grafik `400px` terlalu tinggi di HP → ubah adaptif `260px` di mobile. | - Anti double-submit pada simpan & edit TD. |
| **`/pasien/obat`** (`pasien/obat.blade.php`) | - Kartu info atas memakai `bg-gradient-info` → ganti solid `#0F766E`.<br>- Hilangkan ikon `fa-pills` berulang di setiap judul kartu. | - Pastikan teks kosong/empty-state tetap adaptif `isSuplemenMode()`. | - Toast feedback saat mengubah status obat Aktif/Habis. |
| **`/pasien/konsultasi`** (`pasien/konsultasi.blade.php`) | - Banner atas memakai `bg-gradient-success` → ganti solid `#0F766E`. | - **Belum menampilkan nomor WA Konsultasi Puskesmas milik pasien** dari `puskesmas->nomor_wa_konsultasi` (masih 5 kontak hardcode saja). | - Tampilkan kartu utama **Apoteker Puskesmas Anda** di urutan paling atas jika `nomor_wa_konsultasi` terisi. |
| **`/pasien/rapor`** (`pasien/rapor.blade.php`) | - Sudah bersih & siap cetak PDF browser. | - Pastikan tombol filter periode (`Semua` / `Bln 1–6` / `Bln 7–12`) nyaman disentuh di HP (`min-height: 40px`). | - Tambah tombol **Salin 1-klik** pada Kode Peserta (`KF-XXXX`). |


---

## 12. Audit Mendalam Fitur Monitoring Bulanan, Kelas Hipertensi, Poster Potret & Rapor Formal (v2.1.2)

Audit dilakukan mengacu pada 3 skill proyek (`anti-slop`, `qa-release-audit`, `mobile-responsive-audit`) lintas 4 POV (**Pasien**, **Admin Puskesmas**, **Mahasiswa Peneliti**, **Super Admin**):

### 12.1. Audit Logic, Sinkronisasi Data & Hak Akses Lintas Role

| Aspek | Temuan Saat Ini | Rencana Perbaikan |
| :--- | :--- | :--- |
| **Hak Akses Upload Poster / Kurikulum** | Route `/admin/kurikulum/*` & `User::canManageKurikulum()` saat ini hanya mengizinkan `mahasiswa,superadmin`, padahal **Admin Puskesmas** juga perlu dapat mengunggah/mengelola poster & materi kelas. | Perluas izin kelola Kurikulum & Poster ke **`admin,mahasiswa,superadmin`** (tampilkan menu *Kurikulum Kelas* di sidebar Admin Puskesmas, tetap blokir akses `/superadmin/*`). |
| **Sinkronisasi Wizard Kuis ↔ `monitoring_bulanan`** | Di `KelasHipertensiController::submitQuiz()`, opsi ESO & Herbal masih 2 pilihan (belum ada `Tidak Yakin`), dan `updateOrCreate` dapat menimpa data detail jika pasien sudah mengisi `monitoring_bulanan` untuk bulan yang sama. | Selaraskan opsi ESO & Herbal di Wizard Evaluasi menjadi **3 opsi** (`Ada/Tidak Ada/Tidak Yakin` & `Ya/Tidak/Tidak Yakin`), dan pertahankan kolom detail (`obat_digunakan`, `perubahan_terapi`, `herbal_detail`, `eso_onset`, `eso_suspected_agent`) yang sudah ada. |
| **Akses Rapor 12 Bulan oleh Nakes / Peneliti** | Rapor 12 Bulan (`/pasien/rapor`) baru bisa dibuka oleh Pasien sendiri; Admin Puskesmas, Mahasiswa Peneliti, dan Super Admin belum punya tombol buka/cetak Rapor formal pasien dari halaman Detail Pasien. | Tambahkan endpoint **Rapor Formal Pasien** untuk staf (`GET /admin/pasien/{id}/rapor` & `/superadmin/pasien/{id}/rapor`) dengan isolasi puskesmas ketat untuk Admin. |

---

### 12.2. Audit Poster Potret, Warna Teks, Alert & Ikon (Monitoring Bulanan & Kelas Hipertensi)

1. **Poster Berbentuk Gambar Potret (Utuh Tanpa Terpotong + Klik Perbesar):**
   - Tampilkan gambar poster dengan `width: 100%; height: auto; object-fit: contain;` (tanpa crop) pada grid responsif (`col-12 col-md-6`).
   - Klik pada gambar poster membuka **Modal Lightbox Zoom** penuh agar lansia mudah membaca tulisan kecil di poster (dilengkapi tombol Tutup & Buka Gambar Asli).
   - Pada form CRUD Kurikulum (`week-form.blade.php` & `KurikulumKelasController.php`), dukung unggah **1–2 gambar poster potret** (`jpg/jpeg/png/webp`, maks 4 MB) dengan pratinjau langsung dan opsi hapus/ganti gambar.
2. **Standar Warna Teks & Tombol:**
   - Seluruh teks judul, sub-judul, dan isi materi pada **Monitoring Bulanan** & **Kelas Hipertensi** wajib berwarna **hitam standar (`#0F172A`)** atau abu-abu muted (`#475569`) — hapus teks oranye (`text-gold-dark`), teks teal (`text-navy-dark`), teks biru (`text-primary`), label kuning (`#f5d78e`), serta tumpukan badge warna-warni.
   - Override `.btn-outline-primary` di `layouts/pasien.blade.php` ke `#0F766E` agar tidak muncul tombol biru Bootstrap `#007bff`.
   - Persingkat label sidebar `"Kelas Hipertensi (Bln 1–6)"` → **`Kelas Hipertensi`** agar tidak patah 2 baris.
3. **Alert & Ikon Minimalis:**
   - Hapus banner `alert-success` / `alert-info` besar di `monitoring.blade.php` & `kelas-hipertensi.blade.php` yang dobel dengan Toast global.
   - Hilangkan ikon dekoratif pada judul kartu, lencana, dan tombol teks; gunakan ikon hanya di menu sidebar & tombol aksi inti.

---

### 12.3. Audit Rapor 12 Bulan — Format Dokumen Word Profesional (Tanpa Blok Warna)

- **Temuan saat ini (`pasien/rapor.blade.php`):** Masih memakai blok warna teal pada header tabel, judul berwarna `#115E59`, angka TD biru (`text-primary`), serta badge warna-warni di setiap sel; belum memuat identitas klinis lengkap (Nama, Usia/JK, Kelompok RCT, Progres Kelas, Tanggal Cetak).
- **Standar Baru (Gaya Dokumen Word / Laporan Medis Formal):**
  - **100% latar putih, teks hitam (`#000000` / `#111827`), garis tabel tipis bersih (`1px solid #334155`), tanpa blok warna maupun badge berwarna.**
  - **Kop Dokumen:** Judul *RAPOR PEMANTAUAN KESEHATAN HIPERTENSI (12 BULAN)*, sub-kop *Klik Farmasi — Program Studi S1 Farmasi, Universitas Alma Ata*, garis pemisah hitam.
  - **Blok Identitas & Ringkasan (2 kolom):** Kode Peserta (`KF-XXXX`), Nama Pasien, Usia / Jenis Kelamin, Unit Puskesmas, Kelompok RCT, Rentang Tanggal, Kelengkapan Monitoring (`X / 13 Periode`), Capaian Kelas Hipertensi (`X / 6 Bulan`), dan Tanggal Cetak.
  - **Grafik Garis TD:** Bersih, kontras tinggi, aman dicetak hitam-putih maupun warna.
  - **Tabel Informasi Kumulatif:** Periode, Tanggal Periksa, Tekanan Darah & Sumber, Obat & Perubahan Terapi, Herbal/Jamu + Detail, Dugaan ESO + Gejala/Onset/Agen Terduga, dan Tindak Lanjut Apoteker — seluruh status berupa teks bersih (bukan badge berwarna), membedakan tegas `Belum diisi` vs `Tidak Ada Keluhan`.
  - **Catatan Akhir Formal:** Disclaimer klinis non-IGD & catatan sumber cetakan.

---

### 12.4. Audit Responsif Mobile (`360px–430px`) & Validasi Input

- **Monitoring Bulanan (`pasien/monitoring.blade.php`):**
  - 3 tombol radio (`Ya` / `Tidak` / `Tidak Yakin` & `Ada` / `Tidak Ada` / `Tidak Yakin`) dibuat responsif rapi di layar 360px agar teks `"Tidak Yakin"` tidak kepotong.
  - Validasi client-side langsung sebelum submit: `sistol` & `diastol` berpasangan + **`sistol > diastol`**, `herbal_nama` wajib saat `herbal_status = ya`, dan `tanggal_pemeriksaan <= hari ini`.
- **Kelas Hipertensi (`pasien/kelas-hipertensi.blade.php`):**
  - Input tanggal evaluasi (`quizDate`) dibatasi `max=today` dan `quizSistol` seragam `min=60 max=260`.
  - Kartu bulan & materi mingguan bebas overflow horizontal di 360px; poster potret tampil penuh 1 kolom di HP dan dapat diklik untuk diperbesar.


---

## 13. Audit Integrasi Data v1 ↔ v2.1 (Single Source of Truth)

Audit menyeluruh terhadap seluruh 23 Model & alur data untuk menyatukan fitur v1 dan v2.1 agar tidak ada data ganda, terpisah, atau tidak sinkron:

| # | Area Integrasi | Kondisi Saat Ini (Terpisah / Duplikat) | Rencana Penyatuan (Single Source of Truth) |
| :--- | :--- | :--- | :--- |
| **1** | **Tekanan Darah** (`catatan_tekanan_darah` v1 ↔ `monitoring_bulanan` v2.1) | Baru sinkron **1 arah** (Monitoring/Kuis → `catatan_tekanan_darah`). Input/edit di `/pasien/tekanan-darah` atau oleh Admin belum sinkron balik ke `monitoring_bulanan`. | **Sinkronisasi 2 arah:** (a) Input/edit TD di `TekananDarahController` otomatis memperbarui `sistol`/`diastol` pada baris `monitoring_bulanan` di tanggal/bulan yang sama; (b) Membuka periode Monitoring yang belum diisi otomatis **auto-prefill** TD & tanggal dari catatan TD terakhir pasien. |
| **2** | **Daftar Obat / Suplemen** (`detail_obat_pengingat` v1 ↔ `monitoring_bulanan.obat_digunakan` v2.1) | **Terpisah total.** Obat aktif yang sudah dicatat di `/pasien/obat` tidak otomatis muncul di form `/pasien/monitoring` sehingga pasien harus mengetik ulang. | **Auto-prefill otomatis:** Saat pasien membuka periode Monitoring yang belum diisi, kolom `obat_digunakan` otomatis diisi dari daftar obat/suplemen `aktif` di `detail_obat_pengingat` (pasien tinggal konfirmasi atau ubah jika ada penyesuaian dosis). |
| **3** | **Efek Samping Obat & Rapor** (`eso_records` v2.0 + `/pasien/sahabat-hipertensi` ↔ `monitoring_bulanan` v2.1 + `/pasien/rapor`) | **Tumpang tindih 2 tabel & 2 halaman laporan.** Di `admin/pasien/detail.blade.php` muncul 2 bagian ESO berbeda (`eso_records` & `monitoring_bulanan`), dan route `/pasien/sahabat-hipertensi` masih menulis ke `eso_records` terpisah. | Jadikan **`monitoring_bulanan`** sebagai satu-satunya sumber data ESO & Herbal: (a) Arahkan `/pasien/sahabat-hipertensi` redirect ke `/pasien/rapor`; (b) Hapus duplikasi tampilan `eso_records` di `admin/pasien/detail.blade.php` (cukup 1 tabel *Monitoring Bulanan & Tindak Lanjut Apoteker*); (c) Hentikan penulisan ganda ke `eso_records` bila tidak diperlukan lagi. |
| **4** | **Relasi Puskesmas di `users`** (`users.puskesmas` slug v1 ↔ `users.puskesmas_id` FK v2.0) | 2 kolom terpisah yang rawan tidak sinkron bila ada update di salah satu tempat. | Tambahkan hook `User::saving` agar `puskesmas` (slug) dan `puskesmas_id` **selalu otomatis sinkron** setiap kali model `User` disimpan. |
| **5** | **Ringkasan Dashboard Pasien** (`pasien/dashboard.blade.php`) | Baru menampilkan statistik v1 (Total Catatan, Jenis Obat, TD Terakhir); belum menampilkan status **Monitoring (`X/13`)**, **Kelas Hipertensi (`X/6`)**, maupun notifikasi jika ada **Tindak Lanjut Apoteker baru** pada ESO pasien. | Integrasikan ringkasan v1 + v2.1 di Dashboard Pasien + tampilkan pemberitahuan bila apoteker baru saja menuliskan tindak lanjut pada laporan ESO pasien. |
| **6** | **Pembersihan Legacy Mati (v1)** | Masih ada model/method v1 tidak terpakai: `KodePendaftaran.php`, duplikasi `LogWhatsapp.php` / `NotificationLog.php`, dan method non-Medicio di `PageController.php`. | Bersihkan method mati di `PageController.php` & verifikasi apakah model legacy masih dirujuk sebelum dihapus agar codebase bersih. |


### 13.1. Temuan Tambahan Audit Final (Edge-Case & Cross-Module)

1. **`TekananDarahController.php` (3 Endpoint TD Lainnya):**
   - `userUpdate()` (baris 165), `adminStore()` (baris 314), dan `adminUpdate()` (baris 365) masih memakai rentang lama (`min:50|max:250` & `min:50|max:150`) tanpa `gt:diastol` — wajib diseragamkan ke `sistol: 60–260|gt:diastol`, `diastol: 40–160` sekaligus ikut menjalankan **sync 2 arah** ke `monitoring_bulanan`.
2. **Sisa Tautan & Label `Sahabat Hipertensi` Lama:**
   - `layouts/medicio.blade.php` (navbar dropdown & footer), `pages/beranda-medicio.blade.php` (masih ada warna biru lama `#0d5c8c`), dan `pasien/kelas-hipertensi.blade.php` (baris 256) masih menyebut *Sahabat Hipertensi (Bln 6–12)* — selaraskan semua label & tautan ke **Monitoring & Rapor 12 Bulan** (`pasien.rapor.index`) serta arahkan route lama `/pasien/sahabat-hipertensi` redirect ke `pasien.rapor.index`.
3. **Frontend Mode `keduanya` di `pages/pengingat-medicio.blade.php`:**
   - Backend `PengingatObatController` sudah mendukung 3 mode (`obat`, `suplemen`, `keduanya`), namun JS frontend di `pengingat-medicio.blade.php` baru memeriksa `isSuplemenMode()` (2 mode). Perlu diperbarui membaca `modePengingat()` agar saat mode `keduanya`, user boleh mengisi Obat saja, Suplemen saja, atau keduanya sekaligus tanpa diblokir atribut `required` HTML.
4. **Verifikasi Keamanan Foreign Key & Cascade Delete (LULUS):**
   - Seluruh migrasi v2 (`puskesmas_id`, `kelas_*`, `eso_records`, `monitoring_bulanan`, `clinical_audit_logs`) sudah terverifikasi memakai `onDelete('cascade')` atau `nullOnDelete()` — aman dari error constraint SQL saat hapus data.


---

## 14. Audit & Blueprint UX Pasien End-to-End (Ramah Orang Awam & Lansia)

Audit pengalaman pengguna (*User Journey*, *Information Architecture*, Tata Letak Mobile, & *Microcopy*) khusus untuk fitur utama **Kelas Hipertensi** (`/pasien/kelas-hipertensi`) dan **Monitoring Bulanan** (`/pasien/monitoring`) dari awal login hingga selesai 12 bulan.

### 14.1. Audit Alur Otomatis Pasien (Smart Resume Flow)

**Masalah yang ditemukan saat ini:**
1. Setelah login Google, pasien yang sedang di tengah Kelas Hipertensi (mis. Bulan 3 Minggu 2) selalu mendarat di `/pasien/dashboard`, lalu saat klik *Kelas Hipertensi* selalu balik ke **Bulan 1 Minggu 1** dan harus klik manual lagi ke Bulan 3 → Minggu 2.
2. Tidak ada pembedaan alur otomatis antara pasien yang **sedang menjalani Kelas (Bulan 1–6)**, pasien yang **sudah tamat Kelas (Bulan 7–12)**, dan pasien yang **sudah selesai seluruh program (12 bulan)**.

**Alur Otomatis Baru (Cerdas & Bebas Akses Selamanya):**
1. **Login Google → Cek Profil:** Jika profil belum lengkap → `/lengkapi-profil`.
2. **Cek Data Awal (`baseline`):** Jika belum pernah isi Data Awal → langsung ke `/pasien/monitoring?periode=baseline` (1 langkah singkat).
3. **Sedang di Masa Kelas (Bulan 1–6, khusus `umum`/`intervensi` yang belum lulus Bulan 6):**
   - Setelah login otomatis masuk ke **`/pasien/kelas-hipertensi`** dan **otomatis membuka Bulan & Minggu terakhir yang sedang berjalan** (*auto-resume*, bukan kembali ke Bulan 1 Minggu 1).
4. **Sudah Lulus Kelas 6 Bulan (Tahap Bulan 7–12) atau Kelompok Kontrol:**
   - Setelah login otomatis masuk ke **`/pasien/dashboard` (Beranda)** dengan 1 kartu fokus utama: **"Waktunya Cek Bulan ke-X"** (langsung ke form periode bulan yang belum diisi) + tombol **"Lihat Rapor Kesehatan"**.
5. **Sudah Selesai Semua (12 Bulan Penuh):**
   - Tetap masuk ke **Beranda**; **seluruh fitur tetap dapat diakses bebas kapan saja** (baca ulang semua materi & poster Kelas Bulan 1–6, lihat/cetak Rapor 12 Bulan, catat tensi harian, obat, dan tanya apoteker).

---

### 14.2. Penyederhanaan Penamaan Menu & Bahasa Awam (Microcopy)

| Label Lama (Kaku / Teknis) | Label Baru (Singkat, Akrab, Awam) | Keterangan |
| :--- | :--- | :--- |
| `Dashboard` | **`Beranda`** | Lebih umum & mudah dipahami semua usia. |
| `Tekanan Darah` | **`Catat Tensi`** | Langsung menjelaskan aksinya. |
| `Daftar Obat` / `Daftar Suplemen` | **`Obat Saya`** / **`Suplemen Saya`** | Singkat & personal. |
| `Konsultasi` | **`Tanya Apoteker`** | Jelas siapa yang dihubungi. |
| `Monitoring Bulanan` | **`Cek Bulanan`** | Lebih ringan dari istilah "Monitoring". |
| `Kelas Hipertensi` | **`Kelas Hipertensi`** | Sudah tepat & jelas (1 baris rapi). |
| `Rapor 12 Bulan` | **`Rapor Kesehatan`** | Lebih akrab untuk keluarga/pasien. |
| `Baseline (Awal)` | **`Data Awal`** | Nilai DB/CSV tetap `baseline`. |
| `Sistolik / Diastolik` | **`Angka Atas (Sistol)`** & **`Angka Bawah (Diastol)`** | Orang awam lebih cepat paham angka atas/bawah tensimeter. |
| `Dugaan Efek Samping Obat (ESO)` | **`Keluhan Setelah Minum Obat`** | Tetap relevan klinis tanpa bikin takut istilah medis. |
| `Herbal / Jamu / TOGA` | **`Jamu / Herbal`** | Hindari singkatan TOGA tanpa penjelasan. |

**Standar Kalimat Toast & Pesan (Maksimal 1 Kalimat Singkat, To-the-Point):**
- *"Sebelum memulai Minggu ke-1 Kelas Hipertensi, silakan lengkapi data awal (Baseline) terlebih dahulu."* → **`Isi Data Awal dulu sebelum mulai kelas.`**
- *"Data awal (Baseline) tersimpan! Selamat memulai Kelas Hipertensi."* → **`Data Awal tersimpan. Selamat belajar!`**
- *"Progres berhasil disimpan!"* → **`Langkah selesai disimpan.`**
- *"Monitoring Akhir Bulan 1 berhasil disimpan."* → **`Cek Bulan 1 tersimpan.`**
- *"Mohon jawab seluruh pertanyaan evaluasi terlebih dahulu."* → **`Jawab semua soal dulu ya.`**

---

### 14.3. Redesign Tata Letak `/pasien/kelas-hipertensi` (Bersih, Fokus, Ramah Mobile)

**Masalah saat ini:** Terlalu banyak kotak bertumpuk sebelum pasien sampai ke materi (Kartu Header + Lencana + 6 Kartu Bulan + Sidebar Minggu + Kartu Judul Minggu = di HP pasien harus scroll 2 layar penuh baru melihat Poster!).

**Tata Letak Baru yang Efisien:**
1. **Header Ringkas (1 Baris):** Progress bar tipis (`Bulan X dari 6 • Y% Selesai`) + tombol `Rapor Kesehatan`. *(Lencana dipindah ke bagian bawah halaman atau ringkas 1 baris agar tidak mendorong materi ke bawah).*
2. **Navigasi Bulan yang Kompak di HP:**
   - Di Desktop: 6 tab horizontal ramping 1 baris (`Bln 1` – `Bln 6`) dengan status singkat (`Lulus` / `Aktif` / `Terkunci`).
   - Di HP: 1 baris scrollable horizontal (`overflow-x: auto; flex-nowrap`) sehingga hanya memakan ~56px tinggi layar (bukan 3 baris kartu besar!).
3. **Navigasi Minggu di Atas Materi (Mobile) & Kiri (Desktop):**
   - Daftar minggu ringkas + tombol **Evaluasi Bulan X** di bawahnya.
4. **Kartu Materi Fokus & Tenang (Hitam di atas Putih):**
   - Setiap langkah (Poster → Artikel → Mitos/Fakta → Video) punya header bersih (`Langkah 1 dari 3 • Poster`), konten utuh (Poster potret bisa klik perbesar; Artikel buka modal baca; Video 16:9 + tautan cadangan), dan 1 tombol utama jelas di bawahnya.
   - Langkah yang sudah selesai bisa dilipat/tampil ringkas (*Selesai — klik untuk buka ulang*) agar perhatian pasien langsung tertuju ke **langkah yang sedang aktif**!

---

### 14.4. Redesign Tata Letak `/pasien/monitoring` (Cek Bulanan)

**Masalah saat ini:** 13 pil periode (`Baseline` + `Bln 1`–`Bln 12`) menumpuk tinggi di HP, dan form 4 bagian sekaligus terasa panjang bagi lansia.

**Tata Letak Baru yang Efisien:**
1. **Pemilih Periode Kompak:**
   - Tampilkan **1 baris status aktif** (`Sedang mengisi: Data Awal — Belum diisi`) + dropdown/pil ringkas untuk berpindah periode (`Data Awal`, `Bulan 1` s/d `Bulan 12`, dengan tanda `✓` pada yang sudah diisi) agar di HP tidak memakan setengah layar.
2. **4 Bagian Form Bersih & Jelas (Teks Hitam, Tanpa Narasi Panjang):**
   - **1. Tensi & Tanggal Periksa** *(otomatis terisi dari Catat Tensi terakhir bila ada)*
   - **2. Obat yang Diminum** *(otomatis terisi dari Obat Saya bila ada)*
   - **3. Jamu / Herbal** (3 tombol besar `Ya` / `Tidak` / `Tidak Yakin` — kolom detail hanya muncul jika pilih `Ya`)
   - **4. Keluhan Setelah Minum Obat** (3 tombol besar `Ada` / `Tidak Ada` / `Tidak Yakin` — kolom gejala hanya muncul jika pilih `Ada`)
3. **Catatan Non-IGD 1 Baris Ringkas** di bagian bawah sebelum tombol Simpan (tidak mengganggu fokus pengisian di atas).


---

### 14.5. Audit Backend (Controller & Model) — Kelas Hipertensi, Monitoring Bulanan & Smart Resume

1. **Model `User.php` (Single Source of Truth Alur Pasien):**
   - Tambahkan 3 method terpusat:
     - `hasGraduatedKelas(): bool` — memeriksa apakah pasien telah lulus seluruh bulan berstatus `published`.
     - `nextPendingMonitoringPeriode(): ?string` — mencari periode pertama yang belum diisi (`baseline`, `bulan_1`..`bulan_12`, atau `null` bila 13/13 sudah lengkap).
     - `pasienLandingUrl(): string` — mengarahkan otomatis pasca login/onboarding: belum Data Awal → `/pasien/monitoring?periode=baseline`; sedang menjalani Kelas (Bln 1–6) → `/pasien/kelas-hipertensi`; sudah tamat Kelas (Bln 7–12 / 12 bln penuh) atau kelompok Kontrol → `/pasien/dashboard`.
   - Dipakai seragam di `GoogleAuthController::callback()`, `OnboardingController::store()`, dan route `/dashboard` di `routes/web.php`.
2. **Controller `KelasHipertensiController.php`:**
   - **Auto-Resume di `index()`:** Jika query `?bulan=` dan `?minggu=` tidak dikirim, otomatis pilih **bulan terakhir yang terbuka & belum lulus**, lalu **minggu pertama yang belum selesai** (atau langsung ke `view=quiz` jika seluruh minggu di bulan itu sudah selesai). Pasien yang sudah lulus 6 bulan tetap bebas membuka seluruh bulan/minggu kapan saja.
   - **Perketat `completeStep()`:** Validasi `qna_choice` menjadi `required_if:step_key,qna`, dan tolak akses langkah pada minggu/bulan yang masih berstatus `draft`.
   - **Ringkas semua pesan JSON/flash** ke 1 kalimat singkat ramah awam.
3. **Controller `MonitoringBulananController.php` & Model `MonitoringBulanan.php`:**
   - **Validasi Backend Sinkron:** `herbal_nama` menjadi `required_if:herbal_status,ya` (seragam dengan frontend).
   - **Redirect Cerdas Setelah Data Awal:** Setelah menyimpan `baseline`, bila pasien berhak ikut Kelas (`canAccessKelas()`) dan belum lulus 6 bulan, langsung arahkan ke `/pasien/kelas-hipertensi` dengan toast singkat *"Data Awal tersimpan. Selamat belajar!"*.
   - **Label Ramah Awam di `MonitoringBulanan::PERIODES`:** Ubah tampilan label `'baseline' => 'Data Awal'`, `'bulan_1' => 'Bulan 1'` s/d `'bulan_12' => 'Bulan 12'` tanpa mengubah key database (`baseline`, `bulan_1`..`bulan_12`) agar CSV SPSS tetap 100% kompatibel.


---

## 15. Audit Final Pra-Rilis: Bug Dashboard, Sinkronisasi v1 ↔ v2, Sentralisasi Warna & Kerapihan File

> **Status:** Selesai dieksekusi & terverifikasi (PHP lint, Blade compile, 15 Feature Tests).
> **Hasil Smoke Test:** 52 halaman lintas 4 role (Super Admin, Admin, Mahasiswa Peneliti, Pasien) = **0 error 500**; PHP lint 21 Controller & 23 Model = **0 error**; Blade compile = **0 error**; Validasi 168 route = **0 route hilang**.

### 15.1. Bug & Celah Keamanan (View, Controller, Model)
1. **Bug Warna Kategori Tensi Bocor ke Baris Bawah (`resources/views/pasien/tekanan-darah.blade.php:117-143`)**
   - `$customStyle` di-set pada `HIPERTENSI STAGE 1` namun tidak pernah di-reset (`$customStyle = null;`) di awal iterasi `@foreach`, sehingga seluruh baris setelah Stage 1 ikut berwarna oranye.
2. **Crash Null-Pointer + Hardcode Puskesmas di Modal Detail Pembaca (`admin/articles/index.blade.php:189-201` & `admin/downloads/index.blade.php:155-166`)**
   - Mengakses `$read->user->name` dan `$read->user->puskesmas` tanpa null-safe (`?->`) serta masih hardcode `'kalasan'`, `'godean_2'`, `'umbulharjo'`.
   - **Perbaikan:** Ubah ke `$read->user?->name ?? 'Pengguna terhapus'` dan `$read->user?->puskesmas_name ?? '-'`.
3. **Hardening Helper `getWhatsappTrackingData()` (`app/Http/Controllers/AdminController.php:441`)**
   - Ganti `\App\Models\User::findOrFail($userId)` menjadi `$this->findAuthorizedPasien($userId)` agar 100% terproteksi dari IDOR.
4. **Pesan Flash Legacy (`app/Http/Controllers/Admin/DownloadController.php:62`)**
   - Ringkas `"Unduhan berhasil ditambahkan. Silahkan Reload Halaman ini untuk menambahkan kembali !!!"` menjadi `"Unduhan berhasil ditambahkan."`.

### 15.2. Sinkronisasi Sistem Versi 1 ↔ Versi 2
1. **Sinkronisasi Hapus Tekanan Darah (`TekananDarahController::adminDelete`)**
   - `MonitoringBulananController::staffDestroy()` sudah ikut menghapus `catatan_tekanan_darah` bertipe `monitoring_bulanan`, tetapi sebaliknya `TekananDarahController::adminDelete()` belum menyinkronkan balik ke `monitoring_bulanan` jika catatan yang dihapus berasal dari `sumber = 'monitoring_bulanan'`.
   - **Perbaikan:** Jika `sumber === 'monitoring_bulanan'`, kosongkan `sistol` & `diastol` pada baris `MonitoringBulanan` terkait (atau arahkan penghapusan lewat CRUD Monitoring Bulanan) agar Grafik v1 dan Rapor 12 Bulan v2 selalu identik.
2. **Konsistensi Prefix `/superadmin/*` pada Form Shared View `admin/*`**
   - Beberapa form/tombol di `admin/pasien/index`, `admin/pasien/detail`, `admin/articles/*`, `admin/downloads/*`, `admin/faqs/*`, `admin/news/*`, `admin/testimonials/*` masih menembak `route('admin.*')` saat dibuka Super Admin.
   - **Perbaikan:** Gunakan `$routePrefix = auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.';` secara seragam.
3. **Kontak Konsultasi Pasien v1 (`resources/views/pasien/konsultasi.blade.php`)**
   - Masih mencantumkan 5 nomor HP lama yang ter-hardcode dan belum mencantumkan nomor resmi WhatsApp Admin Klik Farmasi `+62 877-3998-1693` sebagai fallback jika puskesmas pasien belum mengatur `nomor_wa_konsultasi`.
4. **Status Route v1 `/pengingat`**
   - Menu "Buat Pengingat" di navbar publik sudah dinonaktifkan sementara, namun URL `/pengingat` masih terbuka langsung. Perlu keputusan apakah `/pengingat` tetap bisa diakses langsung (dan disinkronkan ke `monitoring_bulanan` saat simpan) atau ditampilkan status nonaktif sementara agar konsisten dengan Beranda & Navbar.

### 15.3. Sentralisasi Warna (Single Source of Truth CSS)
- **Temuan saat ini:** Warna palet tersebar di puluhan file:
  - `#0F766E`: **115 kali** di **31 file**
  - `#115E59`: **18 kali** di **10 file**
  - `#D97706`: **16 kali** di **9 file**
  - `#F0FDFA`: **10 kali** di **7 file**
- **Rencana Perapihan:**
  - Buat **1 file token tema terpusat** `public/css/kf-theme.css` berisi `:root` CSS Custom Properties (`--kf-primary`, `--kf-primary-dark`, `--kf-primary-soft`, `--kf-accent`, `--kf-accent-dark`, `--kf-accent-soft`, `--kf-text`, `--kf-muted`, `--kf-border`, `--kf-surface`) + utility class dasar.
  - Muat `kf-theme.css` di semua layout (`medicio`, `pasien`, `admin`, `superadmin`, serta halaman `auth/*`) dan ganti hardcode hex di seluruh view dengan `var(--kf-*)`. Mengubah tema warna ke depan cukup edit **1 file**.

### 15.4. Kerapihan Folder & Penghapusan Kode/Aset Yatim (Dead Code)
- **9 file aset CSS/JS yatim (0 referensi di seluruh Blade):**
  - `public/css/artikel-pages.css`, `berita-pages.css`, `critical-optimized.css`, `faq-pages.css`, `mobile-responsive.css`, `petunjuk-mobile.css`
  - `public/js/artikel-pages.js`, `berita-pages.js`, `faq-pages.js`
- **Controller & method yatim:**
  - `app/Http/Controllers/Admin/KeluhanPasienController.php` (0 route)
  - `PengingatObatController::create()` (0 route, menunjuk view `pages.pengingat` yang sudah dihapus)
- **3 Model legacy v1 (0 referensi di luar filenya sendiri):**
  - `app/Models/KodePendaftaran.php`, `app/Models/LogWhatsapp.php`, `app/Models/NotificationLog.php`
- **Route legacy di `routes/web.php`:**
  - Bersihkan 10 baris komentar route `*-original` & alias duplikat `/beranda-medicio`.


---

## 16. Audit MVC & Redesign Navy Klinis — 8 Halaman Publik Tersisa

> **Status:** Selesai dieksekusi & terverifikasi (termasuk Auto-Fetch Open Graph Berita dengan thumbnail & kompresi WebP `/tim-pengelola`).
> **Cakupan:** `/tanya-jawab/*`, `/unduhan`, `/berita`, `/petunjuk`, `/tim-pengelola`, `/kelas-hipertensi`, `/privacy-policy`, `/terms`, Model `Download.php`, dan `PageController.php`.

### 16.1. Temuan Bug & Celah (Model & Controller)
1. **Model `Download.php` (`getViewsByPuskesmas` & `getReadersByPuskesmas`):**
   - Belum mendukung peran lintas puskesmas (`hasCrossPuskesmasAccess()`), sehingga Super Admin & Mahasiswa Peneliti melihat `0` / koleksi kosong saat membuka detail pembaca unduhan.
   - Belum *eager-load* `user.puskesmasUnit` (potensi query N+1 saat merender `$read->user->puskesmasName()`).
2. **`PageController::trackDownload($id)`:**
   - Kolom `$download->views` tidak pernah di-`increment('views')` saat unduhan diklik.
   - `redirect()->away($download->file_link)` belum memvalidasi skema `http://` atau `https://` (hardening open-redirect).
3. **`PageController::beritaMedicio()`:**
   - Mengurutkan berita dengan `->latest()` (`created_at`), belum memprioritaskan `published_at` (`orderByDesc('published_at')->orderByDesc('created_at')`).
4. **`PageController::unduhanMedicio()`:**
   - Melakukan query ekstra `$totalDownloads = Download::count()` yang tidak dipakai di view `unduhan-medicio.blade.php`.
5. **10 Method Legacy v1 Mati di `PageController.php`:**
   - `beranda`, `artikelKehamilan`, `artikelNonKehamilan`, `tanyaJawabKehamilan`, `tanyaJawabNonKehamilan`, `unduhan`, `pengingat`, `berita`, `petunjuk`, `timPengelola` masih menunjuk view v1 yang sudah dihapus (kode mati).

### 16.2. Temuan Bug & Celah (View Halaman Publik)
1. **XSS / Raw HTML Tanpa Sanitasi di Tanya Jawab (`tanya-jawab-non-kehamilan-medicio.blade.php` & `tanya-jawab-kehamilan-medicio.blade.php`):**
   - Menampilkan `{!! $faq->answer !!}` langsung tanpa `\App\Support\HtmlSanitizer::clean($faq->answer)`.
2. **Inline `AOS.init(...)` Rawan Error JS di 5 Halaman:**
   - `tanya-jawab-non-kehamilan-medicio`, `tanya-jawab-kehamilan-medicio`, `unduhan-medicio`, `tim-pengelola-medicio`, dan `pengingat-medicio` memanggil `AOS.init()` langsung di inline `<script>`, padahal `aos.js` sekarang dimuat `defer` dan sudah diinisialisasi aman oleh `main.js`.
3. **Kotak Pencarian Salah Posisi (di Bawah Daftar!) pada `/berita` & `/unduhan`:**
   - `@include('components.public-search-bar')` di `berita-medicio.blade.php` (baris 133) dan `unduhan-medicio.blade.php` (baris 211) diletakkan **setelah daftar & pagination**, bukan di bagian header atas.
4. **Pagination Tidak Mobile-Safe:**
   - `unduhan-medicio.blade.php` (baris 204): memakai `$downloads->links('pagination::bootstrap-5')` tanpa `->onEachSide(1)`.
   - `berita-medicio.blade.php` (baris 95–125): memakai loop pagination manual `for ($i = 1; $i <= $news->lastPage(); $i++)` yang akan meluber di HP bila halaman banyak (harus diganti `->onEachSide(1)->links('pagination::bootstrap-5')`).
5. **Debug `console.log()` Tertinggal di Production:**
   - `berita-medicio.blade.php` (baris 160): `console.log('Halaman Berita Medicio Template siap!');`.
6. **Keamanan Link Eksternal:**
   - `unduhan-medicio.blade.php` (baris 184): tombol download `target="_blank"` belum memiliki `rel="noopener noreferrer"`.
7. **Status Halaman `/pengingat` (`pengingat-medicio.blade.php`):**
   - Menu "Buat Pengingat" sudah dinonaktifkan sementara di Beranda & Navbar, namun bila URL `/pengingat` dibuka langsung masih menampilkan form lama + inline `AOS.init`.

### 16.3. Rencana Redesign Seragam Navy Klinis (`public/css/kf-public.css`)
- Seluruh halaman publik memakai 1 sistem desain terpusat di `kf-public.css` (menghapus ratusan baris CSS inline lama & `.page-title` lama):
  - **Tanya Jawab (Umum & Kehamilan):** Header `.kp-page-head` + tab switcher (*Hipertensi Umum* | *Hipertensi Kehamilan*) + pencarian selalu di atas + accordion `.kp-faq` + `HtmlSanitizer::clean()`.
  - **Unduhan (`/unduhan`):** Header `.kp-page-head` + pencarian di atas + grid kartu unduhan Navy Klinis + modal preview gambar rapi + pagination `onEachSide(1)`.
  - **Berita (`/berita`):** Header `.kp-page-head` + pencarian di atas + grid kartu berita Navy Klinis + pagination `onEachSide(1)`.
  - **Petunjuk (`/petunjuk`):** Header `.kp-page-head` + tab/langkah panduan 1–5 yang jelas & ramah HP + catatan non-IGD.
  - **Tim Pengelola (`/tim-pengelola`):** Header `.kp-page-head` + galeri dokumentasi Swiper/GLightbox tetap aktif + kartu dosen & mahasiswa Navy Klinis rapi (seluruh 15 nama file foto sudah diverifikasi *case-sensitive* aman untuk Linux).
  - **Kelas Hipertensi (`/kelas-hipertensi`):** Header `.kp-page-head` + ringkasan alur + pita kurikulum Navy `#0B1F3A` (Bulan 1–6 dinamis dari DB) + tombol Emerald.
  - **Kebijakan Privasi & Syarat Ketentuan (`/privacy-policy`, `/terms`):** Header `.kp-page-head` + kartu baca `.kp-detail-card` / `.kp-prose` yang seragam.


### 16.4. Rencana Khusus Redesign & Optimasi Performa `/tim-pengelola` (Website Mahal + PageSpeed 90+)
- **Audit Ukuran Aset Saat Ini (Penyebab Berat > 16 MB):**
  - 15 foto tim di `public/assets/tim/` total **~8,2 MB** (terbesar: `Aizan.jpg` **3,8 MB**, `Elda.png` **1,2 MB**, `Camelia.JPG` **1,1 MB**), ditambah 2 file duplikat tak terpakai (`Aizan.webp` **7,9 MB** & `Farmasi_Abdi Sugeng P.jpg` **130 KB**).
  - 20 foto galeri di `public/assets/gallery/` total **8,4 MB** (~420 KB/foto).
  - Memuat vendor berat **Swiper (~140 KB)** & **GLightbox (~40 KB)**.
- **Optimasi Performa (Hemat > 95% Beban Halaman):**
  1. Konversi 15 foto tim ke WebP potret seragam `480×600` (`assets/tim/opt/*.webp`, ±20 KB/foto → total ±300 KB) & hapus 2 file duplikat raksasa tak terpakai.
  2. Konversi 20 foto galeri ke WebP `720×480` (`assets/gallery/opt/*.webp`, ±30 KB/foto) + `loading="lazy"` + `width`/`height` eksplisit.
  3. **Hapus dependensi Swiper & GLightbox** sepenuhnya dari `/tim-pengelola`: ganti dengan galeri *horizontal filmstrip* CSS murni (`scroll-snap-type: x mandatory`) + tombol geser ringan + 1 lightbox polos murni (0 KB vendor JS/CSS tambahan).
- **Konsep Desain Editorial Navy Klinis:**
  1. **Header Editorial (`.kp-page-head`):** Judul, narasi ringkas kolaborasi Prodi S1 Farmasi UAA, dan metrik ringkas tim (*2 Dosen Pembimbing • 1 Programmer • 12 Mahasiswa Farmasi*).
  2. **Tim Inti & Pembimbing (3 Kartu Besar):** Foto potret rasio `4:5` (`object-position: center 15%` agar wajah pas), tipografi Plus Jakarta Sans, tombol LinkedIn/Instagram/Email minimalis.
  3. **Tim Mahasiswa Farmasi (Grid 4 Kolom Bersih):** Kartu seragam berbingkai tipis `1px solid var(--pub-line)`, foto `4:5` rapi, nama + NIM, klik untuk perbesar.
  4. **Dokumentasi Kegiatan (Pita Navy `#0B1F3A`):** *Horizontal filmstrip* elegan dengan aksen emas `#B8A26A` & tombol navigasi halus.
  5. **Pita Ajakan Kolaborasi (Emerald `#047857`):** Kontak Pembimbing & WhatsApp Resmi `+62 877-3998-1693`.

---

## 16. Rencana Penyempurnaan UX Mobile Portal Pasien (v2.2 — Menunggu ACC Eksekusi)

### 16.1 Halaman Kelas Hipertensi (`/pasien/kelas-hipertensi`) — Mobile First
- **Pemilih Bulan & Minggu Kompak (`< 992px`):** Ubah blok *Progres Bulan + Strip Bulan 1–6 + Daftar Minggu 1–4* menjadi **1 bar ringkas collapsible** (*"Bulan 1 • Minggu ke-2 — Ganti Minggu ▾"*), agar materi aktif langsung tampil di layar pertama tanpa scroll panjang.
- **Fokus 1 Langkah Aktif:** Langkah berstatus **Terkunci** maupun **Selesai** dilipat menjadi baris ringkas 1 baris (langkah selesai tetap bisa dibuka ulang dengan 1 ketukan), sehingga pasien lansia fokus penuh pada langkah yang sedang dikerjakan.
- **Tombol Aksi Ramah Jempol & Konsisten:** Tombol aksi utama wajib *full-width* (`min-height: 46px`), solid Medical Teal `#0F766E` (hilangkan biru default Bootstrap saat disabled), dan hapus tombol `Rapor Kesehatan` yang dobel dengan Bottom Nav di layar mobile.
- **Header Minggu Rapi:** Satukan judul minggu dan progres `X / Y Selesai` dengan progress bar tipis yang proporsional (tidak melayang sendiri di bawah judul).
- **Transisi Halus & Modern:**
  - *Antar-Langkah:* Transisi halus + *smooth scroll* otomatis ke langkah berikutnya (tidak kedip balik ke atas halaman).
  - *Antar-Pekan (Minggu Selesai):* Tampilkan Bottom Sheet / Modal selebrasi tenang (*"Minggu ke-X Selesai!"*) dengan hitung mundur halus **3 detik** menuju pekan berikutnya + 2 tombol kendali penuh (**"Lanjut Sekarang →"** dan **"Tetap di Sini"**).

### 16.2 Halaman Cek Bulanan (`/pasien/monitoring`) — Mobile UX + Validasi & Logic
**Perbaikan UX Mobile (5 Poin):**
- **Sejajarkan Input Sistol & Diastol:** Seragamkan label ringkas 1 baris (`Sistol / Atas (mmHg)` & `Diastol / Bawah (mmHg)`) dengan `align-items-end` agar kotak input tidak miring di layar 360px–430px.
- **Ringkas Header & Hapus Redundansi:** Sembunyikan tombol `Rapor Kesehatan` di `< 768px` (sudah ada di Bottom Nav), satukan judul + lencana `X/12 Bulan`, dan hapus teks status duplikat di bawah dropdown periode.
- **Radio Segmented 3 Kolom + Highlight Aktif:** Ubah pilihan `Ya / Tidak / Tidak Yakin` (Herbal) dan `Ada / Tidak Ada / Tidak Yakin` (ESO) menjadi 3 tombol sejajar 1 baris di HP dengan highlight aktif Medical Teal (`#F0FDFA` + border `#0F766E`).
- **Live Preview Kategori Tensi:** Tampilkan chip kategori tekanan darah secara real-time saat pasien mengetik angka Sistol/Diastol (termasuk peringatan darurat `≥180/120 mmHg`).
- **Tombol Simpan Full-Width:** Tombol `Simpan` menjadi *full-width* (`min-height: 46px`) di layar HP.

**Perbaikan Validasi & Logic (4 Poin):**
- **Batas Usia Auto-Prefill (≤ 14 Hari):** Hanya auto-prefill tensi & tanggal dari `CatatanTekananDarah` jika usianya ≤ 14 hari; jika lebih lama, biarkan input tensi kosong dan **Tanggal Periksa default ke hari ini** agar data lama tidak tersimpan berulang untuk bulan baru.
- **Validasi Wajib Gejala ESO:** Jika `eso_status === 'ada'`, wajib mencentang minimal 1 gejala (`eso_symptoms`) ATAU mengisi `eso_other`.
- **Sinkronisasi Bersih Saat Tensi Dikosongkan:** Jika pasien mengedit periode dan mengosongkan `sistol`/`diastol`, hapus record sinkronisasi `sumber = 'monitoring_bulanan'` untuk periode tersebut di `catatan_tekanan_darah`.
- **Pesan Validasi Bahasa Indonesia Penuh di `staffStore()`:** Lengkapi pesan error kustom Indonesia untuk `tanggal_pemeriksaan.before_or_equal`, `sistol.required_with`, dan `diastol.required_with`.

### 16.3 Halaman Rapor 12 Bulan (`/pasien/rapor`) & Template PDF Resmi
**Perbaikan UX Mobile:**
- **Satukan & Sejajarkan Identitas Pasien:** Seragamkan lebar label (`44%`) dan rapatkan celah antar-tabel pada layar `< 768px` agar tanda titik dua (`:`) sejajar rapi.
- **Tampilan Kartu Vertikal di HP:** Di layar `< 768px` (`d-md-none no-print`), tampilkan ringkasan pemantauan per periode dalam format kartu vertikal agar mudah dibaca tanpa scroll horizontal; tabel formal 7 kolom tetap tampil di Desktop & saat cetak/PDF.
- **Ringkas Header & Filter:** Sembunyikan tombol `Isi Monitoring` yang dobel dengan Bottom Nav di mobile, jadikan tombol `Unduh / Cetak PDF` sebagai aksi utama, dan susun 3 tombol filter sejajar 1 baris.

**Template PDF Formal Hitam-Putih (DomPDF):**
- Tambahkan endpoint unduh PDF resmi Rapor 12 Bulan (`Rapor_12_Bulan_KF-xxxx.pdf`) dengan format **A4 Landscape hitam-putih murni** (tanpa warna latar, tanpa badge, font formal bersih, `thead { display: table-header-group; }`, `tr { page-break-inside: avoid; }`).

**Perbaikan Logic (4 Poin):**
- **Sembunyikan `Capaian Kelas Hipertensi` untuk Kelompok `Kontrol`:** Hanya tampilkan jika `$user->canAccessKelas()`.
- **Rentang Tanggal Akurat (`$dateRange`):** Gunakan `min('tanggal_pemeriksaan')` s.d. `max('tanggal_pemeriksaan')` agar tidak terbalik saat ada data backdate.
- **Normalisasi Filter `?filter=`:** Pastikan nilai di luar `['all', 'b1_6', 'b7_12']` otomatis jatuh ke `'all'` agar tombol `Semua` tetap aktif.
- **Catatan Grafik 1 Titik:** Tampilkan keterangan singkat saat data baru 1 titik agar pasien paham garis tren akan muncul setelah Bulan 1 terisi.

### 16.4 Halaman Beranda Pasien (`/pasien/dashboard`) — Mobile UX & MVC
- **Seragamkan Warna Link Global Dashboard:** Ubah warna link default AdminLTE dari biru `#007bff` ke Medical Teal `#0F766E` (hover `#115E59`) di `kf-theme.css` agar seluruh tautan & footer seragam.
- **Proporsi Tombol Kartu di Mobile (`< 576px`):** Tombol CTA utama (`Buka Kelas Hipertensi →`, `Isi Data Awal`) dibuat *full-width* (`min-height: 46px`), dan pasangan tombol (`Isi Bulan X | Rapor Kesehatan`) dibuat 2 kolom seimbang (`50%/50%`).
- **Konteks Singkat di Kartu Tekanan Darah Terakhir:** Tambahkan 1 baris kecil kategori & tanggal ukur terakhir (mis. *Normal • 20 Sep*).
- **Footer Mobile Ringkas:** Perkecil padding/font footer AdminLTE di layar `< 768px` (atau sembunyikan di mobile) agar tidak memakan ruang di atas Bottom Nav.
- **Refaktor MVC Bersih:** Pindahkan 7 query Eloquent dari Blade `pasien/dashboard.blade.php` ke `PasienDashboardController::index()`.

### 16.5 Halaman Tekanan Darah (`/pasien/tekanan-darah`) — Bug Logic, Keamanan & Mobile UX
**Perbaikan Logic & Keamanan (8 Poin Lengkap):**
1. **Perbaiki Bug Klasifikasi Hipertensi (`||` Stage 1 sebelum Stage 2):** Cek dari kategori tertinggi terlebih dahulu agar tensi seperti `165/85` atau `130/100` tidak salah masuk Stage 1.
2. **Satukan 1 Standar Klasifikasi Medis di Model (`CatatanTekananDarah::kategori()`):** Gunakan standar **Kemenkes RI / ESC-ESH** (`<120/80` Normal, `120–139 / 80–89` Pra-Hipertensi, `140–159 / 90–99` Hipertensi Derajat 1, `≥160 / ≥100` Hipertensi Derajat 2) di satu method tunggal untuk seluruh halaman & PDF.
3. **Hentikan Penimpaan Data Riset (`Baseline`/`Bulan X`) oleh Input Harian:** Di `TekananDarahController::store()`, jangan memanggil `syncBpToMonitoring()` untuk input harian biasa agar Data Awal/Cek Bulanan tidak tertimpa secara diam-diam. Sinkronisasi 2 arah hanya berlaku saat mengedit record yang memang `sumber === 'monitoring_bulanan'`.
4. **Cegah Duplikasi di `userUpdate()`:** Hapus baris `$catatan->sumber = 'input_harian'` pada `userUpdate()` agar record asal `monitoring_bulanan` tetap terhubung dengan Cek Bulanan.
5. **Tutup Kebocoran Pesan Exception Internal:** Ganti `'Terjadi kesalahan server: ' . $e->getMessage()` (di `store`, `userUpdate`, `adminStore`, `adminUpdate`, `adminDelete`) dengan pesan generik aman; detail error cukup ditulis ke `\Log::error()`.
6. **Pindahkan Query dari Blade ke Controller:** Pindahkan query `$latestTekananDarah` dari `pasien/tekanan-darah.blade.php` ke `TekananDarahController::userIndex()`.
7. **Perbaiki Skala Sumbu Y Grafik (`min: 60, max: 200` → `suggestedMin: 50, suggestedMax: 180`):** Agar angka tensi ekstrem (mis. krisis `215/115` atau diastol `45`) tidak terpotong hilang di luar grafik.
8. **Perbaiki Handling Error 422 & Anti Double-Submit di JS:** Parse `response.json()` sebelum cek `response.ok` agar pesan validasi 422 tampil jelas ke pasien, dan disable tombol Simpan/Edit saat `fetch` sedang berlangsung.

**Perbaikan UX Mobile (3 Poin):**
1. **Input Sistol & Diastol Sejajar 2 Kolom (`col-6`) + Live Preview Kategori Tensi** (konsisten dengan Cek Bulanan).
2. **Tampilan Kartu Ringkas untuk Riwayat di HP (`d-md-none`):** Menggantikan tabel 6 kolom agar pasien tidak perlu geser horizontal di layar 360px–430px.
3. **Tombol Filter Rentang Grafik (`7 / 30 / Semua`) + `maxTicksLimit ≤ 6` di Mobile + Empty State Grafik** saat data masih 0 catatan.

### 16.6 Halaman Obat / Suplemen Saya (`/pasien/obat`) — Bug & Mobile UX
**Perbaikan Bug & Alur (3 Poin):**
1. **Perbaiki Respons JSON `DetailObatController::updateStatus()`:** Kembalikan `response()->json(['success' => true, ...])` (dan `403` JSON jika bukan pemilik) saat `$request->expectsJson()` agar dropdown status tidak lagi memunculkan toast error *"Terjadi kesalahan jaringan"*.
2. **Perbaiki Empty State:** Arahkan tombol empty state ke **Cek Bulanan** atau **Konsultasi Apoteker** (bukan ke `/pengingat` yang sedang nonaktif).
3. **Eager Loading & Sinkronisasi Validasi Tabel:** Tambahkan `->with('detailObat')` pada query `/pasien/obat` dan pastikan aturan `exists` cocok dengan nama tabel model `DetailObatPengingat`.

**Perbaikan UX Mobile (2 Poin):**
1. **Tampilan Kartu Ringkas di HP (`d-md-none`):** Gantikan tabel 6 kolom di layar sempit menjadi daftar kartu per obat (Nama Obat/Suplemen, Jam Minum, Jumlah, Status `min-height: 44px`).
2. **Loading Lock pada Dropdown Status:** Disable sementara dropdown selama `fetch` berjalan.

### 16.7 Halaman Konsultasi (`/pasien/konsultasi`) & Modal Profil Saya (`layouts/pasien.blade.php`)
- **Perbaiki Bug Format Nomor WA Puskesmas:** Normalisasi awalan `0` → `62` sebelum membentuk tautan `https://wa.me/` agar nomor berawalan `08...` tidak error di WhatsApp.
- **Tombol Chat Utama Full-Width di HP:** Jadikan tombol CTA utama (`Chat Apoteker Puskesmas` / `Chat Admin Klik Farmasi`) *full-width* (`min-height: 46px`) di layar `< 576px`.
- **Optimasi Query Modal Profil:** Hilangkan 2 query database berulang di setiap halaman pasien (`MonitoringBulanan::count()` & `KelasMonthCompletion::count()`) yang sebelumnya dijalankan meskipun modal profil tidak dibuka.
- **Modal Profil Scrollable & Edit Mandiri Ringkas:** Tambahkan `max-height: 65vh; overflow-y: auto;` pada `#profileModal .modal-body` dan sediakan opsi ubah **Nama, No. WhatsApp, dan Usia** (sementara Puskesmas & Kelompok RCT tetap terkunci demi integritas riset).

### 16.8 Penyeragaman Bahasa & Narasi Ramah Pasien/Lansia (Seluruh 7 Halaman Portal Pasien)
Menghilangkan istilah Inggris/jargon medis yang tidak seragam agar seluruh portal pasien terasa hangat, singkat, dan langsung dipahami masyarakat awam:
- **`Dashboard` → `Beranda`:** Seragamkan breadcrumb di `kelas-hipertensi` dan `tekanan-darah` agar sama dengan Sidebar & Bottom Nav.
- **`Isi Monitoring` / `Monitoring ESO` / `Kelengkapan Monitoring` → `Cek Bulanan` & `Keluhan Obat`:** Ganti istilah *Monitoring* dan *ESO* di tombol/label pasien (`rapor`, `kelas-hipertensi`).
- **`Baseline` → `Data Awal`:** Ubah `Semua (Baseline–Bln 12)` di `rapor` menjadi `Semua (Data Awal–Bln 12)`.
- **`Follow-Up TD` & `Evaluasi Pindah Bulan + TD & ESO` → `Evaluasi Akhir Bulan`:** Sederhanakan subteks kuis bulanan menjadi *"3 langkah mudah: Kuis Singkat → Catat Tensi → Keluhan Obat"*.
- **`Pola Pemanasan` → `Pengenalan`:** Ganti label teknis di `kelas-hipertensi` agar mudah dipahami lansia.
- **`PRE HIPERTENSI` / `HIPERTENSI STAGE 1 & 2` → Bahasa Indonesia Klinis:** Seragamkan menjadi **Normal**, **Pra-Hipertensi**, **Hipertensi Derajat 1**, dan **Hipertensi Derajat 2**.
- **Label Input Tekanan Darah:** Seragamkan di semua form (`kelas-hipertensi`, `monitoring`, `tekanan-darah`) menjadi **"Tensi Atas (Sistol)"** dan **"Tensi Bawah (Diastol)"**.
- **Judul Tabel Rapor yang Terlalu Panjang:** Ringkas *"Ringkasan Kumulatif Pemantauan Bulanan, Herbal/Jamu, Dugaan ESO & Tindak Lanjut"* menjadi **"II. Riwayat Cek Bulanan, Obat, Herbal & Keluhan"** serta *"Obat & Perubahan Terapi"* menjadi **"Obat & Perubahan"**.

### 16.9 Alur & Tahapan Eksekusi Bab 16 (4 Tahap Terukur)
1. **Tahap 1 — Fondasi Logic, Keamanan, MVC & Tema Global:**
   - Helper tunggal `CatatanTekananDarah::kategori()` (standar Kemenkes RI / ESC-ESH).
   - Perbaikan 4 bug `TekananDarahController`, 4 bug `MonitoringBulananController`, dan respons JSON `DetailObatController::updateStatus()`.
   - Refaktor `PasienDashboardController` (pindahkan 7 query dari Blade), penyeragaman warna link `#0F766E` di `kf-theme.css`, serta optimasi + edit mandiri `#profileModal`.
2. **Tahap 2 — Perombakan UX Mobile Fitur Inti (Kelas Hipertensi & Cek Bulanan):**
   - `pasien/kelas-hipertensi.blade.php` (pemilih Bulan/Minggu collapsible, lipat langkah terkunci/selesai, tombol Teal full-width, transisi halus antar-langkah + modal hitung mundur 3 detik antar-pekan).
   - `pasien/monitoring.blade.php` (sejajar Sistol/Diastol, segmented radio 3 kolom + highlight Teal, live preview kategori tensi, tombol Simpan full-width).
3. **Tahap 3 — Rapor 12 Bulan + PDF Hitam-Putih & Layanan Harian:**
   - `pasien/rapor.blade.php` + endpoint & template **DomPDF A4 Landscape Hitam-Putih** + kartu vertikal mobile + 4 perbaikan logic.
   - Pembaruan `pasien/dashboard.blade.php`, `pasien/tekanan-darah.blade.php` (kartu mobile, `suggestedMin/Max`, filter grafik `7/30/Semua`, fix error 422), `pasien/obat.blade.php` (kartu mobile + empty state baru), dan `pasien/konsultasi.blade.php` (normalisasi WA `08→62` + tombol full-width).
4. **Tahap 4 — Penyeragaman Bahasa (Bab 16.8), QA & Panduan Upload Production:**
   - Sapu bersih 8 istilah teknis/tidak seragam di seluruh 7 halaman Portal Pasien.
   - Uji `php -l`, `php artisan view:cache`, uji seluruh fitur & route, push ke GitHub, dan sediakan daftar file persis untuk upload ke cPanel Rumahweb.
