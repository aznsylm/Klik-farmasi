<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('puskesmas')) {
            Schema::create('puskesmas', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('slug', 80)->unique();
                $table->enum('mode_pengingat', ['obat', 'suplemen', 'keduanya'])->default('obat');
                $table->text('alamat')->nullable();
                $table->string('nomor_wa_konsultasi', 25)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // Seed data awal puskesmas agar 100% kompatibel dengan data lama
        $now = now();
        $defaults = [
            [
                'name' => 'Puskesmas Kalasan',
                'slug' => 'kalasan',
                'mode_pengingat' => 'obat',
                'alamat' => 'Kecamatan Kalasan, Kabupaten Sleman, DIY',
                'nomor_wa_konsultasi' => '6285280909235',
                'is_active' => true,
            ],
            [
                'name' => 'Puskesmas Godean 2',
                'slug' => 'godean_2',
                'mode_pengingat' => 'suplemen',
                'alamat' => 'Kecamatan Godean, Kabupaten Sleman, DIY',
                'nomor_wa_konsultasi' => '6285280909235',
                'is_active' => true,
            ],
            [
                'name' => 'Puskesmas Umbulharjo',
                'slug' => 'umbulharjo',
                'mode_pengingat' => 'obat',
                'alamat' => 'Kecamatan Umbulharjo, Kota Yogyakarta, DIY',
                'nomor_wa_konsultasi' => '6285280909235',
                'is_active' => true,
            ],
            [
                'name' => 'Umum / Mandiri',
                'slug' => 'umum',
                'mode_pengingat' => 'obat',
                'alamat' => 'Peserta Umum / Non-Puskesmas Mitra',
                'nomor_wa_konsultasi' => '6285280909235',
                'is_active' => true,
            ],
        ];

        foreach ($defaults as $item) {
            DB::table('puskesmas')->updateOrInsert(
                ['slug' => $item['slug']],
                array_merge($item, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // Tambahkan puskesmas_id pada users
        if (!Schema::hasColumn('users', 'puskesmas_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('puskesmas_id')
                    ->nullable()
                    ->after('puskesmas')
                    ->constrained('puskesmas')
                    ->nullOnDelete();
            });
        }

        // Backfill puskesmas_id dari kolom lama users.puskesmas
        $slugToId = DB::table('puskesmas')->pluck('id', 'slug');
        foreach ($slugToId as $slug => $id) {
            DB::table('users')
                ->where('puskesmas', $slug)
                ->whereNull('puskesmas_id')
                ->update(['puskesmas_id' => $id]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'puskesmas_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('puskesmas_id');
            });
        }

        Schema::dropIfExists('puskesmas');
    }
};
