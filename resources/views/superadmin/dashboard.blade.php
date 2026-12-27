@extends('layouts.superadmin')
@section('title', 'Dashboard Super Admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0">Dashboard Super Admin</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active">Ringkasan Sistem</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        {{-- Ringkasan Statistik (Clean, Tanpa Ikon Watermark & Tanpa Gradient) --}}
        <div class="row">
            <div class="col-6 col-lg-3 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase mb-1">Puskesmas</div>
                        <div class="h2 font-weight-bold mb-1" style="color: var(--kf-primary);">{{ $totalPuskesmas ?? 0 }}</div>
                        <div class="small text-muted mb-2">{{ $activePuskesmas ?? 0 }} unit aktif</div>
                        <a href="{{ route('superadmin.puskesmas.index') }}" class="small font-weight-bold">Kelola Puskesmas &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase mb-1">Staf (Admin &amp; Mahasiswa)</div>
                        <div class="h2 font-weight-bold mb-1" style="color: var(--kf-primary);">{{ $totalAdmin }}</div>
                        <div class="small text-muted mb-2">Pengelola &amp; peneliti</div>
                        <a href="{{ route('superadmin.admin') }}" class="small font-weight-bold">Kelola Staf &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase mb-1">Akun Pasien</div>
                        <div class="h2 font-weight-bold mb-1" style="color: var(--kf-primary);">{{ $totalPasien }}</div>
                        <div class="small text-muted mb-2">Terdaftar lintas unit</div>
                        <a href="{{ route('superadmin.pasien') }}" class="small font-weight-bold">Kelola Pasien &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase mb-1">Dugaan ESO Pending</div>
                        <div class="h2 font-weight-bold mb-1" style="color: {{ ($esoPendingCount ?? 0) > 0 ? '#D97706' : '#0F766E' }};">
                            {{ $esoPendingCount ?? 0 }}
                        </div>
                        <div class="small text-muted mb-2">Menunggu tindak lanjut</div>
                        <a href="{{ route('superadmin.riset.status-kelas') }}" class="small font-weight-bold">Status Kelas &amp; Ekspor &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Aksi Cepat --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title font-weight-bold mb-0">Aksi Cepat</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-6 col-lg-3 mb-2 mb-lg-0">
                        <a href="{{ route('superadmin.puskesmas.index') }}" class="btn btn-primary btn-block">
                            Kelola Puskesmas
                        </a>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 mb-2 mb-lg-0">
                        <button type="button" class="btn btn-outline-primary btn-block" data-toggle="modal" data-target="#modalTambahAdmin">
                            Tambah Staf Baru
                        </button>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 mb-2 mb-sm-0">
                        <a href="{{ route('superadmin.kurikulum.index') }}" class="btn btn-outline-primary btn-block">
                            Kurikulum Kelas
                        </a>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="{{ route('superadmin.riset.status-kelas') }}" class="btn btn-outline-secondary btn-block">
                            Status Kelas &amp; Ekspor SPSS
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('components.superadmin.modal-tambah-user', ['role' => 'admin'])
@include('components.superadmin.modal-scripts')
@endsection
