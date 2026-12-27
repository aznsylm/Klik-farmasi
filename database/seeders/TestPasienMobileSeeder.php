<?php

namespace Database\Seeders;

use App\Models\MonitoringBulanan;
use App\Models\Puskesmas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestPasienMobileSeeder extends Seeder
{
    public function run(): void
    {
        $kalasan = Puskesmas::where('slug', 'kalasan')->first();

        $accounts = [
            [
                'email' => 'test.intervensi@klikfarmasi.local',
                'name' => 'Pasien Uji Intervensi',
                'nomor_hp' => '6289900001001',
                'jenis_kelamin' => 'Laki-laki',
                'usia' => 54,
                'kelompok_rct' => 'intervensi',
                'kode_peserta' => 'KF-T001',
                'with_baseline' => true,
            ],
            [
                'email' => 'test.kontrol@klikfarmasi.local',
                'name' => 'Pasien Uji Kontrol',
                'nomor_hp' => '6289900001002',
                'jenis_kelamin' => 'Perempuan',
                'usia' => 51,
                'kelompok_rct' => 'kontrol',
                'kode_peserta' => 'KF-T002',
                'with_baseline' => true,
            ],
            [
                'email' => 'test.umum@klikfarmasi.local',
                'name' => 'Pasien Uji Umum',
                'nomor_hp' => '6289900001003',
                'jenis_kelamin' => 'Perempuan',
                'usia' => 45,
                'kelompok_rct' => 'umum',
                'kode_peserta' => 'KF-T003',
                'with_baseline' => false,
            ],
        ];

        foreach ($accounts as $acc) {
            $user = User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'nomor_hp' => $acc['nomor_hp'],
                    'password' => Hash::make('password123'),
                    'role' => 'pasien',
                    'puskesmas' => $kalasan?->slug ?? 'kalasan',
                    'puskesmas_id' => $kalasan?->id,
                    'jenis_kelamin' => $acc['jenis_kelamin'],
                    'usia' => $acc['usia'],
                    'kelompok_rct' => $acc['kelompok_rct'],
                    'kode_peserta' => $acc['kode_peserta'],
                ]
            );

            if ($acc['with_baseline']) {
                MonitoringBulanan::updateOrCreate(
                    ['user_id' => $user->id, 'periode' => 'baseline'],
                    [
                        'tanggal_pemeriksaan' => now('Asia/Jakarta')->toDateString(),
                        'tanggal_input' => now('Asia/Jakarta'),
                        'sumber_pengukuran' => 'puskesmas',
                        'sistol' => 144,
                        'diastol' => 90,
                        'obat_digunakan' => 'Amlodipin 5 mg (pagi)',
                        'herbal_status' => 'tidak',
                        'eso_status' => 'tidak_ada',
                    ]
                );
            }
        }

        $this->command?->info('✓ 3 akun pasien testing mobile (Intervensi, Kontrol, Umum) berhasil dibuat!');
    }
}
