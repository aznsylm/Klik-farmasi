@extends('layouts.medicio')

@section('title', 'Petunjuk Penggunaan - Klik Farmasi')

@push('head')
    <meta name="description" content="Panduan singkat dan mudah dipahami untuk menggunakan Klik Farmasi: Masuk dengan Google, Kelas Hipertensi (Bulan 1–6), Cek Bulanan, dan Rapor Kesehatan 12 Bulan.">
@endpush

@section('content')
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Petunjuk Penggunaan</h1>
                        <p class="mb-0">Panduan langkah demi langkah untuk pasien dan pendamping keluarga di Klik Farmasi.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="current">Petunjuk</li>
                </ol>
            </div>
        </nav>
    </div>

    <section id="tabs" class="tabs section">
        <div class="container" data-aos="fade-up">
            <div class="row g-4">
                <div class="col-lg-3">
                    <ul class="nav nav-tabs flex-column">
                        <li class="nav-item">
                            <a class="nav-link active show" data-bs-toggle="tab" href="#tab-masuk">1. Masuk &amp; Lengkapi Profil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-kelas">2. Kelas Hipertensi (Bln 1–6)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-monitoring" id="monitoring">3. Data Awal &amp; Cek Bulanan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-rapor">4. Rapor Kesehatan 12 Bulan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-bantuan" id="bantuan">5. Artikel &amp; Bantuan Apoteker</a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-9">
                    <div class="tab-content">
                        <div class="tab-pane active show" id="tab-masuk">
                            <h3>1. Masuk dengan Akun Google &amp; Lengkapi Profil</h3>
                            <p class="fst-italic">Pendaftaran dan login kini praktis menggunakan akun Google tanpa formulir panjang dan tanpa kode pendaftaran.</p>
                            <ol class="lh-lg">
                                <li>Klik tombol <strong>Masuk</strong> di kanan atas halaman, lalu pilih <strong>Lanjutkan dengan Google</strong>.</li>
                                <li>Saat pertama kali masuk, lengkapi data singkat: <strong>Unit Puskesmas</strong>, <strong>Nomor WhatsApp</strong>, <strong>Usia</strong>, dan <strong>Jenis Kelamin</strong>.</li>
                                <li>Setelah tersimpan, sistem otomatis membuatkan <strong>Kode Peserta</strong> untuk pemantauan kesehatan Anda.</li>
                            </ol>
                        </div>

                        <div class="tab-pane" id="tab-kelas">
                            <h3>2. Mengikuti Kelas Hipertensi (Bulan 1–6)</h3>
                            <p class="fst-italic">Materi singkat 2–4 menit per langkah yang dapat dibaca bersama pendamping keluarga.</p>
                            <ol class="lh-lg">
                                <li>Buka menu <strong>Kelas Hipertensi</strong> di dashboard pasien (pastikan Anda sudah mengisi <strong>Data Awal</strong> terlebih dahulu).</li>
                                <li>Selesaikan langkah materi mingguan secara berurutan: <strong>Poster Visual</strong> (klik gambar untuk memperbesar), <strong>Artikel Ringkas</strong>, <strong>Tebak Mitos/Fakta</strong>, dan <strong>Video Edukasi</strong>.</li>
                                <li>Setelah semua minggu dalam 1 bulan selesai, kerjakan <strong>Evaluasi Pindah Bulan</strong> (kuis singkat + catatan tensi &amp; keluhan obat) untuk membuka bulan berikutnya.</li>
                                <li>Seluruh materi yang sudah selesai tetap dapat dibaca ulang kapan saja.</li>
                            </ol>
                        </div>

                        <div class="tab-pane" id="tab-monitoring">
                            <h3>3. Mengisi Data Awal &amp; Cek Bulanan (Bulan 1–12)</h3>
                            <p class="fst-italic">Catat perkembangan tekanan darah dan keamanan obat secara rutin setiap bulan.</p>
                            <ol class="lh-lg">
                                <li>Buka menu <strong>Cek Bulanan</strong> dan pilih periode (<strong>Data Awal</strong> atau <strong>Bulan 1–12</strong>).</li>
                                <li>Masukkan <strong>Tanggal Periksa</strong>, tempat pengukuran, serta <strong>Angka Atas (Sistol)</strong> dan <strong>Angka Bawah (Diastol)</strong>.</li>
                                <li>Isi daftar obat yang diminum, konsumsi jamu/herbal (bila ada), serta ada tidaknya <strong>keluhan setelah minum obat (ESO)</strong>.</li>
                                <li>Klik <strong>Simpan</strong>. Jika Anda melaporkan keluhan obat, apoteker puskesmas akan menuliskan saran tindak lanjut yang tampil di dashboard &amp; rapor Anda.</li>
                            </ol>
                        </div>

                        <div class="tab-pane" id="tab-rapor">
                            <h3>4. Melihat &amp; Mencetak Rapor Kesehatan 12 Bulan</h3>
                            <p class="fst-italic">Rekam perkembangan 1 tahun penuh dalam 1 dokumen rapi yang bisa dibawa saat kontrol ke dokter.</p>
                            <ol class="lh-lg">
                                <li>Buka menu <strong>Rapor Kesehatan</strong> di dashboard pasien.</li>
                                <li>Anda dapat memilih rentang tampilan: <strong>Semua (12 Bulan)</strong>, <strong>Bulan 1–6</strong>, atau <strong>Bulan 7–12</strong>.</li>
                                <li>Klik tombol <strong>Cetak / Simpan PDF</strong> untuk mencetak atau menyimpan rapor sebagai file PDF di HP maupun laptop.</li>
                            </ol>
                        </div>

                        <div class="tab-pane" id="tab-bantuan">
                            <h3>5. Artikel, Tanya Jawab &amp; Bantuan Apoteker</h3>
                            <p class="fst-italic">Informasi terpercaya dan layanan konsultasi gratis dari tim farmasi Universitas Alma Ata.</p>
                            <ol class="lh-lg">
                                <li>Baca artikel edukasi pada menu <strong>Artikel</strong> (Hipertensi Non-Kehamilan &amp; Kehamilan) dan materi gratis pada menu <strong>Informasi &rarr; Unduhan</strong>.</li>
                                <li>Di dalam dashboard pasien, gunakan menu <strong>Tanya Apoteker</strong> untuk terhubung langsung via WhatsApp dengan apoteker puskesmas atau tim Klik Farmasi.</li>
                                <li>Untuk bantuan teknis, hubungi WhatsApp Admin Klik Farmasi di <strong>+62 877-3998-1693</strong>.</li>
                            </ol>
                            <div class="alert alert-light border mt-3 small mb-0" style="color: #0F172A;">
                                <strong>Penting:</strong> Klik Farmasi bukan layanan gawat darurat. Bila tekanan darah &ge;180/120 mmHg atau muncul nyeri dada/sesak berat, segera menuju IGD terdekat.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="call-to-action" class="call-to-action section accent-background">
        <div class="container">
            <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
                <div class="col-xl-10 text-center">
                    <h3>Siap Memulai Kelas Hipertensi?</h3>
                    <p>Masuk dengan akun Google Anda untuk mulai belajar bertahap dan memantau tekanan darah selama 12 bulan.</p>
                    <a class="cta-btn" href="{{ auth()->check() && auth()->user()->isPasien() ? route('pasien.kelas.index') : route('kelas.preview') }}">
                        Mulai Kelas Hipertensi
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
