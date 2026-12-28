@extends('layouts.medicio')

@section('title', 'Kebijakan Privasi — Klik Farmasi')

@section('content')
    <section class="kp-page-head">
        <div class="container">
            <nav class="kp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}">Beranda</a>
                <span>/</span>
                <span>Kebijakan Privasi</span>
            </nav>
            <h1>Kebijakan Privasi</h1>
            <p class="mb-0">Perlindungan data pribadi dan data kesehatan peserta di platform Klik Farmasi.</p>
        </div>
    </section>

    <section class="kp-section" style="padding: 44px 0 72px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="kp-detail-card kp-prose">
                        <p class="text-muted small mb-4">Terakhir diperbarui: {{ now()->format('d F Y') }}</p>

                        <h2 class="h5 mt-0">1. Data yang Kami Kumpulkan</h2>
                        <p>
                            Saat Anda masuk menggunakan akun Google dan melengkapi profil, Klik Farmasi menyimpan nama, alamat email, nomor WhatsApp, usia, jenis kelamin, puskesmas pilihan, serta catatan pemantauan tekanan darah, jadwal obat, herbal, dan dugaan efek samping obat (ESO) yang Anda input secara sukarela.
                        </p>

                        <h2 class="h5">2. Tujuan Penggunaan Data</h2>
                        <ul>
                            <li>Mengirimkan pengingat minum obat dan pendampingan pengelolaan hipertensi.</li>
                            <li>Menyajikan riwayat dan rapor pemantauan kesehatan Anda sendiri.</li>
                            <li>Mendukung evaluasi program edukasi &amp; penelitian Prodi S1 Farmasi Universitas Alma Ata menggunakan <strong>Kode Peserta anonim</strong> tanpa menyertakan identitas pribadi dalam publikasi ilmiah.</li>
                        </ul>

                        <h2 class="h5">3. Kerahasiaan &amp; Hak Akses</h2>
                        <p>
                            Data kesehatan Anda tidak ditampilkan kepada peserta lain dan tidak dibagikan ke pihak ketiga komersial. Akses data dibatasi hanya untuk Anda sendiri, tenaga kesehatan di puskesmas terkait, serta tim peneliti berwenang.
                        </p>

                        <h2 class="h5">4. Kontak &amp; Permintaan Penghapusan Data</h2>
                        <p class="mb-0">
                            Untuk pertanyaan privasi atau permintaan penghapusan akun, hubungi Tim Klik Farmasi (Program Studi S1 Farmasi, Universitas Alma Ata) melalui email <strong>klikfarmasi.official@gmail.com</strong> atau WhatsApp <strong>+62 877-3998-1693</strong>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
