<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\DemoAizan13BulanSeeder;
use Illuminate\Console\Command;

class DemoAizanCommand extends Command
{
    protected $signature = 'demo:aizan {action=seed : seed untuk isi 13 bulan dummy, clear untuk hapus bersih}';
    protected $description = 'Isi atau hapus bersih data dummy 13 bulan untuk akun aizansyalim25@gmail.com';

    public function handle(): int
    {
        $action = strtolower((string) $this->argument('action'));
        $user = User::where('email', DemoAizan13BulanSeeder::TARGET_EMAIL)->first();

        if (!$user) {
            $this->error('Akun ' . DemoAizan13BulanSeeder::TARGET_EMAIL . ' tidak ditemukan.');
            return self::FAILURE;
        }

        if ($action === 'clear') {
            DemoAizan13BulanSeeder::clearForUser($user);
            $this->info('✓ Seluruh data dummy untuk ' . $user->email . ' berhasil dihapus bersih.');
            return self::SUCCESS;
        }

        if ($action === 'seed') {
            $seeder = new DemoAizan13BulanSeeder();
            $seeder->setCommand($this);
            $seeder->run();
            return self::SUCCESS;
        }

        $this->error('Aksi tidak dikenali. Gunakan: php artisan demo:aizan seed atau php artisan demo:aizan clear');
        return self::FAILURE;
    }
}
