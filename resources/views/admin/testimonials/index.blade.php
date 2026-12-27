@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Kelola Testimoni')

@section('content')
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Testimoni</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Testimoni</li>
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
                            <form id="filterTestimonialsForm" method="GET" action="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'testimoni.index') }}">
                                <input type="search" name="search" class="form-control form-control-sm"
                                       placeholder="Cari nama atau isi testimoni..." value="{{ request('search') }}" autocomplete="off">
                            </form>
                        </div>
                        <div class="col-2 col-md-4 text-right">
                            <a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'testimoni.create') }}" class="btn btn-primary btn-aksi" title="Tambah Testimoni" aria-label="Tambah Testimoni">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div id="testimonialsTableContainer">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kalimat</th>
                                    <th>Nama</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($testimonials as $testimonial)
                                    <tr>
                                        <td>{{ $testimonials->firstItem() + $loop->index }}</td>
                                        <td>{{ Str::limit(strip_tags($testimonial->quote), 100) }}</td>
                                        <td>{{ $testimonial->name }}</td>
                                        <td class="text-center">
                                            <div class="aksi-group">
                                                <a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'testimoni.edit', $testimonial->id) }}"
                                                    class="btn btn-warning btn-aksi" title="Edit Testimoni" aria-label="Edit Testimoni">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger btn-aksi"
                                                    data-delete-url="{{ route('admin.testimoni.destroy', $testimonial->id) }}"
                                                    data-delete-label="{{ $testimonial->name }}"
                                                    onclick="window.kfConfirmDeleteBtn(this)"
                                                    title="Hapus Testimoni" aria-label="Hapus Testimoni">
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
                @if ($testimonials->hasPages())
                    <div class="card-footer">
                        <div class="d-flex justify-content-center">
                            {{ $testimonials->onEachSide(1)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
                </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    window.kfBindLiveSearch('#filterTestimonialsForm', '#testimonialsTableContainer');
                });
            </script>
        </div>
    </section>

    @include('components.admin.modal-scripts')
@endsection
