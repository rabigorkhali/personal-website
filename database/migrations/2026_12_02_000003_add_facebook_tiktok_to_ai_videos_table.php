<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_videos', function (Blueprint $table) {
            $table->string('facebook_post_id')->nullable()->after('youtube_url');
            $table->string('facebook_url')->nullable()->after('facebook_post_id');
            $table->string('tiktok_publish_id')->nullable()->after('facebook_url');
            $table->string('tiktok_url')->nullable()->after('tiktok_publish_id');
        });
    }

    public function down(): void
    {
        Schema::table('ai_videos', function (Blueprint $table) {
            $table->dropColumn(['facebook_post_id', 'facebook_url', 'tiktok_publish_id', 'tiktok_url']);
        });
    }
};
