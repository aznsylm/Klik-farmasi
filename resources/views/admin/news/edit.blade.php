@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Edit Berita')

@section('content')
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Berita</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'berita.index') }}">Berita</a></li>
                        <li class="breadcrumb-item active">Edit</li>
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
                    <h3 class="card-title"><i class="fas fa-edit mr-1"></i> Form Edit Berita</h3>
                    <div class="card-tools">
                        <a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'berita.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.berita.update', $news) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="link" class="font-weight-bold">Link Berita Sumber<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="url" name="link" id="link" class="form-control"
                                    value="{{ old('link', $news->link) }}" required>
                                <div class="input-group-append">
                                    <button type="button" id="btnFetchMeta" class="btn btn-primary font-weight-bold">
                                        <i class="fas fa-sync-alt mr-1"></i> Ambil Info Otomatis
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title" class="font-weight-bold">Judul<span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control"
                                        value="{{ old('title', $news->title) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="source" class="font-weight-bold">Sumber / Media</label>
                                    <input type="text" name="source" id="source" class="form-control"
                                        value="{{ old('source', $news->source) }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="thumbnail_url" class="font-weight-bold">URL Gambar Thumbnail (Opsional)</label>
                                    <input type="url" name="thumbnail_url" id="thumbnail_url" class="form-control mb-2"
                                        value="{{ old('thumbnail_url', $news->hasLocalThumbnail() ? '' : $news->thumbnail_url) }}"
                                        placeholder="Otomatis terisi dari link berita">
                                    <label for="thumbnail_file" class="small font-weight-bold text-muted mb-1">Atau Unggah Gambar Manual (JPG/PNG/WEBP, maks 3 MB)</label>
                                    <input type="file" name="thumbnail_file" id="thumbnail_file" class="form-control-file small"
                                        accept="image/jpeg,image/png,image/webp">
                                    <div id="thumbPreviewWrap" class="mt-2 {{ $news->thumbnail_url ? '' : 'd-none' }}">
                                        <img id="thumbPreview" src="{{ $news->thumbnail_url ? $news->thumbnailSrc() : '' }}" alt="Preview thumbnail"
                                            class="img-thumbnail" style="max-height: 120px; width: auto;" referrerpolicy="no-referrer">
                                        @if ($news->thumbnail_url)
                                            <div class="custom-control custom-checkbox mt-1">
                                                <input type="checkbox" class="custom-control-input" id="removeThumb" name="remove_thumbnail" value="1">
                                                <label class="custom-control-label small text-danger" for="removeThumb">Hapus thumbnail saat ini</label>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="published_at" class="font-weight-bold">Waktu Publikasi<span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="published_at" id="published_at" class="form-control"
                                        value="{{ old('published_at', optional($news->published_at)->format('Y-m-d\TH:i')) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="excerpt" class="font-weight-bold">Ringkasan Singkat (Opsional)</label>
                            <textarea name="excerpt" id="excerpt" rows="2" maxlength="500" class="form-control">{{ old('excerpt', $news->excerpt) }}</textarea>
                        </div>

                        <div class="text-right mt-4">
                            <button type="submit" class="btn btn-primary font-weight-bold">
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

@section('additional_scripts')
    <script>
        (function() {
            const btn = document.getElementById('btnFetchMeta');
            const linkEl = document.getElementById('link');
            const thumbInput = document.getElementById('thumbnail_url');
            const thumbWrap = document.getElementById('thumbPreviewWrap');
            const thumbImg = document.getElementById('thumbPreview');

            function updatePreview(url) {
                if (url && /^https?:\/\//i.test(url)) {
                    thumbImg.src = url;
                    thumbWrap.classList.remove('d-none');
                } else {
                    thumbWrap.classList.add('d-none');
                }
            }

            if (thumbInput) {
                thumbInput.addEventListener('input', function() { updatePreview(this.value.trim()); });
            }
            const thumbFile = document.getElementById('thumbnail_file');
            if (thumbFile) {
                thumbFile.addEventListener('change', function() {
                    const file = this.files && this.files[0];
                    if (file) {
                        thumbImg.src = URL.createObjectURL(file);
                        thumbWrap.classList.remove('d-none');
                    }
                });
            }

            if (!btn || !linkEl) return;
            btn.addEventListener('click', function() {
                const url = linkEl.value.trim();
                if (!/^https?:\/\//i.test(url)) {
                    window.kfToast?.('Masukkan link berita yang diawali http:// atau https://.', 'warning');
                    return;
                }
                const origHtml = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Mengambil...';

                fetch('{{ route('admin.berita.fetch-metadata') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ url: url })
                })
                .then(r => r.json().then(d => ({ ok: r.ok, d })))
                .then(({ ok, d }) => {
                    if (!ok || !d.success) {
                        window.kfToast?.(d.message || 'Gagal mengambil info otomatis.', 'warning');
                        return;
                    }
                    const data = d.data || {};
                    if (data.title) document.getElementById('title').value = data.title;
                    if (data.source) document.getElementById('source').value = data.source;
                    if (data.excerpt) document.getElementById('excerpt').value = data.excerpt;
                    if (data.thumbnail_url) {
                        thumbInput.value = data.thumbnail_url;
                        updatePreview(data.thumbnail_url);
                    }
                    window.kfToast?.('Info berita berhasil diperbarui dari sumber.', 'success');
                })
                .catch(() => window.kfToast?.('Gagal menghubungi sumber berita.', 'error'))
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = origHtml;
                });
            });
        })();
    </script>
@endsection
