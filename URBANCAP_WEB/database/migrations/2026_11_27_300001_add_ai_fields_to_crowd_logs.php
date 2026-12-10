<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crowd_logs', function (Blueprint $table) {
            $table->unsignedTinyInteger('human_count_estimate')->nullable()->after('estimated_density')
                ->comment('AI-estimated number of people visible in frame');
            $table->unsignedTinyInteger('vehicle_count_estimate')->nullable()->after('human_count_estimate')
                ->comment('AI-estimated number of vehicles visible in frame');
            $table->string('ai_model_used', 60)->nullable()->after('vehicle_count_estimate')
                ->comment('Gemini model that produced this log entry');
            $table->string('analysis_source', 20)->nullable()->default('manual')->after('ai_model_used')
                ->comment('manual | ai_upload | ai_snapshot');
        });
    }

    public function down(): void
    {
        Schema::table('crowd_logs', function (Blueprint $table) {
            $table->dropColumn(['human_count_estimate', 'vehicle_count_estimate', 'ai_model_used', 'analysis_source']);
        });
    }
};
