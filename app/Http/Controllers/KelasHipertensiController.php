<?php

namespace App\Http\Controllers;

use App\Models\CatatanTekananDarah;
use App\Models\EsoRecord;
use App\Models\KelasMonth;
use App\Models\KelasMonthCompletion;
use App\Models\KelasProgress;
use App\Models\KelasWeek;
use App\Models\MonitoringBulanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KelasHipertensiController extends Controller
{
    public const ESO_SYMPTOMS = [
        'Batuk kering terus-menerus',
        'Pusing / kliyengan saat berdiri',
        'Kaki bengkak',
        'Mual / nyeri ulu hati',
        'Lemas berlebih',
    ];

    /**
     * Halaman Pengenalan Publik Kelas Hipertensi (Template Medicio untuk Guest).
     * Jika sudah login sebagai pasien, otomatis diarahkan ke Dashboard Pasien.
     */
    public function publicPreview()
    {
        if (Auth::check() && Auth::user()->isPasien()) {
            return redirect()->route('pasien.kelas.index');
        }

        $months = KelasMonth::where('status', 'published')
            ->with(['weeks' => fn($q) => $q->where('status', 'published')->orderBy('urutan')])
            ->orderBy('month_number')
            ->get();

        return view('pages.kelas-hipertensi-preview', compact('months'));
    }

    /**
     * Halaman Utama Kelas Hipertensi (Bulan 1–6) di dalam Dashboard Pasien.
     */
    public function index(Request $request)
    {
        $months = KelasMonth::where('status', 'published')
            ->with(['weeks' => fn($q) => $q->where('status', 'published')->orderBy('urutan')])
            ->orderBy('month_number')
            ->get();
        $user = Auth::user();
        $isReadOnly = !$user->isPasien();

        // Pembatasan RCT: peserta kelompok kontrol tidak mengakses Kelas Hipertensi selama masa RCT
        if ($user->isPasien() && !$user->canAccessKelas()) {
            return view('pasien.kelas-terkunci', compact('user'));
        }

        // Data Awal wajib sebelum memulai Minggu ke-1 Kelas Hipertensi
        if ($user->isPasien() && !$user->hasBaselineMonitoring()) {
            return redirect()->route('pasien.monitoring.index', ['periode' => 'baseline'])
                ->with('info', 'Isi Data Awal dulu sebelum mulai kelas.');
        }

        // Ambil progres user
        $progressRows = KelasProgress::where('user_id', $user->id)->get();
        $completedSteps = [];
        $qnaChoices = [];
        foreach ($progressRows as $row) {
            $completedSteps[$row->kelas_week_id . ':' . $row->step_key] = true;
            if ($row->step_key === 'qna' && $row->qna_choice) {
                $qnaChoices[$row->kelas_week_id] = $row->qna_choice;
            }
        }

        $completions = KelasMonthCompletion::where('user_id', $user->id)->get()->keyBy('kelas_month_id');
        $completedMonths = [];
        foreach ($completions as $monthId => $comp) {
            $completedMonths[$monthId] = $comp;
        }

        // Hitung status kunci setiap bulan & minggu
        $monthStatuses = [];
        $prevMonthPassed = true;
        foreach ($months as $m) {
            $unlocked = $isReadOnly || $m->month_number === 1 || $prevMonthPassed;
            $comp = $completedMonths[$m->id] ?? null;
            $passed = $comp !== null && (bool) ($comp->passed ?? true);
            $doneWeeks = 0;
            foreach ($m->weeks as $w) {
                if ($this->isWeekComplete($w, $completedSteps)) {
                    $doneWeeks++;
                }
            }
            $totalWeeks = $m->weeks->count();
            $allWeeksComplete = $totalWeeks > 0 && $doneWeeks === $totalWeeks;

            $monthStatuses[$m->id] = [
                'unlocked' => $unlocked,
                'passed' => $passed,
                'done_weeks' => $doneWeeks,
                'total_weeks' => $totalWeeks,
                'quiz_unlocked' => $isReadOnly || ($unlocked && $allWeeksComplete),
            ];

            $prevMonthPassed = $passed;
        }

        if ($months->isEmpty()) {
            return redirect()->route('pasien.dashboard')->with('info', 'Kurikulum Kelas Hipertensi sedang disiapkan.');
        }

        // Auto-Resume: jika ?bulan= tidak dikirim, otomatis pilih bulan aktif terakhir yang belum lulus
        if ($request->filled('bulan')) {
            $reqMonthNum = (int) $request->query('bulan');
            $selectedMonth = $months->firstWhere('month_number', $reqMonthNum) ?? $months->first();
            if ($selectedMonth && !($monthStatuses[$selectedMonth->id]['unlocked'] ?? false)) {
                $selectedMonth = $months->first();
            }
        } else {
            $selectedMonth = $months->first(fn($m) => ($monthStatuses[$m->id]['unlocked'] ?? false) && !($monthStatuses[$m->id]['passed'] ?? false))
                ?? $months->first();
        }

        // Status minggu pada bulan terpilih (cegah terkunci mundur jika bulan sudah lulus atau minggu sudah punya progres)
        $weekStatuses = [];
        $monthAlreadyPassed = (bool) ($monthStatuses[$selectedMonth->id]['passed'] ?? false);
        $orderedSelectedWeeks = $selectedMonth->weeks->values();
        $lastStartedIdx = -1;
        foreach ($orderedSelectedWeeks as $i => $w) {
            foreach ($w->requiredSteps() as $st) {
                if (!empty($completedSteps[$w->id . ':' . $st])) {
                    $lastStartedIdx = $i;
                    break;
                }
            }
        }

        $prevWeekDone = true;
        foreach ($orderedSelectedWeeks as $idx => $w) {
            $reqSteps = $w->requiredSteps();
            $doneCount = count(array_filter($reqSteps, fn($st) => !empty($completedSteps[$w->id . ':' . $st])));
            $isComplete = count($reqSteps) > 0 && $doneCount === count($reqSteps);
            $wUnlocked = $isReadOnly || $monthAlreadyPassed || $idx === 0 || $prevWeekDone || $idx <= $lastStartedIdx;

            $weekStatuses[$w->id] = [
                'unlocked' => $wUnlocked,
                'done' => $doneCount,
                'total' => count($reqSteps),
                'complete' => $isComplete,
            ];
            $prevWeekDone = $isComplete;
        }

        // Auto-Resume minggu: jika ?minggu= tidak dikirim, pilih minggu pertama yang belum selesai
        $reqWeekCode = $request->query('minggu');
        if ($reqWeekCode) {
            $selectedWeek = $selectedMonth->weeks->firstWhere('week_code', $reqWeekCode) ?? $selectedMonth->weeks->first();
            if ($selectedWeek && !($weekStatuses[$selectedWeek->id]['unlocked'] ?? false)) {
                $selectedWeek = $selectedMonth->weeks->first();
            }
        } else {
            $selectedWeek = $selectedMonth->weeks->first(fn($w) => ($weekStatuses[$w->id]['unlocked'] ?? false) && !($weekStatuses[$w->id]['complete'] ?? false))
                ?? $selectedMonth->weeks->first();
        }

        // Kunci langkah dalam minggu terpilih
        $stepLocks = $selectedWeek
            ? $this->computeStepLocks($selectedWeek, $completedSteps, $isReadOnly)
            : ['poster' => false, 'article' => false, 'qna' => false, 'video' => false];

        // View kanan: week | quiz (otomatis ke quiz jika semua minggu di bulan aktif sudah selesai & belum lulus)
        if ($request->filled('view')) {
            $activeView = $request->query('view', 'week');
        } elseif (
            !$request->filled('minggu')
            && ($monthStatuses[$selectedMonth->id]['quiz_unlocked'] ?? false)
            && !($monthStatuses[$selectedMonth->id]['passed'] ?? false)
        ) {
            $activeView = 'quiz';
        } else {
            $activeView = 'week';
        }
        if ($activeView === 'quiz' && !($monthStatuses[$selectedMonth->id]['quiz_unlocked'] ?? false)) {
            $activeView = 'week';
        }

        // 4 Lencana Keluarga
        $hasControlledBp = CatatanTekananDarah::where('user_id', $user->id)
            ->where('sistol', '<', 140)
            ->where('diastol', '<', 90)
            ->exists();

        $badges = [
            ['label' => 'Pendamping Pemula', 'icon' => 'bi-award', 'active' => count($completedSteps) >= 1],
            ['label' => 'Ahli Mitos-Fakta', 'icon' => 'bi-patch-check-fill', 'active' => count($qnaChoices) >= 1],
            ['label' => 'Sahabat Tensi', 'icon' => 'bi-heart-pulse-fill', 'active' => $hasControlledBp],
            ['label' => 'Keluarga Mandiri', 'icon' => 'bi-shield-check', 'active' => count($completedMonths) >= 1],
        ];

        return view('pasien.kelas-hipertensi', [
            'isReadOnly' => $isReadOnly,
            'months' => $months,
            'selectedMonth' => $selectedMonth,
            'selectedWeek' => $selectedWeek,
            'activeView' => $activeView,
            'completedSteps' => $completedSteps,
            'qnaChoices' => $qnaChoices,
            'completedMonths' => $completedMonths,
            'monthStatuses' => $monthStatuses,
            'weekStatuses' => $weekStatuses,
            'stepLocks' => $stepLocks,
            'badges' => $badges,
            'esoSymptoms' => self::ESO_SYMPTOMS,
        ]);
    }

    /**
     * Tandai langkah materi selesai (Poster, Artikel, QnA Mitos/Fakta, Video) dengan validasi kunci server-side.
     */
    public function completeStep(Request $request)
    {
        $validated = $request->validate([
            'kelas_week_id' => 'required|exists:kelas_weeks,id',
            'step_key' => 'required|in:poster,article,qna,video',
            'qna_choice' => 'required_if:step_key,qna|nullable|in:MITOS,FAKTA',
        ]);

        $user = Auth::user();
        if (!$user->canAccessKelas()) {
            return response()->json(['success' => false, 'message' => 'Akses kelas hanya untuk kelompok intervensi.'], 403);
        }
        $week = KelasWeek::with('month.weeks')->findOrFail($validated['kelas_week_id']);

        if ($week->status !== 'published' || !$week->month || $week->month->status !== 'published') {
            return response()->json(['success' => false, 'message' => 'Materi belum dipublikasikan.'], 403);
        }

        if (!in_array($validated['step_key'], $week->requiredSteps(), true)) {
            return response()->json(['success' => false, 'message' => 'Langkah tidak tersedia pada minggu ini.'], 422);
        }

        // Validasi bulan terbuka
        if ($week->month->month_number > 1) {
            $prevMonth = KelasMonth::where('month_number', $week->month->month_number - 1)->first();
            $prevPassed = $prevMonth && KelasMonthCompletion::where('user_id', $user->id)
                ->where('kelas_month_id', $prevMonth->id)
                ->where('passed', true)
                ->exists();
            if (!$prevPassed) {
                return response()->json(['success' => false, 'message' => 'Bulan ini masih terkunci.'], 403);
            }
        }

        // Ambil progres saat ini
        $completedSteps = KelasProgress::where('user_id', $user->id)
            ->get()
            ->mapWithKeys(fn($r) => [$r->kelas_week_id . ':' . $r->step_key => true])
            ->all();

        // Validasi minggu sebelumnya sudah selesai (hanya minggu published; cegah terkunci mundur jika sudah mulai/lulus)
        $orderedWeeks = $week->month->weeks->where('status', 'published')->values();
        $weekIdx = $orderedWeeks->search(fn($w) => $w->id === $week->id);
        $monthAlreadyPassed = KelasMonthCompletion::where('user_id', $user->id)
            ->where('kelas_month_id', $week->month->id)
            ->where('passed', true)
            ->exists();
        $hasProgressInThisOrLaterWeek = false;
        if ($weekIdx !== false) {
            for ($i = $weekIdx; $i < $orderedWeeks->count(); $i++) {
                $wCheck = $orderedWeeks[$i];
                foreach ($wCheck->requiredSteps() as $st) {
                    if (!empty($completedSteps[$wCheck->id . ':' . $st])) {
                        $hasProgressInThisOrLaterWeek = true;
                        break 2;
                    }
                }
            }
        }
        if ($weekIdx > 0 && !$monthAlreadyPassed && !$hasProgressInThisOrLaterWeek) {
            $prevWeek = $orderedWeeks[$weekIdx - 1];
            if (!$this->isWeekComplete($prevWeek, $completedSteps)) {
                return response()->json(['success' => false, 'message' => 'Selesaikan minggu sebelumnya terlebih dahulu.'], 403);
            }
        }

        // Validasi urutan langkah dalam minggu
        $locks = $this->computeStepLocks($week, $completedSteps, false);
        if (empty($locks[$validated['step_key']])) {
            return response()->json(['success' => false, 'message' => 'Selesaikan langkah sebelumnya terlebih dahulu.'], 403);
        }

        KelasProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'kelas_week_id' => $week->id,
                'step_key' => $validated['step_key'],
            ],
            [
                'qna_choice' => $validated['step_key'] === 'qna' ? ($validated['qna_choice'] ?? null) : null,
                'completed_at' => now(),
            ]
        );

        // Hitung apakah seluruh langkah di minggu ini sudah selesai untuk auto-lanjut
        $completedSteps[$week->id . ':' . $validated['step_key']] = true;
        $weekCompleted = $this->isWeekComplete($week, $completedSteps);
        $nextUrl = null;
        $nextLabel = null;

        if ($weekCompleted) {
            if ($weekIdx !== false && isset($orderedWeeks[$weekIdx + 1])) {
                $nextWeek = $orderedWeeks[$weekIdx + 1];
                $nextUrl = route('pasien.kelas.index', [
                    'bulan' => $week->month->month_number,
                    'minggu' => $nextWeek->week_code,
                ]);
                $nextLabel = $nextWeek->label;
            } else {
                $nextUrl = route('pasien.kelas.index', [
                    'bulan' => $week->month->month_number,
                    'view' => 'quiz',
                ]);
                $nextLabel = 'Evaluasi ' . $week->month->label;
            }
        }

        return response()->json([
            'success' => true,
            'message' => $weekCompleted ? ($week->label . ' selesai.') : 'Langkah selesai disimpan.',
            'step_key' => $validated['step_key'],
            'week_completed' => $weekCompleted,
            'next_url' => $nextUrl,
            'next_label' => $nextLabel,
        ]);
    }

    /**
     * Simpan Wizard Evaluasi 3 Langkah (Kuis Pindah Bulan + TD + Monitoring ESO).
     * Mendukung passing_score fleksibel, skor percobaan pertama, umpan balik langsung,
     * dan sinkronisasi ke tabel monitoring_bulanan.
     */
    public function submitQuiz(Request $request)
    {
        $validated = $request->validate([
            'kelas_month_id' => 'required|exists:kelas_months,id',
            'answers' => 'nullable|array',
            'a1' => 'nullable|string|max:10',
            'a2' => 'nullable|string|max:10',
            'a3' => 'nullable|string|max:10',
            'sistol' => 'required|integer|min:60|max:260|gt:diastol',
            'diastol' => 'required|integer|min:40|max:160',
            'recorded_date' => 'required|date|before_or_equal:today',
            'lokasi_ukur' => 'required|in:Mandiri di Rumah,Puskesmas/Klinik,Apotek',
            'has_complaint' => 'nullable|boolean',
            'eso_status' => 'nullable|in:ada,tidak_ada,tidak_yakin',
            'herbal_status' => 'nullable|in:ya,tidak,tidak_yakin',
            'symptoms' => 'nullable|array',
            'symptoms.*' => 'string|max:120',
            'other_complaint' => 'nullable|string|max:255',
            'uses_herbal' => 'nullable|boolean',
        ]);

        $user = Auth::user();
        if (!$user->canAccessKelas()) {
            return response()->json(['success' => false, 'message' => 'Akses Kelas Hipertensi dibatasi untuk kelompok intervensi.'], 403);
        }
        $month = KelasMonth::with(['weeks' => fn($q) => $q->where('status', 'published')->orderBy('urutan')])
            ->findOrFail($validated['kelas_month_id']);

        // Pastikan seluruh minggu published di bulan ini sudah 100% selesai
        $completedSteps = KelasProgress::where('user_id', $user->id)
            ->whereIn('kelas_week_id', $month->weeks->pluck('id'))
            ->get()
            ->mapWithKeys(fn($r) => [$r->kelas_week_id . ':' . $r->step_key => true])
            ->all();

        foreach ($month->weeks as $w) {
            if (!$this->isWeekComplete($w, $completedSteps)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kuis masih terkunci. Selesaikan semua minggu pada ' . $month->label . ' terlebih dahulu.',
                ], 403);
            }
        }

        // Gabungkan format answers baru & fallback a1/a2/a3
        $answers = $validated['answers'] ?? [];
        foreach (['a1', 'a2', 'a3'] as $legacyKey) {
            if (!isset($answers[$legacyKey]) && !empty($validated[$legacyKey])) {
                $answers[$legacyKey] = $validated[$legacyKey];
            }
        }

        // Hitung skor dinamis dari quiz_questions + buat umpan balik langsung
        $questions = $month->quiz_questions ?? [];
        $rawScore = 0;
        $maxPoints = 0;
        $review = [];

        foreach ($questions as $q) {
            $qKey = $q['key'] ?? '';
            $chosen = $answers[$qKey] ?? null;
            if (!$chosen) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mohon jawab seluruh pertanyaan evaluasi terlebih dahulu.',
                ], 422);
            }
            $correct = $q['correct'] ?? null;
            $pts = (int) ($q['points'] ?? 0);
            $maxPoints += $pts;
            $isCorrect = $correct !== null && $chosen === $correct;
            if ($isCorrect) {
                $rawScore += $pts;
            }
            $review[] = [
                'question' => $q['question'] ?? '',
                'chosen' => strtoupper($chosen) . '. ' . ($q['options'][$chosen] ?? $chosen),
                'correct' => $correct ? (strtoupper($correct) . '. ' . ($q['options'][$correct] ?? $correct)) : '-',
                'is_correct' => $isCorrect,
            ];
        }

        $score = $maxPoints > 0 ? (int) round(($rawScore / $maxPoints) * 100) : 100;
        $passingScore = (int) ($month->passing_score ?? 0);
        $passedThisAttempt = $score >= $passingScore;

        $recordedAt = Carbon::parse($validated['recorded_date'], 'Asia/Jakarta')->setTimeFrom(Carbon::now('Asia/Jakarta'));

        // Simpan Catatan Tekanan Darah
        $bp = new CatatanTekananDarah([
            'user_id' => $user->id,
            'pengingat_obat_id' => null,
            'sistol' => (int) $validated['sistol'],
            'diastol' => (int) $validated['diastol'],
            'lokasi_ukur' => $validated['lokasi_ukur'],
            'periode' => $month->label,
            'sumber' => 'kelas_hipertensi',
        ]);
        $bp->created_at = $recordedAt;
        $bp->updated_at = now();
        $bp->save();

        // Simpan Monitoring ESO (mendukung 3 opsi: ada | tidak_ada | tidak_yakin)
        $esoStatus = $validated['eso_status'] ?? (!empty($validated['has_complaint']) ? 'ada' : 'tidak_ada');
        $herbalStatus = $validated['herbal_status'] ?? (!empty($validated['uses_herbal']) ? 'ya' : 'tidak');
        $hasComplaint = $esoStatus === 'ada';
        $symptoms = $hasComplaint ? array_values(array_filter($validated['symptoms'] ?? [])) : [];
        $other = $hasComplaint ? trim((string) ($validated['other_complaint'] ?? '')) : null;
        $usesHerbal = $herbalStatus === 'ya';

        EsoRecord::create([
            'user_id' => $user->id,
            'periode' => $month->label,
            'recorded_date' => $validated['recorded_date'],
            'has_complaint' => $hasComplaint,
            'symptoms' => $symptoms,
            'other_complaint' => $other ?: null,
            'uses_herbal' => $usesHerbal,
        ]);

        // Sinkronisasi aman ke monitoring_bulanan (bulan_1..bulan_6) tanpa menimpa detail obat/herbal yang sudah terisi
        $periodeKey = 'bulan_' . $month->month_number;
        if (array_key_exists($periodeKey, MonitoringBulanan::PERIODES)) {
            $sumberMap = match ($validated['lokasi_ukur']) {
                'Puskesmas/Klinik' => 'puskesmas',
                'Apotek' => 'apotek',
                default => 'mandiri',
            };
            $existingMon = MonitoringBulanan::where('user_id', $user->id)
                ->where('periode', $periodeKey)
                ->first();

            $monData = [
                'tanggal_pemeriksaan' => $validated['recorded_date'],
                'tanggal_input' => now('Asia/Jakarta'),
                'sumber_pengukuran' => $sumberMap,
                'sistol' => (int) $validated['sistol'],
                'diastol' => (int) $validated['diastol'],
                'herbal_status' => $herbalStatus,
                'eso_status' => $esoStatus,
                'eso_symptoms' => $hasComplaint ? $symptoms : ($existingMon?->eso_symptoms ?? []),
                'eso_other' => $hasComplaint ? ($other ?: null) : ($existingMon?->eso_other),
            ];

            if ($existingMon) {
                $existingMon->update($monData);
            } else {
                MonitoringBulanan::create(array_merge($monData, [
                    'user_id' => $user->id,
                    'periode' => $periodeKey,
                ]));
            }
        }

        $complaintCount = count($symptoms) + ($other ? 1 : 0);
        $esoText = match ($esoStatus) {
            'ada' => $complaintCount > 0 ? "{$complaintCount} Gejala Tercatat" : 'Ada Dugaan ESO',
            'tidak_yakin' => 'Tidak Yakin',
            default => 'Tidak Ada Keluhan',
        };

        // Pertahankan first_attempt_score pada percobaan ulang & hitung attempt_count
        $existing = KelasMonthCompletion::where('user_id', $user->id)
            ->where('kelas_month_id', $month->id)
            ->first();

        $firstAttemptScore = $existing && $existing->first_attempt_score !== null
            ? $existing->first_attempt_score
            : $score;
        $attemptCount = ($existing?->attempt_count ?? 0) + 1;
        $isPassed = ($existing?->passed ?? false) || $passedThisAttempt;

        KelasMonthCompletion::updateOrCreate(
            [
                'user_id' => $user->id,
                'kelas_month_id' => $month->id,
            ],
            [
                'score' => $score,
                'first_attempt_score' => $firstAttemptScore,
                'attempt_count' => $attemptCount,
                'passed' => $isPassed,
                'bp_summary' => $validated['sistol'] . '/' . $validated['diastol'] . ' mmHg',
                'eso_summary' => $esoText,
                'completed_at' => now(),
            ]
        );

        $nextUrl = $month->month_number < 6
            ? route('pasien.kelas.index', ['bulan' => $month->month_number + 1])
            : route('pasien.rapor.index');

        return response()->json([
            'success' => true,
            'score' => $score,
            'first_attempt_score' => $firstAttemptScore,
            'attempt_count' => $attemptCount,
            'passing_score' => $passingScore,
            'passed' => $isPassed,
            'bp' => $validated['sistol'] . '/' . $validated['diastol'] . ' mmHg',
            'eso_text' => $esoText,
            'review' => $review,
            'next_url' => $nextUrl,
            'next_label' => $month->month_number < 6 ? 'Bulan ' . ($month->month_number + 1) : 'Rapor 12 Bulan',
        ]);
    }

    /**
     * Halaman Sahabat Hipertensi (Bulan 6–12) — Grafik TD, Grafik ESO, Form Pemantauan, & Export.
     */
    public function sahabat()
    {
        $user = Auth::user();

        $bpRecords = CatatanTekananDarah::where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get();

        $esoRecords = EsoRecord::where('user_id', $user->id)
            ->orderBy('recorded_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // Grafik ESO per periode (Bulan 1..6 + Bln 6–12)
        $esoPeriods = ['Bulan 1', 'Bulan 2', 'Bulan 3', 'Bulan 4', 'Bulan 5', 'Bulan 6', 'Bln 6–12'];
        $esoCounts = [];
        foreach ($esoPeriods as $p) {
            $esoCounts[] = $esoRecords
                ->where('periode', $p)
                ->where('has_complaint', true)
                ->sum(fn(EsoRecord $r) => $r->complaintCount());
        }

        // Form fase Bln 6-12 aktif jika sudah lulus Bulan 6 ATAU pasien lama yang sudah punya riwayat TD
        $month6 = KelasMonth::where('month_number', 6)->first();
        $graduatedMonth6 = $month6 && KelasMonthCompletion::where('user_id', $user->id)
            ->where('kelas_month_id', $month6->id)
            ->exists();
        $canSubmitSahabat = $user->isPasien() && ($graduatedMonth6 || $bpRecords->count() > 0);

        return view('pasien.sahabat-hipertensi', [
            'user' => $user,
            'bpRecords' => $bpRecords,
            'esoRecords' => $esoRecords,
            'esoPeriods' => $esoPeriods,
            'esoCounts' => $esoCounts,
            'esoSymptoms' => self::ESO_SYMPTOMS,
            'graduatedMonth6' => $graduatedMonth6,
            'canSubmitSahabat' => $canSubmitSahabat,
        ]);
    }

    /**
     * Simpan Catatan TD & Monitoring ESO pada fase Sahabat Hipertensi (Bulan 6–12).
     */
    public function storeSahabatRecord(Request $request)
    {
        $validated = $request->validate([
            'sistol' => 'required|integer|min:70|max:260',
            'diastol' => 'required|integer|min:40|max:160',
            'recorded_date' => 'required|date',
            'lokasi_ukur' => 'required|in:Mandiri di Rumah,Puskesmas/Klinik,Apotek',
            'has_complaint' => 'required|in:0,1',
            'symptoms' => 'nullable|array',
            'symptoms.*' => 'string|max:120',
            'other_complaint' => 'nullable|string|max:255',
            'uses_herbal' => 'nullable|in:0,1',
        ]);

        $user = Auth::user();
        $recordedAt = Carbon::parse($validated['recorded_date'], 'Asia/Jakarta')->setTimeFrom(Carbon::now('Asia/Jakarta'));

        $bp = new CatatanTekananDarah([
            'user_id' => $user->id,
            'pengingat_obat_id' => null,
            'sistol' => (int) $validated['sistol'],
            'diastol' => (int) $validated['diastol'],
            'lokasi_ukur' => $validated['lokasi_ukur'],
            'periode' => 'Bln 6–12',
            'sumber' => 'sahabat_hipertensi',
        ]);
        $bp->created_at = $recordedAt;
        $bp->updated_at = now();
        $bp->save();

        $hasComplaint = $validated['has_complaint'] === '1';
        $symptoms = $hasComplaint ? array_values(array_filter($validated['symptoms'] ?? [])) : [];
        $other = $hasComplaint ? trim((string) ($validated['other_complaint'] ?? '')) : null;
        $usesHerbal = $hasComplaint && (($validated['uses_herbal'] ?? '0') === '1');

        EsoRecord::create([
            'user_id' => $user->id,
            'periode' => 'Bln 6–12',
            'recorded_date' => $validated['recorded_date'],
            'has_complaint' => $hasComplaint,
            'symptoms' => $symptoms,
            'other_complaint' => $other ?: null,
            'uses_herbal' => $usesHerbal,
        ]);

        return redirect()->route('pasien.sahabat.index')
            ->with('success', 'Catatan Tekanan Darah & Monitoring ESO berhasil disimpan ke grafik!');
    }

    /**
     * Unduh Data Excel (.CSV) gabungan Riwayat TD & ESO.
     */
    public function exportCsv()
    {
        $user = Auth::user();
        $bpRecords = CatatanTekananDarah::where('user_id', $user->id)->orderBy('created_at', 'asc')->get();
        $esoRecords = EsoRecord::where('user_id', $user->id)->orderBy('recorded_date', 'asc')->get();

        $filename = 'Laporan_TD_ESO_KlikFarmasi_' . Carbon::now('Asia/Jakarta')->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($bpRecords, $esoRecords) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter Indonesia dengan rapi
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Tipe', 'Periode', 'Tanggal', 'Sistolik (mmHg)', 'Diastolik (mmHg)', 'Lokasi Ukur', 'Status TD / ESO', 'Gejala ESO', 'Konsumsi Herbal']);

            foreach ($bpRecords as $r) {
                $status = ($r->sistol < 140 && $r->diastol < 90) ? 'Terkendali' : 'Perlu Pemantauan';
                fputcsv($handle, [
                    'TD',
                    $r->periode ?: 'Pemantauan Rutin',
                    Carbon::parse($r->created_at)->format('Y-m-d'),
                    $r->sistol,
                    $r->diastol,
                    $r->lokasi_ukur ?: '-',
                    $status,
                    '-',
                    '-',
                ]);
            }

            foreach ($esoRecords as $e) {
                $gejala = array_filter(array_merge($e->symptoms ?? [], [$e->other_complaint]));
                fputcsv($handle, [
                    'ESO',
                    $e->periode,
                    Carbon::parse($e->recorded_date)->format('Y-m-d'),
                    '-',
                    '-',
                    '-',
                    $e->has_complaint ? 'Ada Keluhan' : 'Tidak Ada Keluhan',
                    !empty($gejala) ? implode('; ', $gejala) : 'Tidak ada',
                    $e->uses_herbal ? 'Ya' : 'Tidak',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Laporan Siap Cetak (TD + Monitoring ESO).
     */
    public function printableReport()
    {
        $user = Auth::user();
        $bpRecords = CatatanTekananDarah::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        $esoRecords = EsoRecord::where('user_id', $user->id)->orderBy('recorded_date', 'desc')->get();

        return view('pages.kelas-laporan-cetak', [
            'user' => $user,
            'bpRecords' => $bpRecords,
            'esoRecords' => $esoRecords,
            'printedAt' => Carbon::now('Asia/Jakarta')->format('d M Y, H:i'),
        ]);
    }

    private function isWeekComplete(KelasWeek $week, array $completedSteps): bool
    {
        $reqSteps = $week->requiredSteps();
        if (empty($reqSteps)) {
            return false;
        }
        foreach ($reqSteps as $st) {
            if (empty($completedSteps[$week->id . ':' . $st])) {
                return false;
            }
        }
        return true;
    }

    private function computeStepLocks(KelasWeek $week, array $completedSteps, bool $isReadOnly): array
    {
        $locks = ['poster' => false, 'article' => false, 'qna' => false, 'video' => false];
        if ($isReadOnly) {
            return ['poster' => true, 'article' => true, 'qna' => true, 'video' => true];
        }

        $prevDone = true;
        foreach ($week->requiredSteps() as $st) {
            $locks[$st] = $prevDone;
            $prevDone = $prevDone && !empty($completedSteps[$week->id . ':' . $st]);
        }

        return $locks;
    }
}
