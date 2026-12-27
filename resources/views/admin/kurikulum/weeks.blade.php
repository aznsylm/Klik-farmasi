@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Materi Minggu â€” ' . $month->label)

@section('additional_css')
<style>
    .step-drag-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 10px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        margin-bottom: 6px;
        cursor: grab;
        user-select: none;
    }
    .step-drag-item.dragging {
        opacity: 0.45;
        border-color: var(--kf-primary);
        background: var(--kf-primary-soft);
    }
    .step-drag-handle {
        color: #64748b;
        margin-right: 10px;
        cursor: grab;
    }
</style>
@endsection

@section('content')
@php
    $prefix = Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.';
@endphp
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Materi {{ $month->label }}: {{ $month->title }}</h1>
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
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route($prefix . 'kurikulum.index') }}" class="btn btn-outline-secondary btn-sm">
                        Daftar Bulan
                    </a>
                    <div class="aksi-group">
                        @if ($weeks->count() > 0)
                            <button type="button" class="btn btn-outline-secondary btn-aksi"
                                    data-toggle="modal" data-target="#modalAturKomponenMinggu"
                                    title="Atur Komponen &amp; Urutan Mingguan" aria-label="Atur Komponen dan Urutan Mingguan">
                                <i class="fas fa-cog"></i>
                            </button>
                        @endif
                        <a href="{{ route($prefix . 'kurikulum.weeks.create', $month) }}" class="btn btn-primary btn-aksi"
                           title="Tambah Materi Minggu" aria-label="Tambah Materi Minggu">
                            <i class="fas fa-plus"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th class="text-center" style="width: 70px;">Urutan</th>
                                <th>Minggu &amp; Judul</th>
                                <th style="width: 280px;">Komponen Aktif (Berurutan)</th>
                                <th class="text-center" style="width: 150px;">Versi &amp; Status</th>
                                <th class="text-center" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($weeks as $week)
                                @php $stepsCfg = $week->normalizedStepsConfig(); @endphp
                                <tr>
                                    <td class="text-center font-weight-bold text-dark align-middle">{{ $week->urutan }}</td>
                                    <td class="align-middle">
                                        <span class="font-weight-bold text-dark">{{ $week->label }}</span>
                                        @if ($week->is_warmup)
                                            <span class="badge badge-warning ml-1">Pemanasan</span>
                                        @endif
                                        <div class="small text-muted">{{ $week->title }}</div>
                                    </td>
                                    <td class="align-middle">
                                        @php $stepNo = 1; @endphp
                                        @foreach ($stepsCfg as $sc)
                                            @if ($sc['enabled'])
                                                <span class="badge {{ $sc['has_content'] ? 'badge-light border text-dark' : 'badge-warning' }} mr-1 mb-1"
                                                      title="{{ $sc['has_content'] ? 'Aktif & sudah diisi' : 'Aktif tapi konten belum diisi' }}">
                                                    {{ $stepNo++ }}. {{ $sc['label'] }}{{ !$sc['has_content'] ? ' (Kosong)' : '' }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-light border text-dark mr-1">{{ $week->version_label ?? 'v1.0' }}</span>
                                        @if ($week->status === 'published')
                                            <span class="badge badge-success">Published</span>
                                        @else
                                            <span class="badge badge-secondary">Draft</span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="aksi-group">
                                            <a href="{{ route($prefix . 'kurikulum.weeks.edit', $week) }}"
                                               class="btn btn-warning btn-aksi" title="Edit Materi Minggu" aria-label="Edit Materi Minggu">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-aksi"
                                                    data-delete-url="{{ route($prefix . 'kurikulum.weeks.destroy', $week) }}"
                                                    data-delete-label="{{ $week->label . ' - ' . $week->title }}"
                                                    onclick="window.kfConfirmDeleteBtn(this)"
                                                    title="Hapus Materi Minggu" aria-label="Hapus Materi Minggu">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada materi minggu di bulan ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Modal Pengaturan Komponen & Urutan Mingguan (Drag & Drop + Toggle) --}}
