<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Perluas users: role VARCHAR (mendukung 'mahasiswa'), kode_peserta, dan kelompok_rct
        DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(30) NOT NULL DEFAULT 'pasien'");

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'kode_peserta')) {
                $table->string('kode_peserta', 30)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'kelompok_rct')) {
                $table->enum('kelompok_rct', ['umum', 'intervensi', 'kontrol'])->default('umum')->after('role');
            }
        });

        // Backfill kode_peserta unik untuk seluruh pasien yang sudah ada
        $existingPasien = DB::table('users')
            ->where('role', 'pasien')
            ->whereNull('kode_peserta')
            ->orderBy('id')
            ->get(['id']);

        foreach ($existingPasien as $p) {
            $code = 'KF-' . str_pad((string) $p->id, 4, '0', STR_PAD_LEFT);
            DB::table('users')->where('id', $p->id)->update(['kode_peserta' => $code]);
        }

        // 2. Perluas kelas_months (passing_score default 0, draft/published, versi)
        Schema::table('kelas_months', function (Blueprint $table) {
            if (!Schema::hasColumn('kelas_months', 'passing_score')) {
                $table->unsignedTinyInteger('passing_score')->default(0)->after('cadence');
            }
            if (!Schema::hasColumn('kelas_months', 'status')) {
                $table->enum('status', ['draft', 'published'])->default('published')->after('passing_score');
            }
            if (!Schema::hasColumn('kelas_months', 'version_label')) {
                $table->string('version_label', 30)->default('v1.0')->after('status');
            }
            if (!Schema::hasColumn('kelas_months', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('version_label');
            }
        });

        // 3. Perluas kelas_weeks (draft/published, versi)
        Schema::table('kelas_weeks', function (Blueprint $table) {
            if (!Schema::hasColumn('kelas_weeks', 'status')) {
                $table->enum('status', ['draft', 'published'])->default('published')->after('is_warmup');
            }
            if (!Schema::hasColumn('kelas_weeks', 'version_label')) {
                $table->string('version_label', 30)->default('v1.0')->after('status');
            }
            if (!Schema::hasColumn('kelas_weeks', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('version_label');
            }
        });

        // 4. Perluas kelas_month_completions (skor percobaan pertama, jumlah pengulangan, status lulus)
        Schema::table('kelas_month_completions', function (Blueprint $table) {
            if (!Schema::hasColumn('kelas_month_completions', 'first_attempt_score')) {
                $table->unsignedTinyInteger('first_attempt_score')->nullable()->after('score');
            }
            if (!Schema::hasColumn('kelas_month_completions', 'attempt_count')) {
                $table->unsignedSmallInteger('attempt_count')->default(1)->after('first_attempt_score');
            }
            if (!Schema::hasColumn('kelas_month_completions', 'passed')) {
                $table->boolean('passed')->default(true)->after('attempt_count');
            }
        });

        // 5. Tabel Monitoring Bulanan Terpadu (Baseline + Bulan 1 s/d Bulan 12)
        if (!Schema::hasTable('monitoring_bulanan')) {
            Schema::create('monitoring_bulanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('periode', 30); // baseline, bulan_1 .. bulan_12
                $table->date('tanggal_pemeriksaan');
                $table->timestamp('tanggal_input')->useCurrent();
                $table->enum('sumber_pengukuran', ['mandiri', 'puskesmas', 'apotek'])->default('mandiri');
                $table->unsignedSmallInteger('sistol')->nullable();
                $table->unsignedSmallInteger('diastol')->nullable();
                $table->text('obat_digunakan')->nullable();
                $table->text('perubahan_terapi')->nullable();
                $table->enum('herbal_status', ['ya', 'tidak', 'tidak_yakin'])->nullable();
                $table->json('herbal_detail')->nullable(); // nama, dosis, frekuensi, pengolahan, tujuan
                $table->enum('eso_status', ['ada', 'tidak_ada', 'tidak_yakin'])->nullable();
                $table->json('eso_symptoms')->nullable();
                $table->string('eso_other', 255)->nullable();
                $table->string('eso_onset', 120)->nullable();
                $table->string('eso_suspected_agent', 200)->nullable();
                $table->text('tindak_lanjut_apoteker')->nullable();
                $table->foreignId('tindak_lanjut_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('tindak_lanjut_at')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'periode'], 'monitoring_bulanan_user_periode_unique');
                $table->index(['user_id', 'tanggal_pemeriksaan']);
            });
        }

        // 6. Audit Trail Perubahan Data Klinis
        if (!Schema::hasTable('clinical_audit_logs')) {
            Schema::create('clinical_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('subject_user_id')->constrained('users')->onDelete('cascade');
                $table->string('action', 80);
                $table->string('model_type', 120);
                $table->unsignedBigInteger('model_id')->nullable();
                $table->json('changes')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['subject_user_id', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_audit_logs');
        Schema::dropIfExists('monitoring_bulanan');

        Schema::table('kelas_month_completions', function (Blueprint $table) {
            foreach (['passed', 'attempt_count', 'first_attempt_score'] as $col) {
                if (Schema::hasColumn('kelas_month_completions', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('kelas_weeks', function (Blueprint $table) {
            foreach (['published_at', 'version_label', 'status'] as $col) {
                if (Schema::hasColumn('kelas_weeks', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('kelas_months', function (Blueprint $table) {
            foreach (['published_at', 'version_label', 'status', 'passing_score'] as $col) {
                if (Schema::hasColumn('kelas_months', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'kelompok_rct')) {
                $table->dropColumn('kelompok_rct');
            }
            if (Schema::hasColumn('users', 'kode_peserta')) {
                $table->dropUnique(['kode_peserta']);
                $table->dropColumn('kode_peserta');
            }
        });
    }
};
