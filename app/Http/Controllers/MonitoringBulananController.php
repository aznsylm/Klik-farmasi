<?php

namespace App\Http\Controllers;

use App\Models\CatatanTekananDarah;
use App\Models\MonitoringBulanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MonitoringBulananController extends Controller
{
    public const ESO_SYMPTOMS = [
        'Pusing / kliyengan saat berdiri',
        'Batuk kering terus-menerus',
        'Kaki bengkak',
        'Mual / nyeri ulu hati',
        'Lemas berlebih',
    ];

    /**
     * 1 Formulir Monitoring Berulang (Baseline & Akhir Bulan 1 s/d Bulan 12).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $periodes = MonitoringBulanan::PERIODES;
        $recordsByPeriode = MonitoringBulanan::where('user_id', $user->id)
            ->get()
            ->keyBy('periode');

        $selectedPeriode = $request->query('periode');
        if (!$selectedPeriode || !array_key_exists($selectedPeriode, $periodes)) {
            // Default: baseline jika belum diisi, atau periode pertama yang belum diisi
            $selectedPeriode = 'baseline';
            foreach (array_keys($periodes) as $key) {
                if (!$recordsByPeriode->has($key)) {
                    $selectedPeriode = $key;
                    break;
                }
            }
        }

        $currentRecord = $recordsByPeriode->get($selectedPeriode);
        $hasBaseline = $recordsByPeriode->has('baseline');

        // Auto-prefill TD terakhir HANYA jika berusia <= 14 hari (agar data lama tidak terisi ulang di bulan baru)
        $prefillBp = null;
        $prefillObat = '';
        if (!$currentRecord) {
            $recentBp = CatatanTekananDarah::where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first();
            if ($recentBp && $recentBp->created_at && $recentBp->created_at->greaterThanOrEqualTo(Carbon::now('Asia/Jakarta')->subDays(14))) {
                $prefillBp = $recentBp;
            }

            $latestPengingat = $user->pengingatObat()->with('detailObat')->latest()->first();
            if ($latestPengingat) {
                $activeItems = $latestPengingat->detailObat
                    ->where('status_obat', 'aktif')
                    ->map(function ($d) {
                        $nama = trim(implode(' + ', array_filter([$d->nama_obat, $d->suplemen])));
                        $detail = trim(implode(', ', array_filter([$d->jumlah_obat, $d->waktu_minum ? substr($d->waktu_minum, 0, 5) : null])));
                        return $nama !== '' ? ($detail !== '' ? "{$nama} ({$detail})" : $nama) : null;
                    })
                    ->filter()
                    ->values()
                    ->all();
                $prefillObat = implode('; ', $activeItems);
            }
        }

        return view('pasien.monitoring', [
            'user' => $user,
            'periodes' => $periodes,
            'recordsByPeriode' => $recordsByPeriode,
            'selectedPeriode' => $selectedPeriode,
            'currentRecord' => $currentRecord,
            'hasBaseline' => $hasBaseline,
            'prefillBp' => $prefillBp,
            'prefillObat' => $prefillObat,
            'esoSymptoms' => self::ESO_SYMPTOMS,
        ]);
    }

    /**
     * Simpan / Perbarui data Monitoring Bulanan (Baseline atau Bulan 1–12).
     */
    public function store(Request $request)
    {
        $validPeriodes = implode(',', array_keys(MonitoringBulanan::PERIODES));

        $validated = $request->validate([
            'periode' => "required|in:{$validPeriodes}",
            'tanggal_pemeriksaan' => 'required|date|before_or_equal:today',
            'sumber_pengukuran' => 'required|in:mandiri,puskesmas,apotek',
            'sistol' => 'nullable|required_with:diastol|integer|min:60|max:260|gt:diastol',
            'diastol' => 'nullable|required_with:sistol|integer|min:40|max:160',
            'obat_digunakan' => 'nullable|string|max:1000',
            'perubahan_terapi' => 'nullable|string|max:1000',
            'herbal_status' => 'required|in:ya,tidak,tidak_yakin',
            'herbal_nama' => 'required_if:herbal_status,ya|nullable|string|max:200',
            'herbal_dosis' => 'nullable|string|max:150',
            'herbal_frekuensi' => 'nullable|string|max:150',
            'herbal_pengolahan' => 'nullable|string|max:200',
            'herbal_tujuan' => 'nullable|string|max:200',
            'eso_status' => 'required|in:ada,tidak_ada,tidak_yakin',
            'eso_symptoms' => 'nullable|array',
            'eso_symptoms.*' => 'string|max:120',
            'eso_other' => 'nullable|string|max:255',
            'eso_onset' => 'nullable|string|max:120',
            'eso_suspected_agent' => 'nullable|string|max:200',
        ], [
            'tanggal_pemeriksaan.required' => 'Tanggal pemeriksaan wajib diisi.',
            'tanggal_pemeriksaan.before_or_equal' => 'Tanggal pemeriksaan tidak boleh melebihi hari ini.',
            'sistol.gt' => 'Nilai Sistol (angka atas) harus lebih besar daripada Diastol (angka bawah).',
            'sistol.required_with' => 'Sistol wajib diisi jika Diastol diisi.',
            'diastol.required_with' => 'Diastol wajib diisi jika Sistol diisi.',
            'herbal_status.required' => 'Pilih status jamu/herbal.',
            'herbal_nama.required_if' => 'Tuliskan nama jamu/herbal yang diminum.',
            'eso_status.required' => 'Pilih status keluhan setelah minum obat.',
        ]);

        $user = Auth::user();

        $herbalDetail = null;
        if ($validated['herbal_status'] === 'ya') {
            $herbalDetail = [
                'nama' => trim((string) ($validated['herbal_nama'] ?? '')),
                'dosis' => trim((string) ($validated['herbal_dosis'] ?? '')),
                'frekuensi' => trim((string) ($validated['herbal_frekuensi'] ?? '')),
                'pengolahan' => trim((string) ($validated['herbal_pengolahan'] ?? '')),
                'tujuan' => trim((string) ($validated['herbal_tujuan'] ?? '')),
            ];
        }

        $isEsoAda = $validated['eso_status'] === 'ada';
        $cleanSymptoms = array_values(array_filter($validated['eso_symptoms'] ?? []));
        $cleanEsoOther = trim((string) ($validated['eso_other'] ?? ''));

        if ($isEsoAda && empty($cleanSymptoms) && $cleanEsoOther === '') {
            return back()
                ->withErrors(['eso_symptoms' => 'Pilih minimal satu keluhan atau tuliskan keluhan lain yang dirasakan.'])
                ->withInput();
        }

        $record = MonitoringBulanan::updateOrCreate(
            [
                'user_id' => $user->id,
                'periode' => $validated['periode'],
            ],
            [
                'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
                'tanggal_input' => now('Asia/Jakarta'),
                'sumber_pengukuran' => $validated['sumber_pengukuran'],
                'sistol' => $validated['sistol'] !== null ? (int) $validated['sistol'] : null,
                'diastol' => $validated['diastol'] !== null ? (int) $validated['diastol'] : null,
                'obat_digunakan' => $validated['obat_digunakan'] ?? null,
                'perubahan_terapi' => $validated['perubahan_terapi'] ?? null,
                'herbal_status' => $validated['herbal_status'],
                'herbal_detail' => $herbalDetail,
                'eso_status' => $validated['eso_status'],
                'eso_symptoms' => $isEsoAda ? $cleanSymptoms : null,
                'eso_other' => $isEsoAda ? ($cleanEsoOther ?: null) : null,
                'eso_onset' => $isEsoAda ? (trim((string) ($validated['eso_onset'] ?? '')) ?: null) : null,
                'eso_suspected_agent' => $isEsoAda ? (trim((string) ($validated['eso_suspected_agent'] ?? '')) ?: null) : null,
            ]
        );

        // Sinkronisasi ke catatan_tekanan_darah (termasuk hapus bila angka TD dikosongkan saat edit)
        $periodeLabel = $record->periodeLabel();
        $existingBp = CatatanTekananDarah::where('user_id', $user->id)
            ->where('periode', $periodeLabel)
            ->where('sumber', 'monitoring_bulanan')
            ->first();

        if ($record->sistol && $record->diastol) {
            $recordedAt = Carbon::parse($validated['tanggal_pemeriksaan'], 'Asia/Jakarta')->setTime(8, 0);

            if ($existingBp) {
                $existingBp->sistol = $record->sistol;
                $existingBp->diastol = $record->diastol;
                $existingBp->lokasi_ukur = $record->sumberLabel();
                $existingBp->created_at = $recordedAt;
                $existingBp->save();
            } else {
                $bp = new CatatanTekananDarah([
                    'user_id' => $user->id,
                    'pengingat_obat_id' => null,
                    'sistol' => $record->sistol,
                    'diastol' => $record->diastol,
                    'lokasi_ukur' => $record->sumberLabel(),
                    'periode' => $periodeLabel,
                    'sumber' => 'monitoring_bulanan',
                ]);
                $bp->created_at = $recordedAt;
                $bp->updated_at = now();
                $bp->save();
            }
        } elseif ($existingBp) {
            $existingBp->delete();
        }

        // Setelah isi Data Awal, arahkan otomatis ke Kelas Hipertensi bagi peserta yang belum lulus 6 bulan
        if ($validated['periode'] === 'baseline' && $user->canAccessKelas() && !$user->hasGraduatedKelas()) {
            return redirect()->route('pasien.kelas.index')
                ->with('success', 'Data Awal tersimpan. Selamat belajar!');
        }

        return redirect()->route('pasien.monitoring.index', ['periode' => $validated['periode']])
            ->with('success', 'Cek ' . $record->periodeLabel() . ' tersimpan.');
    }

    /**
     * Staff CRUD (Admin Puskesmas unit, Mahasiswa Peneliti, Super Admin): Tambah / Perbarui Data Bulanan Pasien + Audit Log.
     */
    public function staffStore(Request $request, $id)
    {
        $staff = Auth::user();
        $patientQuery = \App\Models\User::where('role', 'pasien');
        if (!$staff->hasCrossPuskesmasAccess()) {
            $patientQuery->where('puskesmas', $staff->puskesmas);
        }
        $patient = $patientQuery->findOrFail($id);

        $validated = $request->validate([
            'periode' => ['required', Rule::in(array_keys(MonitoringBulanan::PERIODES))],
            'tanggal_pemeriksaan' => ['required', 'date', 'before_or_equal:today'],
            'sumber_pengukuran' => ['required', Rule::in(array_keys(MonitoringBulanan::SUMBER))],
            'sistol' => ['nullable', 'required_with:diastol', 'integer', 'min:60', 'max:260', 'gt:diastol'],
            'diastol' => ['nullable', 'required_with:sistol', 'integer', 'min:40', 'max:160'],
            'obat_digunakan' => ['nullable', 'string', 'max:1000'],
            'perubahan_terapi' => ['nullable', 'string', 'max:1000'],
            'herbal_status' => ['required', Rule::in(['ya', 'tidak', 'tidak_yakin'])],
            'herbal_nama' => ['nullable', 'required_if:herbal_status,ya', 'string', 'max:200'],
            'eso_status' => ['required', Rule::in(['ada', 'tidak_ada', 'tidak_yakin'])],
            'eso_other' => ['nullable', 'string', 'max:255'],
            'tindak_lanjut_apoteker' => ['nullable', 'string', 'max:1500'],
        ], [
            'tanggal_pemeriksaan.required' => 'Tanggal pemeriksaan wajib diisi.',
            'tanggal_pemeriksaan.before_or_equal' => 'Tanggal pemeriksaan tidak boleh melebihi hari ini.',
            'sistol.required_with' => 'Tensi Atas (Sistol) wajib diisi jika Tensi Bawah (Diastol) diisi.',
            'diastol.required_with' => 'Tensi Bawah (Diastol) wajib diisi jika Tensi Atas (Sistol) diisi.',
            'sistol.gt' => 'Tensi Atas (Sistol) harus lebih besar dari Tensi Bawah (Diastol).',
            'herbal_nama.required_if' => 'Nama jamu/herbal wajib diisi jika status herbal Ya.',
        ]);

        $existing = MonitoringBulanan::where('user_id', $patient->id)
            ->where('periode', $validated['periode'])
            ->first();

        $before = $existing ? $existing->only(['sistol', 'diastol', 'herbal_status', 'eso_status', 'tindak_lanjut_apoteker']) : null;

        $herbalDetail = $validated['herbal_status'] === 'ya'
            ? array_merge(is_array($existing?->herbal_detail) ? $existing->herbal_detail : [], ['nama' => trim((string) ($validated['herbal_nama'] ?? ''))])
            : null;

        $tindakLanjut = trim((string) ($validated['tindak_lanjut_apoteker'] ?? ''));

        $record = MonitoringBulanan::updateOrCreate(
            ['user_id' => $patient->id, 'periode' => $validated['periode']],
            [
                'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
                'tanggal_input' => now('Asia/Jakarta'),
                'sumber_pengukuran' => $validated['sumber_pengukuran'],
                'sistol' => $validated['sistol'] !== null ? (int) $validated['sistol'] : null,
                'diastol' => $validated['diastol'] !== null ? (int) $validated['diastol'] : null,
                'obat_digunakan' => $validated['obat_digunakan'] ?? null,
                'perubahan_terapi' => $validated['perubahan_terapi'] ?? null,
                'herbal_status' => $validated['herbal_status'],
                'herbal_detail' => $herbalDetail,
                'eso_status' => $validated['eso_status'],
                'eso_other' => $validated['eso_status'] !== 'tidak_ada' ? (trim((string) ($validated['eso_other'] ?? '')) ?: null) : null,
                'tindak_lanjut_apoteker' => $tindakLanjut !== '' ? $tindakLanjut : ($existing?->tindak_lanjut_apoteker),
                'tindak_lanjut_by' => $tindakLanjut !== '' ? $staff->id : ($existing?->tindak_lanjut_by),
                'tindak_lanjut_at' => $tindakLanjut !== '' ? now('Asia/Jakarta') : ($existing?->tindak_lanjut_at),
            ]
        );

        // Sinkronisasi TD ke catatan_tekanan_darah
        if ($record->sistol && $record->diastol) {
            $periodeLabel = $record->periodeLabel();
            $existingBp = CatatanTekananDarah::where('user_id', $patient->id)
                ->where('periode', $periodeLabel)
                ->where('sumber', 'monitoring_bulanan')
                ->first();
            $recordedAt = Carbon::parse($validated['tanggal_pemeriksaan'], 'Asia/Jakarta')->setTime(8, 0);

            if ($existingBp) {
                $existingBp->sistol = $record->sistol;
                $existingBp->diastol = $record->diastol;
                $existingBp->lokasi_ukur = $record->sumberLabel();
                $existingBp->created_at = $recordedAt;
                $existingBp->save();
            } else {
                $bp = new CatatanTekananDarah([
                    'user_id' => $patient->id,
                    'pengingat_obat_id' => null,
                    'sistol' => $record->sistol,
                    'diastol' => $record->diastol,
                    'lokasi_ukur' => $record->sumberLabel(),
                    'periode' => $periodeLabel,
                    'sumber' => 'monitoring_bulanan',
                ]);
                $bp->created_at = $recordedAt;
                $bp->updated_at = now();
                $bp->save();
            }
        }

        \App\Models\ClinicalAuditLog::record(
            $patient->id,
            $existing ? 'staff_update_monitoring' : 'staff_create_monitoring',
            MonitoringBulanan::class,
            $record->id,
            ['before' => $before, 'after' => $record->only(['periode', 'sistol', 'diastol', 'herbal_status', 'eso_status'])]
        );

        return back()->with('success', 'Data Monitoring ' . $record->periodeLabel() . ' berhasil disimpan.');
    }

    /**
     * Staff CRUD: Hapus Data Bulanan Pasien (khusus Admin unit, Mahasiswa Peneliti, Super Admin) + Audit Log.
     */
    public function staffDestroy(MonitoringBulanan $monitoring)
    {
        $staff = Auth::user();
        $patient = $monitoring->user;
        if (!$patient || $patient->role !== 'pasien') {
            abort(404);
        }
        if (!$staff->hasCrossPuskesmasAccess() && $patient->puskesmas !== $staff->puskesmas) {
            abort(403, 'Anda tidak memiliki izin menghapus data pasien dari puskesmas lain.');
        }

        $periodeLabel = $monitoring->periodeLabel();
        $snapshot = $monitoring->only(['periode', 'tanggal_pemeriksaan', 'sistol', 'diastol', 'herbal_status', 'eso_status']);

        CatatanTekananDarah::where('user_id', $patient->id)
            ->where('periode', $periodeLabel)
            ->where('sumber', 'monitoring_bulanan')
            ->delete();

        $monId = $monitoring->id;
        $monitoring->delete();

        \App\Models\ClinicalAuditLog::record(
            $patient->id,
            'staff_delete_monitoring',
            MonitoringBulanan::class,
            $monId,
            ['deleted' => $snapshot]
        );

        return back()->with('success', 'Data Monitoring ' . $periodeLabel . ' berhasil dihapus.');
    }

    /**
     * Rapor Pemantauan Kesehatan 12 Bulan (Pasien sendiri).
     */
    public function rapor(Request $request)
    {
        return $this->renderRapor($request, Auth::user(), false);
    }

    /**
     * Rapor Pemantauan Kesehatan 12 Bulan Pasien untuk Admin Puskesmas, Mahasiswa Peneliti & Super Admin.
     */
    public function staffRapor(Request $request, $id)
    {
        $staff = Auth::user();
        $query = \App\Models\User::with('puskesmasUnit')->where('role', 'pasien');
        if (!$staff->hasCrossPuskesmasAccess()) {
            $query->where('puskesmas', $staff->puskesmas);
        }
        $patient = $query->findOrFail($id);

        return $this->renderRapor($request, $patient, true);
    }

    public function raporPdf(Request $request)
    {
        return $this->downloadRaporPdf($request, Auth::user());
    }

    public function staffRaporPdf(Request $request, $id)
    {
        $staff = Auth::user();
        $query = \App\Models\User::with('puskesmasUnit')->where('role', 'pasien');
        if (!$staff->hasCrossPuskesmasAccess()) {
            $query->where('puskesmas', $staff->puskesmas);
        }
        $patient = $query->findOrFail($id);

        return $this->downloadRaporPdf($request, $patient);
    }

    private function buildRaporData(Request $request, \App\Models\User $patient, bool $isStaffView): array
    {
        $rawFilter = (string) $request->query('filter', 'all');
        $filter = in_array($rawFilter, ['all', 'b1_6', 'b7_12'], true) ? $rawFilter : 'all';

        $allRecords = MonitoringBulanan::with('apoteker')
            ->where('user_id', $patient->id)
            ->orderBy('tanggal_pemeriksaan', 'asc')
            ->get()
            ->sortBy(fn(MonitoringBulanan $r) => $r->periodeOrder())
            ->values();

        $b1to6Keys = ['baseline', 'bulan_1', 'bulan_2', 'bulan_3', 'bulan_4', 'bulan_5', 'bulan_6'];
        $b7to12Keys = ['bulan_7', 'bulan_8', 'bulan_9', 'bulan_10', 'bulan_11', 'bulan_12'];

        $filteredRecords = match ($filter) {
            'b1_6' => $allRecords->whereIn('periode', $b1to6Keys)->values(),
            'b7_12' => $allRecords->whereIn('periode', $b7to12Keys)->values(),
            default => $allRecords,
        };

        $validDates = $filteredRecords->pluck('tanggal_pemeriksaan')->filter();
        $minDate = $validDates->min();
        $maxDate = $validDates->max();
        $dateStart = $minDate ? Carbon::parse($minDate)->format('d M Y') : null;
        $dateEnd = $maxDate ? Carbon::parse($maxDate)->format('d M Y') : null;
        $dateRange = ($dateStart && $dateEnd) ? ($dateStart === $dateEnd ? $dateStart : "{$dateStart} – {$dateEnd}") : 'Belum ada data';

        $kelasPassedCount = \App\Models\KelasMonthCompletion::where('user_id', $patient->id)
            ->where('passed', true)
            ->count();

        return [
            'user' => $patient,
            'isStaffView' => $isStaffView,
            'filter' => $filter,
            'records' => $filteredRecords,
            'allCount' => $allRecords->count(),
            'monthlyCount' => $allRecords->where('periode', '!=', 'baseline')->count(),
            'hasBaseline' => $allRecords->contains('periode', 'baseline'),
            'kelasPassedCount' => $kelasPassedCount,
            'dateRange' => $dateRange,
            'printedAt' => Carbon::now('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
        ];
    }

    private function renderRapor(Request $request, \App\Models\User $patient, bool $isStaffView)
    {
        return view('pasien.rapor', $this->buildRaporData($request, $patient, $isStaffView));
    }

    private function downloadRaporPdf(Request $request, \App\Models\User $patient)
    {
        $data = $this->buildRaporData($request, $patient, false);
        $publicPath = is_dir(public_path()) ? realpath(public_path()) : base_path();
        if ($publicPath) {
            config(['dompdf.public_path' => $publicPath]);
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('components.rapor-12-bulan-pdf', $data)
            ->setPaper('a4', 'landscape');

        $safeCode = preg_replace('/[^A-Za-z0-9_-]+/', '_', (string) ($patient->kode_peserta ?: $patient->id));
        return $pdf->download("Rapor_12_Bulan_{$safeCode}.pdf");
    }
}
