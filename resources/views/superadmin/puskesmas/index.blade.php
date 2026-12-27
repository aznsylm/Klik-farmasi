@extends('layouts.superadmin')
@section('title', 'Kelola Puskesmas')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Kelola Puskesmas</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Puskesmas</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-10 col-md-9">
                        <form id="filterPuskesmasForm" method="GET" action="{{ route('superadmin.puskesmas.index') }}" class="form-row align-items-center">
                            <div class="col-12 col-sm-7 col-md-5 mb-2 mb-sm-0">
                                <input type="search" name="search" class="form-control form-control-sm"
                                       placeholder="Cari nama atau alamat puskesmas..." value="{{ request('search') }}" autocomplete="off">
                            </div>
                            <div class="col-12 col-sm-5 col-md-4">
                                <select name="mode" class="form-control form-control-sm" aria-label="Filter Mode Pengingat">
                                    <option value="">Semua Mode</option>
                                    <option value="obat" {{ request('mode') === 'obat' ? 'selected' : '' }}>Obat Hipertensi</option>
                                    <option value="suplemen" {{ request('mode') === 'suplemen' ? 'selected' : '' }}>Suplemen Kehamilan</option>
                                    <option value="keduanya" {{ request('mode') === 'keduanya' ? 'selected' : '' }}>Obat &amp; Suplemen</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="col-2 col-md-3 text-right">
                        <button type="button" class="btn btn-primary btn-aksi" data-toggle="modal" data-target="#modalTambahPuskesmas"
                                title="Tambah Puskesmas" aria-label="Tambah Puskesmas">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div id="puskesmasTableContainer">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Nama Puskesmas</th>
                                    <th>Mode Pengingat</th>
                                    <th>Staf / Pasien</th>
                                    <th>Link Masuk</th>
                                    <th>Status</th>
                                    <th class="text-center" style="width: 115px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($puskesmasList as $item)
                                    @php
                                        $loginLink = url('/login?puskesmas=' . $item->slug);
                                        $itemPayload = [
                                            'id' => $item->id,
                                            'name' => $item->name,
                                            'slug' => $item->slug,
                                            'mode_pengingat' => $item->mode_pengingat,
                                            'mode_label' => $item->modeLabel(),
                                            'nomor_wa_konsultasi' => $item->nomor_wa_konsultasi,
                                            'alamat' => $item->alamat,
                                            'is_active' => (bool) $item->is_active,
                                            'admins_count' => (int) $item->admins_count,
                                            'pasien_count' => (int) $item->pasien_count,
                                            'login_link' => $loginLink,
                                        ];
                                    @endphp
                                    <tr>
                                        <td>{{ $puskesmasList->firstItem() + $loop->index }}</td>
                                        <td>
                                            <strong>{{ $item->name }}</strong>
                                            @if ($item->alamat)
                                                <div class="small text-muted">{{ Str::limit($item->alamat, 55) }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->mode_pengingat === 'suplemen')
                                                <span class="badge badge-info">Suplemen</span>
                                            @elseif ($item->mode_pengingat === 'keduanya')
                                                <span class="badge badge-primary">Obat &amp; Suplemen</span>
                                            @else
                                                <span class="badge badge-secondary">Obat</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-light border">{{ $item->admins_count }} Admin</span>
                                            <span class="badge badge-light border">{{ $item->pasien_count }} Pasien</span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-primary btn-aksi"
                                                    onclick="window.kfCopy('{{ $loginLink }}', this)"
                                                    title="Salin Link Masuk Pasien" aria-label="Salin Link Masuk Pasien">
                                                <i class="fas fa-link"></i>
                                            </button>
                                        </td>
                                        <td>
                                            <form action="{{ route('superadmin.puskesmas.toggle', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-xs {{ $item->is_active ? 'btn-success' : 'btn-secondary' }}"
                                                        title="Klik untuk ubah status">
                                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-center">
                                            <div class="aksi-group">
                                                <button type="button" class="btn btn-info btn-aksi"
                                                        data-item="{{ json_encode($itemPayload) }}"
                                                        onclick="openDetailPuskesmas(this)"
                                                        title="Detail Puskesmas" aria-label="Detail Puskesmas">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-aksi"
                                                        data-item="{{ json_encode($itemPayload) }}"
                                                        onclick="openEditPuskesmas(this)"
                                                        title="Edit Puskesmas" aria-label="Edit Puskesmas">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-aksi"
                                                        data-item="{{ json_encode($itemPayload) }}"
                                                        onclick="openDeletePuskesmas(this)"
                                                        title="Hapus Puskesmas" aria-label="Hapus Puskesmas">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada data puskesmas yang sesuai.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($puskesmasList->hasPages())
                    <div class="card-footer d-flex justify-content-center">
                        {{ $puskesmasList->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Modal Detail Puskesmas -->
<div class="modal fade" id="modalDetailPuskesmas" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Detail Puskesmas</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th style="width: 38%;">Nama</th><td id="detPkmName" class="font-weight-bold"></td></tr>
                    <tr><th>Slug</th><td><code id="detPkmSlug"></code></td></tr>
                    <tr><th>Mode Pengingat</th><td id="detPkmMode"></td></tr>
                    <tr><th>WA Konsultasi</th><td id="detPkmWa"></td></tr>
                    <tr><th>Alamat</th><td id="detPkmAlamat"></td></tr>
                    <tr><th>Terdaftar</th><td id="detPkmCounts"></td></tr>
                    <tr><th>Status</th><td id="detPkmStatus"></td></tr>
                    <tr><th>Link Masuk Pasien</th><td><code id="detPkmLink" class="text-break"></code></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Puskesmas -->
<div class="modal fade" id="modalTambahPuskesmas" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('superadmin.puskesmas.store') }}" class="modal-content">
            @csrf
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Tambah Puskesmas</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="small font-weight-bold">Nama Puskesmas <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" minlength="3" maxlength="120"
                           placeholder="Contoh: Puskesmas Kasihan II" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Mode Pengingat <span class="text-danger">*</span></label>
                    <select name="mode_pengingat" class="form-control" required>
                        <option value="obat" {{ old('mode_pengingat', 'obat') === 'obat' ? 'selected' : '' }}>Obat Hipertensi</option>
                        <option value="suplemen" {{ old('mode_pengingat') === 'suplemen' ? 'selected' : '' }}>Suplemen Kehamilan</option>
                        <option value="keduanya" {{ old('mode_pengingat') === 'keduanya' ? 'selected' : '' }}>Obat &amp; Suplemen</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Nomor WA Konsultasi</label>
                    <input type="tel" inputmode="numeric" pattern="[0-9+]*" maxlength="15"
                           name="nomor_wa_konsultasi" class="form-control"
                           oninput="window.kfFilterNumeric(this)"
                           placeholder="081234567890 atau 6281234567890" value="{{ old('nomor_wa_konsultasi') }}">
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" maxlength="500" placeholder="Alamat lengkap puskesmas">{{ old('alamat') }}</textarea>
                </div>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="addIsActive" name="is_active" value="1" checked>
                    <label class="custom-control-label small" for="addIsActive">Aktif (tampil di pilihan pasien)</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Puskesmas -->
