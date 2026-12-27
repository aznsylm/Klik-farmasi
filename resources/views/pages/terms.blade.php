@extends('layouts.medicio')

@section('title', 'Syarat & Ketentuan - Klik Farmasi')

@section('content')
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Syarat &amp; Ketentuan</h1>
                        <p class="mb-0">Ketentuan penggunaan layanan edukasi dan pemantauan Klik Farmasi.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="current">Syarat &amp; Ketentuan</li>
                </ol>
            </div>
        </nav>
    </div>

    <section class="section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
                        <div class="alert alert-warning rounded-3 mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Penting:</strong> Klik Farmasi adalah platform edukasi dan pemantauan mandiri, <strong>bukan layanan gawat darurat medis</strong>. Apabila tekanan darah mencapai â‰¥180/120 mmHg atau muncul keluhan berat (nyeri dada, sesak napas, sakit kepala hebat, pandangan kabur), segera menuju IGD atau fasilitas kesehatan terdekat.
                        </div>

                        <h5 class="fw-bold mb-2" style="color: var(--kf-primary-dark);">1. Ruang Lingkup Layanan</h5>
                        <p class="text-secondary mb-4">
                            Klik Farmasi menyediakan edukasi hipertensi, Kelas Hipertensi Keluarga, pengingat minum obat, serta pencatatan tekanan darah dan dugaan efek samping obat (ESO) untuk membantu komunikasi pasien dengan tenaga kesehatan.
                        </p>

                        <h5 class="fw-bold mb-2" style="color: var(--kf-primary-dark);">2. Keputusan Medis</h5>
                        <p class="text-secondary mb-4">
                            Seluruh penilaian klinis, penyesuaian dosis obat, maupun penghentian terapi tetap menjadi kewenangan dokter dan apoteker. Jangan menghentikan atau menggandakan obat hipertensi tanpa arahan tenaga kesehatan.
                        </p>

                        <h5 class="fw-bold mb-2" style="color: var(--kf-primary-dark);">3. Hak Cipta</h5>
                        <p class="text-secondary mb-0">
                            Seluruh materi edukasi, desain, dan sistem Klik Farmasi merupakan hak cipta Kelompok Peneliti &amp; Program Studi S1 Farmasi, Universitas Alma Ata Yogyakarta.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
