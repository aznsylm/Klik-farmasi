@extends('layouts.superadmin')
@section('title', 'Data Akun Pasien')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Data Akun Pasien</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Data Akun Pasien</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-10 col-md-9">
                        <form id="filterPasienAccountForm" method="GET" action="{{ route('superadmin.pasien') }}" class="form-row align-items-center">
                            <div class="col-12 col-sm-5 mb-2 mb-sm-0">
                                <input type="search" name="search" class="form-control form-control-sm"
                                       placeholder="Cari kode, nama, email, atau WA..." value="{{ request('search') }}" autocomplete="off">
                            </div>
                            <div class="col-6 col-sm-4 mb-2 mb-sm-0">
                                <select name="puskesmas_id" class="form-control form-control-sm" aria-label="Filter Puskesmas">
                                    <option value="">Semua Puskesmas</option>
                                    @foreach ($puskesmasList as $pkm)
                                        <option value="{{ $pkm->id }}" {{ (string) request('puskesmas_id') === (string) $pkm->id ? 'selected' : '' }}>
                                            {{ $pkm->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 col-sm-3">
                                <select name="kelompok_rct" class="form-control form-control-sm" aria-label="Filter Kelompok Pasien">
                                    <option value="">Semua Kelompok</option>
                                    <option value="riset" {{ request('kelompok_rct') === 'riset' ? 'selected' : '' }}>Khusus Responden Riset</option>
                                    <option value="intervensi" {{ request('kelompok_rct') === 'intervensi' ? 'selected' : '' }}>Riset — Intervensi</option>
                                    <option value="kontrol" {{ request('kelompok_rct') === 'kontrol' ? 'selected' : '' }}>Riset — Kontrol</option>
                                    <option value="umum" {{ request('kelompok_rct') === 'umum' ? 'selected' : '' }}>Umum (Non-Riset)</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="col-2 col-md-3 text-right">
                        <button type="button" class="btn btn-primary btn-aksi" data-toggle="modal" data-target="#modalTambahPasien"
                                title="Tambah Pasien" aria-label="Tambah Pasien">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div id="pasienAccountTableContainer">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Kode &amp; Nama</th>
                                    <th>Kontak</th>
                                    <th>Puskesmas</th>
                                    <th>Kelompok</th>
                                    <th class="text-center" style="width: 145px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    @php
                                        $userPayload = [
                                            'id' => $user->id,
                                            'kode_peserta' => $user->kode_peserta ?? '-',
                                            'kelompok_rct' => $user->kelompok_rct ?? 'umum',
                                            'name' => $user->name,
                                            'email' => $user->email,
                                            'nomor_hp' => $user->nomor_hp,
                                            'jenis_kelamin' => $user->jenis_kelamin,
                                            'usia' => $user->usia,
                                            'puskesmas' => $user->puskesmas,
                                            'puskesmas_name' => $user->puskesmasName(),
                                            'role' => $user->role,
                                            'created_at' => optional($user->created_at)->format('d M Y, H:i') ?? '-',
                                            'clinical_count' => (int) ($user->catatan_tekanan_darah_count ?? 0) + (int) ($user->monitoring_bulanan_count ?? 0),
                                        ];
                                    @endphp
                                    <tr>
                                        <td>{{ $users->firstItem() + $loop->index }}</td>
                                        <td>
                                            <span class="badge badge-light border mr-1">{{ $user->kode_peserta ?? '-' }}</span>
                                            <strong>{{ $user->name }}</strong>
                                        </td>
                                        <td class="small">
                                            <div>{{ $user->email }}</div>
                                            <div class="text-muted">{{ $user->nomor_hp ?? '-' }}</div>
                                        </td>
                                        <td>{{ $user->puskesmasName() }}</td>
                                        <td>
                                            @if ($user->kelompok_rct === 'intervensi')
                                                <span class="badge badge-primary">Intervensi</span>
                                            @elseif ($user->kelompok_rct === 'kontrol')
                                                <span class="badge badge-secondary">Kontrol</span>
                                            @else
                                                <span class="badge badge-light border">Umum</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="aksi-group">
                                                <a href="{{ route('superadmin.pasienDetail', $user->id) }}"
                                                   class="btn btn-primary btn-aksi"
                                                   title="Monitoring Klinis Pasien" aria-label="Monitoring Klinis Pasien">
                                                    <i class="fas fa-heartbeat"></i>
                                                </a>
                                                <button type="button" class="btn btn-info btn-aksi"
                                                        data-user="{{ json_encode($userPayload) }}"
                                                        onclick="showDetailModalFromBtn(this)"
                                                        title="Detail Akun" aria-label="Detail Akun">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-aksi"
                                                        data-user="{{ json_encode($userPayload) }}"
                                                        onclick="showEditModalFromBtn(this)"
                                                        title="Edit Akun" aria-label="Edit Akun">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-aksi"
                                                        data-user="{{ json_encode($userPayload) }}"
                                                        onclick="showDeleteUserModal(this)"
                                                        title="Hapus Akun" aria-label="Hapus Akun">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada data akun pasien yang sesuai.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($users->hasPages())
                    <div class="card-footer d-flex justify-content-center">
                        {{ $users->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@include('components.superadmin.modal-tambah-user', ['role' => 'pasien'])
@include('components.superadmin.modal-detail-user')
@include('components.superadmin.modal-edit-user')
@include('components.superadmin.modal-scripts')
@endsection

@section('additional_scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    window.kfBindLiveSearch('#filterPasienAccountForm', '#pasienAccountTableContainer');
});
</script>
@endsection
