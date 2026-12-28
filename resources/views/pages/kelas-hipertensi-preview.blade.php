@extends('layouts.medicio')

@section('title', 'Kelas Hipertensi — Klik Farmasi')
@section('description', 'Program Kelas Hipertensi 6 bulan dan pemantauan kesehatan 12 bulan bersama apoteker Universitas Alma Ata dan pendamping keluarga.')

@section('content')
    <section class="kp-page-head">
        <div class="container">
            <nav class="kp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}">Beranda</a>
                <span>/</span>
                <span>Kelas Hipertensi</span>
            </nav>

            <span class="kp-eyebrow">Program Pendampingan Keluarga &bull; 12 Bulan</span>
            <h1>Kelas Hipertensi</h1>
            <p>Edukasi bertahap selama 6 bulan bersama keluarga, dilanjutkan Cek Bulanan hingga Bulan 12 dan Rapor Kesehatan siap cetak untuk kontrol ke dokter.</p>

            <div class="d-flex flex-wrap gap-2 mt-2">
                @auth
                    <a href="{{ Auth::user()->isPasien() ? route('pasien.kelas.index') : route('dashboard') }}" class="kp-btn kp-btn-primary">
                        Buka Kelas Hipertensi <i class="bi bi-arrow-right"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="kp-btn kp-btn-primary">
                        Masuk dengan Google <i class="bi bi-arrow-right"></i>
                    </a>
                @endauth
                <a href="{{ route('petunjuk') }}" class="kp-btn kp-btn-outline">Lihat Petunjuk</a>
            </div>
        </div>
    </section>

    {{-- Alur & Komponen Materi --}}
    <section class="kp-section kp-section-white" style="padding: 56px 0;">
        <div class="container">
            <div class="row gy-4 align-items-start">
                <div class="col-lg-7">
                    <span class="kp-eyebrow">Alur Mengikuti</span>
                    <h2 class="kp-h2">Tiga langkah mudah dari rumah.</h2>
                    <div class="row gy-4 mt-2">
                        <div class="col-12">
                            <div class="kp-guide-card mb-0" style="padding: 20px 22px;">
                                <div class="kp-guide-head mb-2">
                                    <span class="kp-guide-num">1</span>
                                    <h2>Masuk dengan Akun Google</h2>
                                </div>
                                <p class="text-muted small mb-0">Daftar cepat tanpa formulir panjang, lalu pilih unit puskesmas tempat Anda kontrol.</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="kp-guide-card mb-0" style="padding: 20px 22px;">
                                <div class="kp-guide-head mb-2">
                                    <span class="kp-guide-num">2</span>
                                    <h2>Isi Data Awal Tekanan Darah</h2>
                                </div>
                                <p class="text-muted small mb-0">Catat tensi awal dan daftar obat rutin sebagai dasar pemantauan perkembangan 12 bulan.</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="kp-guide-card mb-0" style="padding: 20px 22px;">
                                <div class="kp-guide-head mb-2">
                                    <span class="kp-guide-num">3</span>
                                    <h2>Ikuti Kelas (Bulan 1–6) &amp; Cek Bulanan (Bulan 1–12)</h2>
                                </div>
                                <p class="text-muted small mb-0">Materi ringan 2–4 menit per langkah bersama keluarga, dilanjutkan pencatatan bulanan hingga Rapor 12 Bulan siap cetak.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="kp-side-card mb-0" style="border-left: 4px solid var(--pub-emerald);">
                        <h4>Isi Program di Dalam Kelas</h4>
                        <ul class="list-unstyled mb-0 small" style="color: var(--pub-body); line-height: 1.75;">
                            <li class="pb-2 mb-2 border-bottom">
                                <strong style="color: var(--pub-navy);">Poster Visual:</strong> Ringkasan gambar edukasi yang mudah dibaca dan dapat diperbesar.
                            </li>
                            <li class="pb-2 mb-2 border-bottom">
                                <strong style="color: var(--pub-navy);">Artikel Ringkas:</strong> Penjelasan praktis dari tim farmasi mengenai obat dan gaya hidup.
                            </li>
                            <li class="pb-2 mb-2 border-bottom">
                                <strong style="color: var(--pub-navy);">Tebak Mitos / Fakta:</strong> Meluruskan kebiasaan keliru dengan penjelasan apoteker.
                            </li>
                            <li class="pb-2 mb-2 border-bottom">
                                <strong style="color: var(--pub-navy);">Video &amp; Evaluasi Bulanan:</strong> Video singkat serta kuis ringan untuk membuka bulan berikutnya.
                            </li>
                            <li>
                                <strong style="color: var(--pub-navy);">Rapor 12 Bulan:</strong> Ringkasan tensi, obat, herbal, dan keluhan ESO siap cetak untuk dokter.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kurikulum 6 Bulan (Pita Navy) --}}
    <section class="kp-section kp-program" style="padding: 64px 0;">
        <div class="container">
            <div class="kp-head">
                <span class="kp-eyebrow">Kurikulum Resmi</span>
                <h2 class="kp-h2">Kurikulum Kelas Hipertensi (Bulan 1–6)</h2>
                <p class="kp-sub mb-0">Materi disusun bertahap dari pengenalan hipertensi hingga kemandirian keluarga dalam menjaga tekanan darah.</p>
            </div>

            <div class="row gy-4">
                @foreach ($months as $m)
                    <div class="col-lg-4 col-md-6">
                        <div class="h-100 p-4 rounded-3" style="background-color: var(--pub-navy-2); border: 1px solid rgba(255,255,255,0.12);">
                            <div class="d-flex justify-content-between align-items-center pb-2 mb-3" style="border-bottom: 1px solid rgba(255,255,255,0.12);">
                                <span class="small fw-bold text-uppercase" style="color: var(--pub-gold); letter-spacing: .06em;">{{ $m->label }}</span>
                                <span class="small" style="color: rgba(255,255,255,0.62);">{{ $m->cadence }}</span>
                            </div>
                            <h3 class="h6 fw-bold text-white mb-3">{{ $m->title }}</h3>
                            <ul class="small ps-3 mb-0" style="color: rgba(255,255,255,0.78); line-height: 1.65;">
                                @foreach ($m->weeks as $w)
                                    <li class="mb-1"><strong class="text-white">{{ $w->label }}:</strong> {{ $w->title }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
