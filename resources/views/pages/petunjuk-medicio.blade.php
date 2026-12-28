@extends('layouts.medicio')

@section('title', 'Petunjuk Penggunaan — Klik Farmasi')
@section('description', 'Panduan lengkap menggunakan Klik Farmasi: masuk dengan Google, Kelas Hipertensi 6 bulan, Cek Bulanan, Rapor 12 bulan, dan konsultasi apoteker.')

@section('content')
    <section class="kp-page-head">
        <div class="container">
            <nav class="kp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}">Beranda</a>
                <span>/</span>
                <span>Petunjuk Penggunaan</span>
            </nav>

            <h1>Petunjuk Penggunaan</h1>
            <p>Langkah singkat bagi pasien dan pendamping keluarga untuk mulai menggunakan Klik Farmasi dari ponsel maupun laptop.</p>
        </div>
    </section>

    <section class="kp-section" style="padding: 44px 0 72px;">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <div class="kp-guide-card">
                        <div class="kp-guide-head">
                            <span class="kp-guide-num">1</span>
                            <h2>Masuk &amp; Lengkapi Profil</h2>
                        </div>
                        <ol>
                            <li>Klik tombol <strong>Masuk</strong> di pojok kanan atas, lalu pilih <strong>Lanjutkan dengan Google</strong>.</li>
                            <li>Pada login pertama, lengkapi nama, nomor WhatsApp aktif, jenis kelamin, usia, dan pilih unit <strong>Puskesmas</strong> Anda.</li>
                            <li>Catat <strong>Data Awal</strong> (angka tekanan darah dan daftar obat rutin) sebagai titik awal pemantauan 12 bulan.</li>
                        </ol>
                    </div>

                    <div class="kp-guide-card">
                        <div class="kp-guide-head">
                            <span class="kp-guide-num">2</span>
                            <h2>Mengikuti Kelas Hipertensi (Bulan 1–6)</h2>
                        </div>
                        <ol>
                            <li>Buka menu <strong>Kelas Hipertensi</strong> di dashboard pasien.</li>
                            <li>Pelajari materi mingguan secara berurutan: <strong>Poster Visual</strong> (bisa diperbesar), <strong>Artikel Ringkas</strong>, <strong>Tebak Mitos/Fakta</strong>, dan <strong>Video Edukasi</strong>.</li>
                            <li>Klik tombol <strong>Tandai Selesai</strong> di tiap langkah — sistem otomatis mengarahkan ke materi atau minggu berikutnya.</li>
                            <li>Di akhir tiap bulan, selesaikan <strong>Evaluasi Bulanan</strong> (kuis singkat, input tensi, dan cek keluhan obat) untuk membuka bulan selanjutnya.</li>
                        </ol>
                    </div>

                    <div class="kp-guide-card">
                        <div class="kp-guide-head">
                            <span class="kp-guide-num">3</span>
                            <h2>Mengisi Cek Bulanan (Bulan 1–12)</h2>
                        </div>
                        <ol>
                            <li>Buka menu <strong>Cek Bulanan</strong> dan pilih periode (<strong>Data Awal</strong> atau <strong>Bulan 1–12</strong>).</li>
                            <li>Masukkan tanggal periksa, lokasi pengukuran, serta <strong>Angka Atas (Sistol)</strong> dan <strong>Angka Bawah (Diastol)</strong>.</li>
                            <li>Isi obat yang diminum, konsumsi jamu/herbal (bila ada), serta ada tidaknya <strong>keluhan setelah minum obat (ESO)</strong>, lalu klik <strong>Simpan</strong>.</li>
                            <li>Bila Anda melaporkan keluhan obat, apoteker puskesmas akan menuliskan saran tindak lanjut yang tampil di dashboard dan rapor Anda.</li>
                        </ol>
                    </div>

                    <div class="kp-guide-card">
                        <div class="kp-guide-head">
                            <span class="kp-guide-num">4</span>
                            <h2>Melihat &amp; Mencetak Rapor Kesehatan 12 Bulan</h2>
                        </div>
                        <ol>
                            <li>Buka menu <strong>Rapor Kesehatan</strong> di dashboard pasien.</li>
                            <li>Pilih rentang tampilan: <strong>Semua (12 Bulan)</strong>, <strong>Bulan 1–6</strong>, atau <strong>Bulan 7–12</strong>.</li>
                            <li>Klik tombol <strong>Cetak / Simpan PDF</strong> untuk menyimpan atau mencetak rapor saat kontrol ke puskesmas/dokter.</li>
                        </ol>
                    </div>

                    <div class="kp-guide-card mb-0">
                        <div class="kp-guide-head">
                            <span class="kp-guide-num">5</span>
                            <h2>Artikel, Unduhan &amp; Konsultasi Apoteker</h2>
                        </div>
                        <ol>
                            <li>Akses edukasi bebas login kapan saja melalui menu <strong>Artikel</strong>, <strong>Tanya Jawab</strong>, dan <strong>Unduhan</strong>.</li>
                            <li>Di dalam dashboard pasien, gunakan menu <strong>Tanya Apoteker</strong> untuk terhubung langsung via WhatsApp dengan apoteker puskesmas atau tim Klik Farmasi.</li>
                            <li>Untuk bantuan teknis, hubungi WhatsApp Admin resmi di <strong>+62 877-3998-1693</strong>.</li>
                        </ol>
                        <div class="mt-3 p-3 rounded-2 small" style="background-color: var(--pub-bg); border: 1px solid var(--pub-line); color: var(--pub-ink);">
                            <strong>Penting:</strong> Klik Farmasi bukan layanan gawat darurat. Bila tekanan darah &ge;180/120 mmHg atau muncul nyeri dada/sesak berat, segera menuju IGD terdekat.
                        </div>
                    </div>
                </div>

                <aside class="col-lg-4">
                    <div class="kp-side-cta">
                        <h4>Siap mulai belajar?</h4>
                        <p>Masuk menggunakan akun Google untuk mulai mengikuti Kelas Hipertensi dan memantau tekanan darah selama 12 bulan.</p>
                        <div class="d-grid gap-2">
                            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="kp-btn kp-btn-primary w-100">
                                {{ auth()->check() ? 'Buka Dashboard' : 'Masuk dengan Google' }}
                            </a>
                            <a href="https://wa.me/6287739981693" target="_blank" rel="noopener noreferrer" class="kp-btn kp-btn-ghost-light w-100">
                                <i class="bi bi-whatsapp"></i> Bantuan Admin WA
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
