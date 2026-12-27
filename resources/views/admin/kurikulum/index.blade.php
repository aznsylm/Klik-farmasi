@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Kurikulum Kelas Hipertensi')

@section('content')
@php
    $prefix = Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.';
@endphp
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Kurikulum Kelas Hipertensi</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route($prefix . 'dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Kurikulum Kelas</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold mb-0">Daftar Bulan Kurikulum (Bulan 1–6)</h3>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width: 110px;">Bulan</th>
                                <th>Judul Tema</th>
                                <th style="width: 130px;">Jadwal</th>
                                <th class="text-center" style="width: 90px;">Minggu</th>
                                <th class="text-center" style="width: 120px;">Nilai Minimal</th>
                                <th class="text-center" style="width: 150px;">Versi &amp; Status</th>
                                <th class="text-center" style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($months as $month)
                                <tr>
                                    <td class="font-weight-bold text-dark align-middle">{{ $month->label }}</td>
                                    <td class="text-dark align-middle">{{ $month->title }}</td>
                                    <td class="text-dark align-middle">{{ $month->cadence }}</td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-light border text-dark">{{ $month->published_weeks_count }}/{{ $month->weeks_count }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        @if ((int) $month->passing_score > 0)
                                            <span class="badge badge-warning">{{ $month->passing_score }}</span>
                                        @else
                                            <span class="text-muted small">Tanpa batas</span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-light border text-dark mr-1">{{ $month->version_label ?? 'v1.0' }}</span>
                                        @if ($month->status === 'published')
                                            <span class="badge badge-success">Published</span>
                                        @else
                                            <span class="badge badge-secondary">Draft</span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="aksi-group">
                                            <a href="{{ route($prefix . 'kurikulum.weeks', $month) }}"
                                               class="btn btn-info btn-aksi" title="Kelola Materi Minggu" aria-label="Kelola Materi Minggu">
                                                <i class="fas fa-list"></i>
                                            </a>
                                            <a href="{{ route($prefix . 'kurikulum.month.edit', $month) }}"
                                               class="btn btn-warning btn-aksi" title="Edit Bulan &amp; Soal Evaluasi" aria-label="Edit Bulan dan Soal Evaluasi">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route($prefix . 'kurikulum.month.toggle', $month) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="btn btn-aksi {{ $month->status === 'published' ? 'btn-secondary' : 'btn-success' }}"
                                                        title="{{ $month->status === 'published' ? 'Jadikan Draft' : 'Publikasikan' }}"
                                                        aria-label="{{ $month->status === 'published' ? 'Jadikan Draft' : 'Publikasikan' }}">
                                                    <i class="fas {{ $month->status === 'published' ? 'fa-eye-slash' : 'fa-globe' }}"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada kurikulum bulan terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
