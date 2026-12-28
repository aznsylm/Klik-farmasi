<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (!Schema::hasColumn('news', 'thumbnail_url')) {
                $table->text('thumbnail_url')->nullable()->after('link');
            }
            if (!Schema::hasColumn('news', 'excerpt')) {
                $table->text('excerpt')->nullable()->after('thumbnail_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $cols = array_filter(['thumbnail_url', 'excerpt'], fn($c) => Schema::hasColumn('news', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
