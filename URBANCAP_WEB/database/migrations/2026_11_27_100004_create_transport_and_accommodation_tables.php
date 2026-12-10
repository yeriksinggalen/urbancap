<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_hubs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mode_type', 30)->index(); // krl, transjakarta, mrt, lrt, jaklingko
            $table->string('corridor_or_line');
            $table->boolean('is_wheelchair_accessible')->default(false);
            $table->string('accessibility_notes')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamps();
        });

        Schema::create('destination_transport', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->foreignId('transport_hub_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('distance_meters');
            $table->unsignedSmallInteger('estimated_minutes');
            $table->text('route_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('accommodations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 30); // hotel, hostel, boutique, apartemen
            $table->unsignedTinyInteger('star_rating')->nullable();
            $table->string('address');
            $table->string('price_range_label')->nullable();
            $table->boolean('is_wheelchair_accessible')->default(false);
            $table->string('accessibility_notes')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamps();
        });

        Schema::create('accommodation_ota_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('accommodation_id')->constrained()->cascadeOnDelete();
            $table->string('platform_name', 30); // Agoda, Traveloka, TripAdvisor
            $table->string('deeplink_url');
            $table->decimal('rating_score', 3, 1)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accommodation_ota_links');
        Schema::dropIfExists('accommodations');
        Schema::dropIfExists('destination_transport');
        Schema::dropIfExists('transport_hubs');
    }
};
