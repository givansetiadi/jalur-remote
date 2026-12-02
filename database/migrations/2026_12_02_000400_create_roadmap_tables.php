<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roadmap_steps', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('number')->unique();
            $table->string('label', 60);          // "Self Discovery"
            $table->string('title', 150);         // "Kenali diri dan potensimu"
            $table->text('goal');
            $table->text('description')->nullable();
            $table->longText('materials')->nullable(); // Markdown: materi & resource
            $table->string('output', 120);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('roadmap_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('roadmap_step_id')->constrained()->cascadeOnDelete();
            $table->foreignId('learning_path_id')->nullable()->constrained()->cascadeOnDelete(); // null = untuk semua profesi
            $table->string('text', 255);
            $table->unsignedInteger('sort_order')->default(0);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unsignedTinyInteger('roadmap_step')->nullable()->after('sort_order');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('roadmap_step');
        });
        Schema::dropIfExists('roadmap_activities');
        Schema::dropIfExists('roadmap_steps');
    }
};
