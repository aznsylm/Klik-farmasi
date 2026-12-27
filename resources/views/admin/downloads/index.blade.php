@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Kelola Unduhan')

@section('content')
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Unduhan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Unduhan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-10 col-md-8">
                            <form id="filterDownloadsForm" method="GET" action="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'unduhan.index') }}">
                                <input type="search" name="search" class="form-control form-control-sm"
                                       placeholder="Cari judul atau deskripsi unduhan..." value="{{ request('search') }}" autocomplete="off">
                            </form>
                        </div>
                        <div class="col-2 col-md-4 text-right">
                            <a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'unduhan.create') }}" class="btn btn-primary btn-aksi" title="Tambah Unduhan" aria-label="Tambah Unduhan">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div id="downloadsTableContainer">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Deskripsi</th>
                                    <th>Gambar</th>
                                    <th>Views</th>
                                    <th>Link</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($downloads as $download)
                                    <tr>
                                        <td>{{ $downloads->firstItem() + $loop->index }}</td>
                                        <td>{{ $download->title }}</td>
                                        <td>{{ Str::limit(strip_tags($download->description), 50) }}</td>
                                        <td>
                                            @if ($download->image)
                                                <img src="{{ asset('storage/' . $download->image) }}"
                                                    alt="{{ $download->title }}" class="img-thumbnail"
                                                    loading="lazy" decoding="async"
                                                    style="width: 80px; height: auto;">
                                            @else
                                                <span class="text-muted">Tidak ada gambar</span>
                                            @endif
                                        </td>
                                        <td>
                                            <i class="fas fa-eye mr-1"></i>{{ number_format($download->views) }}
                                            @if ($download->views > 0)
                                                <button class="btn btn-sm btn-info ml-2" data-toggle="modal"
                                                    data-target="#readersModal{{ $download->id }}">
                                                    Detail
                                                </button>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ $download->file_link }}" target="_blank"
                                                class="btn btn-outline-info btn-sm">
                                                <i class="fas fa-external-link-alt"></i> Lihat File
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <div class="aksi-group">
                                                <a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'unduhan.edit', $download->id) }}"
                                                    class="btn btn-warning btn-aksi" title="Edit Unduhan" aria-label="Edit Unduhan">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger btn-aksi"
                                                    data-delete-url="{{ route('admin.unduhan.destroy', $download->id) }}"
                                                    data-delete-label="{{ $download->title }}"
                                                    onclick="window.kfConfirmDeleteBtn(this)"
                                                    title="Hapus Unduhan" aria-label="Hapus Unduhan">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($downloads->hasPages())
                    <div class="card-footer">
                        <div class="d-flex justify-content-center">
                            {{ $downloads->onEachSide(1)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
                </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    window.kfBindLiveSearch('#filterDownloadsForm', '#downloadsTableContainer');
                });
            </script>
        </div>
    </section>

    <!-- Modals for Download Readers -->
    @foreach ($downloads as $download)
        @if ($download->views > 0)
            <div class="modal fade" id="readersModal{{ $download->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <h4 class="modal-title text-white">Pembaca Unduhan</h4>
                            <button type="button" class="close text-white" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <h6 class="mb-3">{{ $download->title }}</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Nama Pasien</th>
                                            <th>Puskesmas</th>
                                            <th>Jumlah Akses</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $readers = $download->getReadersByPuskesmas();
                                        @endphp
                                        @forelse($readers as $read)
                                            <tr>
                                                <td>{{ $read->user->name }}</td>
                                                <td>
                                                    @if ($read->user->puskesmas == 'kalasan')
                                                        Puskesmas Kalasan
                                                    @elseif($read->user->puskesmas == 'godean_2')
                                                        Puskesmas Godean 2
                                                    @elseif($read->user->puskesmas == 'umbulharjo')
                                                        Puskesmas Umbulharjo
                                                    @else
                                                        {{ $read->user->puskesmas }}
                                                    @endif
                                                </td>
                                                <td>{{ $read->access_count }}x</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted">Belum ada yang mengakses
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    @include('components.admin.modal-scripts')
@endsection
