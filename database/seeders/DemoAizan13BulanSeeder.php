<?php

namespace Database\Seeders;

use App\Models\CatatanTekananDarah;
use App\Models\DetailObatPengingat;
use App\Models\EsoRecord;
use App\Models\KelasMonth;
use App\Models\KelasMonthCompletion;
use App\Models\KelasProgress;
use App\Models\MonitoringBulanan;
use App\Models\PengingatObat;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoAizan13BulanSeeder extends Seeder
{
    public const TARGET_EMAIL = 'aizansyalim25@gmail.com';

    public function run(): void
    {
        $user = User::where('email', self::TARGET_EMAIL)->first();
        if (!$user) {
            $this->command?->error('User ' . self::TARGET_EMAIL . ' tidak ditemukan di database.');
            return;
        }

        // Bersihkan data lama pasien ini terlebih dahulu agar idempoten
        self::clearForUser($user);

        // Set sebagai responden Intervensi agar bisa uji progres kelas penuh + rapor 12 bulan
        if (empty($user->kelompok_rct) || $user->kelompok_rct === 'umum') {
            $user->update(['kelompok_rct' => 'intervensi']);
        }

        $apoteker = User::whereIn('role', ['admin', 'superadmin'])->first();

        // 1. Pengingat Obat (2 obat hipertensi aktif)
        $pengingat = PengingatObat::create([
            'user_id' => $user->id,
            'tekanan_darah' => '156/96',
            'tanggal_mulai' => now()->subMonths(13)->toDateString(),
            'status' => 'aktif',
            'created_at' => now()->subMonths(13),
            'updated_at' => now(),
        ]);

        DetailObatPengingat::create([
            'pengingat_obat_id' => $pengingat->id,
            'nama_obat' => 'Amlodipin 5 mg',
            'jumlah_obat' => '1 tablet',
            'waktu_minum' => '07:00',
            'status_obat' => 'aktif',
        ]);
        DetailObatPengingat::create([
            'pengingat_obat_id' => $pengingat->id,
            'nama_obat' => 'Captopril 12,5 mg',
            'jumlah_obat' => '1 tablet',
            'waktu_minum' => '19:00',
            'status_obat' => 'aktif',
        ]);

        // 2. Monitoring Bulanan 13 Periode (Data Awal + Bulan 1 s/d Bulan 12) dengan tren tensi membaik
        $monthlySeries = [
            'baseline' => ['s' => 156, 'd' => 96, 'sumber' => 'puskesmas', 'herbal' => 'tidak', 'eso' => 'tidak_ada'],
            'bulan_1'  => ['s' => 150, 'd' => 92, 'sumber' => 'mandiri',   'herbal' => 'tidak', 'eso' => 'ada', 'sym' => ['Batuk kering terus-menerus'], 'other' => 'Batuk ringan di malam hari', 'onset' => '5 hari setelah minum obat', 'agent' => 'Captopril 12,5 mg', 'tl' => 'Evaluasi batuk kering terkait ACE-i. Dianjurkan minum air hangat & kontrol ke dokter puskesmas jika menetap >2 minggu.'],
            'bulan_2'  => ['s' => 146, 'd' => 90, 'sumber' => 'mandiri',   'herbal' => 'ya', 'h_nama' => 'Rebusan daun salam', 'eso' => 'tidak_ada'],
            'bulan_3'  => ['s' => 142, 'd' => 88, 'sumber' => 'puskesmas', 'herbal' => 'ya', 'h_nama' => 'Air seledri', 'eso' => 'tidak_ada'],
            'bulan_4'  => ['s' => 138, 'd' => 86, 'sumber' => 'mandiri',   'herbal' => 'tidak', 'eso' => 'tidak_ada'],
            'bulan_5'  => ['s' => 136, 'd' => 85, 'sumber' => 'mandiri',   'herbal' => 'tidak', 'eso' => 'ada', 'sym' => ['Pusing / kliyengan saat berdiri'], 'other' => 'Terasa pusing saat bangun pagi', 'onset' => '2 hari terakhir', 'agent' => 'Amlodipin 5 mg', 'tl' => 'Edukasi bangun tidur secara bertahap (duduk dulu 1-2 menit) dan pantau tensi pagi hari.'],
            'bulan_6'  => ['s' => 134, 'd' => 84, 'sumber' => 'puskesmas', 'herbal' => 'tidak', 'eso' => 'tidak_ada'],
            'bulan_7'  => ['s' => 132, 'd' => 82, 'sumber' => 'mandiri',   'herbal' => 'tidak', 'eso' => 'tidak_ada'],
            'bulan_8'  => ['s' => 130, 'd' => 82, 'sumber' => 'mandiri',   'herbal' => 'tidak', 'eso' => 'tidak_ada'],
            'bulan_9'  => ['s' => 129, 'd' => 80, 'sumber' => 'puskesmas', 'herbal' => 'tidak', 'eso' => 'tidak_ada'],
            'bulan_10' => ['s' => 128, 'd' => 80, 'sumber' => 'mandiri',   'herbal' => 'tidak', 'eso' => 'tidak_ada'],
            'bulan_11' => ['s' => 126, 'd' => 79, 'sumber' => 'mandiri',   'herbal' => 'tidak', 'eso' => 'tidak_ada'],
            'bulan_12' => ['s' => 124, 'd' => 78, 'sumber' => 'puskesmas', 'herbal' => 'tidak', 'eso' => 'tidak_ada'],
        ];

        $idx = 0;
        foreach ($monthlySeries as $periode => $row) {
            $monthsAgo = 12 - $idx;
            $examDate = Carbon::now('Asia/Jakarta')->subMonths($monthsAgo)->startOfDay();
            $inputAt = $monthsAgo === 0 ? Carbon::now('Asia/Jakarta')->subHours(2) : $examDate->copy()->setTime(9, 15);

            MonitoringBulanan::create([
                'user_id' => $user->id,
                'periode' => $periode,
                'tanggal_pemeriksaan' => $examDate->toDateString(),
                'tanggal_input' => $inputAt,
                'sumber_pengukuran' => $row['sumber'],
                'sistol' => $row['s'],
                'diastol' => $row['d'],
                'obat_digunakan' => 'Amlodipin 5 mg (pagi), Captopril 12,5 mg (malam)',
                'perubahan_terapi' => $periode === 'bulan_6' ? 'Dosis stabil, tetap dilanjutkan' : null,
                'herbal_status' => $row['herbal'],
                'herbal_detail' => $row['herbal'] === 'ya' ? [
                    'nama' => $row['h_nama'],
                    'dosis' => '1 gelas',
                    'frekuensi' => '2x seminggu',
                    'pengolahan' => 'Direbus 15 menit',
                    'tujuan' => 'Membantu jaga tensi',
                ] : null,
                'eso_status' => $row['eso'],
                'eso_symptoms' => $row['sym'] ?? null,
                'eso_other' => $row['other'] ?? null,
                'eso_onset' => $row['onset'] ?? null,
                'eso_suspected_agent' => $row['agent'] ?? null,
                'tindak_lanjut_apoteker' => $row['tl'] ?? null,
                'tindak_lanjut_by' => !empty($row['tl']) ? $apoteker?->id : null,
                'tindak_lanjut_at' => !empty($row['tl']) ? $inputAt->copy()->addHours(4) : null,
            ]);

            // 3. Catatan Tekanan Darah berkala (±8-9 catatan/bulan = ~110 catatan dalam 13 bulan)
            for ($k = 0; $k < 8; $k++) {
                $bpDate = $examDate->copy()->addDays($k * 3);
                if ($bpDate->gt(now('Asia/Jakarta'))) {
                    break;
                }
                $jitterS = (($k % 3) - 1) * 2;
                $jitterD = (($k % 2) === 0) ? 1 : -1;
                $bp = new CatatanTekananDarah([
                    'user_id' => $user->id,
                    'pengingat_obat_id' => $pengingat->id,
                    'sistol' => max(110, $row['s'] + $jitterS),
                    'diastol' => max(70, $row['d'] + $jitterD),
                    'lokasi_ukur' => $row['sumber'] === 'faskes' ? 'Puskesmas/Klinik' : 'Mandiri di Rumah',
                    'periode' => MonitoringBulanan::PERIODES[$periode] ?? $periode,
                    'sumber' => $k === 0 ? 'monitoring_bulanan' : 'mandiri',
                ]);
                $bp->created_at = $bpDate->setTime(8, 0);
                $bp->updated_at = $monthsAgo === 0 && $k === 0 ? now() : $bpDate->setTime(8, 0);
                $bp->save();
            }

            $idx++;
        }

        // 4. Lulus Penuh 6 Bulan Kelas Hipertensi (semua langkah + evaluasi pindah bulan)
        $months = KelasMonth::where('status', 'published')
            ->with(['weeks' => fn($q) => $q->where('status', 'published')->orderBy('urutan')])
            ->orderBy('month_number')
            ->get();

        foreach ($months as $m) {
            $mDate = Carbon::now('Asia/Jakarta')->subMonths(max(1, 13 - $m->month_number));
            foreach ($m->weeks as $w) {
                foreach ($w->requiredSteps() as $st) {
                    KelasProgress::create([
                        'user_id' => $user->id,
                        'kelas_week_id' => $w->id,
                        'step_key' => $st,
                        'qna_choice' => $st === 'qna' ? ($w->qna['correct'] ?? 'MITOS') : null,
                        'completed_at' => $mDate->copy()->addDays($w->urutan * 5),
                    ]);
                }
            }

            $score = min(100, 75 + ($m->month_number * 4));
            $bpRow = $monthlySeries['bulan_' . $m->month_number] ?? ['s' => 132, 'd' => 82, 'eso' => 'tidak_ada'];

            KelasMonthCompletion::create([
                'user_id' => $user->id,
                'kelas_month_id' => $m->id,
                'score' => $score,
                'first_attempt_score' => max(70, $score - 5),
                'attempt_count' => 1,
                'passed' => true,
                'answers' => [],
                'bp_summary' => $bpRow['s'] . '/' . $bpRow['d'] . ' mmHg',
                'eso_summary' => $bpRow['eso'] === 'ada' ? 'Ada Keluhan' : 'Tidak Ada Keluhan',
                'completed_at' => $mDate->copy()->addDays(25),
            ]);
        }

        $this->command?->info('✓ Data dummy 13 bulan untuk ' . self::TARGET_EMAIL . ' berhasil dibuat!');
    }

    public static function clearForUser(User $user): void
    {
        MonitoringBulanan::where('user_id', $user->id)->delete();
        CatatanTekananDarah::where('user_id', $user->id)->delete();
        KelasProgress::where('user_id', $user->id)->delete();
        KelasMonthCompletion::where('user_id', $user->id)->delete();
        EsoRecord::where('user_id', $user->id)->delete();
        $pengingatIds = PengingatObat::where('user_id', $user->id)->pluck('id');
        if ($pengingatIds->isNotEmpty()) {
            DetailObatPengingat::whereIn('pengingat_obat_id', $pengingatIds)->delete();
            PengingatObat::whereIn('id', $pengingatIds)->delete();
        }
    }
}
