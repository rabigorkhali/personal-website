<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_page_views', function (Blueprint $table) {
            $table->id();
            $table->string('page', 80)->index();
            $table->string('ip_hash', 64)->index();
            $table->string('hour_bucket', 13)->index(); // Y-m-d-H
            $table->unsignedInteger('hits')->default(1);
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();

            $table->unique(['page', 'ip_hash', 'hour_bucket'], 'tool_page_views_unique_hour');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_page_views');
    }
};
