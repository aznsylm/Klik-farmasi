<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'google_id')) {
                $table->string('google_id')->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'profile_completed_at')) {
                $table->timestamp('profile_completed_at')->nullable()->after('puskesmas_id');
            }
        });

        // Jadikan field profil & password nullable agar user baru dari Google OAuth bisa langsung terbuat
        DB::statement("ALTER TABLE users MODIFY COLUMN password VARCHAR(255) NULL");
        DB::statement("ALTER TABLE users MODIFY COLUMN nomor_hp VARCHAR(255) NULL");
        DB::statement("ALTER TABLE users MODIFY COLUMN jenis_kelamin VARCHAR(50) NULL");
        DB::statement("ALTER TABLE users MODIFY COLUMN usia INT NULL");
        DB::statement("ALTER TABLE users MODIFY COLUMN puskesmas VARCHAR(100) NULL");

        // Tandai akun lama yang datanya sudah lengkap (dan semua admin/superadmin) sebagai selesai onboarding
        DB::table('users')
            ->whereNull('profile_completed_at')
            ->where(function ($q) {
                $q->whereIn('role', ['admin', 'superadmin'])
                  ->orWhere(function ($sub) {
                      $sub->whereNotNull('nomor_hp')
                          ->where('nomor_hp', '!=', '')
                          ->whereNotNull('jenis_kelamin')
                          ->whereNotNull('usia')
                          ->where(function ($p) {
                              $p->whereNotNull('puskesmas_id')
                                ->orWhereNotNull('puskesmas');
                          });
                  });
            })
            ->update(['profile_completed_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'profile_completed_at')) {
                $table->dropColumn('profile_completed_at');
            }
            if (Schema::hasColumn('users', 'avatar')) {
                $table->dropColumn('avatar');
            }
            if (Schema::hasColumn('users', 'google_id')) {
                $table->dropUnique(['google_id']);
                $table->dropColumn('google_id');
            }
        });
    }
};
