<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cctv_cameras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained()->cascadeOnDelete();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('jakcctv_code')->nullable();
            $table->string('stream_type', 20)->default('embed'); // hls, embed, snapshot
            $table->string('stream_url');
            $table->string('portal_url')->default('https://jakcctv.jakarta.go.id/publik');
            $table->string('current_crowd_level', 20)->default('sedang')->index(); // sepi, sedang, padat, sangat_padat
            $table->string('current_traffic_status', 20)->default('lancar')->index(); // lancar, padat, macet
            $table->text('decision_recommendation')->nullable();
            $table->boolean('is_active')->default(true);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamp('last_verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('crowd_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cctv_camera_id')->constrained()->cascadeOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('crowd_level', 20);
            $table->string('traffic_status', 20);
            $table->unsignedSmallInteger('estimated_density')->nullable();
            $table->text('notes')->nullable();
            $table->text('decision_recommendation')->nullable();
            $table->timestamp('recorded_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crowd_logs');
        Schema::dropIfExists('cctv_cameras');
    }
};
