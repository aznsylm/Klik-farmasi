@extends('layouts.pasien')

@section('title', 'Sahabat Hipertensi (Bulan 6–12)')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Sahabat Hipertensi (Bulan 6–12)</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('pasien.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Sahabat Hipertensi</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3 small">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Header & Export Actions --}}
        <div class="card mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                <div class="mb-2 mb-md-0">
                    <span class="badge badge-success mb-1">Pemantauan Lanjutan Bulan 6–12</span>
                    <h4 class="font-weight-bold mb-1" style="color: #115E59;">Grafik Tekanan Darah (TD), Kejadian ESO &amp; Laporan</h4>
                    <small class="text-muted">
                        Peserta: <strong>{{ $user->name }}</strong> ({{ $user->puskesmasName() }}) • Target Terkendali: <strong>&lt;140/90 mmHg</strong>
                    </small>
                </div>
                <div>
                    <a href="{{ route('pasien.kelas.index') }}" class="btn btn-outline-secondary btn-sm font-weight-bold mr-1 mb-1">
                        ← Kelas Bln 1–6
                    </a>
                    <a href="{{ route('pasien.sahabat.export.csv') }}" class="btn btn-success btn-sm font-weight-bold mr-1 mb-1">
                        <i class="fas fa-file-csv mr-1"></i> Unduh Excel (.CSV)
                    </a>
                    <a href="{{ route('pasien.sahabat.laporan.cetak') }}" target="_blank" class="btn btn-primary btn-sm font-weight-bold mb-1">
                        <i class="fas fa-print mr-1"></i> Laporan Siap Cetak
                    </a>
                </div>
            </div>
        </div>

        {{-- Charts --}}
        <div class="row">
            <div class="col-lg-6 mb-3">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold">Grafik Perkembangan TD (Target 140/90 mmHg)</h3>
                    </div>
                    <div class="card-body">
                        <div style="height: 270px; position: relative;">
                            <canvas id="bpChartCanvas"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-3">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold text-danger">Grafik Kejadian Efek Samping Obat (ESO)</h3>
                    </div>
                    <div class="card-body">
                        <div style="height: 270px; position: relative;">
                            <canvas id="esoChartCanvas"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Pemantauan Fase Bulan 6–12 --}}
        <div class="card card-outline card-success mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold">Catat Pemantauan TD &amp; Monitoring ESO (Fase Bulan 6–12)</h3>
                @if (!$canSubmitSahabat)
                    <span class="badge badge-warning">Terkunci hingga lulus Bulan 6</span>
                @endif
            </div>
            <div class="card-body">
                @if ($canSubmitSahabat)
                    <form method="POST" action="{{ route('pasien.sahabat.record.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-6 form-group">
                                        <label class="small font-weight-bold">Sistolik (mmHg) *</label>
                                        <input type="number" name="sistol" class="form-control font-weight-bold" min="70" max="260" placeholder="132" required>
                                    </div>
                                    <div class="col-6 form-group">
                                        <label class="small font-weight-bold">Diastolik (mmHg) *</label>
                                        <input type="number" name="diastol" class="form-control font-weight-bold" min="40" max="160" placeholder="82" required>
                                    </div>
                                    <div class="col-6 form-group">
                                        <label class="small font-weight-bold">Tanggal Ukur *</label>
                                        <input type="date" name="recorded_date" class="form-control" value="{{ now('Asia/Jakarta')->toDateString() }}" required>
                                    </div>
                                    <div class="col-6 form-group">
                                        <label class="small font-weight-bold">Diukur di mana? *</label>
                                        <select name="lokasi_ukur" class="form-control" required>
                                            <option value="Mandiri di Rumah">Mandiri di Rumah</option>
                                            <option value="Puskesmas/Klinik">Puskesmas/Klinik</option>
                                            <option value="Apotek">Apotek</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="small font-weight-bold d-block">Apakah ada keluhan baru setelah minum obat/herbal?</label>
                                <div class="mb-3">
                                    <label class="btn btn-outline-success btn-sm mr-2">
                                        <input type="radio" name="has_complaint" value="0" checked onchange="toggleSahabatEso(false)"> Tidak Ada Keluhan
                                    </label>
                                    <label class="btn btn-outline-warning btn-sm text-dark">
                                        <input type="radio" name="has_complaint" value="1" onchange="toggleSahabatEso(true)"> Ada Keluhan
                                    </label>
                                </div>

                                <div id="sahabatEsoFields" class="d-none p-3 rounded bg-light border mb-3">
                                    <div class="small font-weight-bold mb-2">Pilih gejala (opsional):</div>
                                    <div class="row mb-2">
                                        @foreach ($esoSymptoms as $sym)
                                            <div class="col-6">
                                                <label class="small mb-1">
                                                    <input type="checkbox" name="symptoms[]" value="{{ $sym }}"> {{ $sym }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <input type="text" name="other_complaint" class="form-control form-control-sm mb-2" placeholder="Keluhan lainnya...">
                                    <div class="small d-flex justify-content-between align-items-center">
                                        <span class="font-weight-bold">Konsumsi jamu/herbal?</span>
                                        <div>
                                            <label class="mr-2 mb-0"><input type="radio" name="uses_herbal" value="0" checked> Tidak</label>
                                            <label class="mb-0"><input type="radio" name="uses_herbal" value="1"> Ya</label>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                                    <i class="fas fa-save mr-1"></i> Simpan ke Grafik TD &amp; ESO
                                </button>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="alert alert-light border small mb-0">
                        Anda sudah dapat melihat Grafik TD, ESO, dan mengunduh laporan di atas. Form input khusus fase Bulan 6–12 akan terbuka setelah Anda menyelesaikan evaluasi Bulan 6 di <a href="{{ route('pasien.kelas.index') }}" class="font-weight-bold">Kelas Hipertensi</a>.
                    </div>
                @endif
            </div>
        </div>

        {{-- History Tables --}}
        <div class="row">
            <div class="col-lg-6 mb-3">
                <div class="card">
                    <div class="card-header"><h3 class="card-title font-weight-bold">Riwayat Pemantauan TD (Terbaru)</h3></div>
                    <div class="card-body p-0">
                        <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
                            <table class="table table-sm table-striped mb-0 small">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Periode</th>
                                        <th>Tanggal</th>
                                        <th>TD</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($bpRecords->reverse()->take(30) as $r)
                                        <tr>
                                            <td class="font-weight-bold">{{ $r->periode ?: 'Rutin' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($r->created_at)->format('d M Y') }}</td>
                                            <td class="font-weight-bold text-primary">{{ $r->sistol }}/{{ $r->diastol }}</td>
                                            <td>{{ $r->lokasi_ukur ?: '-' }}</td>
                                            <td>
                                                @if ($r->sistol < 140 && $r->diastol < 90)
                                                    <span class="badge badge-success">Terkendali</span>
                                                @else
                                                    <span class="badge badge-warning">Pantau</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data tekanan darah.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-3">
                <div class="card">
                    <div class="card-header"><h3 class="card-title font-weight-bold">Riwayat Monitoring ESO</h3></div>
                    <div class="card-body" style="max-height: 360px; overflow-y: auto;">
                        @forelse ($esoRecords as $e)
                            <div class="p-2 px-3 mb-2 rounded border small {{ $e->has_complaint ? 'border-danger bg-light' : 'border-success bg-white' }}">
                                <div class="d-flex justify-content-between font-weight-bold">
                                    <span>{{ $e->periode }} ({{ \Carbon\Carbon::parse($e->recorded_date)->format('d M Y') }})</span>
                                    <span class="{{ $e->has_complaint ? 'text-danger' : 'text-success' }}">
                                        {{ $e->has_complaint ? 'Ada Keluhan' : '✓ Tidak Ada Keluhan' }}
                                    </span>
                                </div>
                                @if ($e->has_complaint)
                                    @php $gejala = array_filter(array_merge($e->symptoms ?? [], [$e->other_complaint])); @endphp
                                    <div class="mt-1">Gejala: {{ !empty($gejala) ? implode(', ', $gejala) : '-' }}</div>
                                @endif
                                <div class="text-muted mt-1">Konsumsi jamu/herbal: <strong>{{ $e->uses_herbal ? 'Ya' : 'Tidak' }}</strong></div>
                            </div>
                        @empty
                            <p class="text-center text-muted py-3 small mb-0">Belum ada catatan monitoring ESO.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('additional_scripts')
@php
    $bpChartPoints = $bpRecords->take(-30)->values()->map(function ($r) {
        return [
            'label' => $r->periode ?: \Carbon\Carbon::parse($r->created_at)->format('d/m'),
            'sys' => (int) $r->sistol,
            'dia' => (int) $r->diastol,
        ];
    });
@endphp
<script>
    function toggleSahabatEso(show) {
        document.getElementById('sahabatEsoFields')?.classList.toggle('d-none', !show);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const bpData = @json($bpChartPoints);
        const bpCtx = document.getElementById('bpChartCanvas');
        if (bpCtx) {
            const labels = bpData.map(x => x.label);
            new Chart(bpCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'Sistolik (mmHg)', data: bpData.map(x => x.sys), borderColor: '#0F766E', backgroundColor: '#0F766E', borderWidth: 2.5, tension: 0.25, pointRadius: bpData.length > 20 ? 2.5 : 4 },
                        { label: 'Diastolik (mmHg)', data: bpData.map(x => x.dia), borderColor: '#D97706', backgroundColor: '#D97706', borderWidth: 2.5, tension: 0.25, pointRadius: bpData.length > 20 ? 2.5 : 4 },
                        { label: 'Target Sistolik (140)', data: labels.map(() => 140), borderColor: '#28a745', borderDash: [6, 4], borderWidth: 1.5, pointRadius: 0 },
                        { label: 'Target Diastolik (90)', data: labels.map(() => 90), borderColor: '#20c997', borderDash: [4, 4], borderWidth: 1.5, pointRadius: 0 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { ticks: { maxTicksLimit: 10 } },
                        y: { min: 60, max: 200 }
                    }
                }
            });
        }

        const esoCtx = document.getElementById('esoChartCanvas');
        if (esoCtx) {
            new Chart(esoCtx, {
                type: 'bar',
                data: {
                    labels: @json($esoPeriods),
                    datasets: [{
                        label: 'Jumlah Keluhan ESO',
                        data: @json($esoCounts),
                        backgroundColor: '#dc3545',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }
    });
</script>
@endsection
