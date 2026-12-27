<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClinicalAuditLog;
use App\Models\KelasMonth;
use App\Models\KelasMonthCompletion;
use App\Models\KelasProgress;
use App\Models\MonitoringBulanan;
use App\Models\Puskesmas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RisetController extends Controller
{
    public function statusKelas(Request $request)
    {
        $staff = auth()->user();
        $hasCrossAccess = $staff->hasCrossPuskesmasAccess();
        $puskesmasList = Puskesmas::orderBy('name')->get();
        $totalMonths = KelasMonth::where('status', 'published')->count() ?: 6;

        $query = $this->buildFilteredPatientQuery($request, $staff, $totalMonths);

        // Ringkasan Kohort (mengikuti filter Puskesmas, RCT, Status Kelas, Tindak Lanjut & Pencarian)
        $cohortIds = (clone $query)->pluck('id')->all();
        $cohortSummary = $this->buildCohortSummary($cohortIds);

        $patients = $query->orderBy('name')->paginate(25)->withQueryString();
        $patientIds = $patients->pluck('id')->all();

        // Agregasi progres tanpa N+1 query
        $progressStats = KelasProgress::whereIn('user_id', $patientIds)
            ->select('user_id', DB::raw('COUNT(*) as steps_count'), DB::raw('MAX(completed_at) as last_step_at'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $completionStats = KelasMonthCompletion::whereIn('user_id', $patientIds)
            ->join('kelas_months', 'kelas_months.id', '=', 'kelas_month_completions.kelas_month_id')
            ->select(
                'kelas_month_completions.user_id',
                DB::raw('SUM(CASE WHEN kelas_month_completions.passed = 1 THEN 1 ELSE 0 END) as passed_months'),
                DB::raw('MAX(CASE WHEN kelas_month_completions.passed = 1 THEN kelas_months.month_number ELSE 0 END) as max_month'),
                DB::raw('MAX(kelas_month_completions.completed_at) as last_comp_at')
            )
            ->groupBy('kelas_month_completions.user_id')
            ->get()
            ->keyBy('user_id');

        $monitoringStats = MonitoringBulanan::whereIn('user_id', $patientIds)
            ->select(
                'user_id',
                DB::raw("SUM(CASE WHEN periode != 'baseline' THEN 1 ELSE 0 END) as monitoring_count"),
                DB::raw("SUM(CASE WHEN periode = 'baseline' THEN 1 ELSE 0 END) as has_baseline"),
                DB::raw('MAX(tanggal_input) as last_mon_at'),
                DB::raw("SUM(CASE WHEN eso_status IN ('ada','tidak_yakin') AND (tindak_lanjut_apoteker IS NULL OR tindak_lanjut_apoteker = '') THEN 1 ELSE 0 END) as eso_pending")
            )
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $filledPeriodesByUser = MonitoringBulanan::whereIn('user_id', $patientIds)
            ->select('user_id', 'periode')
            ->get()
            ->groupBy('user_id')
            ->map(fn($items) => $items->pluck('periode')->all());

        $rows = $patients->getCollection()->map(function (User $p) use ($progressStats, $completionStats, $monitoringStats, $filledPeriodesByUser, $totalMonths) {
            $prog = $progressStats->get($p->id);
            $comp = $completionStats->get($p->id);
            $mon = $monitoringStats->get($p->id);

            $stepsCount = (int) ($prog->steps_count ?? 0);
            $passedMonths = (int) ($comp->passed_months ?? 0);
            $maxMonth = (int) ($comp->max_month ?? 0);
            $esoPending = (int) ($mon->eso_pending ?? 0);
            $monitoringCount = (int) ($mon->monitoring_count ?? 0);

            if (!$p->canAccessKelas()) {
                $statusKey = 'kontrol';
                $statusLabel = 'Kelompok Kontrol';
                $stageLabel = 'Cek Bulanan';
            } elseif ($passedMonths >= $totalMonths) {
                $statusKey = 'selesai';
                $statusLabel = 'Selesai (6 Bulan)';
                $stageLabel = 'Tamat Kelas';
            } elseif ($stepsCount > 0 || $passedMonths > 0) {
                $statusKey = 'dalam_proses';
                $statusLabel = 'Dalam Proses';
                $stageLabel = 'Bulan ' . min($totalMonths, $maxMonth + 1);
            } else {
                $statusKey = 'belum_mulai';
                $statusLabel = 'Belum Mulai';
                $stageLabel = 'Belum Mulai';
            }

            $dates = array_filter([
                $prog->last_step_at ?? null,
                $comp->last_comp_at ?? null,
                $mon->last_mon_at ?? null,
            ]);
            $lastActivity = !empty($dates) ? Carbon::parse(max($dates))->timezone('Asia/Jakarta') : null;

            $filledPeriodes = $filledPeriodesByUser->get($p->id, []);
            $nextPeriodeLabel = 'Bulan 1';
            foreach (MonitoringBulanan::PERIODES as $key => $label) {
                if (!in_array($key, $filledPeriodes, true)) {
                    $nextPeriodeLabel = $label;
                    break;
                }
            }

            $waMessage = $this->buildPoliteWaMessage(
                $p,
                $statusKey,
                $stageLabel,
                $esoPending,
                $nextPeriodeLabel
            );

            return (object) [
                'user' => $p,
                'status_key' => $statusKey,
                'status_label' => $statusLabel,
                'stage_label' => $stageLabel,
                'passed_months' => $passedMonths,
                'total_months' => $totalMonths,
                'monitoring_count' => $monitoringCount,
                'has_baseline' => ((int) ($mon->has_baseline ?? 0)) > 0,
                'eso_pending' => $esoPending,
                'last_activity' => $lastActivity,
                'wa_message' => $waMessage,
            ];
        });

        return view('admin.riset.status-kelas', [
            'patients' => $patients,
            'rows' => $rows,
            'puskesmasList' => $puskesmasList,
            'hasCrossAccess' => $hasCrossAccess,
            'cohortSummary' => $cohortSummary,
        ]);
    }

    /**
     * Simpan tindak lanjut apoteker pada laporan Dugaan ESO / Monitoring Bulanan + Audit Log.
     */
    public function updateTindakLanjut(Request $request, MonitoringBulanan $monitoring)
    {
        $staff = auth()->user();
        $patient = $monitoring->user;

        if (!$patient || $patient->role !== 'pasien') {
            abort(404);
        }
        if (!$staff->hasCrossPuskesmasAccess() && $patient->puskesmas !== $staff->puskesmas) {
            abort(403, 'Anda tidak memiliki izin mengakses pasien dari puskesmas lain.');
        }

        $validated = $request->validate([
            'tindak_lanjut_apoteker' => 'required|string|max:1500',
        ], [
            'tindak_lanjut_apoteker.required' => 'Catatan tindak lanjut apoteker wajib diisi.',
        ]);

        $oldValues = [
            'tindak_lanjut_apoteker' => $monitoring->tindak_lanjut_apoteker,
            'tindak_lanjut_by' => $monitoring->tindak_lanjut_by,
        ];

        $monitoring->update([
            'tindak_lanjut_apoteker' => trim($validated['tindak_lanjut_apoteker']),
            'tindak_lanjut_by' => $staff->id,
            'tindak_lanjut_at' => now('Asia/Jakarta'),
        ]);

        ClinicalAuditLog::record(
            $patient->id,
            'update_tindak_lanjut_eso',
            MonitoringBulanan::class,
            $monitoring->id,
            [
                'before' => $oldValues,
                'after' => ['tindak_lanjut_apoteker' => $monitoring->tindak_lanjut_apoteker],
            ]
        );

        return back()->with('success', 'Tindak lanjut apoteker untuk ' . $monitoring->periodeLabel() . ' berhasil disimpan.');
    }

    /**
     * Ekspor CSV 1 (Long Format): Monitoring TD, Herbal, & Dugaan ESO siap langsung di SPSS (kode numerik + label).
     */
    public function exportMonitoringCsv(Request $request)
    {
        $staff = auth()->user();
        $totalMonths = KelasMonth::where('status', 'published')->count() ?: 6;
        $patientIds = $this->buildFilteredPatientQuery($request, $staff, $totalMonths)->pluck('id')->all();

        $records = MonitoringBulanan::with('user.puskesmasUnit')
            ->whereIn('user_id', $patientIds)
            ->orderBy('user_id')
            ->orderBy('tanggal_pemeriksaan')
            ->get();

        $filename = 'SPSS_Long_Monitoring_TD_ESO_' . now('Asia/Jakarta')->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'kode_peserta',
                'kelompok_rct',
                'kelompok_rct_kode',
                'puskesmas',
                'jenis_kelamin',
                'jk_kode',
                'usia',
                'periode',
                'periode_ke',
                'tanggal_pemeriksaan',
                'tanggal_input',
                'sumber_pengukuran',
                'sistol_mmhg',
                'diastol_mmhg',
                'kategori_td_kode',
                'td_terkontrol',
                'obat_digunakan',
                'perubahan_terapi',
                'herbal_status',
                'herbal_kode',
                'herbal_nama',
                'herbal_dosis',
                'herbal_frekuensi',
                'herbal_pengolahan',
                'herbal_tujuan',
                'eso_status',
                'eso_kode',
                'eso_symptoms',
                'eso_other',
                'eso_onset',
                'eso_suspected_agent',
                'tindak_lanjut_status',
                'tindak_lanjut_apoteker',
                'tindak_lanjut_at',
            ]);

            foreach ($records as $r) {
                $u = $r->user;
                $hd = is_array($r->herbal_detail) ? $r->herbal_detail : [];
                $sistol = (int) $r->sistol;
                $diastol = (int) $r->diastol;

                fputcsv($handle, [
                    $u->kode_peserta ?? ('KF-' . str_pad((string) $u->id, 4, '0', STR_PAD_LEFT)),
                    $u->kelompok_rct ?? 'umum',
                    $this->rctCode($u->kelompok_rct),
                    $u->puskesmasName(),
                    $u->jenis_kelamin ?? '',
                    $this->genderCode($u->jenis_kelamin),
                    $u->usia ?? '',
                    $r->periode,
                    $this->periodeNumber($r->periode),
                    $r->tanggal_pemeriksaan?->format('Y-m-d') ?? '',
                    $r->tanggal_input?->timezone('Asia/Jakarta')?->format('Y-m-d H:i') ?? '',
                    $r->sumber_pengukuran ?? '',
                    $sistol,
                    $diastol,
                    $this->bpCategoryCode($sistol, $diastol),
                    ($sistol < 140 && $diastol < 90) ? 1 : 0,
                    $r->obat_digunakan ?? '',
                    $r->perubahan_terapi ?? '',
                    $r->herbal_status,
                    $this->herbalCode($r->herbal_status),
                    $hd['nama'] ?? '',
                    $hd['dosis'] ?? '',
                    $hd['frekuensi'] ?? '',
                    $hd['pengolahan'] ?? '',
                    $hd['tujuan'] ?? '',
                    $r->eso_status,
                    $this->esoCode($r->eso_status),
                    is_array($r->eso_symptoms) ? implode('; ', $r->eso_symptoms) : '',
                    $r->eso_other ?? '',
                    $r->eso_onset ?? '',
                    $r->eso_suspected_agent ?? '',
                    !empty(trim((string) $r->tindak_lanjut_apoteker)) ? 1 : 0,
                    $r->tindak_lanjut_apoteker ?? '',
                    $r->tindak_lanjut_at?->timezone('Asia/Jakarta')?->format('Y-m-d H:i') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Ekspor CSV 2 (Long Format): Progres & Evaluasi Kelas Hipertensi siap langsung di SPSS.
     */
    public function exportEvaluasiCsv(Request $request)
    {
        $staff = auth()->user();
        $totalMonths = KelasMonth::where('status', 'published')->count() ?: 6;
        $patientIds = $this->buildFilteredPatientQuery($request, $staff, $totalMonths)->pluck('id')->all();

        $records = KelasMonthCompletion::with(['user.puskesmasUnit', 'month'])
            ->whereIn('user_id', $patientIds)
            ->orderBy('user_id')
            ->orderBy('kelas_month_id')
            ->get();

        $filename = 'SPSS_Long_Evaluasi_Kelas_' . now('Asia/Jakarta')->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'kode_peserta',
                'kelompok_rct',
                'kelompok_rct_kode',
                'puskesmas',
                'jenis_kelamin',
                'jk_kode',
                'usia',
                'bulan_ke',
                'label_bulan',
                'skor_percobaan_pertama',
                'skor_terakhir',
                'jumlah_percobaan',
                'lulus',
                'ringkasan_td',
                'ringkasan_eso',
                'waktu_selesai',
            ]);

            foreach ($records as $r) {
                $u = $r->user;
                fputcsv($handle, [
                    $u->kode_peserta ?? ('KF-' . str_pad((string) $u->id, 4, '0', STR_PAD_LEFT)),
                    $u->kelompok_rct ?? 'umum',
                    $this->rctCode($u->kelompok_rct),
                    $u->puskesmasName(),
                    $u->jenis_kelamin ?? '',
                    $this->genderCode($u->jenis_kelamin),
                    $u->usia ?? '',
                    $r->month->month_number ?? '',
                    $r->month->label ?? '',
                    $r->first_attempt_score ?? $r->score,
                    $r->score,
                    $r->attempt_count ?? 1,
                    $r->passed ? 1 : 0,
                    $r->bp_summary ?? '',
                    $r->eso_summary ?? '',
                    $r->completed_at?->timezone('Asia/Jakarta')?->format('Y-m-d H:i') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Ekspor CSV 3 (Wide Format — 1 Baris = 1 Pasien): Siap uji Paired t-test, Wilcoxon, & Repeated Measures ANOVA di SPSS.
     */
    public function exportWideSpssCsv(Request $request)
    {
        $staff = auth()->user();
        $totalMonths = KelasMonth::where('status', 'published')->count() ?: 6;
        $patients = $this->buildFilteredPatientQuery($request, $staff, $totalMonths)
            ->orderBy('kode_peserta')
            ->get();

        $patientIds = $patients->pluck('id')->all();

        $allMonitoring = MonitoringBulanan::whereIn('user_id', $patientIds)
            ->get()
            ->groupBy('user_id');

        $allCompletions = KelasMonthCompletion::with('month')
            ->whereIn('user_id', $patientIds)
            ->get()
            ->groupBy('user_id');

        $filename = 'SPSS_Wide_Cohort_1Baris1Pasien_' . now('Asia/Jakarta')->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($patients, $allMonitoring, $allCompletions) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            $headers = [
                'kode_peserta',
                'kelompok_rct',
                'kelompok_rct_kode',
                'puskesmas',
                'jenis_kelamin',
                'jk_kode',
                'usia',
            ];

            $keyPeriodes = ['baseline' => 'b0', 'bulan_1' => 'b1', 'bulan_3' => 'b3', 'bulan_6' => 'b6', 'bulan_9' => 'b9', 'bulan_12' => 'b12'];
            foreach ($keyPeriodes as $suffix) {
                $headers[] = "sistol_{$suffix}";
                $headers[] = "diastol_{$suffix}";
            }

            $headers = array_merge($headers, [
                'delta_sistol_b0_b6',
                'delta_diastol_b0_b6',
                'delta_sistol_b0_b12',
                'delta_diastol_b0_b12',
                'td_terkontrol_b0',
                'td_terkontrol_b6',
                'td_terkontrol_b12',
                'skor_pertama_m1',
                'skor_pertama_m2',
                'skor_pertama_m3',
                'skor_pertama_m4',
                'skor_pertama_m5',
                'skor_pertama_m6',
                'rata_rata_skor_pertama',
                'total_bulan_lulus',
                'baseline_terisi',
                'jumlah_bulan_monitoring',
                'persen_kelengkapan_12bulan',
                'jumlah_dugaan_eso',
                'jumlah_eso_ditindaklanjuti',
                'pernah_herbal',
            ]);

            fputcsv($handle, $headers);

            foreach ($patients as $u) {
                $mons = ($allMonitoring->get($u->id) ?? collect())->keyBy('periode');
                $comps = ($allCompletions->get($u->id) ?? collect())->keyBy(fn($c) => $c->month?->month_number ?? 0);

                $row = [
                    $u->kode_peserta ?? ('KF-' . str_pad((string) $u->id, 4, '0', STR_PAD_LEFT)),
                    $u->kelompok_rct ?? 'umum',
                    $this->rctCode($u->kelompok_rct),
                    $u->puskesmasName(),
                    $u->jenis_kelamin ?? '',
                    $this->genderCode($u->jenis_kelamin),
                    $u->usia ?? '',
                ];

                foreach ($keyPeriodes as $pKey => $suffix) {
                    $m = $mons->get($pKey);
                    $row[] = $m ? (int) $m->sistol : '';
                    $row[] = $m ? (int) $m->diastol : '';
                }

                $b0 = $mons->get('baseline');
                $b6 = $mons->get('bulan_6');
                $b12 = $mons->get('bulan_12');

                $row[] = ($b0 && $b6) ? ((int) $b6->sistol - (int) $b0->sistol) : '';
                $row[] = ($b0 && $b6) ? ((int) $b6->diastol - (int) $b0->diastol) : '';
                $row[] = ($b0 && $b12) ? ((int) $b12->sistol - (int) $b0->sistol) : '';
                $row[] = ($b0 && $b12) ? ((int) $b12->diastol - (int) $b0->diastol) : '';

                $row[] = $b0 ? (($b0->sistol < 140 && $b0->diastol < 90) ? 1 : 0) : '';
                $row[] = $b6 ? (($b6->sistol < 140 && $b6->diastol < 90) ? 1 : 0) : '';
                $row[] = $b12 ? (($b12->sistol < 140 && $b12->diastol < 90) ? 1 : 0) : '';

                $firstScores = [];
                for ($mNum = 1; $mNum <= 6; $mNum++) {
                    $c = $comps->get($mNum);
                    $sc = $c ? ($c->first_attempt_score ?? $c->score) : null;
                    $row[] = $sc !== null ? (int) $sc : '';
                    if ($sc !== null) {
                        $firstScores[] = (int) $sc;
                    }
                }

                $row[] = !empty($firstScores) ? round(array_sum($firstScores) / count($firstScores), 1) : '';
                $row[] = $comps->where('passed', true)->count();
                $monthlyCount = $mons->except('baseline')->count();
                $row[] = $b0 ? 1 : 0;
                $row[] = $monthlyCount;
                $row[] = round(($monthlyCount / 12) * 100, 1);

                $esoList = $mons->filter(fn($m) => in_array($m->eso_status, ['ada', 'tidak_yakin'], true));
                $row[] = $esoList->count();
                $row[] = $esoList->filter(fn($m) => !empty(trim((string) $m->tindak_lanjut_apoteker)))->count();
                $row[] = $mons->contains(fn($m) => $m->herbal_status === 'ya') ? 1 : 0;

                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildFilteredPatientQuery(Request $request, User $staff, int $totalMonths)
    {
        $query = User::with('puskesmasUnit')->where('role', 'pasien');
        if (!$staff->hasCrossPuskesmasAccess()) {
            $query->where('puskesmas', $staff->puskesmas);
        } elseif ($request->filled('puskesmas')) {
            $query->where('puskesmas', $request->puskesmas);
        }

        if ($request->filled('kelompok_rct')) {
            if ($request->kelompok_rct === 'riset') {
                $query->whereIn('kelompok_rct', ['intervensi', 'kontrol']);
            } else {
                $query->where('kelompok_rct', $request->kelompok_rct);
            }
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('kode_peserta', 'like', "%{$q}%")
                    ->orWhere('nomor_hp', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status_kelas')) {
            $st = $request->status_kelas;
            if ($st === 'selesai') {
                $query->whereHas('kelasMonthCompletions', fn($q) => $q->where('passed', true), '>=', $totalMonths);
            } elseif ($st === 'dalam_proses') {
                $query->where(function ($sub) {
                    $sub->whereHas('kelasProgress')
                        ->orWhereHas('kelasMonthCompletions', fn($q) => $q->where('passed', true));
                })->whereHas('kelasMonthCompletions', fn($q) => $q->where('passed', true), '<', $totalMonths);
            } elseif ($st === 'belum_mulai') {
                $query->whereDoesntHave('kelasProgress')
                    ->whereDoesntHave('kelasMonthCompletions', fn($q) => $q->where('passed', true));
            }
        }

        if ($request->filled('tindak_lanjut')) {
            $tl = $request->tindak_lanjut;
            if ($tl === 'eso_pending') {
                $query->whereHas('monitoringBulanan', function ($q) {
                    $q->whereIn('eso_status', ['ada', 'tidak_yakin'])
                        ->where(function ($sub) {
                            $sub->whereNull('tindak_lanjut_apoteker')->orWhere('tindak_lanjut_apoteker', '');
                        });
                });
            } elseif ($tl === 'pasif_30') {
                $cutoff = now()->subDays(30);
                $query->whereDoesntHave('monitoringBulanan', fn($q) => $q->where('tanggal_input', '>=', $cutoff))
                    ->whereDoesntHave('catatanTekananDarah', fn($q) => $q->where('updated_at', '>=', $cutoff))
                    ->whereDoesntHave('kelasProgress', fn($q) => $q->where('completed_at', '>=', $cutoff));
            }
        }

        return $query;
    }

    private function buildCohortSummary(array $cohortIds): object
    {
        if (empty($cohortIds)) {
            return (object) [
                'total_peserta' => 0,
                'avg_sistol' => null,
                'avg_diastol' => null,
                'controlled_pct' => null,
                'eso_pending' => 0,
            ];
        }

        $latestBp = MonitoringBulanan::whereIn('user_id', $cohortIds)
            ->orderByDesc('tanggal_pemeriksaan')
            ->orderByDesc('id')
            ->get(['user_id', 'sistol', 'diastol'])
            ->unique('user_id');

        $bpCount = $latestBp->count();
        $controlled = $latestBp->filter(fn($m) => $m->sistol < 140 && $m->diastol < 90)->count();

        $esoPending = MonitoringBulanan::whereIn('user_id', $cohortIds)
            ->whereIn('eso_status', ['ada', 'tidak_yakin'])
            ->where(function ($q) {
                $q->whereNull('tindak_lanjut_apoteker')->orWhere('tindak_lanjut_apoteker', '');
            })
            ->count();

        return (object) [
            'total_peserta' => count($cohortIds),
            'avg_sistol' => $bpCount > 0 ? round($latestBp->avg('sistol')) : null,
            'avg_diastol' => $bpCount > 0 ? round($latestBp->avg('diastol')) : null,
            'controlled_pct' => $bpCount > 0 ? round(($controlled / $bpCount) * 100) : null,
            'eso_pending' => $esoPending,
        ];
    }

    private function buildPoliteWaMessage(User $patient, string $statusKey, string $stageLabel, int $esoPending, string $nextPeriodeLabel): string
    {
        $nama = $patient->name;
        $pkm = $patient->puskesmasName();

        if ($esoPending > 0) {
            return "Selamat pagi/siang Bapak/Ibu {$nama}, kami dari Tim Apoteker Klik Farmasi ({$pkm}). Kami menerima catatan keluhan setelah minum obat. Bagaimana kondisi Bapak/Ibu saat ini? Silakan balas pesan ini agar dapat kami bantu tindak lanjuti. Terima kasih.";
        }

        if ($statusKey === 'kontrol') {
            return "Selamat pagi/siang Bapak/Ibu {$nama}, pengingat dari Klik Farmasi ({$pkm}) untuk mencatat tekanan darah {$nextPeriodeLabel} pada menu Cek Bulanan. Terima kasih.";
        }

        if ($statusKey === 'belum_mulai') {
            return "Selamat pagi/siang Bapak/Ibu {$nama}, pengingat dari Klik Farmasi ({$pkm}) untuk mengisi Data Awal dan memulai Kelas Hipertensi Bulan 1. Terima kasih.";
        }

        if ($statusKey === 'dalam_proses') {
            return "Selamat pagi/siang Bapak/Ibu {$nama}, pengingat dari Klik Farmasi ({$pkm}) untuk melanjutkan materi Kelas Hipertensi {$stageLabel} dan mencatat tekanan darah bulan ini. Terima kasih.";
        }

        return "Selamat pagi/siang Bapak/Ibu {$nama}, pengingat dari Klik Farmasi ({$pkm}) untuk mengisi Cek Bulanan {$nextPeriodeLabel} agar perkembangan tekanan darah tetap terpantau. Terima kasih.";
    }

    private function rctCode(?string $rct): int
    {
        return match ($rct) {
            'intervensi' => 1,
            'kontrol' => 2,
            default => 0,
        };
    }

    private function genderCode(?string $jk): string|int
    {
        return match ($jk) {
            'Laki-laki' => 1,
            'Perempuan' => 2,
            default => '',
        };
    }

    private function periodeNumber(string $periode): int
    {
        if ($periode === 'baseline') {
            return 0;
        }
        return (int) str_replace('bulan_', '', $periode);
    }

    private function bpCategoryCode(int $sistol, int $diastol): int
    {
        if ($sistol >= 140 || $diastol >= 90) {
            return 4; // Hipertensi Stage 2
        }
        if ($sistol >= 130 || $diastol >= 80) {
            return 3; // Hipertensi Stage 1
        }
        if ($sistol >= 120 && $diastol < 80) {
            return 2; // Pre-Hipertensi
        }
        return 1; // Normal
    }

    private function herbalCode(?string $status): int
    {
        return match ($status) {
            'ya' => 1,
            'tidak_yakin' => 2,
            default => 0,
        };
    }

    private function esoCode(?string $status): int
    {
        return match ($status) {
            'ada' => 1,
            'tidak_yakin' => 2,
            default => 0,
        };
    }
}
