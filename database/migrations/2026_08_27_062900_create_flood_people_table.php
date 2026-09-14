<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('flood_people')) {
            Schema::create('flood_people', function (Blueprint $table) {
                $table->id();
                $table->string('status', 40); // deceased, injured, rescued, missing
                $table->string('name');
                $table->unsignedSmallInteger('age')->nullable();
                $table->string('gender', 20)->nullable();
                $table->string('address')->nullable();
                $table->string('district')->nullable();
                $table->string('hospital')->nullable();
                $table->string('injury_detail')->nullable();
                $table->string('notes')->nullable();
                $table->string('source_name')->nullable();
                $table->string('source_url', 700)->nullable();
                $table->timestamp('reported_at')->nullable();
                $table->boolean('is_identified')->default(true);
                $table->timestamps();

                $table->index(['status', 'name']);
            });
        }

        if (Schema::hasTable('flood_stats') && ! Schema::hasColumn('flood_stats', 'details')) {
            Schema::table('flood_stats', function (Blueprint $table) {
                $table->json('details')->nullable()->after('summary');
                $table->longText('lede_np')->nullable()->after('details');
                $table->longText('lede_en')->nullable()->after('lede_np');
                $table->string('headline_np')->nullable()->after('lede_en');
                $table->string('headline_en')->nullable()->after('headline_np');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('flood_people');
    }
};
