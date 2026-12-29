@extends('layouts.pasien')

@section('title', 'Kelas Hipertensi (Bulan 1–6)')

@section('additional_css')
<style>
    .kf-text { color: #0F172A !important; }
    .kf-muted { color: #475569 !important; }
    .locked-blurred {
        opacity: 0.55;
        cursor: not-allowed !important;
    }
    .month-strip {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 4px;
        -webkit-overflow-scrolling: touch;
    }
    .month-pill {
        flex: 1 0 112px;
        border-radius: 8px;
        border: 1px solid #CBD5E1;
        background: #ffffff;
        padding: 8px 10px;
        text-decoration: none !important;
        color: #0F172A;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .month-pill.active-month {
        border: 2px solid var(--kf-primary) !important;
        background-color: var(--kf-primary-soft) !important;
    }
    .week-btn {
        border-radius: 8px;
        text-decoration: none !important;
        display: block;
        color: #0F172A;
    }
    .week-btn.active-week {
        background-color: var(--kf-primary) !important;
        color: #ffffff !important;
        border-color: var(--kf-primary) !important;
    }
    .poster-frame {
        background-color: #F8FAFC;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        overflow: hidden;
    }
    .poster-portrait-img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: contain;
        cursor: zoom-in;
        background-color: #F8FAFC;
    }
    .badge-chip {
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
    }
    .quiz-option-btn {
        border-radius: 8px;
        border: 1.5px solid #CBD5E1;
        background: #ffffff;
        color: #0F172A;
        padding: 10px 14px;
        text-align: left;
        width: 100%;
        font-weight: 600;
        min-height: 44px;
        margin-bottom: 8px;
    }
    .quiz-option-btn.selected {
        background: var(--kf-primary);
        color: #ffffff;
        border-color: var(--kf-primary);
    }
    .week-progress-box {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 6px 14px;
        border: 1px solid #CBD5E1;
        border-radius: 6px;
        background: #F8FAFC;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .qna-statement-open {
        font-size: 1.06rem;
        line-height: 1.5;
    }
    .qna-statement-answered {
        font-size: 0.85rem;
        line-height: 1.4;
        color: #475569 !important;
    }
    .qna-fact-box {
        background: var(--kf-primary-soft);
        border: 1px solid #99F6E4;
        border-left: 4px solid var(--kf-primary);
        border-radius: 6px;
        padding: 14px 16px;
        font-size: 1.04rem;
        line-height: 1.65;
        color: #0F172A;
    }
    .kf-lightbox-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.88);
        z-index: 2050;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .kf-lightbox-overlay.open {
        display: flex;
    }
    .kf-lightbox-overlay img {
        max-width: 92vw;
        max-height: 90vh;
        width: auto;
        height: auto;
        object-fit: contain;
        border-radius: 4px;
    }
    .kf-lightbox-close {
        position: fixed;
        top: 16px;
        right: 20px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        font-size: 1.5rem;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .kf-lightbox-close:hover {
        background: rgba(255, 255, 255, 0.32);
    }
    .kf-step-collapsed {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        padding: 12px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .kf-step-done-bar {
        background: var(--kf-primary-soft);
        border: 1px solid #99F6E4;
        border-radius: 8px;
        padding: 10px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .kf-step-highlight {
        animation: kfStepPulse 1.2s ease;
    }
    @keyframes kfStepPulse {
        0% { box-shadow: 0 0 0 0 rgba(15, 118, 110, 0.35); }
        70% { box-shadow: 0 0 0 8px rgba(15, 118, 110, 0); }
        100% { box-shadow: 0 0 0 0 rgba(15, 118, 110, 0); }
    }
    @media (max-width: 767.98px) {
        .kf-cta-mobile { width: 100%; min-height: 46px; font-size: 0.94rem; }
    }
    @media (min-width: 768px) {
        .kf-cta-mobile { min-height: 44px; padding-left: 20px; padding-right: 20px; }
    }
    .kf-week-sheet-backdrop {
        position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55);
        z-index: 1060; display: none; align-items: flex-end; justify-content: center; padding: 16px;
    }
    .kf-week-sheet-backdrop.is-open { display: flex; }
    .kf-week-sheet {
        width: 100%; max-width: 440px; background: #FFFFFF; border-radius: 14px;
        padding: 22px 20px; box-shadow: 0 18px 40px rgba(15, 23, 42, 0.25);
        animation: kfSheetUp .25s ease;
    }
    @keyframes kfSheetUp {
        from { transform: translateY(24px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
</style>
@endsection

@section('content')
<div class="content-header pb-2">
    <div class="container-fluid">
        <div class="row mb-1 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0" style="font-size: 1.4rem;">Kelas Hipertensi (Bulan 1–6)</h1>
            </div>
            <div class="col-sm-6 d-none d-sm-block">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('pasien.dashboard') }}">Beranda</a></li>
                    <li class="breadcrumb-item active">Kelas Hipertensi</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @php
            $passedMonthsCount = collect($monthStatuses)->filter(fn($s) => !empty($s['passed']))->count();
            $totalMonthsCount = max(1, $months->count());
            $overallPct = (int) round(($passedMonthsCount / $totalMonthsCount) * 100);
            $curMonthStatus = $monthStatuses[$selectedMonth->id];
            $curMonthComp = $completedMonths[$selectedMonth->id] ?? null;
            $curMonthPassed = $curMonthComp !== null && (bool) ($curMonthComp->passed ?? true);
            $quizQuestions = $selectedMonth->quiz_questions ?? [];
            $quizKeys = array_values(array_map(fn($q) => $q['key'] ?? '', $quizQuestions));
        @endphp

        {{-- Bar Pemilih Ringkas Khusus Mobile (Materi Langsung Tampil di Layar Pertama) --}}
        <div class="d-lg-none mb-3">
            <button type="button" id="kfMobileNavToggle"
                    class="btn btn-white bg-white border btn-block text-left d-flex justify-content-between align-items-center py-2 px-3"
                    style="border-radius: 10px; min-height: 52px;"
                    aria-expanded="false" aria-controls="kfNavCollapse">
                <div>
                    <div class="small font-weight-bold kf-text">
                        {{ $selectedMonth->label }} &bull; {{ $activeView === 'quiz' ? 'Evaluasi Akhir Bulan' : $selectedWeek->label }}
                    </div>
                    <div class="text-muted" style="font-size: 0.76rem;">
                        Progres: {{ $passedMonthsCount }}/{{ $totalMonthsCount }} Bulan &bull; {{ $curMonthStatus['done_weeks'] }}/{{ $curMonthStatus['total_weeks'] }} Minggu
                    </div>
                </div>
                <span class="badge badge-light border text-dark px-2 py-1">
                    Ganti <i class="fas fa-chevron-down ml-1" id="kfMobileNavChevron"></i>
                </span>
            </button>
        </div>

        {{-- Navigasi Bulan 1–6 (Tampil permanen di Desktop, Collapsible di Mobile) --}}
        <div id="kfNavCollapse" class="d-none d-lg-block">
            <div class="card mb-3">
                <div class="card-body py-2 px-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                        <div class="small font-weight-bold kf-text">
                            Progres Kelas: {{ $passedMonthsCount }} dari {{ $totalMonthsCount }} Bulan ({{ $overallPct }}%)
                        </div>
                        <a href="{{ route('pasien.rapor.index') }}" class="btn btn-outline-primary btn-xs font-weight-bold d-none d-md-inline-block">
                            Rapor Kesehatan
                        </a>
                    </div>
                    <div class="progress mb-3" style="height: 6px;">
                        <div class="progress-bar bg-primary" style="width: {{ $overallPct }}%;"></div>
                    </div>

                    <div class="month-strip">
                        @foreach ($months as $m)
                            @php
                                $ms = $monthStatuses[$m->id] ?? ['unlocked' => false, 'passed' => false];
                                $isActiveMonth = $selectedMonth && $selectedMonth->id === $m->id;
                            @endphp
                            @if ($ms['unlocked'])
                                <a href="{{ route('pasien.kelas.index', ['bulan' => $m->month_number]) }}"
                                   class="month-pill {{ $isActiveMonth ? 'active-month' : '' }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="small kf-text">{{ $m->label }}</strong>
                                        @if ($ms['passed'])
                                            <small class="kf-text font-weight-bold">Lulus</small>
                                        @endif
                                    </div>
                                    <small class="kf-muted text-truncate">{{ $m->title }}</small>
                                </a>
                            @else
                                <div class="month-pill bg-light locked-blurred" title="Selesaikan bulan sebelumnya">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="small kf-muted">{{ $m->label }}</strong>
                                        <i class="fas fa-lock text-secondary" style="font-size: 0.7rem;"></i>
                                    </div>
                                    <small class="kf-muted text-truncate">{{ $m->title }}</small>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Sidebar Minggu + Evaluasi Akhir Bulan (Collapsible di Mobile bersama kfNavCollapse) --}}
            <div id="kfWeekSidebarWrap" class="col-lg-4 col-xl-3 mb-3 d-none d-lg-block">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small font-weight-bold kf-muted text-uppercase">Daftar {{ $selectedMonth->label }}</span>
                            <span class="small font-weight-bold kf-text">{{ $curMonthStatus['done_weeks'] }}/{{ $curMonthStatus['total_weeks'] }} Selesai</span>
                        </div>

                        @foreach ($selectedMonth->weeks as $w)
                            @php
                                $ws = $weekStatuses[$w->id];
                                $isAct = $activeView === 'week' && $selectedWeek->id === $w->id;
                            @endphp
                            @if ($ws['unlocked'])
                                <a href="{{ route('pasien.kelas.index', ['bulan' => $selectedMonth->month_number, 'minggu' => $w->week_code]) }}"
                                   class="week-btn p-2 px-3 mb-2 border {{ $isAct ? 'active-week' : 'bg-white' }}">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="font-weight-bold small {{ $isAct ? 'text-white' : 'kf-muted' }}">{{ $w->label }}</span>
                                            @if ($w->is_warmup)
                                                <span class="badge badge-light border ml-1" style="font-size: 0.68rem;">Pengenalan</span>
                                            @endif
                                            <div class="font-weight-bold small mt-1 {{ $isAct ? 'text-white' : 'kf-text' }}">{{ $w->title }}</div>
                                        </div>
                                        @if ($ws['complete'])
                                            <small class="ml-2 font-weight-bold {{ $isAct ? 'text-white' : 'kf-text' }}">Selesai</small>
                                        @endif
                                    </div>
                                </a>
                            @else
                                <div class="week-btn p-2 px-3 mb-2 border bg-light locked-blurred">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="font-weight-bold kf-muted small">{{ $w->label }}</span>
                                            <div class="font-weight-bold small kf-muted mt-1">{{ $w->title }}</div>
                                            <small class="kf-muted">Selesaikan minggu sebelumnya</small>
                                        </div>
                                        <i class="fas fa-lock text-secondary ml-2" style="font-size: 0.78rem;"></i>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        <hr>

                        {{-- Kartu Evaluasi Akhir Bulan --}}
                        @if ($curMonthStatus['quiz_unlocked'])
                            <a href="{{ route('pasien.kelas.index', ['bulan' => $selectedMonth->month_number, 'view' => 'quiz']) }}"
                               class="d-block text-decoration-none p-3 rounded border {{ $activeView === 'quiz' ? 'bg-primary text-white border-primary' : 'bg-light border-secondary kf-text' }}">
                                <div class="font-weight-bold small">Evaluasi Akhir Bulan</div>
                                <small class="{{ $activeView === 'quiz' ? 'text-white' : 'kf-muted' }}">
                                    {{ $curMonthPassed ? 'Lulus (klik untuk lihat/ulang)' : 'Terbuka — mulai evaluasi 3 langkah' }}
                                </small>
                            </a>
                        @else
                            <div class="p-3 rounded border bg-light locked-blurred">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="font-weight-bold small kf-muted">Evaluasi Akhir Bulan</div>
                                        <small class="kf-muted">Terkunci ({{ $curMonthStatus['done_weeks'] }}/{{ $curMonthStatus['total_weeks'] }} minggu)</small>
                                    </div>
                                    <i class="fas fa-lock text-secondary ml-2 small"></i>
                                </div>
                                @php $pct = $curMonthStatus['total_weeks'] > 0 ? round(($curMonthStatus['done_weeks'] / $curMonthStatus['total_weeks']) * 100) : 0; @endphp
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-primary" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endif

                        <a href="{{ route('pasien.rapor.index') }}" class="btn btn-outline-primary btn-sm btn-block mt-2 font-weight-bold d-none d-md-block">
                            Rapor 12 Bulan
                        </a>
                    </div>
                </div>
            </div>

            {{-- Konten Kanan --}}
            <div class="col-lg-8 col-xl-9">
                @if ($activeView === 'quiz')
                    {{-- WIZARD EVALUASI 3 LANGKAH --}}
                    <div class="card">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-start border-bottom pb-3 mb-4">
                                <div>
                                    <span class="badge badge-warning mb-2">Evaluasi Akhir Bulan • {{ $selectedMonth->label }}</span>
                                    <h4 class="font-weight-bold kf-text mb-1" style="font-size: 1.15rem;">
                                        Siap Lanjut ke {{ $selectedMonth->month_number < 6 ? 'Bulan ' . ($selectedMonth->month_number + 1) : 'Rapor Kesehatan 12 Bulan' }}?
                                    </h4>
                                    <small class="text-muted">3 langkah mudah: Kuis Singkat &rarr; Catat Tensi &rarr; Keluhan Obat.</small>
                                </div>
                                <div class="text-md-right mt-2 mt-md-0">
                                    <div class="small font-weight-bold text-navy" id="quizStepLabel">Langkah 1 dari 3</div>
                                    <div class="progress mt-1" style="width: 140px; height: 8px;">
                                        <div class="progress-bar bg-primary" id="quizProgressBar" style="width: 33%;"></div>
                                    </div>
                                </div>
                            </div>

                            {{-- Step 1 --}}
                            <div id="quizStep1">
                                @foreach (($selectedMonth->quiz_questions ?? []) as $qIdx => $qItem)
                                    <div class="p-3 rounded bg-light border mb-3">
                                        <div class="font-weight-bold small text-dark mb-2">{{ $qIdx + 1 }}. {{ $qItem['question'] }}</div>
                                        @foreach ($qItem['options'] as $optKey => $optText)
                                            <button type="button" class="quiz-option-btn small"
                                                data-qkey="{{ $qItem['key'] }}"
                                                onclick="selectQuizOpt('{{ $qItem['key'] }}', '{{ $optKey }}', this)">
                                                <strong>{{ strtoupper($optKey) }}.</strong> {{ $optText }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endforeach
                                <div class="text-right">
                                    <button type="button" class="btn btn-primary font-weight-bold kf-cta-mobile" onclick="goQuizStep(2)">
                                        Lanjut: Catat Tensi <i class="fas fa-arrow-right ml-1"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Step 2 --}}
                            <div id="quizStep2" class="d-none">
                                <div class="row align-items-end">
                                    <div class="col-6 form-group">
                                        <label class="small font-weight-bold kf-text">Tensi Atas (Sistol) <span class="text-danger">*</span></label>
                                        <input type="number" inputmode="numeric" id="quizSistol" class="form-control font-weight-bold kf-text" min="60" max="260" placeholder="132">
                                    </div>
                                    <div class="col-6 form-group">
                                        <label class="small font-weight-bold kf-text">Tensi Bawah (Diastol) <span class="text-danger">*</span></label>
                                        <input type="number" inputmode="numeric" id="quizDiastol" class="form-control font-weight-bold kf-text" min="40" max="160" placeholder="84">
                                    </div>
                                    <div class="col-12 col-sm-6 form-group">
                                        <label class="small font-weight-bold kf-text">Tanggal Ukur</label>
                                        <input type="date" id="quizDate" class="form-control" max="{{ now('Asia/Jakarta')->toDateString() }}" value="{{ now('Asia/Jakarta')->toDateString() }}">
                                    </div>
                                    <div class="col-12 col-sm-6 form-group">
                                        <label class="small font-weight-bold kf-text">Diukur di mana?</label>
                                        <select id="quizLokasi" class="form-control">
                                            <option value="Mandiri di Rumah">Sendiri di Rumah</option>
                                            <option value="Puskesmas/Klinik">Puskesmas / Klinik</option>
                                            <option value="Apotek">Apotek</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mt-3" style="gap: 8px;">
                                    <button type="button" class="btn btn-light border font-weight-bold" style="min-height: 44px;" onclick="goQuizStep(1)">&larr; Kembali</button>
                                    <button type="button" class="btn btn-primary font-weight-bold px-4" style="min-height: 44px;" onclick="goQuizStep(3)">
                                        Lanjut: Keluhan Obat <i class="fas fa-arrow-right ml-1"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Step 3 --}}
                            <div id="quizStep3" class="d-none">
                                <div class="p-3 rounded bg-light border mb-3">
                                    <div class="font-weight-bold kf-text mb-2 small">
                                        Apakah sedang mengonsumsi jamu / herbal juga?
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-4">
                                            <label class="btn btn-outline-secondary btn-block btn-sm kf-text mb-0">
                                                <input type="radio" name="quizHerbalStatus" value="tidak" checked> Tidak
                                            </label>
                                        </div>
                                        <div class="col-4">
                                            <label class="btn btn-outline-secondary btn-block btn-sm kf-text mb-0">
                                                <input type="radio" name="quizHerbalStatus" value="ya"> Ya
                                            </label>
                                        </div>
                                        <div class="col-4">
                                            <label class="btn btn-outline-secondary btn-block btn-sm kf-text mb-0">
                                                <input type="radio" name="quizHerbalStatus" value="tidak_yakin"> Tidak Yakin
                                            </label>
                                        </div>
                                    </div>

                                    <div class="font-weight-bold kf-text mb-2 small">
                                        Selama sebulan terakhir, apakah ada keluhan baru setelah minum obat tensi/herbal?
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-sm-4 mb-2 mb-sm-0">
                                            <button type="button" class="btn btn-outline-secondary btn-block p-2 font-weight-bold kf-text" style="min-height: 44px;" onclick="submitQuizFinal('tidak_ada')">
                                                Tidak Ada Keluhan
                                            </button>
                                        </div>
                                        <div class="col-12 col-sm-4 mb-2 mb-sm-0">
                                            <button type="button" class="btn btn-outline-secondary btn-block p-2 font-weight-bold kf-text" style="min-height: 44px;" onclick="submitQuizFinal('tidak_yakin')">
                                                Tidak Yakin
                                            </button>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <button type="button" class="btn btn-outline-secondary btn-block p-2 font-weight-bold kf-text" style="min-height: 44px;" onclick="document.getElementById('esoDetailBox').classList.remove('d-none')">
                                                Ada Keluhan
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div id="esoDetailBox" class="p-3 rounded bg-light border mb-3 d-none">
                                    <div class="font-weight-bold small kf-text mb-2">Centang gejala yang muncul:</div>
                                    <div class="row mb-2">
                                        @foreach ($esoSymptoms as $sym)
                                            <div class="col-sm-6 mb-2">
                                                <label class="d-flex align-items-center p-2 bg-white rounded border small mb-0" style="min-height: 44px;">
                                                    <input type="checkbox" class="mr-2 eso-symptom-cb" value="{{ $sym }}">
                                                    <span>{{ $sym }}</span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="form-group">
                                        <input type="text" id="quizEsoOther" class="form-control" placeholder="Keluhan lainnya (ketik singkat jika ada)...">
                                    </div>
                                    <button type="button" class="btn btn-primary btn-block font-weight-bold" style="min-height: 44px;" onclick="submitQuizFinal('ada')">
                                        Simpan &amp; Lihat Hasil Evaluasi
                                    </button>
                                </div>

                                <button type="button" class="btn btn-light font-weight-bold" onclick="goQuizStep(2)">← Kembali</button>
                            </div>

                            {{-- Result Panel --}}
                            <div id="quizResultPanel" class="d-none py-3">
                                <div class="text-center">
                                    <i id="resIcon" class="fas fa-award text-success fa-3x mb-2"></i>
                                    <div><span id="resBadge" class="badge badge-success px-3 py-1 mb-2">EVALUASI {{ strtoupper($selectedMonth->label) }} SELESAI</span></div>
                                    <h4 id="resTitle" class="font-weight-bold text-navy-dark">Evaluasi Tersimpan</h4>
                                    <p id="resSubtitle" class="small text-muted">Data TD &amp; Monitoring ESO otomatis masuk ke Rapor 12 Bulan.</p>
                                </div>
                                <div class="row justify-content-center my-3 text-center">
                                    <div class="col-4"><div class="p-2 p-md-3 rounded bg-navy-soft"><small class="text-muted d-block">Skor</small><strong class="h5 text-navy" id="resScore">-</strong></div></div>
                                    <div class="col-4"><div class="p-2 p-md-3 rounded bg-light border border-success"><small class="text-muted d-block">Tekanan Darah</small><strong class="h5 text-success" id="resBp">-</strong></div></div>
                                    <div class="col-4"><div class="p-2 p-md-3 rounded bg-gold-soft"><small class="text-muted d-block">Status ESO</small><strong class="small text-gold-dark" id="resEso">-</strong></div></div>
                                </div>
                                <div id="resReviewBox" class="text-left mb-3"></div>
                                <div class="text-center mt-3">
                                    <button type="button" id="resRetryBtn" class="btn btn-outline-warning font-weight-bold mr-2 d-none" onclick="location.reload()">
                                        <i class="fas fa-redo mr-1"></i> Ulangi Evaluasi
                                    </button>
                                    <a href="{{ route('pasien.rapor.index') }}" class="btn btn-outline-primary font-weight-bold mr-2 mb-2">Lihat Rapor 12 Bulan</a>
                                    <a href="#" id="resNextBtn" class="btn btn-primary font-weight-bold px-4 mb-2">Lanjut</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- TAMPILAN MATERI MINGGUAN (Urutan & Komponen Dinamis dari Pengaturan Kurikulum) --}}
                    @php
                        $ws = $weekStatuses[$selectedWeek->id];
                        $orderedSteps = $selectedWeek->requiredSteps();
                        $posterDone = !empty($completedSteps[$selectedWeek->id . ':poster']);
                        $articleDone = !empty($completedSteps[$selectedWeek->id . ':article']);
                        $qnaDone = !empty($completedSteps[$selectedWeek->id . ':qna']);
                        $videoDone = !empty($completedSteps[$selectedWeek->id . ':video']);
                        $userGuess = $qnaChoices[$selectedWeek->id] ?? null;
                        $schedule = $selectedWeek->schedule ?? [];

                        $weekList = $selectedMonth->weeks->values();
                        $curWeekPos = $weekList->search(fn($w) => $w->id === $selectedWeek->id);
                        $nextWeekObj = ($curWeekPos !== false && isset($weekList[$curWeekPos + 1])) ? $weekList[$curWeekPos + 1] : null;
                        $nextStepUrl = $nextWeekObj
                            ? route('pasien.kelas.index', ['bulan' => $selectedMonth->month_number, 'minggu' => $nextWeekObj->week_code])
                            : route('pasien.kelas.index', ['bulan' => $selectedMonth->month_number, 'view' => 'quiz']);
                        $nextStepLabel = $nextWeekObj ? $nextWeekObj->label : ('Evaluasi ' . $selectedMonth->label);
                    @endphp

                    @php $weekPct = $ws['total'] > 0 ? (int) round(($ws['done'] / $ws['total']) * 100) : 0; @endphp
                    <div class="card mb-3">
                        <div class="card-body py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="small font-weight-bold kf-muted">
                                    {{ $selectedMonth->label }} &bull; {{ $selectedWeek->label }}
                                    @if ($selectedWeek->is_warmup)
                                        &bull; Pengenalan
                                    @endif
                                </div>
                                <span class="badge badge-light border kf-text">{{ $ws['done'] }} / {{ $ws['total'] }} Langkah</span>
                            </div>
                            <h4 class="font-weight-bold kf-text mt-1 mb-2" style="font-size: 1.15rem; line-height: 1.35;">{{ $selectedWeek->title }}</h4>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: {{ $weekPct }}%;"></div>
                            </div>
                        </div>
                    </div>

                    @foreach ($orderedSteps as $stepIdx => $stepKey)
                        @php
                            $stepNum = $stepIdx + 1;
                            $nextStepKey = $orderedSteps[$stepIdx + 1] ?? null;
                            $stepTitleMap = [
                                'poster' => 'Poster Visual',
                                'article' => 'Artikel Ringkas',
                                'qna' => 'Tebak Mitos / Fakta',
                                'video' => 'Video Singkat',
                            ];
                            $isStepUnlocked = !empty($stepLocks[$stepKey]);
                            $isStepDone = match ($stepKey) {
                                'poster' => $posterDone,
                                'article' => $articleDone,
                                'qna' => $qnaDone,
                                'video' => $videoDone,
                                default => false,
                            };
                        @endphp

                        {{-- Langkah Terkunci: tampilkan 1 baris ringkas saja agar fokus ke langkah aktif --}}
                        @if (!$isStepUnlocked)
                            <div class="kf-step-collapsed mb-2" id="step-card-{{ $stepKey }}">
                                <div class="small font-weight-bold kf-muted">
                                    <i class="fas fa-lock mr-2"></i>Langkah {{ $stepNum }} &bull; {{ $stepTitleMap[$stepKey] ?? ucfirst($stepKey) }}
                                </div>
                                <small class="kf-muted">Terkunci</small>
                            </div>
                            @continue
                        @endif

                        {{-- Langkah Sudah Selesai: lipat rapi 1 baris + tombol Buka Ulang --}}
                        @if ($isStepDone && !($stepKey === 'qna' && $ws['complete']))
                            <div class="kf-step-done-bar mb-2" id="step-done-{{ $stepKey }}">
                                <div class="small font-weight-bold kf-text">
                                    <i class="fas fa-check-circle text-success mr-2"></i>Langkah {{ $stepNum }} &bull; {{ $stepTitleMap[$stepKey] ?? ucfirst($stepKey) }}
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-xs font-weight-bold"
                                        onclick="toggleDoneStep('{{ $stepKey }}', this)">
                                    Lihat ulang
                                </button>
                            </div>
                        @endif

                        <div id="step-card-{{ $stepKey }}" class="{{ ($isStepDone && !($stepKey === 'qna' && $ws['complete'])) ? 'd-none' : '' }}">
                        @if ($stepKey === 'poster')
                            {{-- Poster Visual (Potret Utuh + Klik Perbesar Polos) --}}
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                        <div class="small font-weight-bold kf-text">
                                            Langkah {{ $stepNum }} &bull; Poster Visual
                                            @if (!empty($schedule['poster']))
                                                <span class="font-weight-normal kf-muted ml-1">({{ $schedule['poster'] }})</span>
                                            @endif
                                        </div>
                                        <small class="font-weight-bold {{ $posterDone ? 'text-success' : 'kf-muted' }}">
                                            {{ $posterDone ? 'Selesai' : 'Siap Dibaca' }}
                                        </small>
                                    </div>
                                    <div class="row">
                                        @foreach (($selectedWeek->posters ?? []) as $p)
                                            <div class="col-12 col-md-6 mb-3">
                                                <div class="poster-frame h-100 d-flex flex-column">
                                                    @if (!empty($p['image_path']))
                                                        @php $posterUrl = asset('storage/' . $p['image_path']); @endphp
                                                        <img src="{{ $posterUrl }}"
                                                             alt="{{ $p['title'] ?? 'Poster Edukasi' }}"
                                                             class="poster-portrait-img kf-img-skeleton"
                                                             loading="lazy"
                                                             decoding="async"
                                                             data-zoom-src="{{ $posterUrl }}"
                                                             onclick="openPosterLightbox(this)">
                                                        <div class="px-3 py-2 bg-white border-top d-flex justify-content-between align-items-center">
                                                            <span class="small font-weight-bold kf-text">{{ $p['title'] ?? 'Poster' }}</span>
                                                            <button type="button" class="btn btn-outline-secondary btn-xs"
                                                                    data-zoom-src="{{ $posterUrl }}"
                                                                    onclick="openPosterLightbox(this)">
                                                                Perbesar
                                                            </button>
                                                        </div>
                                                    @else
                                                        <div class="p-3 bg-white flex-grow-1">
                                                            <h6 class="font-weight-bold kf-text mb-1">{{ $p['title'] ?? '' }}</h6>
                                                            @if (!empty($p['msg']))
                                                                <p class="small kf-muted mb-2">{{ $p['msg'] }}</p>
                                                            @endif
                                                            @if (!empty($p['points']))
                                                                <ul class="small kf-text pl-3 mb-0">
                                                                    @foreach ($p['points'] as $pt)
                                                                        <li>{{ $pt }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @if ($posterDone)
                                        <span class="badge badge-light border px-3 py-2 kf-text">Poster Sudah Selesai Dibaca</span>
                                    @else
                                        <div class="custom-control custom-checkbox mb-3">
                                            <input type="checkbox" class="custom-control-input" id="confirmPosterRead"
                                                onchange="document.getElementById('btnPosterDone').disabled = !this.checked;">
                                            <label class="custom-control-label small font-weight-bold kf-text" for="confirmPosterRead">
                                                Saya sudah membaca seluruh isi poster di atas
                                            </label>
                                        </div>
                                        <button type="button" id="btnPosterDone" class="btn btn-primary font-weight-bold kf-cta-mobile" disabled
                                            onclick="markStepDone({{ $selectedWeek->id }}, 'poster', null, '{{ $nextStepKey }}')">
                                            Tandai Poster Selesai Dibaca
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @elseif ($stepKey === 'article' && !empty($selectedWeek->article))
                            {{-- Artikel Ringkas --}}
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                        <div class="small font-weight-bold kf-text">
                                            Langkah {{ $stepNum }} &bull; Artikel Ringkas
                                            @if (!empty($schedule['article']))
                                                <span class="font-weight-normal kf-muted ml-1">({{ $schedule['article'] }})</span>
                                            @endif
                                        </div>
                                        <small class="font-weight-bold {{ $articleDone ? 'text-success' : 'kf-muted' }}">
                                            {{ $articleDone ? 'Selesai' : 'Siap Dibaca' }}
                                        </small>
                                    </div>
                                    <h5 class="font-weight-bold kf-text" style="font-size: 1.05rem;">{{ $selectedWeek->article['title'] }}</h5>
                                    <p class="small kf-muted mb-3">{{ \Illuminate\Support\Str::limit($selectedWeek->article['text'] ?? '', 180) }}</p>
                                    <button type="button" class="btn {{ $articleDone ? 'btn-outline-primary' : 'btn-primary' }} font-weight-bold kf-cta-mobile" data-toggle="modal" data-target="#articleReaderModal">
                                        {{ $articleDone ? 'Baca Ulang Artikel' : 'Baca Artikel Lengkap' }}
                                    </button>
                                </div>
                            </div>

                            <div class="modal fade" id="articleReaderModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title font-weight-bold">{{ $selectedWeek->article['title'] }}</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body kf-text" style="font-size: 0.96rem; line-height: 1.7; max-height: 65vh; overflow-y: auto;">
                                            {!! nl2br(e($selectedWeek->article['text'] ?? '')) !!}
                                        </div>
                                        <div class="modal-footer justify-content-between">
                                            <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                            @if (!$articleDone)
                                                <button type="button" class="btn btn-primary font-weight-bold" style="min-height: 42px;"
                                                    onclick="markStepDone({{ $selectedWeek->id }}, 'article', null, '{{ $nextStepKey }}')">
                                                    Selesai Membaca Artikel
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif ($stepKey === 'qna' && !empty($selectedWeek->qna))
                            {{-- Tebak Mitos / Fakta --}}
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                        <div class="small font-weight-bold kf-text">
                                            Langkah {{ $stepNum }} &bull; Tebak Mitos / Fakta
                                            @if (!empty($schedule['qna']))
                                                <span class="font-weight-normal kf-muted ml-1">({{ $schedule['qna'] }})</span>
                                            @endif
                                        </div>
                                        <small class="font-weight-bold {{ $qnaDone ? 'text-success' : 'kf-muted' }}">
                                            {{ $qnaDone ? 'Selesai' : 'Siap Dijawab' }}
                                        </small>
                                    </div>

                                    <div class="{{ $qnaDone ? 'p-2 mb-2' : 'p-3 mb-3' }} rounded bg-light border">
                                        <small class="kf-muted d-block mb-1" style="{{ $qnaDone ? 'font-size: 0.72rem;' : '' }}">Pernyataan:</small>
                                        <div class="font-weight-bold {{ $qnaDone ? 'qna-statement-answered' : 'kf-text qna-statement-open' }}">
                                            "{{ $selectedWeek->qna['statement'] }}"
                                        </div>
                                    </div>

                                    <div class="mb-3 d-flex align-items-center" style="gap: 8px;">
                                        <button type="button"
                                            class="btn {{ $userGuess === 'MITOS' ? 'btn-primary' : 'btn-outline-secondary kf-text' }} {{ $qnaDone ? 'btn-xs px-3' : 'flex-fill font-weight-bold' }}"
                                            style="{{ $qnaDone ? 'min-height: 32px; font-size: 0.78rem;' : 'min-height: 46px; font-size: 0.95rem;' }}"
                                            onclick="markStepDone({{ $selectedWeek->id }}, 'qna', 'MITOS', '{{ $nextStepKey }}')">MITOS</button>
                                        <button type="button"
                                            class="btn {{ $userGuess === 'FAKTA' ? 'btn-primary' : 'btn-outline-secondary kf-text' }} {{ $qnaDone ? 'btn-xs px-3' : 'flex-fill font-weight-bold' }}"
                                            style="{{ $qnaDone ? 'min-height: 32px; font-size: 0.78rem;' : 'min-height: 46px; font-size: 0.95rem;' }}"
                                            onclick="markStepDone({{ $selectedWeek->id }}, 'qna', 'FAKTA', '{{ $nextStepKey }}')">FAKTA</button>
                                    </div>

                                    @if ($qnaDone)
                                        <div class="qna-fact-box">
                                            <div class="font-weight-bold mb-1">Penjelasan Apoteker (Jawaban: {{ $selectedWeek->qna['correct'] }})</div>
                                            <div>{{ $selectedWeek->qna['fact'] }}</div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @elseif ($stepKey === 'video' && !empty($selectedWeek->video))
                            {{-- Video Singkat --}}
                            @php
                                $vidEmbed = $selectedWeek->video['embed_url'] ?? null;
                                $vidFallback = $selectedWeek->video['fallback_url'] ?? null;
                            @endphp
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                        <div class="small font-weight-bold kf-text">
                                            Langkah {{ $stepNum }} &bull; Video Singkat ({{ $selectedWeek->video['duration'] ?? '-' }})
                                        </div>
                                        <small class="font-weight-bold {{ $videoDone ? 'text-success' : 'kf-muted' }}">
                                            {{ $videoDone ? 'Selesai' : 'Siap Ditonton' }}
                                        </small>
                                    </div>

                                    @if ($vidEmbed)
                                        <div class="embed-responsive embed-responsive-16by9 rounded mb-2 bg-dark">
                                            <iframe class="embed-responsive-item" src="{{ $vidEmbed }}" allowfullscreen loading="lazy"
                                                title="{{ $selectedWeek->video['title'] ?? 'Video Edukasi' }}"></iframe>
                                        </div>
                                        <div class="font-weight-bold kf-text">{{ $selectedWeek->video['title'] ?? '' }}</div>
                                        <p class="small kf-muted mb-2">{{ $selectedWeek->video['summary'] ?? '' }}</p>
                                    @else
                                        <div class="rounded p-4 text-center bg-light border mb-2">
                                            <div class="font-weight-bold kf-text">{{ $selectedWeek->video['title'] ?? '' }}</div>
                                            <small class="d-block mt-1 kf-muted">{{ $selectedWeek->video['summary'] ?? '' }}</small>
                                        </div>
                                    @endif

                                    @if ($vidFallback)
                                        <div class="mb-3">
                                            <a href="{{ $vidFallback }}" target="_blank" rel="noopener noreferrer" class="small font-weight-bold">
                                                <u>Video tidak muncul? Buka tautan cadangan di sini</u>
                                            </a>
                                        </div>
                                    @endif

                                    @if ($videoDone)
                                        <span class="badge badge-light border px-3 py-2 kf-text">Video Sudah Selesai Ditonton</span>
                                    @else
                                        <div class="custom-control custom-checkbox mb-3">
                                            <input type="checkbox" class="custom-control-input" id="confirmVideoWatched"
                                                onchange="document.getElementById('btnVideoDone').disabled = !this.checked;">
                                            <label class="custom-control-label small font-weight-bold kf-text" for="confirmVideoWatched">
                                                Saya sudah menonton dan memahami isi video di atas
                                            </label>
                                        </div>
                                        <button type="button" id="btnVideoDone" class="btn btn-primary font-weight-bold kf-cta-mobile" disabled
                                            onclick="markStepDone({{ $selectedWeek->id }}, 'video', null, '{{ $nextStepKey }}')">
                                            Tandai Video Selesai Ditonton
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endif
                        </div>
                    @endforeach

                    {{-- Bar Lanjut saat Minggu Selesai --}}
                    @if ($ws['complete'])
                        <div class="card border-primary mb-3">
                            <div class="card-body py-3">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center" style="gap: 10px;">
                                    <div class="small kf-text">
                                        <strong>{{ $selectedWeek->label }} selesai.</strong> Lanjutkan ke tahap berikutnya.
                                    </div>
                                    <a href="{{ $nextStepUrl }}" class="btn btn-primary font-weight-bold kf-cta-mobile">
                                        Lanjut ke {{ $nextStepLabel }} &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Bottom Sheet Transisi Halus Antar-Pekan (Hitung Mundur 3 Detik + Kendali Penuh Pasien) --}}
                    <div id="weekTransitionSheet" class="kf-week-sheet-backdrop" role="dialog" aria-modal="true" aria-hidden="true">
                        <div class="kf-week-sheet">
                            <div class="small font-weight-bold text-success text-uppercase mb-1">
                                <i class="fas fa-check-circle mr-1"></i> {{ $selectedWeek->label }} Selesai
                            </div>
                            <h5 class="font-weight-bold kf-text mb-1" id="wtTitle">Bagus! Materi pekan ini tuntas.</h5>
                            <p class="small kf-muted mb-3" id="wtDesc">
                                Membuka <strong id="wtNextLabel">tahap berikutnya</strong> dalam <span id="wtSec">3</span> detik...
                            </p>
                            <div class="progress mb-3" style="height: 6px;">
                                <div id="wtProgress" class="progress-bar bg-primary" style="width: 100%; transition: width 3s linear;"></div>
                            </div>
                            <div class="d-flex" style="gap: 8px;">
                                <button type="button" id="wtStayBtn" class="btn btn-outline-secondary font-weight-bold flex-fill" style="min-height: 44px;">
                                    Tetap di Sini
                                </button>
                                <a href="#" id="wtGoBtn" class="btn btn-primary font-weight-bold flex-fill d-inline-flex align-items-center justify-content-center" style="min-height: 44px;">
                                    Lanjut Sekarang &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Lightbox Polosan: Hanya Gambar Proporsional + Tombol Close di Kanan Atas --}}
                    <div id="posterLightboxOverlay" class="kf-lightbox-overlay" onclick="if (event.target === this) closePosterLightbox();">
                        <button type="button" class="kf-lightbox-close" onclick="closePosterLightbox()" aria-label="Tutup">&times;</button>
                        <img id="posterLightboxImg" src="" alt="Poster Edukasi">
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@section('additional_scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    let isMarkingStep = false;
    let weekTransitionTimer = null;
    let weekCountdownInterval = null;

    // Toggle navigasi Bulan/Minggu di layar mobile
    (function() {
        const toggleBtn = document.getElementById('kfMobileNavToggle');
        const navBox = document.getElementById('kfNavCollapse');
        const weekBox = document.getElementById('kfWeekSidebarWrap');
        const chev = document.getElementById('kfMobileNavChevron');
        if (!toggleBtn || !navBox || !weekBox) return;

        toggleBtn.addEventListener('click', function() {
            const isOpen = !navBox.classList.contains('d-none');
            navBox.classList.toggle('d-none', isOpen);
            weekBox.classList.toggle('d-none', isOpen);
            toggleBtn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
            if (chev) chev.className = isOpen ? 'fas fa-chevron-down ml-1' : 'fas fa-chevron-up ml-1';
        });
    })();

    function toggleDoneStep(stepKey, btn) {
        const card = document.getElementById('step-card-' + stepKey);
        if (!card) return;
        const hidden = card.classList.toggle('d-none');
        if (btn) btn.textContent = hidden ? 'Lihat ulang' : 'Sembunyikan';
    }

    // Smooth-scroll otomatis ke langkah baru setelah reload
    document.addEventListener('DOMContentLoaded', function() {
        try {
            const targetKey = sessionStorage.getItem('kf_kelas_focus_step');
            if (targetKey) {
                sessionStorage.removeItem('kf_kelas_focus_step');
                const el = document.getElementById('step-card-' + targetKey);
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    el.classList.add('kf-step-highlight');
                }
            }
        } catch (e) {}
    });

    function openWeekTransitionSheet(nextUrl, nextLabel) {
        const sheet = document.getElementById('weekTransitionSheet');
        const lbl = document.getElementById('wtNextLabel');
        const secEl = document.getElementById('wtSec');
        const bar = document.getElementById('wtProgress');
        const goBtn = document.getElementById('wtGoBtn');
        const stayBtn = document.getElementById('wtStayBtn');
        if (!sheet) {
            window.location.href = nextUrl;
            return;
        }
        if (lbl) lbl.textContent = nextLabel || 'tahap berikutnya';
        if (goBtn) goBtn.href = nextUrl;

        let remaining = 3;
        if (secEl) secEl.textContent = String(remaining);
        sheet.classList.add('is-open');
        sheet.setAttribute('aria-hidden', 'false');

        requestAnimationFrame(function() {
            if (bar) bar.style.width = '0%';
        });

        weekCountdownInterval = setInterval(function() {
            remaining--;
            if (remaining >= 0 && secEl) secEl.textContent = String(remaining);
        }, 1000);

        weekTransitionTimer = setTimeout(function() {
            window.location.href = nextUrl;
        }, 3100);

        if (stayBtn) {
            stayBtn.onclick = function() {
                clearTimeout(weekTransitionTimer);
                clearInterval(weekCountdownInterval);
                sheet.classList.remove('is-open');
                sheet.setAttribute('aria-hidden', 'true');
                location.reload();
            };
        }
    }

    function markStepDone(weekId, stepKey, qnaChoice = null, nextStepKey = null) {
        if (isMarkingStep) return;
        isMarkingStep = true;

        fetch('{{ route("pasien.kelas.step.complete") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ kelas_week_id: weekId, step_key: stepKey, qna_choice: qnaChoice })
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                isMarkingStep = false;
                window.kfToast?.(data.message || 'Gagal menyimpan progres.', 'error');
                return;
            }
            if (data.week_completed && data.next_url && stepKey !== 'qna') {
                $('#articleReaderModal').modal('hide');
                openWeekTransitionSheet(data.next_url, data.next_label);
            } else {
                try {
                    if (nextStepKey && stepKey !== 'qna') {
                        sessionStorage.setItem('kf_kelas_focus_step', nextStepKey);
                    }
                } catch (e) {}
                location.reload();
            }
        })
        .catch(() => {
            isMarkingStep = false;
            window.kfToast?.('Terjadi kesalahan jaringan.', 'error');
        });
    }

    const quizKeys = @json($quizKeys);
    const quizAnswers = {};

    function selectQuizOpt(qkey, val, btn) {
        quizAnswers[qkey] = val;
        document.querySelectorAll(`[data-qkey="${qkey}"]`).forEach(el => el.classList.remove('selected'));
        btn.classList.add('selected');
    }

    function goQuizStep(step) {
        if (step === 2) {
            const missing = quizKeys.some(k => !quizAnswers[k]);
            if (missing) {
                window.kfToast?.('Jawab semua soal dulu ya.', 'warning');
                return;
            }
        }
        if (step === 3) {
            const s = Number(document.getElementById('quizSistol').value);
            const d = Number(document.getElementById('quizDiastol').value);
            if (!s || !d) {
                window.kfToast?.('Isi Angka Atas dan Angka Bawah dulu.', 'warning');
                return;
            }
            if (s <= d) {
                window.kfToast?.('Angka Atas harus lebih besar dari Angka Bawah.', 'error');
                return;
            }
        }
        [1, 2, 3].forEach(n => document.getElementById('quizStep' + n)?.classList.toggle('d-none', n !== step));
        document.getElementById('quizStepLabel').textContent = `Langkah ${step} dari 3`;
        document.getElementById('quizProgressBar').style.width = (step * 33.33) + '%';
    }

    function openPosterLightbox(el) {
        const src = el.dataset.zoomSrc;
        if (!src) return;
        const overlay = document.getElementById('posterLightboxOverlay');
        const img = document.getElementById('posterLightboxImg');
        if (img && overlay) {
            img.src = src;
            overlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        }
    }

    function closePosterLightbox() {
        const overlay = document.getElementById('posterLightboxOverlay');
        if (overlay) {
            overlay.classList.remove('open');
            document.body.style.overflow = '';
        }
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closePosterLightbox();
    });

    function submitQuizFinal(esoStatus) {
        const hasComplaint = esoStatus === 'ada';
        const symptoms = [];
        if (hasComplaint) {
            document.querySelectorAll('.eso-symptom-cb:checked').forEach(cb => symptoms.push(cb.value));
        }
        const herbalStatus = document.querySelector('input[name="quizHerbalStatus"]:checked')?.value || 'tidak';

        fetch('{{ route("pasien.kelas.quiz.submit") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({
                kelas_month_id: {{ $selectedMonth?->id ?? 0 }},
                answers: quizAnswers,
                sistol: Number(document.getElementById('quizSistol').value),
                diastol: Number(document.getElementById('quizDiastol').value),
                recorded_date: document.getElementById('quizDate').value,
                lokasi_ukur: document.getElementById('quizLokasi').value,
                has_complaint: hasComplaint,
                eso_status: esoStatus,
                herbal_status: herbalStatus,
                symptoms: symptoms,
                other_complaint: document.getElementById('quizEsoOther')?.value || '',
                uses_herbal: herbalStatus === 'ya'
            })
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                window.kfToast?.(data.message || 'Gagal menyimpan evaluasi.', 'error');
                return;
            }
            [1, 2, 3].forEach(n => document.getElementById('quizStep' + n)?.classList.add('d-none'));
            document.getElementById('quizResultPanel').classList.remove('d-none');
            document.getElementById('resScore').textContent = data.score + '/100';
            document.getElementById('resBp').textContent = data.bp;
            document.getElementById('resEso').textContent = data.eso_text;

            const nextBtn = document.getElementById('resNextBtn');
            const retryBtn = document.getElementById('resRetryBtn');
            if (data.passed) {
                document.getElementById('resTitle').textContent = 'Selamat! Tahap Berikutnya Kini Terbuka';
                document.getElementById('resSubtitle').textContent = `Percobaan ke-${data.attempt_count}. Data TD & ESO otomatis masuk ke Rapor 12 Bulan.`;
                nextBtn.classList.remove('d-none');
                nextBtn.href = data.next_url;
                nextBtn.textContent = 'Lanjut ke ' + data.next_label;
            } else {
                document.getElementById('resIcon').className = 'fas fa-redo text-warning fa-3x mb-2';
                document.getElementById('resBadge').className = 'badge badge-warning px-3 py-1 mb-2';
                document.getElementById('resBadge').textContent = 'BELUM MENCAPAI NILAI MINIMAL (' + data.passing_score + ')';
                document.getElementById('resTitle').textContent = 'Silakan Ulangi Evaluasi';
                document.getElementById('resSubtitle').textContent = 'Skor percobaan pertama tercatat untuk evaluasi. Pelajari ringkasan jawaban di bawah lalu coba lagi.';
                nextBtn.classList.add('d-none');
                retryBtn.classList.remove('d-none');
            }

            if (Array.isArray(data.review) && data.review.length > 0) {
                const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
                const box = document.getElementById('resReviewBox');
                box.innerHTML = '<div class="font-weight-bold small text-navy-dark mb-2">Ringkasan Jawaban:</div>' +
                    data.review.map((r, i) => `
                        <div class="p-2 rounded border mb-2 small ${r.is_correct ? 'border-success bg-light' : 'border-warning bg-gold-soft'}">
                            <div class="font-weight-bold">${i + 1}. ${esc(r.question)}</div>
                            <div>Jawaban Anda: <strong>${esc(r.chosen)}</strong> ${r.is_correct ? '<span class="badge badge-success ml-1">Benar</span>' : '<span class="badge badge-warning ml-1">Kunci: ' + esc(r.correct) + '</span>'}</div>
                        </div>
                    `).join('');
            }
        })
        .catch(() => window.kfToast?.('Terjadi kesalahan saat mengirim evaluasi.', 'error'));
    }
</script>
@endsection
