<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->boolean('is_pilot')->default(false);
            $table->timestamps();
        });

        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 50)->index();
            $table->text('description');
            $table->string('address');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('opening_hours')->nullable();
            $table->string('ticket_info')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_verified')->default(true);
            $table->timestamps();
        });

        Schema::create('accessibility_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('wheelchair_ramp')->default(false);
            $table->boolean('accessible_toilet')->default(false);
            $table->boolean('tactile_paving')->default(false);
            $table->boolean('elevator_access')->default(false);
            $table->boolean('audio_guide')->default(false);
            $table->boolean('braille_info')->default(false);
            $table->text('accessibility_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accessibility_profiles');
        Schema::dropIfExists('destinations');
        Schema::dropIfExists('areas');
    }
};
