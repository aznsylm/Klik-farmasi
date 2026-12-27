@extends('layouts.pasien')
@section('title', 'Tekanan Darah')
@section('content')
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tekanan Darah</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('pasien.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Tekanan Darah</li>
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
                                <div class="form-group">
                                    <label class="small font-weight-bold text-dark">Angka Atas / Sistol (mmHg) <span class="text-danger">*</span></label>
                                    <input type="number" inputmode="numeric" class="form-control" id="sistol" min="60" max="260" placeholder="Contoh: 128" required>
                                </div>
                                <div class="form-group">
                                    <label class="small font-weight-bold text-dark">Angka Bawah / Diastol (mmHg) <span class="text-danger">*</span></label>
                                    <input type="number" inputmode="numeric" class="form-control" id="diastol" min="40" max="160" placeholder="Contoh: 82" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block font-weight-bold" style="min-height: 44px;">
                                    Simpan
                                </button>
                            </form>

                            @php
                                $latestTekananDarah = \App\Models\CatatanTekananDarah::where('user_id', Auth::id())
                                    ->orderByDesc('created_at')
                                    ->orderByDesc('id')
                                    ->first();
                            @endphp
                            @if ($latestTekananDarah)
                                <div class="mt-3 p-2 px-3 bg-light border rounded small">
                                    <div class="text-muted">Tensi Terakhir:</div>
                                    <strong class="text-dark">{{ $latestTekananDarah->sistol }}/{{ $latestTekananDarah->diastol }} mmHg</strong>
                                    <span class="text-muted ml-1">({{ $latestTekananDarah->created_at->format('d M Y') }})</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Chart -->
                <div class="col-md-8 mb-3">
                    <div class="card mb-0 h-100">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title font-weight-bold mb-0">Grafik Tekanan Darah</h3>
                                <a href="{{ route('pasien.tekanan-darah.pdf') }}" class="btn btn-danger btn-aksi"
                                   title="Unduh Laporan Tensi (PDF)" aria-label="Unduh Laporan Tensi PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div style="position: relative; height: 280px;">
                                <div id="bpChartSkeleton" class="kf-skeleton rounded" style="position: absolute; inset: 0; z-index: 2;"></div>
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
                            <h3 class="card-title">Catatan Terbaru</h3>
                        </div>
                        <div class="card-body p-0">
                            @if ($recentRecords->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal</th>
                                                <th>Sistol</th>
                                                <th>Diastol</th>
                                                <th>Kategori</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($recentRecords as $index => $record)
                                                <tr>
                                                    <td>{{ ($recentRecords->currentPage() - 1) * $recentRecords->perPage() + $index + 1 }}
                                                    </td>
                                                    <td>{{ $record->created_at->format('d M Y') }}
                                                    </td>
                                                    <td>{{ $record->sistol }}</td>
                                                    <td>{{ $record->diastol }}</td>
                                                    <td>
                                                        @php
                                                            $customStyle = null;
                                                            $textColor = '';
                                                            // Klasifikasi berdasarkan panduan medis: ambil kategori tertinggi
                                                            if ($record->sistol < 120 && $record->diastol < 80) {
                                                                $category = 'NORMAL';
                                                                $textColor = 'text-success';
                                                            } elseif (
                                                                $record->sistol >= 120 &&
                                                                $record->sistol <= 129 &&
                                                                $record->diastol < 80
                                                            ) {
                                                                $category = 'PRE HIPERTENSI';
                                                                $textColor = 'text-warning';
                                                            } elseif (
                                                                ($record->sistol >= 130 && $record->sistol <= 139) ||
                                                                ($record->diastol >= 80 && $record->diastol <= 89)
                                                            ) {
                                                                $category = 'HIPERTENSI STAGE 1';
                                                                $customStyle = 'color: #fd7e14; font-weight: bold;';
                                                            } else {
                                                                $category = 'HIPERTENSI STAGE 2';
                                                                $textColor = 'text-danger';
                                                            }
                                                        @endphp
                                                        @if ($customStyle)
                                                            <strong
                                                                style="{{ $customStyle }}">{{ $category }}</strong>
                                                        @else
                                                            <strong
                                                                class="{{ $textColor }}">{{ $category }}</strong>
                                                        @endif
                                                    </td>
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
                                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada catatan tekanan darah</p>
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
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h4 class="modal-title text-white">Edit Tekanan Darah</h4>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="editForm" data-no-lock="true">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="small font-weight-bold text-dark">Angka Atas / Sistol (mmHg)</label>
                            <input type="number" inputmode="numeric" class="form-control" id="editSistol" min="60" max="260" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="small font-weight-bold text-dark">Angka Bawah / Diastol (mmHg)</label>
                            <input type="number" inputmode="numeric" class="form-control" id="editDiastol" min="40" max="160" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary btn-sm font-weight-bold">
                            Simpan
                        </button>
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
            // Load Chart dengan dukungan filter rentang & skala adaptif untuk data 1 tahun
            const ctx = document.getElementById('bloodPressureChart');
            let bpLineChart = null;
            let rawChartData = null;

            function renderBpChart(limit) {
                if (!ctx || !rawChartData) return;
                const total = rawChartData.labels.length;
                const start = (limit > 0 && total > limit) ? total - limit : 0;
                const labels = rawChartData.labels.slice(start);
                const sistol = rawChartData.sistol.slice(start);
                const diastol = rawChartData.diastol.slice(start);

                if (bpLineChart) bpLineChart.destroy();
                bpLineChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Sistol',
                            data: sistol,
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.1)',
                            tension: 0.3,
                            pointRadius: labels.length > 30 ? 2 : 4
                        }, {
                            label: 'Diastol',
                            data: diastol,
                            borderColor: '#0F766E',
                            backgroundColor: 'rgba(15, 118, 110, 0.1)',
                            tension: 0.3,
                            pointRadius: labels.length > 30 ? 2 : 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                ticks: {
                                    maxTicksLimit: 10,
                                    autoSkip: true
                                }
                            },
                            y: {
                                beginAtZero: false,
                                min: 60,
                                max: 200
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top'
                            }
                        }
                    }
                });
            }

            if (ctx) {
                fetch('/api/blood-pressure-data')
                    .then(response => response.json())
                    .then(data => {
                        rawChartData = data;
                        renderBpChart(30); // Default tampilkan 30 catatan terakhir agar rapi
                    })
                    .catch(err => console.error('Error loading chart:', err))
                    .finally(() => {
                        const sk = document.getElementById('bpChartSkeleton');
                        if (sk) sk.remove();
                    });
            }

            // Handle Form Submit
            const form = document.getElementById('bloodPressureForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const sistol = parseInt(document.getElementById('sistol').value, 10);
                    const diastol = parseInt(document.getElementById('diastol').value, 10);
                    if (sistol <= diastol) {
                        window.kfToast('Nilai Sistol harus lebih besar daripada Diastol.', 'error');
                        return;
                    }
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    fetch('/api/save-blood-pressure', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({
                                sistol,
                                diastol
                            })
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                window.kfToast('Data tekanan darah berhasil disimpan.', 'success');
                                setTimeout(() => location.reload(), 600);
                            } else {
                                window.kfToast(data.message || 'Gagal menyimpan data.', 'error');
                            }
                        })
                        .catch(err => {
                            console.error('Error:', err);
                            window.kfToast('Terjadi kesalahan saat menyimpan data.', 'error');
                        });
                });
            }
        });

        // Edit functions
        let currentEditId = null;

        function editRecord(id, sistol, diastol) {
            currentEditId = id;
            document.getElementById('editSistol').value = sistol;
            document.getElementById('editDiastol').value = diastol;
            $('#editModal').modal('show');
        }

        // Handle Edit Form Submit
        document.addEventListener('DOMContentLoaded', function() {
            const editForm = document.getElementById('editForm');
            if (editForm) {
                editForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const sistol = parseInt(document.getElementById('editSistol').value, 10);
                    const diastol = parseInt(document.getElementById('editDiastol').value, 10);
                    if (sistol <= diastol) {
                        window.kfToast('Nilai Sistol harus lebih besar daripada Diastol.', 'error');
                        return;
                    }
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    fetch(`/api/user-blood-pressure/${currentEditId}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({
                                sistol: sistol,
                                diastol: diastol
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                window.kfToast('Data tekanan darah berhasil diperbarui.', 'success');
                                $('#editModal').modal('hide');
                                setTimeout(() => location.reload(), 600);
                            } else {
                                window.kfToast(data.message || 'Gagal memperbarui data.', 'error');
                            }
                        })
                        .catch(err => {
                            console.error('Error:', err);
                            window.kfToast('Terjadi kesalahan jaringan.', 'error');
                        });
                });
            }
        });
    </script>
@endsection
