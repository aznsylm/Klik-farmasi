@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Daftar Pasien')

@section('content')
@php
    $prefix = Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.';
@endphp
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-12 col-sm-6">
                    <h1 class="m-0">Daftar Pasien</h1>
                    <p class="text-muted mb-0">
                        {{ auth()->user()->hasCrossPuskesmasAccess() ? 'Semua Puskesmas' : auth()->user()->puskesmasName() }}
                    </p>
                </div>
                <div class="col-12 col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route($prefix . 'dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Pasien</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            @if ($errors->any())
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        @foreach ($errors->all() as $error)
                            window.kfToast(@json($error), 'error');
                        @endforeach
                    });
                </script>
            @endif

            <!-- Action Bar -->
            <div class="row mb-3 align-items-center">
                <div class="col-auto mb-2 mb-md-0">
                    <button type="button" class="btn btn-primary btn-aksi" data-toggle="modal"
                        data-target="#tambahPasienModal" title="Tambah Pasien" aria-label="Tambah Pasien">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="col mb-2 mb-md-0">
                    <form id="filterAdminPasienForm" method="GET" action="{{ route($prefix . 'pasien') }}" class="form-row align-items-center">
                        @if (auth()->user()->hasCrossPuskesmasAccess() && isset($puskesmasList))
                            <div class="col-12 col-md-3 mb-2 mb-md-0">
                                <select name="puskesmas" class="form-control form-control-sm" aria-label="Filter Puskesmas">
                                    <option value="">Semua Puskesmas</option>
                                    @foreach ($puskesmasList as $pkm)
                                        <option value="{{ $pkm->slug }}" {{ request('puskesmas') === $pkm->slug ? 'selected' : '' }}>
                                            {{ $pkm->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="col-12 col-md-3 mb-2 mb-md-0">
                            <select name="kelompok_rct" class="form-control form-control-sm" aria-label="Filter Kelompok Pasien">
                                <option value="">Semua Kelompok</option>
                                <option value="riset" {{ request('kelompok_rct') === 'riset' ? 'selected' : '' }}>Khusus Responden Riset</option>
                                <option value="intervensi" {{ request('kelompok_rct') === 'intervensi' ? 'selected' : '' }}>Riset — Intervensi (Dengan Kelas)</option>
                                <option value="kontrol" {{ request('kelompok_rct') === 'kontrol' ? 'selected' : '' }}>Riset — Kontrol (Tanpa Kelas)</option>
                                <option value="umum" {{ request('kelompok_rct') === 'umum' ? 'selected' : '' }}>Umum (Non-Riset)</option>
                            </select>
                        </div>
                        <div class="col-12 {{ auth()->user()->hasCrossPuskesmasAccess() ? 'col-md-6' : 'col-md-9' }}">
                            <input type="search" name="search" class="form-control form-control-sm"
                                placeholder="Cari kode peserta, nama, email, atau WA..." value="{{ request('search') }}" autocomplete="off">
                        </div>
                    </form>
                </div>
            </div>

            <!-- Patients Table -->
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold mb-0">Data Pasien</h3>
                        <span class="badge badge-light border text-dark">{{ $users->total() }} Pasien</span>
                    </div>
                </div>
                <div id="adminPasienTableContainer">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>Kode &amp; Nama</th>
                                    <th>Kontak</th>
                                    @if (auth()->user()->hasCrossPuskesmasAccess())
                                        <th>Puskesmas</th>
                                    @endif
                                    <th>Kelompok</th>
                                    <th>Usia / JK</th>
                                    <th class="text-center" style="width: 115px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    @php
                                        $editPayload = [
                                            'id' => $user->id,
                                            'name' => $user->name,
                                            'email' => $user->email,
                                            'nomor_hp' => $user->nomor_hp ?? '',
                                            'jenis_kelamin' => $user->jenis_kelamin ?? '',
                                            'usia' => $user->usia ?? '',
                                            'puskesmas' => $user->puskesmas ?? '',
                                        ];
                                    @endphp
                                    <tr>
                                        <td class="text-center align-middle">{{ $users->firstItem() + $loop->index }}</td>
                                        <td class="align-middle">
                                            <span class="badge badge-light border text-dark mr-1">{{ $user->kode_peserta ?? '-' }}</span>
                                            <strong class="text-dark">{{ $user->name }}</strong>
                                        </td>
                                        <td class="small align-middle">
                                            <div class="text-dark">{{ $user->email }}</div>
                                            <div class="text-muted">{{ $user->nomor_hp ?? '-' }}</div>
                                        </td>
                                        @if (auth()->user()->hasCrossPuskesmasAccess())
                                            <td class="small text-dark align-middle">{{ $user->puskesmasName() }}</td>
                                        @endif
                                        <td class="align-middle">
                                            @if ($user->kelompok_rct === 'intervensi')
                                                <span class="badge badge-primary">Intervensi</span>
                                            @elseif ($user->kelompok_rct === 'kontrol')
                                                <span class="badge badge-secondary">Kontrol</span>
                                            @else
                                                <span class="badge badge-light border text-dark">Umum</span>
                                            @endif
                                        </td>
                                        <td class="small text-dark align-middle">{{ $user->usia ? $user->usia . ' th' : '-' }} / {{ $user->jenis_kelamin ?: '-' }}</td>
                                        <td class="text-center align-middle">
                                            <div class="aksi-group">
                                                <a href="{{ route($prefix . 'pasienDetail', $user->id) }}"
                                                    class="btn btn-info btn-aksi" title="Detail Pasien" aria-label="Detail Pasien">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-warning btn-aksi" title="Edit Pasien" aria-label="Edit Pasien"
                                                    data-user="{{ json_encode($editPayload) }}"
                                                    onclick="const u = JSON.parse(this.dataset.user); showEditPasienModal(u.id, u.name, u.email, u.nomor_hp, u.jenis_kelamin, u.usia, u.puskesmas)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-aksi"
                                                    data-delete-url="{{ route('admin.deletePasien', $user->id) }}"
                                                    data-delete-label="{{ $user->name }}"
                                                    data-delete-note="Data klinis pasien ini akan ikut terhapus."
                                                    onclick="window.kfConfirmDeleteBtn(this)"
                                                    title="Hapus Pasien" aria-label="Hapus Pasien">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->hasCrossPuskesmasAccess() ? 7 : 6 }}" class="text-center py-4 text-muted">
                                            Tidak ada data pasien yang sesuai.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($users->hasPages())
                    <div class="card-footer">
                        <div class="d-flex justify-content-center">
                            {{ $users->onEachSide(1)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
                </div>
            </div>
        </div>
    </section>

    @include('components.admin.modal-tambah-pasien')
    @include('components.admin.modal-edit-pasien')
    @include('components.admin.modal-scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tambahForm = document.querySelector('#tambahPasienModal form');
            if (tambahForm) {
                tambahForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    if (await validateTambahPasien()) {
                        this.submit();
                    }
                });
            }

            document.addEventListener('invalid', function(e) {
                const input = e.target;
                if (input.validity.valueMissing) {
                    const labels = {
                        name: 'Nama wajib diisi',
                        nomor_hp: 'Nomor HP wajib diisi',
                        puskesmas: 'Puskesmas wajib dipilih',
                        jenis_kelamin: 'Jenis kelamin wajib dipilih',
                        usia: 'Usia wajib diisi',
                        password: 'Password wajib diisi',
                    };
                    input.setCustomValidity(input.type === 'email' ? 'Email wajib diisi' : (labels[input.name] || 'Field ini wajib diisi'));
                } else if (input.validity.typeMismatch && input.type === 'email') {
                    input.setCustomValidity('Format email tidak valid');
                } else if (input.validity.patternMismatch && input.name === 'name') {
                    input.setCustomValidity('Nama hanya boleh huruf dan spasi, 2-50 karakter');
                } else if (input.validity.tooShort && input.name === 'password') {
                    input.setCustomValidity('Password minimal 8 karakter');
                } else if (input.validity.rangeUnderflow && input.name === 'usia') {
                    input.setCustomValidity('Usia terlalu kecil');
                } else if (input.validity.rangeOverflow && input.name === 'usia') {
                    input.setCustomValidity('Usia maksimal 120 tahun');
                }
            }, true);

            document.addEventListener('input', function(e) {
                if (e.target.matches('input, select')) {
                    e.target.setCustomValidity('');
                }
            });

            window.kfBindLiveSearch('#filterAdminPasienForm', '#adminPasienTableContainer');
        });

        @if ($errors->any())
            $(document).ready(function() {
                $('#tambahPasienModal').modal('show');
            });
        @endif
    </script>
@endsection
