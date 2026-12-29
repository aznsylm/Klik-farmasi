@extends('layouts.pasien')

@section('title', 'Kelas Hipertensi')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Kelas Hipertensi</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-lock fa-3x text-muted mb-3"></i>
                <h4 class="font-weight-bold text-dark">Kelompok Pemantauan Rutin</h4>
                <p class="text-muted mx-auto" style="max-width: 520px;">
                    Saat ini akun Anda (<strong>{{ $user->kode_peserta ?? '-' }}</strong>) terdaftar dalam kelompok pemantauan rutin. Anda tetap dapat menggunakan fitur <strong>Cek Bulanan</strong>, <strong>Catat Tensi</strong>, <strong>Obat Saya</strong>, <strong>Rapor Kesehatan</strong>, serta membaca artikel kesehatan secara bebas.
                </p>
                <div class="mt-3">
                    <a href="{{ route('pasien.monitoring.index') }}" class="btn btn-primary mr-2 mb-2">
                        Cek Bulanan
                    </a>
                    <a href="{{ route('pasien.rapor.index') }}" class="btn btn-outline-primary mb-2">
                        Lihat Rapor Kesehatan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
