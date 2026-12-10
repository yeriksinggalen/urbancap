<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->default('wisatawan')->after('email')->index();
            $table->string('assigned_area_slug')->nullable()->after('role');
            $table->boolean('is_active')->default(true)->after('assigned_area_slug');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'assigned_area_slug', 'is_active']);
        });
    }
};