@if ($weeks->count() > 0)
<div class="modal fade" id="modalAturKomponenMinggu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="formStepsConfig" action="{{ route($prefix . 'kurikulum.weeks.steps-config', $month) }}" method="POST" class="modal-content">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold text-dark">Atur Komponen &amp; Urutan Mingguan ({{ $month->label }})</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">
                    Geser (drag &amp; drop) untuk mengubah urutan langkah, atau centang/hapus centang untuk mengaktifkan komponen tiap minggu. Minimal 1 komponen aktif per minggu.
                </p>

                @foreach ($weeks as $week)
                    <div class="border rounded p-3 mb-3 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong class="small text-dark">{{ $week->label }} â€” {{ $week->title }}</strong>
                            <a href="{{ route($prefix . 'kurikulum.weeks.edit', $week) }}" class="small">Edit Isi</a>
                        </div>
                        <div class="step-drag-list" data-week-id="{{ $week->id }}">
                            @foreach ($week->normalizedStepsConfig() as $sc)
                                <div class="step-drag-item" draggable="true">
                                    <div class="d-flex align-items-center">
                                        <span class="step-drag-handle" title="Geser untuk ubah urutan"><i class="fas fa-grip-vertical"></i></span>
                                        <input type="hidden" name="weeks[{{ $week->id }}][order][]" value="{{ $sc['key'] }}">
                                        <div class="custom-control custom-checkbox mb-0">
                                            <input type="checkbox"
                                                   class="custom-control-input step-enable-cb"
                                                   id="cb_{{ $week->id }}_{{ $sc['key'] }}"
                                                   name="weeks[{{ $week->id }}][enabled][]"
                                                   value="{{ $sc['key'] }}"
                                                   {{ $sc['enabled'] ? 'checked' : '' }}>
                                            <label class="custom-control-label small font-weight-bold text-dark" for="cb_{{ $week->id }}_{{ $sc['key'] }}">
                                                {{ $sc['label'] }}
                                            </label>
                                        </div>
                                        @if (!$sc['has_content'])
                                            <span class="badge badge-warning ml-2">Belum diisi</span>
                                        @endif
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-outline-secondary btn-xs btn-move-up" title="Naikkan" aria-label="Naikkan">
                                            <i class="fas fa-chevron-up"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-xs btn-move-down" title="Turunkan" aria-label="Turunkan">
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm font-weight-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@section('additional_scripts')
<script>
    (function () {
        let draggedEl = null;

        document.querySelectorAll('.step-drag-list').forEach(function (list) {
            list.addEventListener('dragstart', function (e) {
                const item = e.target.closest('.step-drag-item');
                if (!item) return;
                draggedEl = item;
                item.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
            });

            list.addEventListener('dragend', function () {
                if (draggedEl) draggedEl.classList.remove('dragging');
                draggedEl = null;
            });

            list.addEventListener('dragover', function (e) {
                e.preventDefault();
                if (!draggedEl || draggedEl.parentNode !== list) return;
                const afterEl = getDragAfterElement(list, e.clientY);
                if (!afterEl) {
                    list.appendChild(draggedEl);
                } else {
                    list.insertBefore(draggedEl, afterEl);
                }
            });

            list.addEventListener('click', function (e) {
                const upBtn = e.target.closest('.btn-move-up');
                const downBtn = e.target.closest('.btn-move-down');
                const item = e.target.closest('.step-drag-item');
                if (!item) return;
                if (upBtn && item.previousElementSibling) {
                    list.insertBefore(item, item.previousElementSibling);
                } else if (downBtn && item.nextElementSibling) {
                    list.insertBefore(item.nextElementSibling, item);
                }
            });
        });

        function getDragAfterElement(container, y) {
            const items = [...container.querySelectorAll('.step-drag-item:not(.dragging)')];
            return items.reduce(function (closest, child) {
                const box = child.getBoundingClientRect();
                const offset = y - box.top - box.height / 2;
                if (offset < 0 && offset > closest.offset) {
                    return { offset: offset, element: child };
                }
                return closest;
            }, { offset: Number.NEGATIVE_INFINITY }).element;
        }

        document.getElementById('formStepsConfig')?.addEventListener('submit', function (e) {
            const lists = this.querySelectorAll('.step-drag-list');
            for (const list of lists) {
                const checked = list.querySelectorAll('.step-enable-cb:checked').length;
                if (checked === 0) {
                    e.preventDefault();
                    window.kfToast?.('Setiap minggu minimal harus mengaktifkan 1 komponen materi.', 'error');
                    return;
                }
            }
        });
    })();
</script>
@endsection
