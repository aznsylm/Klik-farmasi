<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Perluas catatan_tekanan_darah dengan lokasi_ukur, periode, dan sumber fleksibel
        Schema::table('catatan_tekanan_darah', function (Blueprint $table) {
            if (!Schema::hasColumn('catatan_tekanan_darah', 'lokasi_ukur')) {
                $table->string('lokasi_ukur', 80)->nullable()->after('diastol');
            }
            if (!Schema::hasColumn('catatan_tekanan_darah', 'periode')) {
                $table->string('periode', 50)->nullable()->after('lokasi_ukur');
            }
        });
        DB::statement("ALTER TABLE catatan_tekanan_darah MODIFY COLUMN sumber VARCHAR(50) DEFAULT 'input_harian'");

        // 2. Kurikulum Bulan (Bulan 1–6)
        if (!Schema::hasTable('kelas_months')) {
            Schema::create('kelas_months', function (Blueprint $table) {
                $table->id();
                $table->unsignedTinyInteger('month_number')->unique();
                $table->string('label', 40);
                $table->string('title', 150);
                $table->string('cadence', 40)->default('2 Periode');
                $table->json('quiz_questions')->nullable();
                $table->timestamps();
            });
        }

        // 3. Kurikulum Minggu / Periode (14 Periode)
        if (!Schema::hasTable('kelas_weeks')) {
            Schema::create('kelas_weeks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kelas_month_id')->constrained('kelas_months')->onDelete('cascade');
                $table->string('week_code', 20)->unique();
                $table->unsignedTinyInteger('urutan')->default(1);
                $table->string('label', 50);
                $table->string('title', 200);
                $table->boolean('is_warmup')->default(false);
                $table->json('schedule')->nullable();
                $table->json('posters')->nullable();
                $table->json('article')->nullable();
                $table->json('qna')->nullable();
                $table->json('video')->nullable();
                $table->timestamps();
            });
        }

        // 4. Progres Langkah Materi per Peserta
        if (!Schema::hasTable('kelas_progress')) {
            Schema::create('kelas_progress', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('kelas_week_id')->constrained('kelas_weeks')->onDelete('cascade');
                $table->string('step_key', 20); // poster, article, qna, video
                $table->string('qna_choice', 20)->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'kelas_week_id', 'step_key'], 'kelas_progress_user_week_step_unique');
            });
        }

        // 5. Kelulusan Kuis Pindah Bulan per Peserta
        if (!Schema::hasTable('kelas_month_completions')) {
            Schema::create('kelas_month_completions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('kelas_month_id')->constrained('kelas_months')->onDelete('cascade');
                $table->unsignedTinyInteger('score')->default(0);
                $table->string('bp_summary', 40)->nullable();
                $table->string('eso_summary', 120)->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'kelas_month_id'], 'kelas_month_completions_user_month_unique');
            });
        }

        // 6. Monitoring Efek Samping Obat (ESO) & Herbal
        if (!Schema::hasTable('eso_records')) {
            Schema::create('eso_records', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('periode', 50);
                $table->date('recorded_date');
                $table->boolean('has_complaint')->default(false);
                $table->json('symptoms')->nullable();
                $table->string('other_complaint', 255)->nullable();
                $table->boolean('uses_herbal')->default(false);
                $table->timestamps();

                $table->index(['user_id', 'recorded_date']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('eso_records');
        Schema::dropIfExists('kelas_month_completions');
        Schema::dropIfExists('kelas_progress');
        Schema::dropIfExists('kelas_weeks');
        Schema::dropIfExists('kelas_months');

        Schema::table('catatan_tekanan_darah', function (Blueprint $table) {
            if (Schema::hasColumn('catatan_tekanan_darah', 'periode')) {
                $table->dropColumn('periode');
            }
            if (Schema::hasColumn('catatan_tekanan_darah', 'lokasi_ukur')) {
                $table->dropColumn('lokasi_ukur');
            }
        });
    }
};
