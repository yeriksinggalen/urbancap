<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transport_hubs', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('name')
                ->comment('Hero image for the transport hub card');
            $table->string('address')->nullable()->after('image_path')
                ->comment('Street address of the hub');
            $table->string('operating_hours', 100)->nullable()->after('address')
                ->comment('Operating hours, e.g. 05:00 – 23:00');
        });
    }

    public function down(): void
    {
        Schema::table('transport_hubs', function (Blueprint $table) {
            $table->dropColumn(['image_path', 'address', 'operating_hours']);
        });
    }
};
