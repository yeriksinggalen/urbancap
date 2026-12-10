<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transport_hubs', function (Blueprint $table) {
            $table->foreignId('area_id')
                ->nullable()
                ->after('id')
                ->constrained('areas')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transport_hubs', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Area::class);
            $table->dropColumn('area_id');
        });
    }
};