<div class="modal fade" id="modalEditPuskesmas" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="editPuskesmasForm" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Edit Puskesmas</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="small font-weight-bold">Nama Puskesmas <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editPkmName" class="form-control" minlength="3" maxlength="120" required>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Mode Pengingat <span class="text-danger">*</span></label>
                    <select name="mode_pengingat" id="editPkmMode" class="form-control" required>
                        <option value="obat">Obat Hipertensi</option>
                        <option value="suplemen">Suplemen Kehamilan</option>
                        <option value="keduanya">Obat &amp; Suplemen</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Nomor WA Konsultasi</label>
                    <input type="tel" inputmode="numeric" pattern="[0-9+]*" maxlength="15"
                           name="nomor_wa_konsultasi" id="editPkmWa" class="form-control"
                           oninput="window.kfFilterNumeric(this)"
                           placeholder="081234567890 atau 6281234567890">
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Alamat</label>
                    <textarea name="alamat" id="editPkmAlamat" class="form-control" rows="2" maxlength="500"></textarea>
                </div>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="editPkmActive" name="is_active" value="1">
                    <label class="custom-control-label small" for="editPkmActive">Aktif (tampil di pilihan pasien)</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Puskesmas -->
<div class="modal fade" id="modalDeletePuskesmas" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form method="POST" id="deletePuskesmasForm" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">Hapus Puskesmas</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body small">
                <p class="mb-2">Anda yakin ingin menghapus <strong id="delPkmName"></strong>?</p>
                <div id="delPkmBlocked" class="alert alert-warning py-2 mb-0 d-none">
                    Tidak dapat dihapus karena masih memiliki <strong id="delPkmUsage"></strong>. Nonaktifkan saja statusnya.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="submit" id="delPkmSubmit" class="btn btn-danger btn-sm">Hapus</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('additional_scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    window.kfBindLiveSearch('#filterPuskesmasForm', '#puskesmasTableContainer');
});

function openDetailPuskesmas(btn) {
    const item = JSON.parse(btn.dataset.item);
    document.getElementById('detPkmName').textContent = item.name || '-';
    document.getElementById('detPkmSlug').textContent = item.slug || '-';
    document.getElementById('detPkmMode').textContent = item.mode_label || '-';
    document.getElementById('detPkmWa').textContent = item.nomor_wa_konsultasi || '-';
    document.getElementById('detPkmAlamat').textContent = item.alamat || '-';
    document.getElementById('detPkmCounts').textContent = item.admins_count + ' Admin, ' + item.pasien_count + ' Pasien';
    document.getElementById('detPkmStatus').textContent = item.is_active ? 'Aktif' : 'Nonaktif';
    document.getElementById('detPkmLink').textContent = item.login_link || '-';
    $('#modalDetailPuskesmas').modal('show');
}

function openEditPuskesmas(btn) {
    const item = JSON.parse(btn.dataset.item);
    document.getElementById('editPuskesmasForm').action = '/superadmin/puskesmas/' + item.id;
    document.getElementById('editPkmName').value = item.name || '';
    document.getElementById('editPkmMode').value = item.mode_pengingat || 'obat';
    document.getElementById('editPkmWa').value = item.nomor_wa_konsultasi || '';
    document.getElementById('editPkmAlamat').value = item.alamat || '';
    document.getElementById('editPkmActive').checked = !!item.is_active;
    $('#modalEditPuskesmas').modal('show');
}

function openDeletePuskesmas(btn) {
    const item = JSON.parse(btn.dataset.item);
    document.getElementById('deletePuskesmasForm').action = '/superadmin/puskesmas/' + item.id;
    document.getElementById('delPkmName').textContent = item.name || '-';
    const totalUsers = (item.admins_count || 0) + (item.pasien_count || 0);
    const blockedBox = document.getElementById('delPkmBlocked');
    const submitBtn = document.getElementById('delPkmSubmit');
    if (totalUsers > 0) {
        document.getElementById('delPkmUsage').textContent = item.admins_count + ' admin dan ' + item.pasien_count + ' pasien';
        blockedBox.classList.remove('d-none');
        submitBtn.disabled = true;
    } else {
        blockedBox.classList.add('d-none');
        submitBtn.disabled = false;
    }
    $('#modalDeletePuskesmas').modal('show');
}
</script>
@endsection
