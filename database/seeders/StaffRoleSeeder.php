<?php

namespace Database\Seeders;

use App\Models\Puskesmas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffRoleSeeder extends Seeder
{
    public function run(): void
    {
        $puskesmasMap = Puskesmas::pluck('id', 'slug');

        $accounts = [
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@klikfarmasi.com',
                'nomor_hp' => '6281100000001',
                'role' => 'superadmin',
                'puskesmas' => null,
                'puskesmas_id' => null,
                'password' => 'password123',
            ],
            [
                'name' => 'Mahasiswa Peneliti Farmasi UAA',
                'email' => 'mahasiswa@klikfarmasi.com',
                'nomor_hp' => '6281100000002',
                'role' => 'mahasiswa',
                'puskesmas' => null,
                'puskesmas_id' => null,
                'password' => 'password123',
            ],
            [
                'name' => 'Admin Puskesmas Kalasan',
                'email' => 'admin.kalasan@klikfarmasi.com',
                'nomor_hp' => '6281100000003',
                'role' => 'admin',
                'puskesmas' => 'kalasan',
                'puskesmas_id' => $puskesmasMap['kalasan'] ?? null,
                'password' => 'password123',
            ],
            [
                'name' => 'Admin Puskesmas Godean II',
                'email' => 'admin.godean@klikfarmasi.com',
                'nomor_hp' => '6281100000004',
                'role' => 'admin',
                'puskesmas' => 'godean_2',
                'puskesmas_id' => $puskesmasMap['godean_2'] ?? null,
                'password' => 'password123',
            ],
            [
                'name' => 'Admin Puskesmas Umbulharjo',
                'email' => 'admin.umbulharjo@klikfarmasi.com',
                'nomor_hp' => '6281100000005',
                'role' => 'admin',
                'puskesmas' => 'umbulharjo',
                'puskesmas_id' => $puskesmasMap['umbulharjo'] ?? null,
                'password' => 'password123',
            ],
        ];

        foreach ($accounts as $acc) {
            User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'nomor_hp' => $acc['nomor_hp'],
                    'role' => $acc['role'],
                    'puskesmas' => $acc['puskesmas'],
                    'puskesmas_id' => $acc['puskesmas_id'],
                    'password' => Hash::make($acc['password']),
                    'email_verified_at' => now(),
                    'profile_completed_at' => now(),
                ]
            );
        }

        $this->command?->info('Akun dummy Super Admin, Mahasiswa Peneliti, dan Admin Puskesmas berhasil disiapkan.');
    }
}
