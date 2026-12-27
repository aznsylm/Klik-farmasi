@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', ($isEdit ? 'Edit ' : 'Tambah ') . 'Materi Minggu — ' . $month->label)

@section('content')
@php
    $prefix = Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.';
    $firstPoster = ($week->posters ?? [])[0] ?? [];
    $secondPoster = ($week->posters ?? [])[1] ?? [];
    $posterPointsText = is_array($firstPoster['points'] ?? null) ? implode("\n", $firstPoster['points']) : '';
    $schedule = $week->schedule ?? [];
    $article = $week->article ?? [];
    $qna = $week->qna ?? [];
    $video = $week->video ?? [];
@endphp

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">{{ $isEdit ? 'Edit' : 'Tambah' }} Materi Minggu ({{ $month->label }})</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route($prefix . 'kurikulum.index') }}">Kurikulum</a></li>
                    <li class="breadcrumb-item"><a href="{{ route($prefix . 'kurikulum.weeks', $month) }}">{{ $month->label }}</a></li>
                    <li class="breadcrumb-item active">{{ $isEdit ? 'Edit' : 'Tambah' }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong class="d-block mb-1">Periksa kembali isian berikut:</strong>
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="formWeekKurikulum"
              action="{{ $isEdit ? route($prefix . 'kurikulum.weeks.update', $week) : route($prefix . 'kurikulum.weeks.store', $month) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            {{-- Metadata Minggu --}}
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title font-weight-bold mb-0">Informasi Minggu</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 form-group">
                            <label class="small font-weight-bold text-dark">Urutan <span class="text-danger">*</span></label>
                            <input type="number" name="urutan" class="form-control @error('urutan') is-invalid @enderror"
                                   min="1" max="20" step="1" required value="{{ old('urutan', $week->urutan) }}">
                            @error('urutan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold text-dark">Label Minggu <span class="text-danger">*</span></label>
                            <input type="text" name="label" class="form-control @error('label') is-invalid @enderror"
                                   required minlength="2" maxlength="50"
                                   value="{{ old('label', $week->label) }}" placeholder="Minggu ke-1">
                            @error('label')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-7 form-group">
                            <label class="small font-weight-bold text-dark">Judul Topik <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   required minlength="3" maxlength="200"
                                   value="{{ old('title', $week->title) }}" placeholder="Contoh: Kenali Hipertensi & Angka Tekanan Darah">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group mb-md-0">
                            <label class="small font-weight-bold text-dark">Status Publikasi <span class="text-danger">*</span></label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="published" {{ old('status', $week->status) === 'published' ? 'selected' : '' }}>Published (Tampil di Pasien)</option>
                                <option value="draft" {{ old('status', $week->status) === 'draft' ? 'selected' : '' }}>Draft (Disembunyikan)</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group mb-md-0">
                            <label class="small font-weight-bold text-dark">Label Versi <span class="text-danger">*</span></label>
                            <input type="text" name="version_label" class="form-control @error('version_label') is-invalid @enderror"
                                   required maxlength="30"
                                   value="{{ old('version_label', $week->version_label ?? 'v1.0') }}" placeholder="v1.0">
                            @error('version_label')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group mb-0 d-flex align-items-end">
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" class="custom-control-input" id="isWarmup" name="is_warmup" value="1"
                                       {{ old('is_warmup', $week->is_warmup) ? 'checked' : '' }}>
                                <label class="custom-control-label small font-weight-bold text-dark" for="isWarmup">Tandai sebagai Pola Pemanasan</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Langkah 1: Poster Potret --}}
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title font-weight-bold mb-0">Langkah 1: Poster Visual (Potret, Maks 4 MB)</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-5 form-group">
                            <label class="small font-weight-bold text-dark">Judul Poster 1 (Opsional)</label>
                            <input type="text" name="poster_title" class="form-control @error('poster_title') is-invalid @enderror"
                                   minlength="3" maxlength="200"
                                   value="{{ old('poster_title', $firstPoster['title'] ?? '') }}">
                            @error('poster_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold text-dark">Jadwal Ringan</label>
                            <input type="text" name="schedule_poster" class="form-control @error('schedule_poster') is-invalid @enderror"
                                   maxlength="60"
                                   value="{{ old('schedule_poster', $schedule['poster'] ?? 'Hari ke-1 • 2 mnt') }}">
                            @error('schedule_poster')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold text-dark">Gambar Poster 1 (JPG/PNG/WEBP)</label>
                            <input type="file" name="poster_image" id="inputPoster1"
                                   class="form-control-file small poster-file-input @error('poster_image') is-invalid @enderror"
                                   data-preview="previewPoster1"
                                   accept="image/jpeg,image/png,image/webp">
                            @error('poster_image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="mt-2">
                                <img id="previewPoster1"
                                     src="{{ !empty($firstPoster['image_path']) ? asset('storage/' . $firstPoster['image_path']) : '' }}"
                                     alt="Poster 1"
                                     loading="lazy" decoding="async"
                                     class="img-thumbnail {{ empty($firstPoster['image_path']) ? 'd-none' : '' }}"
                                     style="max-height: 120px; width: auto;">
                                @if (!empty($firstPoster['image_path']))
                                    <div class="custom-control custom-checkbox mt-1">
                                        <input type="checkbox" class="custom-control-input" id="removePoster1" name="remove_poster_image" value="1">
                                        <label class="custom-control-label small text-danger" for="removePoster1">Hapus gambar ini</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">Keterangan Singkat Poster 1 (Opsional)</label>
                            <textarea name="poster_msg" rows="2" maxlength="500"
                                      class="form-control @error('poster_msg') is-invalid @enderror">{{ old('poster_msg', $firstPoster['msg'] ?? '') }}</textarea>
                            @error('poster_msg')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">Poin Penting (Opsional, 1 baris per poin)</label>
                            <textarea name="poster_points" rows="2" maxlength="1500"
                                      class="form-control @error('poster_points') is-invalid @enderror">{{ old('poster_points', $posterPointsText) }}</textarea>
                            @error('poster_points')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 form-group mb-md-0">
                            <label class="small font-weight-bold text-dark">Judul Poster 2 (Opsional)</label>
                            <input type="text" name="poster_2_title" maxlength="200"
                                   class="form-control @error('poster_2_title') is-invalid @enderror"
                                   value="{{ old('poster_2_title', $secondPoster['title'] ?? '') }}"
                                   placeholder="Kosongkan jika hanya 1 poster">
                            @error('poster_2_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group mb-0">
                            <label class="small font-weight-bold text-dark">Gambar Poster 2 (Potret, Opsional)</label>
                            <input type="file" name="poster_2_image" id="inputPoster2"
                                   class="form-control-file small poster-file-input @error('poster_2_image') is-invalid @enderror"
                                   data-preview="previewPoster2"
                                   accept="image/jpeg,image/png,image/webp">
                            @error('poster_2_image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="mt-2">
                                <img id="previewPoster2"
                                     src="{{ !empty($secondPoster['image_path']) ? asset('storage/' . $secondPoster['image_path']) : '' }}"
                                     alt="Poster 2"
                                     loading="lazy" decoding="async"
                                     class="img-thumbnail {{ empty($secondPoster['image_path']) ? 'd-none' : '' }}"
                                     style="max-height: 120px; width: auto;">
                                @if (!empty($secondPoster['image_path']))
                                    <div class="custom-control custom-checkbox mt-1">
                                        <input type="checkbox" class="custom-control-input" id="removePoster2" name="remove_poster_2_image" value="1">
                                        <label class="custom-control-label small text-danger" for="removePoster2">Hapus gambar ini</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Langkah 2: Artikel (Opsional) --}}
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title font-weight-bold mb-0">Langkah 2: Artikel Ringkas (Opsional)</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label class="small font-weight-bold text-dark">Judul Artikel</label>
                            <input type="text" id="inputArticleTitle" name="article_title" maxlength="200"
                                   class="form-control @error('article_title') is-invalid @enderror"
                                   value="{{ old('article_title', $article['title'] ?? '') }}"
                                   placeholder="Kosongkan jika minggu tanpa artikel">
                            @error('article_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold text-dark">Jadwal Ringan</label>
                            <input type="text" name="schedule_article" maxlength="60"
                                   class="form-control @error('schedule_article') is-invalid @enderror"
                                   value="{{ old('schedule_article', $schedule['article'] ?? 'Hari ke-3 • 3 mnt') }}">
                            @error('schedule_article')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 form-group mb-0">
                            <label class="small font-weight-bold text-dark">Isi Artikel</label>
                            <textarea id="inputArticleText" name="article_text" rows="4" maxlength="10000"
                                      class="form-control @error('article_text') is-invalid @enderror">{{ old('article_text', $article['text'] ?? '') }}</textarea>
                            @error('article_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Langkah 3: Tebak Mitos / Fakta --}}
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title font-weight-bold mb-0">Langkah 3: Tebak Mitos / Fakta</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label class="small font-weight-bold text-dark">Pernyataan (Opsional)</label>
                            <input type="text" name="qna_statement" class="form-control @error('qna_statement') is-invalid @enderror"
                                   minlength="5" maxlength="500"
                                   value="{{ old('qna_statement', $qna['statement'] ?? '') }}">
                            @error('qna_statement')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold text-dark">Jawaban Benar <span class="text-danger">*</span></label>
                            <select name="qna_correct" class="form-control @error('qna_correct') is-invalid @enderror" required>
                                <option value="MITOS" {{ old('qna_correct', $qna['correct'] ?? 'MITOS') === 'MITOS' ? 'selected' : '' }}>MITOS</option>
                                <option value="FAKTA" {{ old('qna_correct', $qna['correct'] ?? 'MITOS') === 'FAKTA' ? 'selected' : '' }}>FAKTA</option>
                            </select>
                            @error('qna_correct')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-8 form-group mb-md-0">
                            <label class="small font-weight-bold text-dark">Penjelasan Apoteker</label>
                            <textarea name="qna_fact" rows="3" minlength="5" maxlength="1500"
                                      class="form-control @error('qna_fact') is-invalid @enderror">{{ old('qna_fact', $qna['fact'] ?? '') }}</textarea>
                            @error('qna_fact')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group mb-0">
                            <label class="small font-weight-bold text-dark">Jadwal Ringan</label>
                            <input type="text" name="schedule_qna" maxlength="60"
                                   class="form-control @error('schedule_qna') is-invalid @enderror"
                                   value="{{ old('schedule_qna', $schedule['qna'] ?? 'Hari ke-5 • 2 mnt') }}">
                            @error('schedule_qna')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Langkah 4: Video Edukasi (Opsional) --}}
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title font-weight-bold mb-0">Langkah 4: Video Edukasi (Opsional)</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">Judul Video</label>
                            <input type="text" id="inputVideoTitle" name="video_title" maxlength="200"
                                   class="form-control @error('video_title') is-invalid @enderror"
                                   value="{{ old('video_title', $video['title'] ?? '') }}"
                                   placeholder="Kosongkan jika minggu tanpa video">
                            @error('video_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold text-dark">Durasi (mm:ss)</label>
                            <input type="text" name="video_duration" maxlength="20" pattern="^\d{1,2}:\d{2}$"
                                   class="form-control @error('video_duration') is-invalid @enderror"
                                   value="{{ old('video_duration', $video['duration'] ?? '03:30') }}"
                                   placeholder="03:30">
                            @error('video_duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold text-dark">Jadwal Ringan</label>
                            <input type="text" name="schedule_video" maxlength="60"
                                   class="form-control @error('schedule_video') is-invalid @enderror"
                                   value="{{ old('schedule_video', $schedule['video'] ?? 'Hari ke-7 • 4 mnt') }}">
                            @error('schedule_video')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">URL Video (YouTube / Embed)</label>
                            <input type="url" id="inputVideoEmbed" name="video_embed_url" maxlength="500"
                                   class="form-control @error('video_embed_url') is-invalid @enderror"
                                   value="{{ old('video_embed_url', $video['embed_url'] ?? '') }}"
                                   placeholder="https://www.youtube.com/watch?v=... atau https://youtu.be/...">
                            @error('video_embed_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">Tautan Cadangan (YouTube / Drive)</label>
                            <input type="url" id="inputVideoFallback" name="video_fallback_url" maxlength="500"
                                   class="form-control @error('video_fallback_url') is-invalid @enderror"
                                   value="{{ old('video_fallback_url', $video['fallback_url'] ?? '') }}"
                                   placeholder="https://youtu.be/...">
                            @error('video_fallback_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 form-group mb-0">
                            <label class="small font-weight-bold text-dark">Ringkasan Video</label>
                            <textarea id="inputVideoSummary" name="video_summary" rows="2" maxlength="1000"
                                      class="form-control @error('video_summary') is-invalid @enderror">{{ old('video_summary', $video['summary'] ?? '') }}</textarea>
                            @error('video_summary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                        <a href="{{ route($prefix . 'kurikulum.weeks', $month) }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary font-weight-bold">Simpan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@section('additional_scripts')
<script>
    (function () {
        const MAX_SIZE = 4 * 1024 * 1024;
        const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

        document.querySelectorAll('.poster-file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                if (!ALLOWED_TYPES.includes(file.type)) {
                    window.kfToast?.('Format poster harus JPG, PNG, atau WEBP.', 'error');
                    this.value = '';
                    return;
                }
                if (file.size > MAX_SIZE) {
                    window.kfToast?.('Ukuran file poster maksimal 4 MB.', 'error');
                    this.value = '';
                    return;
                }

                const previewEl = document.getElementById(this.dataset.preview);
                if (previewEl) {
                    previewEl.src = URL.createObjectURL(file);
                    previewEl.classList.remove('d-none');
                }
            });
        });

        document.getElementById('formWeekKurikulum')?.addEventListener('submit', function (e) {
            const artTitle = (document.getElementById('inputArticleTitle')?.value || '').trim();
            const artText = (document.getElementById('inputArticleText')?.value || '').trim();
            if ((artTitle && !artText) || (!artTitle && artText)) {
                e.preventDefault();
                window.kfToast?.('Judul Artikel dan Isi Artikel harus diisi berpasangan (atau kosongkan keduanya).', 'error');
                (artTitle ? document.getElementById('inputArticleText') : document.getElementById('inputArticleTitle'))?.focus();
                return;
            }

            const vidTitle = (document.getElementById('inputVideoTitle')?.value || '').trim();
            const vidEmbed = (document.getElementById('inputVideoEmbed')?.value || '').trim();
            const vidFallback = (document.getElementById('inputVideoFallback')?.value || '').trim();
            const vidSummary = (document.getElementById('inputVideoSummary')?.value || '').trim();

            if (!vidTitle && (vidEmbed || vidFallback || vidSummary)) {
                e.preventDefault();
                window.kfToast?.('Judul Video wajib diisi jika tautan atau ringkasan video diisi.', 'error');
                document.getElementById('inputVideoTitle')?.focus();
                return;
            }
            if (vidTitle && !vidEmbed && !vidFallback) {
                e.preventDefault();
                window.kfToast?.('Isi minimal URL Video atau Tautan Cadangan jika Judul Video diisi.', 'error');
                document.getElementById('inputVideoEmbed')?.focus();
                return;
            }
        });
    })();
</script>
@endsection
