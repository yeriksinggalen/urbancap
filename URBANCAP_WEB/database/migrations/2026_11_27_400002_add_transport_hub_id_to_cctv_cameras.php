<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cctv_cameras', function (Blueprint $table) {
            $table->foreignId('transport_hub_id')
                ->nullable()
                ->after('destination_id')
                ->constrained('transport_hubs')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('cctv_cameras', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\TransportHub::class);
            $table->dropColumn('transport_hub_id');
        });
    }
};
