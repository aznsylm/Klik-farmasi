@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Tambah Berita')

@section('content')
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Berita</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'berita.index') }}">Berita</a></li>
                        <li class="breadcrumb-item active">Tambah</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Form Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-plus mr-1"></i> Form Tambah Berita</h3>
                    <div class="card-tools">
                        <a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'berita.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                @foreach ($errors->all() as $error)
                                    showToast('error', '{{ $error }}');
                                @endforeach
                            });
                        </script>
                    @endif

                    <form action="{{ route('admin.berita.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title" class="font-weight-bold">Judul<span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control"
                                        value="{{ old('title') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="source" class="font-weight-bold">Sumber<span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="source" id="source" class="form-control"
                                        value="{{ old('source') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="link" class="font-weight-bold">Link<span
                                            class="text-danger">*</span></label>
                                    <input type="url" name="link" id="link" class="form-control"
                                        value="{{ old('link') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="published_at" class="font-weight-bold">Waktu<span
                                            class="text-danger">*</span></label>
                                    <input type="datetime-local" name="published_at" id="published_at" class="form-control"
                                        value="{{ old('published_at') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="text-right mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save mr-1"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @include('components.admin.modal-scripts')
@endsection
