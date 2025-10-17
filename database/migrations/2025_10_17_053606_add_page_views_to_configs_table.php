<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('configs', function (Blueprint $table) {
            // Add page view tracking columns
            $table->unsignedBigInteger('ai_text_detector_views')->default(0)->after('footer_json');
            $table->json('page_views_stats')->nullable()->after('ai_text_detector_views')->comment('JSON field to track various page views and statistics');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('configs', function (Blueprint $table) {
            $table->dropColumn(['ai_text_detector_views', 'page_views_stats']);
        });
    }
};
