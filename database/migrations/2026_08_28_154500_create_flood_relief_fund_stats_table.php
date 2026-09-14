<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flood_relief_fund_stats', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('label');
            $table->unsignedBigInteger('amount_npr')->default(0);
            $table->unsignedBigInteger('amount_usd')->nullable();
            $table->string('period_note')->nullable();
            $table->text('details')->nullable();
            $table->string('source_name')->nullable();
            $table->string('source_url', 700)->nullable();
            $table->timestamp('reported_at')->nullable()->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flood_relief_fund_stats');
    }
};
