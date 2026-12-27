@extends('layouts.pasien')
@section('title', 'Beranda')

@section('additional_css')
<style>
    .kf-card {
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        box-shadow: none;
    }
    .kf-metric-val {
        font-size: 1.45rem;
        font-weight: 700;
        color: #0F172A;
        line-height: 1.2;
    }
    .kf-label {
        font-size: 0.78rem;
        color: #475569;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
@php
    $user = Auth::user();
    $kelompok = $user->kelompok_rct ?? 'umum';
    $isIntervensi = $kelompok === 'intervensi';
    $isKontrol = $kelompok === 'kontrol';
    $isUmum = !$isIntervensi && !$isKontrol;

    $clinicalAlert = $user->clinicalStatusAlert('pasien');
    $latestTekananDarah = \App\Models\CatatanTekananDarah::where('user_id', $user->id)
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->first();
    $monitoringMonthlyCount = \App\Models\MonitoringBulanan::where('user_id', $user->id)
        ->where('periode', '!=', 'baseline')
        ->count();
    $hasBaselineData = $user->hasBaselineMonitoring();
    $nextMonKey = $user->nextPendingMonitoringPeriode();
    $nextMonLabel = $nextMonKey ? (\App\Models\MonitoringBulanan::PERIODES[$nextMonKey] ?? $nextMonKey) : null;

    $latestTindakLanjut = \App\Models\MonitoringBulanan::where('user_id', $user->id)
        ->whereNotNull('tindak_lanjut_apoteker')
        ->where('tindak_lanjut_apoteker', '!=', '')
        ->orderByDesc('tindak_lanjut_at')
        ->first();

    $activeObatCount = $latestPengingat ? $latestPengingat->detailObat()->where('status_obat', 'aktif')->count() : 0;

    // Hitung progres kelas terbaru (khusus Non-Kontrol)
    $totalMonths = 6;
    $kelasPassedCount = 0;
    $hasGraduated = false;
    $activeMonthLabel = 'Bulan 1';
    $activeMonthTitle = '';
    $activeWeekLabel = null;
    $activeWeekTitle = null;

    if ($user->canAccessKelas()) {
        $publishedMonths = \App\Models\KelasMonth::where('status', 'published')
            ->with(['weeks' => fn($q) => $q->where('status', 'published')->orderBy('urutan')])
            ->orderBy('month_number')
            ->get();
        $totalMonths = $publishedMonths->count() ?: 6;

        $passedMonthIds = \App\Models\KelasMonthCompletion::where('user_id', $user->id)
            ->where('passed', true)
            ->pluck('kelas_month_id')
            ->all();
        $kelasPassedCount = count($passedMonthIds);
        $hasGraduated = $kelasPassedCount >= $totalMonths;

        if (!$hasGraduated && $publishedMonths->isNotEmpty()) {
            $activeMonth = $publishedMonths->first(fn($m) => !in_array($m->id, $passedMonthIds, true)) ?? $publishedMonths->first();
            $activeMonthLabel = $activeMonth->label;
            $activeMonthTitle = $activeMonth->title;

            $doneSteps = \App\Models\KelasProgress::where('user_id', $user->id)
                ->get()
                ->mapWithKeys(fn($r) => [$r->kelas_week_id . ':' . $r->step_key => true])
                ->all();

            foreach ($activeMonth->weeks as $w) {
                $req = $w->requiredSteps();
                $done = count(array_filter($req, fn($st) => !empty($doneSteps[$w->id . ':' . $st])));
                if ($done < count($req)) {
                    $activeWeekLabel = $w->label;
                    $activeWeekTitle = $w->title;
                    break;
                }
            }
        }
    }

    $kelasPct = $totalMonths > 0 ? (int) round(($kelasPassedCount / $totalMonths) * 100) : 0;
    $monPct = (int) round(($monitoringMonthlyCount / 12) * 100);
@endphp

    <!-- Content Header -->
    <div class="content-header pb-1">
        <div class="container-fluid">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h1 class="m-0" style="font-size: 1.45rem; color: #0F172A;">Halo, {{ $user->name }}</h1>
                    <small class="text-muted">
                        Kode:
                        <button type="button" class="badge badge-light border text-dark" style="cursor: pointer;"
                                onclick="window.kfCopy('{{ $user->kode_peserta ?? '' }}', this)" title="Salin Kode Peserta">
                            {{ $user->kode_peserta ?? '-' }}
                        </button>
                        &bull; {{ $user->puskesmasName() }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <section class="content pt-2">
        <div class="container-fluid">
            {{-- Alert Klinis Terpadu (v1 + v2 Single Source of Truth) --}}
            @if ($clinicalAlert)
                <div class="alert {{ $clinicalAlert['class'] }} alert-dismissible mb-3">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <div class="small font-weight-bold">{{ $clinicalAlert['message'] }}</div>
                    @if (!empty($clinicalAlert['action_url']))
                        <div class="mt-2">
                            <a href="{{ $clinicalAlert['action_url'] }}" class="btn btn-sm btn-primary font-weight-bold">
                                {{ $clinicalAlert['action_label'] }}
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Catatan Apoteker Terbaru (bila ada) --}}
            @if ($latestTindakLanjut)
                <div class="card kf-card mb-3" style="border-left: 4px solid var(--kf-primary);">
                    <div class="card-body py-2 px-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center" style="gap: 8px;">
                        <div class="small text-dark">
                            <strong>Catatan Apoteker ({{ $latestTindakLanjut->periodeLabel() }}):</strong>
                            {{ Str::limit($latestTindakLanjut->tindak_lanjut_apoteker, 150) }}
                        </div>
                        <a href="{{ route('pasien.rapor.index') }}" class="btn btn-outline-primary btn-xs text-nowrap">
                            Lihat di Rapor
                        </a>
                    </div>
                </div>
            @endif

            {{-- ================================================================ --}}
            {{-- 1. TAMPILAN KHUSUS: RISET â€” INTERVENSI (Fokus Progres Kelas -> Rapor) --}}
            {{-- ================================================================ --}}
            @if ($isIntervensi)
                @if (!$hasBaselineData)
                    <div class="card kf-card mb-3" style="border-left: 4px solid var(--kf-primary);">
                        <div class="card-body">
                            <div class="kf-label mb-1">LANGKAH AWAL</div>
                            <h5 class="font-weight-bold text-dark mb-1">Isi Data Awal Tekanan Darah</h5>
                            <p class="small text-muted mb-3">Lengkapi Data Awal terlebih dahulu agar Kelas Hipertensi Bulan 1 langsung terbuka.</p>
                            <a href="{{ route('pasien.monitoring.index', ['periode' => 'baseline']) }}" class="btn btn-primary font-weight-bold" style="min-height: 44px; display: inline-flex; align-items: center;">
                                Isi Data Awal Sekarang &rarr;
                            </a>
                        </div>
                    </div>
                @elseif (!$hasGraduated)
                    {{-- Masih dalam proses Kelas (Bulan 1â€“6) --}}
                    <div class="card kf-card mb-3" style="border-left: 4px solid var(--kf-primary);">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="kf-label text-uppercase">Progres Kelas Hipertensi</span>
                                <strong class="small text-dark">{{ $kelasPassedCount }} / {{ $totalMonths }} Bulan ({{ $kelasPct }}%)</strong>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: {{ $kelasPct }}%;"></div>
                            </div>
                            <h5 class="font-weight-bold text-dark mb-1">
                                {{ $activeMonthLabel }}{{ $activeMonthTitle ? ': ' . $activeMonthTitle : '' }}
                            </h5>
                            <p class="small text-muted mb-3">
                                @if ($activeWeekLabel)
                                    Materi berikutnya: <strong class="text-dark">{{ $activeWeekLabel }} â€” {{ $activeWeekTitle }}</strong>
                                @else
                                    Semua materi bulan ini selesai. Lanjutkan ke <strong class="text-dark">Evaluasi Pindah Bulan</strong>.
                                @endif
                            </p>
                            <a href="{{ route('pasien.kelas.index') }}" class="btn btn-primary font-weight-bold px-4" style="min-height: 44px; display: inline-flex; align-items: center;">
                                {{ $activeWeekLabel ? 'Lanjutkan ' . $activeWeekLabel : 'Mulai Evaluasi ' . $activeMonthLabel }} &rarr;
                            </a>
                        </div>
                    </div>
                @else
                    {{-- Sudah lulus Kelas 6 Bulan -> langsung fokus Rapor & Cek Bulanan 7â€“12 --}}
                    <div class="card kf-card mb-3" style="border-left: 4px solid var(--kf-primary);">
                        <div class="card-body">
                            <div class="kf-label text-uppercase mb-1">Kelas Hipertensi Selesai (6/6 Bulan)</div>
                            <h5 class="font-weight-bold text-dark mb-1">
                                {{ $nextMonKey ? 'Lanjutkan Pemantauan ' . $nextMonLabel : 'Program Pemantauan 12 Bulan Selesai' }}
                            </h5>
                            <p class="small text-muted mb-3">
                                {{ $nextMonKey
                                    ? 'Catat tekanan darah, obat, dan keluhan bulan ini agar Rapor Kesehatan 12 Bulan tetap lengkap.'
                                    : 'Seluruh catatan 12 bulan dan materi kelas tetap dapat Anda buka atau cetak kapan saja.' }}
                            </p>
                            <div class="d-flex flex-wrap" style="gap: 8px;">
                                <a href="{{ route('pasien.rapor.index') }}" class="btn btn-primary font-weight-bold px-4" style="min-height: 44px; display: inline-flex; align-items: center;">
                                    Buka Rapor Kesehatan 12 Bulan
                                </a>
                                @if ($nextMonKey)
                                    <a href="{{ route('pasien.monitoring.index', ['periode' => $nextMonKey]) }}" class="btn btn-outline-primary font-weight-bold" style="min-height: 44px; display: inline-flex; align-items: center;">
                                        Isi Cek {{ $nextMonLabel }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                {{-- 3 Metrik Ringkas (Tanpa Ramai) --}}
                <div class="row">
                    <div class="col-6 col-md-4 mb-3">
                        <div class="card kf-card mb-0 h-100">
                            <div class="card-body py-3">
                                <div class="kf-label">Tekanan Darah Terakhir</div>
                                <div class="kf-metric-val mt-1">
                                    {{ $latestTekananDarah ? ($latestTekananDarah->sistol . '/' . $latestTekananDarah->diastol) : '-' }}
                                    @if ($latestTekananDarah) <small class="text-muted" style="font-size: 0.75rem;">mmHg</small> @endif
                                </div>
                                <a href="{{ route('pasien.tekanan-darah') }}" class="small">Catat Tensi &rarr;</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 mb-3">
                        <div class="card kf-card mb-0 h-100">
                            <div class="card-body py-3">
                                <div class="kf-label">Cek Bulanan</div>
                                <div class="kf-metric-val mt-1">{{ $monitoringMonthlyCount }} / 12 <small class="text-muted" style="font-size: 0.75rem;">Bulan</small></div>
                                <a href="{{ route('pasien.monitoring.index') }}" class="small">Buka Cek Bulanan &rarr;</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <div class="card kf-card mb-0 h-100">
                            <div class="card-body py-3">
                                <div class="kf-label">{{ $user->isSuplemenMode() ? 'Suplemen Aktif' : 'Obat Aktif' }}</div>
                                <div class="kf-metric-val mt-1">{{ $activeObatCount }}</div>
                                <a href="{{ route('pasien.obat') }}" class="small">Lihat Jadwal &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>

            {{-- ================================================================ --}}
            {{-- 2. TAMPILAN KHUSUS: RISET â€” KONTROL (Fokus Cek Bulanan & Rapor) --}}
            {{-- ================================================================ --}}
            @elseif ($isKontrol)
                <div class="card kf-card mb-3" style="border-left: 4px solid var(--kf-primary);">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="kf-label text-uppercase">Pemantauan Kesehatan 12 Bulan</span>
                            <strong class="small text-dark">{{ $monitoringMonthlyCount }} / 12 Bulan ({{ $monPct }}%)</strong>
                        </div>
                        <div class="progress mb-3" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: {{ $monPct }}%;"></div>
                        </div>
                        <h5 class="font-weight-bold text-dark mb-1">
                            {{ $nextMonKey ? 'Waktunya Isi ' . $nextMonLabel : 'Pemantauan 12 Bulan Lengkap' }}
                        </h5>
                        <p class="small text-muted mb-3">
                            {{ $nextMonKey
                                ? 'Catat tekanan darah, obat rutin, dan keluhan bulan ini untuk memantau kesehatan Anda.'
                                : 'Seluruh catatan 12 bulan Anda sudah tersimpan dan siap dicetak di Rapor Kesehatan.' }}
                        </p>
                        <div class="d-flex flex-wrap" style="gap: 8px;">
                            @if ($nextMonKey)
                                <a href="{{ route('pasien.monitoring.index', ['periode' => $nextMonKey]) }}" class="btn btn-primary font-weight-bold px-4" style="min-height: 44px; display: inline-flex; align-items: center;">
                                    Isi {{ $nextMonLabel }} &rarr;
                                </a>
                            @endif
                            <a href="{{ route('pasien.rapor.index') }}" class="btn {{ $nextMonKey ? 'btn-outline-primary' : 'btn-primary' }} font-weight-bold px-4" style="min-height: 44px; display: inline-flex; align-items: center;">
                                Buka Rapor Kesehatan
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 col-md-4 mb-3">
                        <div class="card kf-card mb-0 h-100">
                            <div class="card-body py-3">
                                <div class="kf-label">Tekanan Darah Terakhir</div>
                                <div class="kf-metric-val mt-1">
                                    {{ $latestTekananDarah ? ($latestTekananDarah->sistol . '/' . $latestTekananDarah->diastol) : '-' }}
                                    @if ($latestTekananDarah) <small class="text-muted" style="font-size: 0.75rem;">mmHg</small> @endif
                                </div>
                                <a href="{{ route('pasien.tekanan-darah') }}" class="small">Catat Tensi &rarr;</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 mb-3">
                        <div class="card kf-card mb-0 h-100">
                            <div class="card-body py-3">
                                <div class="kf-label">{{ $user->isSuplemenMode() ? 'Suplemen Aktif' : 'Obat Aktif' }}</div>
                                <div class="kf-metric-val mt-1">{{ $activeObatCount }}</div>
                                <a href="{{ route('pasien.obat') }}" class="small">Lihat Jadwal &rarr;</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <div class="card kf-card mb-0 h-100">
                            <div class="card-body py-3">
                                <div class="kf-label">Konsultasi Farmasi</div>
                                <div class="small text-dark mt-1 mb-1">Ada keluhan obat atau pertanyaan tensi?</div>
                                <a href="{{ route('pasien.konsultasi') }}" class="small font-weight-bold">Tanya Apoteker &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>

            {{-- ================================================================ --}}
            {{-- 3. TAMPILAN KHUSUS: UMUM (Non-Riset â€” Ringkas & Fleksibel)       --}}
            {{-- ================================================================ --}}
            @else
                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="card kf-card mb-0 h-100" style="border-left: 4px solid var(--kf-primary);">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <div class="kf-label text-uppercase">Kelas Hipertensi</div>
                                    <div class="kf-metric-val mt-1">{{ $kelasPassedCount }} / {{ $totalMonths }} <small class="text-muted" style="font-size: 0.8rem;">Bulan</small></div>
                                    <p class="small text-muted mt-1 mb-3">
                                        @if ($hasGraduated)
                                            Semua materi 6 bulan selesai. Anda bebas membaca ulang kapan saja.
                                        @elseif ($activeWeekLabel)
                                            Lanjut ke <strong class="text-dark">{{ $activeMonthLabel }} â€” {{ $activeWeekLabel }}</strong>.
                                        @else
                                            Belajar bertahap 2â€“4 menit per langkah bersama keluarga.
                                        @endif
                                    </p>
                                </div>
                                <a href="{{ route('pasien.kelas.index') }}" class="btn btn-primary btn-sm font-weight-bold align-self-start">
                                    {{ $hasGraduated ? 'Baca Ulang Materi' : 'Buka Kelas Hipertensi' }} &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card kf-card mb-0 h-100">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <div class="kf-label text-uppercase">Cek Bulanan &amp; Rapor</div>
                                    <div class="kf-metric-val mt-1">{{ $monitoringMonthlyCount }} / 12 <small class="text-muted" style="font-size: 0.8rem;">Bulan</small></div>
                                    <p class="small text-muted mt-1 mb-3">
                                        Data Awal: <strong class="text-dark">{{ $hasBaselineData ? 'Sudah' : 'Belum' }}</strong>.
                                        {{ $nextMonKey ? 'Berikutnya: ' . $nextMonLabel . '.' : 'Rapor 12 bulan lengkap.' }}
                                    </p>
                                </div>
                                <div class="d-flex flex-wrap" style="gap: 8px;">
                                    <a href="{{ route('pasien.monitoring.index', $nextMonKey ? ['periode' => $nextMonKey] : []) }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                                        {{ $nextMonKey ? 'Isi ' . $nextMonLabel : 'Cek Bulanan' }}
                                    </a>
                                    <a href="{{ route('pasien.rapor.index') }}" class="btn btn-outline-secondary btn-sm font-weight-bold">
                                        Rapor Kesehatan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 col-md-4 mb-3">
                        <div class="card kf-card mb-0 h-100">
                            <div class="card-body py-3">
                                <div class="kf-label">Tekanan Darah Terakhir</div>
                                <div class="kf-metric-val mt-1">
                                    {{ $latestTekananDarah ? ($latestTekananDarah->sistol . '/' . $latestTekananDarah->diastol) : '-' }}
                                    @if ($latestTekananDarah) <small class="text-muted" style="font-size: 0.75rem;">mmHg</small> @endif
                                </div>
                                <a href="{{ route('pasien.tekanan-darah') }}" class="small">Catat Tensi &rarr;</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 mb-3">
                        <div class="card kf-card mb-0 h-100">
                            <div class="card-body py-3">
                                <div class="kf-label">{{ $user->isSuplemenMode() ? 'Suplemen Aktif' : 'Obat Aktif' }}</div>
                                <div class="kf-metric-val mt-1">{{ $activeObatCount }}</div>
                                <a href="{{ route('pasien.obat') }}" class="small">Lihat Jadwal &rarr;</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <div class="card kf-card mb-0 h-100">
                            <div class="card-body py-3">
                                <div class="kf-label">Konsultasi Farmasi</div>
                                <div class="small text-dark mt-1 mb-1">Butuh saran obat atau tensi?</div>
                                <a href="{{ route('pasien.konsultasi') }}" class="small font-weight-bold">Tanya Apoteker &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
