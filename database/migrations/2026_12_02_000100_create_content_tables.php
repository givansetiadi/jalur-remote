<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 40)->index();
            $table->string('excerpt', 300)->nullable();
            $table->longText('body');
            $table->string('cover_image')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
        });

        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('company');
            $table->string('company_url')->nullable();
            $table->string('category', 40)->index();
            $table->string('job_type', 20);
            $table->string('scope', 20)->index();
            $table->string('level', 20)->index();
            $table->string('salary_text')->nullable();
            $table->boolean('english_required')->default(false);
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->string('apply_url');
            $table->string('source')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->string('verified_note')->nullable();
            $table->date('deadline')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('clicks')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->unsignedInteger('price')->default(0);
            $table->unsignedInteger('compare_price')->nullable();
            $table->string('badge', 30)->nullable();
            $table->string('image')->nullable();
            $table->string('lynk_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedInteger('clicks')->default(0);
            $table->timestamps();
        });

        Schema::create('learning_paths', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('icon', 16)->default('🧭');
            $table->string('summary', 300);
            $table->string('difficulty', 20);
            $table->string('duration_text')->nullable();
            $table->string('salary_text')->nullable();
            $table->longText('steps');
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
        });

        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('name')->nullable();
            $table->string('interest', 40)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscribers');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('learning_paths');
        Schema::dropIfExists('products');
        Schema::dropIfExists('vacancies');
        Schema::dropIfExists('posts');
    }
};
