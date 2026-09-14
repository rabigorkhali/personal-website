<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flood_stats', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('deaths')->default(0);
            $table->unsignedInteger('missing')->default(0);
            $table->unsignedInteger('injured')->default(0);
            $table->unsignedInteger('rescued')->default(0);
            $table->unsignedInteger('affected_families')->nullable();
            $table->unsignedInteger('bridges_damaged')->nullable();
            $table->string('districts')->nullable();
            $table->string('summary', 500)->nullable();
            $table->string('source_name')->nullable();
            $table->string('source_url', 500)->nullable();
            $table->timestamp('reported_at')->nullable();
            $table->timestamps();
        });

        Schema::create('flood_news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->string('url', 700)->unique();
            $table->string('source_name');
            $table->string('source_type', 40)->default('rss');
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_flood_related')->default(true);
            $table->json('extracted_stats')->nullable();
            $table->timestamps();

            $table->index(['is_flood_related', 'published_at']);
        });

        Schema::create('flood_crawl_logs', function (Blueprint $table) {
            $table->id();
            $table->string('source_name');
            $table->string('status', 20);
            $table->unsignedInteger('items_found')->default(0);
            $table->text('message')->nullable();
            $table->unsignedInteger('duration_ms')->default(0);
            $table->timestamps();
        });

        Schema::create('flood_helplines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('url', 500)->nullable();
            $table->string('notes')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flood_helplines');
        Schema::dropIfExists('flood_crawl_logs');
        Schema::dropIfExists('flood_news');
        Schema::dropIfExists('flood_stats');
    }
};
