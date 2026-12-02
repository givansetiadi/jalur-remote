<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Aktivitas roadmap menjadi "poin": judul (kolom text) + penjelasan (kolom body). */
    public function up(): void
    {
        Schema::table('roadmap_activities', function (Blueprint $table) {
            $table->text('body')->nullable()->after('text');
        });
    }

    public function down(): void
    {
        Schema::table('roadmap_activities', function (Blueprint $table) {
            $table->dropColumn('body');
        });
    }
};
