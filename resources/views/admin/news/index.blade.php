@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Kelola Berita')

@section('content')
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Berita</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Berita</li>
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
                            <form id="filterNewsForm" method="GET" action="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'berita.index') }}">
                                <input type="search" name="search" class="form-control form-control-sm"
                                       placeholder="Cari judul atau sumber berita..." value="{{ request('search') }}" autocomplete="off">
                            </form>
                        </div>
                        <div class="col-2 col-md-4 text-right">
                            <a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'berita.create') }}" class="btn btn-primary btn-aksi" title="Tambah Berita" aria-label="Tambah Berita">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div id="newsTableContainer">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Sumber</th>
                                    <th>Link</th>
                                    <th>Waktu Publish</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($news as $i => $item)
                                    <tr>
                                        <td>{{ $news->firstItem() + $loop->index }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->source }}</td>
                                        <td>
                                            <a href="{{ $item->link }}" target="_blank"
                                                class="btn btn-outline-info btn-xs">
                                                <i class="fas fa-external-link-alt"></i> Lihat
                                            </a>
                                        </td>
                                        <td>{{ $item->published_at ? \Carbon\Carbon::parse($item->published_at)->format('d M Y, H:i') : 'Belum dipublish' }}
                                        </td>
                                        <td class="text-center">
                                            <div class="aksi-group">
                                                <a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'berita.edit', $item) }}"
                                                    class="btn btn-warning btn-aksi" title="Edit Berita" aria-label="Edit Berita">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger btn-aksi"
                                                    data-delete-url="{{ route('admin.berita.destroy', $item) }}"
                                                    data-delete-label="{{ $item->title }}"
                                                    onclick="window.kfConfirmDeleteBtn(this)"
                                                    title="Hapus Berita" aria-label="Hapus Berita">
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
                @if ($news->hasPages())
                    <div class="card-footer">
                        <div class="d-flex justify-content-center">
                            {{ $news->onEachSide(1)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
                </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    window.kfBindLiveSearch('#filterNewsForm', '#newsTableContainer');
                });
            </script>
        </div>
    </section>

    @include('components.admin.modal-scripts')
@endsection
