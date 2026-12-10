<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            if (! Schema::hasColumn('areas', 'area_type')) {
                $table->string('area_type', 30)->default('tourism')->after('is_pilot');
            }
        });

        Schema::table('cctv_cameras', function (Blueprint $table) {
            if (! Schema::hasColumn('cctv_cameras', 'region_category')) {
                $table->string('region_category', 80)->nullable()->after('area_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cctv_cameras', function (Blueprint $table) {
            if (Schema::hasColumn('cctv_cameras', 'region_category')) {
                $table->dropColumn('region_category');
            }
        });

        Schema::table('areas', function (Blueprint $table) {
            if (Schema::hasColumn('areas', 'area_type')) {
                $table->dropColumn('area_type');
            }
        });
    }
};
