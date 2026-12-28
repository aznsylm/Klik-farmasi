@extends('layouts.medicio')

@section('title', 'Syarat & Ketentuan — Klik Farmasi')

@section('content')
    <section class="kp-page-head">
        <div class="container">
            <nav class="kp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}">Beranda</a>
                <span>/</span>
                <span>Syarat &amp; Ketentuan</span>
            </nav>
            <h1>Syarat &amp; Ketentuan</h1>
            <p class="mb-0">Ketentuan penggunaan layanan edukasi dan pemantauan Klik Farmasi.</p>
        </div>
    </section>

    <section class="kp-section" style="padding: 44px 0 72px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="kp-detail-card kp-prose">
                        <div class="p-3 rounded-2 mb-4 small" style="background-color: #FFFBEB; border: 1px solid #FDE68A; color: #78350F;">
                            <strong>Penting:</strong> Klik Farmasi adalah platform edukasi dan pemantauan mandiri, <strong>bukan layanan gawat darurat medis</strong>. Apabila tekanan darah mencapai &ge;180/120 mmHg atau muncul keluhan berat (nyeri dada, sesak napas, sakit kepala hebat, pandangan kabur), segera menuju IGD atau fasilitas kesehatan terdekat.
                        </div>

                        <h2 class="h5 mt-0">1. Ruang Lingkup Layanan</h2>
                        <p>
                            Klik Farmasi menyediakan edukasi hipertensi, Kelas Hipertensi Keluarga, pengingat minum obat, serta pencatatan tekanan darah dan dugaan efek samping obat (ESO) untuk membantu komunikasi pasien dengan tenaga kesehatan.
                        </p>

                        <h2 class="h5">2. Keputusan Medis</h2>
                        <p>
                            Seluruh penilaian klinis, penyesuaian dosis obat, maupun penghentian terapi tetap menjadi kewenangan dokter dan apoteker. Jangan menghentikan atau menggandakan obat hipertensi tanpa arahan tenaga kesehatan.
                        </p>

                        <h2 class="h5">3. Hak Cipta</h2>
                        <p class="mb-0">
                            Seluruh materi edukasi, desain, dan sistem Klik Farmasi merupakan hak cipta Kelompok Peneliti &amp; Program Studi S1 Farmasi, Universitas Alma Ata Yogyakarta.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
