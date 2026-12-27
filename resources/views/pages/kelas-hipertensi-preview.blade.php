@extends('layouts.medicio')

@section('title', 'Kelas Hipertensi - Klik Farmasi')

@section('content')
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Kelas Hipertensi</h1>
                        <p class="mb-0">Program edukasi bertahap Bulan 1â€“6 dan pemantauan kesehatan hingga Bulan 12 bersama tim farmasi Universitas Alma Ata.</p>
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

    {{-- Ringkasan Program & Alur Mengikuti --}}
    <section class="section py-5 bg-white">
        <div class="container">
            <div class="row align-items-start g-4">
                <div class="col-lg-7">
                    <p class="small fw-bold text-uppercase mb-2" style="color: var(--kf-primary); letter-spacing: 0.04em;">
                        Program Pendampingan Keluarga â€¢ 12 Bulan
                    </p>
                    <h2 class="h3 fw-bold mb-3" style="color: #0F172A;">
                        Edukasi Bertahap untuk Mengontrol Tekanan Darah di Rumah
                    </h2>
                    <p class="mb-4" style="color: #475569; line-height: 1.7;">
                        Kelas Hipertensi membantu pasien dan pendamping keluarga memahami cara minum obat yang teratur, pola makan rendah garam, penggunaan herbal yang aman, serta pencatatan tekanan darah dan keluhan obat secara rutin selama 12 bulan.
                    </p>

                    <div class="mb-4">
                        <div class="d-flex align-items-start mb-3">
                            <span class="fw-bold me-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 28px; height: 28px; border-radius: 6px; background-color: var(--kf-primary-soft); color: var(--kf-primary); border: 1px solid #99F6E4; font-size: 0.85rem;">1</span>
                            <div>
                                <div class="fw-bold" style="color: #0F172A;">Masuk dengan Akun Google</div>
                                <div class="small" style="color: #475569;">Daftar dan masuk langsung tanpa formulir panjang, lalu pilih unit Puskesmas Anda.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-3">
                            <span class="fw-bold me-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 28px; height: 28px; border-radius: 6px; background-color: var(--kf-primary-soft); color: var(--kf-primary); border: 1px solid #99F6E4; font-size: 0.85rem;">2</span>
                            <div>
                                <div class="fw-bold" style="color: #0F172A;">Isi Data Awal Tekanan Darah</div>
                                <div class="small" style="color: #475569;">Catat angka tensi awal dan daftar obat yang sedang diminum sebagai dasar pemantauan.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <span class="fw-bold me-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 28px; height: 28px; border-radius: 6px; background-color: var(--kf-primary-soft); color: var(--kf-primary); border: 1px solid #99F6E4; font-size: 0.85rem;">3</span>
                            <div>
                                <div class="fw-bold" style="color: #0F172A;">Ikuti Kelas (Bulan 1â€“6) &amp; Cek Bulanan (Bulan 1â€“12)</div>
                                <div class="small" style="color: #475569;">Materi ringan 2â€“4 menit per langkah, dilanjutkan pencatatan bulanan hingga Rapor 12 Bulan siap cetak.</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @auth
                            <a href="{{ Auth::user()->isPasien() ? route('pasien.kelas.index') : route('dashboard') }}"
                                class="btn fw-bold px-4 py-2 text-white"
                                style="background-color: var(--kf-primary); border-color: var(--kf-primary); border-radius: 6px;">
                                Buka Kelas Hipertensi
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="btn fw-bold px-4 py-2 text-white"
                                style="background-color: var(--kf-primary); border-color: var(--kf-primary); border-radius: 6px;">
                                Masuk dengan Google
                            </a>
                        @endauth
                        <a href="{{ route('petunjuk') }}" class="btn btn-outline-secondary px-4 py-2"
                            style="border-radius: 6px; color: #0F172A; border-color: #CBD5E1;">
                            Lihat Petunjuk
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="p-4 h-100" style="background-color: #F8FAFC; border: 1px solid #CBD5E1; border-left: 4px solid var(--kf-primary); border-radius: 8px;">
                        <h3 class="h6 fw-bold text-uppercase mb-3" style="color: #0F172A; letter-spacing: 0.03em;">
                            Isi Program di Dalam Kelas
                        </h3>
                        <ul class="list-unstyled mb-0 small" style="color: #0F172A; line-height: 1.7;">
                            <li class="pb-2 mb-2 border-bottom" style="border-color: #E2E8F0 !important;">
                                <strong>Poster Visual:</strong> Ringkasan gambar edukasi yang mudah dibaca pasien dan keluarga.
                            </li>
                            <li class="pb-2 mb-2 border-bottom" style="border-color: #E2E8F0 !important;">
                                <strong>Artikel Ringkas:</strong> Penjelasan praktis dari tim farmasi mengenai obat dan gaya hidup.
                            </li>
                            <li class="pb-2 mb-2 border-bottom" style="border-color: #E2E8F0 !important;">
                                <strong>Tebak Mitos / Fakta:</strong> Meluruskan kebiasaan keliru dengan penjelasan langsung apoteker.
                            </li>
                            <li class="pb-2 mb-2 border-bottom" style="border-color: #E2E8F0 !important;">
                                <strong>Video Edukasi &amp; Evaluasi:</strong> Video singkat serta evaluasi bulanan untuk membuka tahap berikutnya.
                            </li>
                            <li>
                                <strong>Cek Bulanan &amp; Rapor 12 Bulan:</strong> Rekaman tensi, obat, herbal, dan keluhan (ESO) yang dapat dicetak untuk kontrol ke dokter.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Daftar Kurikulum 6 Bulan --}}
    <section class="section light-background py-5" style="border-top: 1px solid #E2E8F0;">
        <div class="container">
            <div class="section-title pb-3" data-aos="fade-up">
                <h2>Kurikulum Kelas Hipertensi (Bulan 1â€“6)</h2>
                <p>Materi disusun bertahap dari pengenalan hipertensi hingga kemandirian keluarga</p>
            </div>

            <div class="row g-3">
                @foreach ($months as $m)
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <div class="bg-white h-100 p-4" style="border: 1px solid #CBD5E1; border-radius: 8px;">
                            <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom" style="border-color: #E2E8F0 !important;">
                                <strong class="small text-uppercase" style="color: var(--kf-primary);">{{ $m->label }}</strong>
                                <span class="small" style="color: #475569;">{{ $m->cadence }}</span>
                            </div>
                            <h3 class="h6 fw-bold mb-2" style="color: #0F172A;">{{ $m->title }}</h3>
                            <ul class="small ps-3 mb-0" style="color: #475569; line-height: 1.6;">
                                @foreach ($m->weeks as $w)
                                    <li class="mb-1"><strong style="color: #0F172A;">{{ $w->label }}:</strong> {{ $w->title }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
