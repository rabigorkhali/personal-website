<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flood_pm_updates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('source_name')->nullable();
            $table->string('source_url', 700)->nullable();
            $table->timestamp('happened_at')->nullable()->index();
            $table->string('fingerprint', 64)->unique();
            $table->boolean('is_manual')->default(false);
            $table->timestamps();
        });

        Schema::create('flood_map_areas', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('district')->nullable();
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->string('severity', 20)->default('medium');
            $table->text('note')->nullable();
            $table->unsignedInteger('mention_count')->default(0);
            $table->timestamp('last_mentioned_at')->nullable()->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flood_pm_updates');
        Schema::dropIfExists('flood_map_areas');
    }
};
