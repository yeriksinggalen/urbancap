<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('description');
            $table->string('hero_image_path')->nullable()->after('image_path');
        });

        Schema::table('destinations', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('is_verified');
        });

        Schema::table('accommodations', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('price_range_label');
        });
    }

    public function down(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            $table->dropColumn(['image_path', 'hero_image_path']);
        });
        Schema::table('destinations', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
        Schema::table('accommodations', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
    }
};
