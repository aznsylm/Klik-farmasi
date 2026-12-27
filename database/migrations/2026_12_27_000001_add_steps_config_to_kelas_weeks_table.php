<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kelas_weeks') && !Schema::hasColumn('kelas_weeks', 'steps_config')) {
            Schema::table('kelas_weeks', function (Blueprint $table) {
                $table->json('steps_config')->nullable()->after('schedule');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kelas_weeks') && Schema::hasColumn('kelas_weeks', 'steps_config')) {
            Schema::table('kelas_weeks', function (Blueprint $table) {
                $table->dropColumn('steps_config');
            });
        }
    }
};
