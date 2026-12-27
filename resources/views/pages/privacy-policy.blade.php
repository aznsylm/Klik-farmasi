@extends('layouts.medicio')

@section('title', 'Kebijakan Privasi - Klik Farmasi')

@section('content')
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Kebijakan Privasi</h1>
                        <p class="mb-0">Perlindungan data pribadi dan data kesehatan peserta di platform Klik Farmasi.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="current">Kebijakan Privasi</li>
                </ol>
            </div>
        </nav>
    </div>

    <section class="section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
                        <p class="text-muted small mb-4">Terakhir diperbarui: {{ now()->format('d F Y') }}</p>

                        <h5 class="fw-bold mb-2" style="color: var(--kf-primary-dark);">1. Data yang Kami Kumpulkan</h5>
                        <p class="text-secondary mb-4">
                            Saat Anda masuk menggunakan akun Google dan melengkapi profil, Klik Farmasi menyimpan nama, alamat email, nomor WhatsApp, usia, jenis kelamin, puskesmas pilihan, serta catatan pemantauan tekanan darah, jadwal obat, herbal, dan dugaan efek samping obat (ESO) yang Anda input secara sukarela.
                        </p>

                        <h5 class="fw-bold mb-2" style="color: var(--kf-primary-dark);">2. Tujuan Penggunaan Data</h5>
                        <ul class="text-secondary mb-4">
                            <li>Mengirimkan pengingat minum obat dan pendampingan pengelolaan hipertensi.</li>
                            <li>Menyajikan riwayat dan rapor pemantauan kesehatan Anda sendiri.</li>
                            <li>Mendukung evaluasi program edukasi &amp; penelitian Prodi S1 Farmasi Universitas Alma Ata menggunakan <strong>Kode Peserta anonim</strong> tanpa menyertakan identitas pribadi dalam publikasi ilmiah.</li>
                        </ul>

                        <h5 class="fw-bold mb-2" style="color: var(--kf-primary-dark);">3. Kerahasiaan &amp; Hak Akses</h5>
                        <p class="text-secondary mb-4">
                            Data kesehatan Anda tidak ditampilkan kepada peserta lain dan tidak dibagikan ke pihak ketiga komersial. Akses data dibatasi hanya untuk Anda sendiri, tenaga kesehatan di puskesmas terkait, serta tim peneliti berwenang.
                        </p>

                        <h5 class="fw-bold mb-2" style="color: var(--kf-primary-dark);">4. Kontak &amp; Permintaan Penghapusan Data</h5>
                        <p class="text-secondary mb-0">
                            Untuk pertanyaan privasi atau permintaan penghapusan akun, hubungi Tim Klik Farmasi (Program Studi S1 Farmasi, Universitas Alma Ata) melalui email <strong>klikfarmasi.official@gmail.com</strong> atau WhatsApp <strong>+62 877-3998-1693</strong>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
