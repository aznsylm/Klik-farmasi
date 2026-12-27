@extends('layouts.medicio')

@section('title', 'Kelas Hipertensi Keluarga - Klik Farmasi')

@section('content')
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Kelas Hipertensi Keluarga</h1>
                        <p class="mb-0">Program edukasi bertahap Bulan 1–6 &amp; pemantauan lanjutan Sahabat Hipertensi (Bulan 6–12) bersama tim farmasi Universitas Alma Ata.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="current">Kelas Hipertensi</li>
                </ol>
            </div>
        </nav>
    </div>

    <section class="section light-background py-5">
        <div class="container">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5 mb-5"
                style="background-color: #0F766E; color: #fff;">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge rounded-pill px-3 py-2 mb-3 fw-bold" style="background-color: #D97706; color: #115E59;">
                            PROGRAM PENDAMPINGAN KELUARGA • BULAN 1–12
                        </span>
                        <h2 class="fw-bold text-white mb-3">Belajar Santai 2–4 Menit per Langkah untuk Melindungi Keluarga</h2>
                        <p class="mb-4" style="color: rgba(255,255,255,0.9);">
                            Dilengkapi Poster Visual, Artikel Ringkas, Game Tebak Mitos/Fakta "Kata Apoteker", Video Edukasi, Evaluasi Bulanan, Grafik Tekanan Darah, serta Monitoring Efek Samping Obat (ESO).
                        </p>
                        <a href="{{ route('login') }}" class="btn btn-lg fw-bold rounded-3 px-4"
                            style="background-color: #D97706; color: #fff; border: none;">
                            <i class="bi bi-google me-2"></i> Masuk dengan Google untuk Mulai
                        </a>
                    </div>
                    <div class="col-lg-4 text-center">
                        <div class="rounded-4 p-4" style="background: rgba(255,255,255,0.12);">
                            <i class="bi bi-people-fill" style="font-size: 3.5rem; color: #f5d78e;"></i>
                            <div class="fw-bold mt-2">Gratis untuk Pasien &amp; Keluarga</div>
                            <div class="small" style="color: rgba(255,255,255,0.8);">Akses langsung di Dashboard Pasien setelah login Google</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-title pb-3" data-aos="fade-up">
                <h2>Kurikulum 6 Bulan Kelas Hipertensi</h2>
                <p>Dirancang bertahap dari membangun kesadaran hingga menjadi keluarga mandiri (Sahabat Hipertensi Bulan 6–12)</p>
            </div>

            <div class="row g-4">
                @foreach ($months as $m)
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                            <span class="badge rounded-pill px-3 py-1 mb-2 align-self-start"
                                style="background-color: #F0FDFA; color: #0F766E;">
                                {{ $m->label }} • {{ $m->cadence }}
                            </span>
                            <h5 class="fw-bold mb-2" style="color: #115E59;">{{ $m->title }}</h5>
                            <ul class="small text-muted ps-3 mb-0">
                                @foreach ($m->weeks as $w)
                                    <li class="mb-1"><strong>{{ $w->label }}:</strong> {{ $w->title }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
