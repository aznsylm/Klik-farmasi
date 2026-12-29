@extends('layouts.pasien')
@section('title', 'Catat Tensi')
@section('content')
    <!-- Content Header -->
    <div class="content-header pb-2">
        <div class="container-fluid">
            <div class="row mb-1 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0" style="font-size: 1.4rem;">Catat Tensi</h1>
                </div>
                <div class="col-sm-6 d-none d-sm-block">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('pasien.dashboard') }}">Beranda</a></li>
                        <li class="breadcrumb-item active">Catat Tensi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Input Form -->
                <div class="col-md-4 mb-3">
                    <div class="card mb-0 h-100">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold mb-0">Catat Tensi Harian</h3>
                        </div>
                        <div class="card-body">
                            <form id="bloodPressureForm" data-no-lock="true">
                                @csrf
                                <div class="row align-items-end">
                                    <div class="col-6 col-md-12 form-group mb-2">
                                        <label class="small font-weight-bold text-dark mb-1">Tensi Atas (Sistol) <span class="text-danger">*</span></label>
                                        <input type="number" inputmode="numeric" class="form-control" id="sistol" min="60" max="260" placeholder="128" required>
                                    </div>
                                    <div class="col-6 col-md-12 form-group mb-2">
                                        <label class="small font-weight-bold text-dark mb-1">Tensi Bawah (Diastol) <span class="text-danger">*</span></label>
                                        <input type="number" inputmode="numeric" class="form-control" id="diastol" min="40" max="160" placeholder="82" required>
                                    </div>
                                </div>
                                <div id="dailyBpPreview" class="mb-2 d-none"></div>
                                <button type="submit" id="btnSaveBp" class="btn btn-primary btn-block font-weight-bold mt-2" style="min-height: 46px;">
                                    Simpan Tensi
                                </button>
                            </form>

                            @if ($latestTekananDarah)
                                @php $latestKat = $latestTekananDarah->kategori(); @endphp
                                <div class="mt-3 p-2 px-3 bg-light border rounded small">
                                    <div class="text-muted">Tensi Terakhir:</div>
                                    <strong class="text-dark">{{ $latestTekananDarah->sistol }}/{{ $latestTekananDarah->diastol }} mmHg</strong>
                                    <span class="font-weight-bold {{ $latestKat['text_class'] }} ml-1">&bull; {{ $latestKat['label'] }}</span>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $latestTekananDarah->created_at->format('d M Y') }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Chart -->
                <div class="col-md-8 mb-3">
                    <div class="card mb-0 h-100">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                                <h3 class="card-title font-weight-bold mb-0">Grafik Tekanan Darah</h3>
                                <div class="d-flex align-items-center" style="gap: 6px;">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Rentang grafik">
                                        <button type="button" class="btn btn-outline-secondary bp-range-btn" data-limit="7">7</button>
                                        <button type="button" class="btn btn-primary bp-range-btn" data-limit="30">30</button>
                                        <button type="button" class="btn btn-outline-secondary bp-range-btn" data-limit="0">Semua</button>
                                    </div>
                                    <a href="{{ route('pasien.tekanan-darah.pdf') }}" class="btn btn-danger btn-aksi"
                                       title="Unduh Laporan Tensi (PDF)" aria-label="Unduh Laporan Tensi PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div style="position: relative; height: 260px;">
                                <div id="bpChartSkeleton" class="kf-skeleton rounded" style="position: absolute; inset: 0; z-index: 2;"></div>
                                <div id="bpChartEmpty" class="d-none text-center text-muted py-5 small">
                                    Belum ada data tekanan darah untuk ditampilkan pada grafik.
                                </div>
                                <canvas id="bloodPressureChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Records -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold mb-0">Riwayat Catatan Tensi</h3>
                        </div>
                        <div class="card-body p-0">
                            @if ($recentRecords->count() > 0)
                                {{-- Tampilan Kartu Ringkas Khusus Mobile --}}
                                <div class="d-md-none p-3">
                                    @foreach ($recentRecords as $record)
                                        @php $kat = $record->kategori(); @endphp
                                        <div class="border rounded p-3 mb-2 bg-white d-flex justify-content-between align-items-center" style="gap: 10px;">
                                            <div>
                                                <div class="font-weight-bold text-dark" style="font-size: 1.05rem;">
                                                    {{ $record->sistol }}/{{ $record->diastol }} <small class="text-muted">mmHg</small>
                                                </div>
                                                <div class="small font-weight-bold {{ $kat['text_class'] }}">{{ $kat['label'] }}</div>
                                                <div class="small text-muted">{{ $record->created_at->format('d M Y') }}</div>
                                            </div>
                                            <button class="btn btn-warning btn-aksi"
                                                onclick="editRecord({{ $record->id }}, {{ $record->sistol }}, {{ $record->diastol }})"
                                                title="Edit Tekanan Darah" aria-label="Edit Tekanan Darah">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Tabel Desktop --}}
                                <div class="table-responsive d-none d-md-block">
                                    <table class="table table-striped table-hover mb-0">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th style="width: 55px;">No</th>
                                                <th>Tanggal</th>
                                                <th>Tensi Atas (Sistol)</th>
                                                <th>Tensi Bawah (Diastol)</th>
                                                <th>Kategori</th>
                                                <th style="width: 70px;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($recentRecords as $record)
                                                @php $kat = $record->kategori(); @endphp
                                                <tr>
                                                    <td>{{ $recentRecords->firstItem() + $loop->index }}</td>
                                                    <td>{{ $record->created_at->format('d M Y') }}</td>
                                                    <td class="font-weight-bold">{{ $record->sistol }} mmHg</td>
                                                    <td class="font-weight-bold">{{ $record->diastol }} mmHg</td>
                                                    <td><strong class="{{ $kat['text_class'] }}">{{ $kat['label'] }}</strong></td>
                                                    <td>
                                                        <button class="btn btn-warning btn-aksi"
                                                            onclick="editRecord({{ $record->id }}, {{ $record->sistol }}, {{ $record->diastol }})"
                                                            title="Edit Tekanan Darah" aria-label="Edit Tekanan Darah">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-chart-line fa-2x text-muted mb-2"></i>
                                    <p class="text-muted small mb-0">Belum ada catatan tekanan darah.</p>
                                </div>
                            @endif
                        </div>
                        @if ($recentRecords->hasPages())
                            <div class="card-footer">
                                <div class="d-flex justify-content-center">
                                    {{ $recentRecords->onEachSide(1)->links('pagination::bootstrap-4') }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white font-weight-bold">Edit Tekanan Darah</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="editForm" data-no-lock="true">
                    @csrf
                    <div class="modal-body" style="max-height: 65vh; overflow-y: auto;">
                        <div class="form-group">
                            <label class="small font-weight-bold text-dark">Tensi Atas (Sistol) — mmHg</label>
                            <input type="number" inputmode="numeric" class="form-control" id="editSistol" min="60" max="260" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="small font-weight-bold text-dark">Tensi Bawah (Diastol) — mmHg</label>
                            <input type="number" inputmode="numeric" class="form-control" id="editDiastol" min="40" max="160" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" id="btnEditBp" class="btn btn-primary btn-sm font-weight-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('additional_scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Live preview kategori tekanan darah (Standar Kemenkes RI / PERHI)
            const sInp = document.getElementById('sistol');
            const dInp = document.getElementById('diastol');
            const previewBox = document.getElementById('dailyBpPreview');
            function updateDailyPreview() {
                if (!sInp || !dInp || !previewBox) return;
                const s = parseInt(sInp.value, 10);
                const d = parseInt(dInp.value, 10);
                if (!s || !d || s <= d) {
                    previewBox.classList.add('d-none');
                    previewBox.innerHTML = '';
                    return;
                }
                let label = 'Normal', cls = 'badge-success', extra = '';
                if (s >= 180 || d >= 120) {
                    label = 'Krisis Hipertensi'; cls = 'badge-danger'; extra = ' — Segera ke IGD';
                } else if (s >= 160 || d >= 100) {
                    label = 'Hipertensi Derajat 2'; cls = 'badge-danger';
                } else if (s >= 140 || d >= 90) {
                    label = 'Hipertensi Derajat 1'; cls = 'badge-warning';
                } else if (s >= 120 || d >= 80) {
                    label = 'Pra-Hipertensi'; cls = 'badge-info';
                }
                previewBox.innerHTML = `<span class="badge ${cls} px-2 py-1" style="font-size:0.78rem;">${label}${extra}</span>`;
                previewBox.classList.remove('d-none');
            }
            sInp?.addEventListener('input', updateDailyPreview);
            dInp?.addEventListener('input', updateDailyPreview);

            // Chart dengan filter rentang & skala Y adaptif (suggestedMin/Max)
            const ctx = document.getElementById('bloodPressureChart');
            const emptyEl = document.getElementById('bpChartEmpty');
            let bpLineChart = null;
            let rawChartData = null;

            function renderBpChart(limit) {
                if (!ctx || !rawChartData) return;
                const total = rawChartData.labels?.length || 0;
                if (total === 0) {
                    ctx.classList.add('d-none');
                    if (emptyEl) emptyEl.classList.remove('d-none');
                    return;
                }
                ctx.classList.remove('d-none');
                if (emptyEl) emptyEl.classList.add('d-none');

                const start = (limit > 0 && total > limit) ? total - limit : 0;
                const labels = rawChartData.labels.slice(start);
                const sistol = rawChartData.sistol.slice(start);
                const diastol = rawChartData.diastol.slice(start);
                const isNarrow = window.innerWidth < 576;

                if (bpLineChart) bpLineChart.destroy();
                bpLineChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Tensi Atas (Sistol)',
                            data: sistol,
                            borderColor: '#DC2626',
                            backgroundColor: 'rgba(220, 38, 38, 0.08)',
                            tension: 0.25,
                            pointRadius: labels.length > 30 ? 2 : 4
                        }, {
                            label: 'Tensi Bawah (Diastol)',
                            data: diastol,
                            borderColor: '#0F766E',
                            backgroundColor: 'rgba(15, 118, 110, 0.08)',
                            tension: 0.25,
                            pointRadius: labels.length > 30 ? 2 : 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                ticks: {
                                    maxTicksLimit: isNarrow ? 5 : 10,
                                    autoSkip: true
                                }
                            },
                            y: {
                                beginAtZero: false,
                                suggestedMin: 50,
                                suggestedMax: 180
                            }
                        },
                        plugins: {
                            legend: { position: 'top' }
                        }
                    }
                });
            }

            document.querySelectorAll('.bp-range-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.bp-range-btn').forEach(b => {
                        b.classList.remove('btn-primary');
                        b.classList.add('btn-outline-secondary');
                    });
                    this.classList.remove('btn-outline-secondary');
                    this.classList.add('btn-primary');
                    renderBpChart(Number(this.dataset.limit || 0));
                });
            });

            if (ctx) {
                fetch('/api/blood-pressure-data')
                    .then(response => response.json())
                    .then(data => {
                        rawChartData = data;
                        renderBpChart(30);
                    })
                    .catch(err => console.error('Error loading chart:', err))
                    .finally(() => {
                        const sk = document.getElementById('bpChartSkeleton');
                        if (sk) sk.remove();
                    });
            }

            // Handle Form Submit (parse JSON dulu agar error 422 tampil jelas + anti double-submit)
            const form = document.getElementById('bloodPressureForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const btn = document.getElementById('btnSaveBp');
                    const sistol = parseInt(sInp.value, 10);
                    const diastol = parseInt(dInp.value, 10);
                    if (!sistol || !diastol || sistol <= diastol) {
                        window.kfToast('Tensi Atas harus lebih besar daripada Tensi Bawah.', 'error');
                        return;
                    }
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan...'; }

                    fetch('/api/save-blood-pressure', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify({ sistol, diastol })
                    })
                    .then(r => r.json().then(d => ({ ok: r.ok, data: d })))
                    .then(res => {
                        if (res.ok && res.data.success) {
                            window.kfToast(res.data.message || 'Data tekanan darah berhasil disimpan.', 'success');
                            setTimeout(() => location.reload(), 600);
                        } else {
                            if (btn) { btn.disabled = false; btn.textContent = 'Simpan Tensi'; }
                            window.kfToast(res.data?.message || 'Gagal menyimpan data.', 'error');
                        }
                    })
                    .catch(() => {
                        if (btn) { btn.disabled = false; btn.textContent = 'Simpan Tensi'; }
                        window.kfToast('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
                    });
                });
            }

            // Handle Edit Form Submit
            const editForm = document.getElementById('editForm');
            if (editForm) {
                editForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const btn = document.getElementById('btnEditBp');
                    const sistol = parseInt(document.getElementById('editSistol').value, 10);
                    const diastol = parseInt(document.getElementById('editDiastol').value, 10);
                    if (!sistol || !diastol || sistol <= diastol) {
                        window.kfToast('Tensi Atas harus lebih besar daripada Tensi Bawah.', 'error');
                        return;
                    }
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan...'; }

                    fetch(`/api/user-blood-pressure/${currentEditId}`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify({ sistol, diastol })
                    })
                    .then(r => r.json().then(d => ({ ok: r.ok, data: d })))
                    .then(res => {
                        if (res.ok && res.data.success) {
                            window.kfToast(res.data.message || 'Data tekanan darah berhasil diperbarui.', 'success');
                            $('#editModal').modal('hide');
                            setTimeout(() => location.reload(), 600);
                        } else {
                            if (btn) { btn.disabled = false; btn.textContent = 'Simpan'; }
                            window.kfToast(res.data?.message || 'Gagal memperbarui data.', 'error');
                        }
                    })
                    .catch(() => {
                        if (btn) { btn.disabled = false; btn.textContent = 'Simpan'; }
                        window.kfToast('Terjadi kesalahan jaringan.', 'error');
                    });
                });
            }
        });

        let currentEditId = null;
        function editRecord(id, sistol, diastol) {
            currentEditId = id;
            document.getElementById('editSistol').value = sistol;
            document.getElementById('editDiastol').value = diastol;
            $('#editModal').modal('show');
        }
    </script>
@endsection
