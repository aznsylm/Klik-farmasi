<?php

namespace App\Http\Controllers;

use App\Models\CatatanTekananDarah;
use App\Models\KelasMonth;
use App\Models\KelasMonthCompletion;
use App\Models\KelasProgress;
use App\Models\MonitoringBulanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PasienDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $kelompok = $user->kelompok_rct ?? 'umum';
        $isIntervensi = $kelompok === 'intervensi';
        $isKontrol = $kelompok === 'kontrol';
        $isUmum = !$isIntervensi && !$isKontrol;

        $latestPengingat = $user->pengingatObat()->with('detailObat')->latest()->first();
        $activeObatCount = $latestPengingat
            ? $latestPengingat->detailObat->where('status_obat', 'aktif')->count()
            : 0;

        $clinicalAlert = $user->clinicalStatusAlert('pasien');
        $latestTekananDarah = CatatanTekananDarah::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        $monitoringMonthlyCount = MonitoringBulanan::where('user_id', $user->id)
            ->where('periode', '!=', 'baseline')
            ->count();
        $hasBaselineData = $user->hasBaselineMonitoring();
        $nextMonKey = $user->nextPendingMonitoringPeriode();
        $nextMonLabel = $nextMonKey ? (MonitoringBulanan::PERIODES[$nextMonKey] ?? $nextMonKey) : null;

        $latestTindakLanjut = MonitoringBulanan::where('user_id', $user->id)
            ->whereNotNull('tindak_lanjut_apoteker')
            ->where('tindak_lanjut_apoteker', '!=', '')
            ->orderByDesc('tindak_lanjut_at')
            ->first();

        $totalMonths = 6;
        $kelasPassedCount = 0;
        $hasGraduated = false;
        $activeMonthLabel = 'Bulan 1';
        $activeMonthTitle = '';
        $activeWeekLabel = null;
        $activeWeekTitle = null;

        if ($user->canAccessKelas()) {
            $publishedMonths = KelasMonth::where('status', 'published')
                ->with(['weeks' => fn($q) => $q->where('status', 'published')->orderBy('urutan')])
                ->orderBy('month_number')
                ->get();
            $totalMonths = $publishedMonths->count() ?: 6;

            $passedMonthIds = KelasMonthCompletion::where('user_id', $user->id)
                ->where('passed', true)
                ->pluck('kelas_month_id')
                ->all();
            $kelasPassedCount = count($passedMonthIds);
            $hasGraduated = $kelasPassedCount >= $totalMonths;

            if (!$hasGraduated && $publishedMonths->isNotEmpty()) {
                $activeMonth = $publishedMonths->first(fn($m) => !in_array($m->id, $passedMonthIds, true))
                    ?? $publishedMonths->first();
                $activeMonthLabel = $activeMonth->label;
                $activeMonthTitle = $activeMonth->title;

                $doneSteps = KelasProgress::where('user_id', $user->id)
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

        return view('pasien.dashboard', compact(
            'user',
            'latestPengingat',
            'activeObatCount',
            'isIntervensi',
            'isKontrol',
            'isUmum',
            'clinicalAlert',
            'latestTekananDarah',
            'monitoringMonthlyCount',
            'hasBaselineData',
            'nextMonKey',
            'nextMonLabel',
            'latestTindakLanjut',
            'totalMonths',
            'kelasPassedCount',
            'hasGraduated',
            'activeMonthLabel',
            'activeMonthTitle',
            'activeWeekLabel',
            'activeWeekTitle',
            'kelasPct',
            'monPct'
        ));
    }

    public function obat()
    {
        $user = Auth::user();
        $latestPengingat = $user->pengingatObat()->with('detailObat')->latest()->first();

        return view('pasien.obat', compact('latestPengingat'));
    }

    /**
     * Pasien hanya diperbolehkan memperbarui Nomor WhatsApp secara mandiri
     * (Nama, Usia, Puskesmas, dan Kelompok RCT dikunci demi konsistensi data riset).
     */
    public function updateWhatsapp(Request $request)
    {
        $user = Auth::user();

        $rawPhone = preg_replace('/[^0-9]/', '', (string) $request->input('nomor_hp'));
        $rawPhone = preg_replace('/^(62|0)/', '', $rawPhone);
        $normalizedPhone = $rawPhone !== '' ? '62' . $rawPhone : '';
        $request->merge(['nomor_hp' => $normalizedPhone]);

        $validated = $request->validate([
            'nomor_hp' => ['required', 'regex:/^62[0-9]{8,13}$/', 'unique:users,nomor_hp,' . $user->id],
        ], [
            'nomor_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor_hp.regex' => 'Format nomor WhatsApp tidak valid (contoh: 081234567890).',
            'nomor_hp.unique' => 'Nomor WhatsApp sudah digunakan oleh akun lain.',
        ]);

        $user->update(['nomor_hp' => $validated['nomor_hp']]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Nomor WhatsApp berhasil diperbarui.',
                'nomor_hp' => '+' . $validated['nomor_hp'],
            ]);
        }

        return back()->with('success', 'Nomor WhatsApp berhasil diperbarui.');
    }
}
