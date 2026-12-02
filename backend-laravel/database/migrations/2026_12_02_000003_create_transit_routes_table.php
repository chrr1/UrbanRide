<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transit_routes', function (Blueprint $table) {
            $table->id();
            $table->string('code_id')->unique();
            $table->string('title');
            $table->string('badge', 30);
            $table->integer('total_duration_minutes');
            $table->integer('fare');
            $table->string('departure_time', 20);
            $table->string('arrival_time', 20);
            $table->integer('stops_count');
            $table->json('transport_types');
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->json('legs');
            $table->json('stops');
            $table->json('polyline_coordinates');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transit_routes');
    }
};
