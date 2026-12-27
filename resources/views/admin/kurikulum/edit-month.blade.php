@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Edit ' . $month->label . ' & Evaluasi')

@section('content')
@php
    $prefix = Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.';
    $questions = array_values(old('questions', $month->quiz_questions ?? []));
@endphp

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Edit {{ $month->label }} &amp; Evaluasi</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route($prefix . 'kurikulum.index') }}">Kurikulum Kelas</a></li>
                    <li class="breadcrumb-item active">{{ $month->label }}</li>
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

        <form id="formEditMonth" action="{{ route($prefix . 'kurikulum.month.update', $month) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold mb-0">Pengaturan {{ $month->label }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">Judul Tema <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   required minlength="3" maxlength="150"
                                   value="{{ old('title', $month->title) }}" placeholder="Contoh: Membangun Kesadaran">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold text-dark">Ritme / Jadwal <span class="text-danger">*</span></label>
                            <input type="text" name="cadence" class="form-control @error('cadence') is-invalid @enderror"
                                   required minlength="2" maxlength="60"
                                   value="{{ old('cadence', $month->cadence) }}" placeholder="Contoh: 4 Minggu">
                            @error('cadence')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold text-dark">Nilai Minimal Lulus <span class="text-danger">*</span></label>
                            <input type="number" id="inputPassingScore" name="passing_score"
                                   class="form-control @error('passing_score') is-invalid @enderror"
                                   min="0" max="100" step="1" required
                                   value="{{ old('passing_score', $month->passing_score ?? 0) }}">
                            <small class="form-text text-muted">Isi 0 jika tanpa nilai minimal.</small>
                            @error('passing_score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group mb-md-0">
                            <label class="small font-weight-bold text-dark">Status Publikasi <span class="text-danger">*</span></label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="published" {{ old('status', $month->status) === 'published' ? 'selected' : '' }}>Published (Tampil di Pasien)</option>
                                <option value="draft" {{ old('status', $month->status) === 'draft' ? 'selected' : '' }}>Draft (Disembunyikan)</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group mb-0">
                            <label class="small font-weight-bold text-dark">Label Versi <span class="text-danger">*</span></label>
                            <input type="text" name="version_label" class="form-control @error('version_label') is-invalid @enderror"
                                   required maxlength="30"
                                   value="{{ old('version_label', $month->version_label ?? 'v1.0') }}" placeholder="v1.0">
                            @error('version_label')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                        <div>
                            <h3 class="card-title font-weight-bold mb-0">Soal Evaluasi Pindah Bulan</h3>
                        </div>
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <span class="badge badge-light border text-dark px-2 py-1" id="totalPointsBadge">Total Bobot: 0 poin</span>
                            <button type="button" class="btn btn-primary btn-aksi" id="btnAddQuestion" title="Tambah Soal" aria-label="Tambah Soal">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body" id="questionsContainer">
                    <div id="emptyQuestionsMsg" class="text-center text-muted py-4 border rounded {{ count($questions) > 0 ? 'd-none' : '' }}">
                        Belum ada soal evaluasi. Klik tombol <strong>+</strong> di kanan atas untuk menambah soal.
                    </div>

                    @foreach ($questions as $idx => $q)
                        <div class="border rounded p-3 mb-3 bg-white question-item">
                            <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                                <strong class="small text-dark question-number">Soal #{{ $idx + 1 }}</strong>
                                <button type="button" class="btn btn-danger btn-aksi btn-remove-q" title="Hapus Soal" aria-label="Hapus Soal">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold text-dark">Pertanyaan <span class="text-danger">*</span></label>
                                <input type="text" name="questions[{{ $idx }}][question]"
                                       class="form-control form-control-sm @error("questions.$idx.question") is-invalid @enderror"
                                       required minlength="5" maxlength="500"
                                       value="{{ $q['question'] ?? '' }}">
                                @error("questions.$idx.question")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group mb-2">
                                    <label class="small font-weight-bold text-dark">Pilihan A <span class="text-danger">*</span></label>
                                    <input type="text" name="questions[{{ $idx }}][option_a]"
                                           class="form-control form-control-sm q-opt-a @error("questions.$idx.option_a") is-invalid @enderror"
                                           required maxlength="300"
                                           value="{{ $q['option_a'] ?? ($q['options']['a'] ?? '') }}">
                                    @error("questions.$idx.option_a")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group mb-2">
                                    <label class="small font-weight-bold text-dark">Pilihan B <span class="text-danger">*</span></label>
                                    <input type="text" name="questions[{{ $idx }}][option_b]"
                                           class="form-control form-control-sm q-opt-b @error("questions.$idx.option_b") is-invalid @enderror"
                                           required maxlength="300"
                                           value="{{ $q['option_b'] ?? ($q['options']['b'] ?? '') }}">
                                    @error("questions.$idx.option_b")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group mb-md-0">
                                    <label class="small font-weight-bold text-dark">Kunci Jawaban <span class="text-danger">*</span></label>
                                    <select name="questions[{{ $idx }}][correct]"
                                            class="form-control form-control-sm @error("questions.$idx.correct") is-invalid @enderror" required>
                                        <option value="a" {{ ($q['correct'] ?? 'a') === 'a' ? 'selected' : '' }}>Pilihan A</option>
                                        <option value="b" {{ ($q['correct'] ?? 'a') === 'b' ? 'selected' : '' }}>Pilihan B</option>
                                    </select>
                                    @error("questions.$idx.correct")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group mb-0">
                                    <label class="small font-weight-bold text-dark">Bobot Poin <span class="text-danger">*</span></label>
                                    <input type="number" name="questions[{{ $idx }}][points]"
                                           class="form-control form-control-sm q-points @error("questions.$idx.points") is-invalid @enderror"
                                           min="1" max="100" step="1" required
                                           value="{{ $q['points'] ?? 30 }}">
                                    @error("questions.$idx.points")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                        <a href="{{ route($prefix . 'kurikulum.index') }}" class="btn btn-outline-secondary">Kembali</a>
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
        const container = document.getElementById('questionsContainer');
        const emptyMsg = document.getElementById('emptyQuestionsMsg');
        const totalBadge = document.getElementById('totalPointsBadge');
        const passingInput = document.getElementById('inputPassingScore');
        const form = document.getElementById('formEditMonth');
        let qIndex = {{ count($questions) }};

        function refreshSummary() {
            const items = container.querySelectorAll('.question-item');
            let total = 0;
            items.forEach(function (item, idx) {
                const label = item.querySelector('.question-number');
                if (label) label.textContent = 'Soal #' + (idx + 1);
                const pt = parseInt(item.querySelector('.q-points')?.value || '0', 10);
                if (!isNaN(pt) && pt > 0) total += pt;
            });

            if (emptyMsg) {
                emptyMsg.classList.toggle('d-none', items.length > 0);
            }
            if (totalBadge) {
                totalBadge.textContent = 'Total Bobot: ' + total + ' poin';
                const passing = parseInt(passingInput?.value || '0', 10) || 0;
                const invalidPass = passing > 0 && passing > total;
                totalBadge.classList.toggle('badge-danger', invalidPass);
                totalBadge.classList.toggle('badge-light', !invalidPass);
                totalBadge.classList.toggle('text-dark', !invalidPass);
            }
            return total;
        }

        document.getElementById('btnAddQuestion')?.addEventListener('click', function () {
            const idx = qIndex++;
            const html = `
                <div class="border rounded p-3 mb-3 bg-white question-item">
                    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                        <strong class="small text-dark question-number">Soal Baru</strong>
                        <button type="button" class="btn btn-danger btn-aksi btn-remove-q" title="Hapus Soal" aria-label="Hapus Soal">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="form-group mb-2">
                        <label class="small font-weight-bold text-dark">Pertanyaan <span class="text-danger">*</span></label>
                        <input type="text" name="questions[${idx}][question]" class="form-control form-control-sm" required minlength="5" maxlength="500">
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-2">
                            <label class="small font-weight-bold text-dark">Pilihan A <span class="text-danger">*</span></label>
                            <input type="text" name="questions[${idx}][option_a]" class="form-control form-control-sm q-opt-a" required maxlength="300">
                        </div>
                        <div class="col-md-6 form-group mb-2">
                            <label class="small font-weight-bold text-dark">Pilihan B <span class="text-danger">*</span></label>
                            <input type="text" name="questions[${idx}][option_b]" class="form-control form-control-sm q-opt-b" required maxlength="300">
                        </div>
                        <div class="col-md-6 form-group mb-md-0">
                            <label class="small font-weight-bold text-dark">Kunci Jawaban <span class="text-danger">*</span></label>
                            <select name="questions[${idx}][correct]" class="form-control form-control-sm" required>
                                <option value="a">Pilihan A</option>
                                <option value="b">Pilihan B</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group mb-0">
                            <label class="small font-weight-bold text-dark">Bobot Poin <span class="text-danger">*</span></label>
                            <input type="number" name="questions[${idx}][points]" class="form-control form-control-sm q-points" min="1" max="100" step="1" value="30" required>
                        </div>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            refreshSummary();
        });

        container?.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-remove-q');
            if (btn) {
                btn.closest('.question-item')?.remove();
                refreshSummary();
            }
        });

        container?.addEventListener('input', function (e) {
            if (e.target.classList.contains('q-points')) {
                refreshSummary();
            }
        });
        passingInput?.addEventListener('input', refreshSummary);

        form?.addEventListener('submit', function (e) {
            const total = refreshSummary();
            const passing = parseInt(passingInput?.value || '0', 10) || 0;
            const items = container.querySelectorAll('.question-item');

            if (passing > 0 && items.length === 0) {
                e.preventDefault();
                window.kfToast?.('Tambahkan minimal 1 soal evaluasi jika nilai minimal lulus > 0.', 'error');
                passingInput?.focus();
                return;
            }
            if (passing > 0 && passing > total) {
                e.preventDefault();
                window.kfToast?.('Nilai minimal lulus (' + passing + ') melebihi total bobot poin (' + total + ').', 'error');
                passingInput?.focus();
                return;
            }

            for (let i = 0; i < items.length; i++) {
                const a = (items[i].querySelector('.q-opt-a')?.value || '').trim().toLowerCase();
                const b = (items[i].querySelector('.q-opt-b')?.value || '').trim().toLowerCase();
                if (a !== '' && a === b) {
                    e.preventDefault();
                    window.kfToast?.('Pilihan A dan Pilihan B pada Soal #' + (i + 1) + ' tidak boleh sama.', 'error');
                    items[i].querySelector('.q-opt-b')?.focus();
                    return;
                }
            }
        });

        refreshSummary();
    })();
</script>
@endsection
