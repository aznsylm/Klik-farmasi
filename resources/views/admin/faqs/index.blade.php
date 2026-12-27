@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Kelola Tanya Jawab')

@section('content')
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Tanya Jawab</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Tanya Jawab</li>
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
                            <form id="filterFaqsForm" method="GET" action="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'tanya-jawab.index') }}">
                                <input type="search" name="search" class="form-control form-control-sm"
                                       placeholder="Cari pertanyaan, jawaban, atau kategori..." value="{{ request('search') }}" autocomplete="off">
                            </form>
                        </div>
                        <div class="col-2 col-md-4 text-right">
                            <a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'tanya-jawab.create') }}" class="btn btn-primary btn-aksi" title="Tambah Tanya Jawab" aria-label="Tambah Tanya Jawab">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div id="faqsTableContainer">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kategori</th>
                                    <th>Pertanyaan</th>
                                    <th>Jawaban</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($faqs as $faq)
                                    <tr>
                                        <td>{{ $faqs->firstItem() + $loop->index }}</td>
                                        <td>{{ $faq->category }}</td>
                                        <td>{{ Str::limit(strip_tags($faq->question), 80) }}</td>
                                        <td>{{ Str::limit(strip_tags($faq->answer), 100) }}</td>
                                        <td class="text-center">
                                            <div class="aksi-group">
                                                <a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'tanya-jawab.edit', $faq) }}"
                                                    class="btn btn-warning btn-aksi" title="Edit FAQ" aria-label="Edit FAQ">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger btn-aksi"
                                                    data-delete-url="{{ route('admin.tanya-jawab.destroy', $faq) }}"
                                                    data-delete-label="{{ Str::limit(strip_tags($faq->question), 50) }}"
                                                    onclick="window.kfConfirmDeleteBtn(this)"
                                                    title="Hapus FAQ" aria-label="Hapus FAQ">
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
                @if ($faqs->hasPages())
                    <div class="card-footer">
                        <div class="d-flex justify-content-center">
                            {{ $faqs->onEachSide(1)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
                </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    window.kfBindLiveSearch('#filterFaqsForm', '#faqsTableContainer');
                });
            </script>
        </div>
    </section>

    @include('components.admin.modal-scripts')
@endsection
