@extends('layouts.superadmin')
@section('title', 'Data Staf')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Data Staf</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Data Staf</li>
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
                        <form id="filterStafForm" method="GET" action="{{ route('superadmin.admin') }}" class="form-row align-items-center">
                            <div class="col-12 col-sm-5 mb-2 mb-sm-0">
                                <input type="search" name="search" class="form-control form-control-sm"
                                       placeholder="Cari nama, email, atau WA..." value="{{ request('search') }}" autocomplete="off">
                            </div>
                            <div class="col-6 col-sm-3 mb-2 mb-sm-0">
                                <select name="role" class="form-control form-control-sm" aria-label="Filter Peran">
                                    <option value="">Semua Peran</option>
                                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin Puskesmas</option>
                                    <option value="mahasiswa" {{ request('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa Peneliti</option>
                                </select>
                            </div>
                            <div class="col-6 col-sm-4">
                                <select name="puskesmas_id" class="form-control form-control-sm" aria-label="Filter Puskesmas">
                                    <option value="">Semua Puskesmas</option>
                                    @foreach ($puskesmasList as $pkm)
                                        <option value="{{ $pkm->id }}" {{ (string) request('puskesmas_id') === (string) $pkm->id ? 'selected' : '' }}>
                                            {{ $pkm->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="col-2 col-md-3 text-right">
                        <button type="button" class="btn btn-primary btn-aksi" data-toggle="modal" data-target="#modalTambahAdmin"
                                title="Tambah Staf" aria-label="Tambah Staf">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div id="stafTableContainer">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Nama</th>
                                    <th>Peran</th>
                                    <th>Email</th>
                                    <th>Nomor WA</th>
                                    <th>Puskesmas</th>
                                    <th class="text-center" style="width: 115px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    @php
                                        $userPayload = [
                                            'id' => $user->id,
                                            'name' => $user->name,
                                            'email' => $user->email,
                                            'nomor_hp' => $user->nomor_hp,
                                            'jenis_kelamin' => $user->jenis_kelamin,
                                            'usia' => $user->usia,
                                            'puskesmas' => $user->puskesmas,
                                            'puskesmas_name' => $user->role === 'mahasiswa' ? 'Lintas Semua Puskesmas' : $user->puskesmasName(),
                                            'role' => $user->role,
                                            'created_at' => optional($user->created_at)->format('d M Y, H:i') ?? '-',
                                            'clinical_count' => 0,
                                        ];
                                    @endphp
                                    <tr>
                                        <td>{{ $users->firstItem() + $loop->index }}</td>
                                        <td class="font-weight-bold">{{ $user->name }}</td>
                                        <td>
                                            @if ($user->role === 'mahasiswa')
                                                <span class="badge badge-info">Mahasiswa Peneliti</span>
                                            @else
                                                <span class="badge badge-primary">Admin Puskesmas</span>
                                            @endif
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->nomor_hp ?? '-' }}</td>
                                        <td>{{ $user->role === 'mahasiswa' ? 'Semua Puskesmas' : $user->puskesmasName() }}</td>
                                        <td class="text-center">
                                            <div class="aksi-group">
                                                <button type="button" class="btn btn-info btn-aksi"
                                                        data-user="{{ json_encode($userPayload) }}"
                                                        onclick="showDetailModalFromBtn(this)"
                                                        title="Detail Staf" aria-label="Detail Staf">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-aksi"
                                                        data-user="{{ json_encode($userPayload) }}"
                                                        onclick="showEditModalFromBtn(this)"
                                                        title="Edit Staf" aria-label="Edit Staf">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-aksi"
                                                        data-user="{{ json_encode($userPayload) }}"
                                                        onclick="showDeleteUserModal(this)"
                                                        title="Hapus Staf" aria-label="Hapus Staf">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada data staf yang sesuai.</td>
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

@include('components.superadmin.modal-tambah-user', ['role' => 'admin'])
@include('components.superadmin.modal-detail-user')
@include('components.superadmin.modal-edit-user')
@include('components.superadmin.modal-scripts')
@endsection

@section('additional_scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    window.kfBindLiveSearch('#filterStafForm', '#stafTableContainer');
});
</script>
@endsection
