<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('ticket_code')->unique();
            $table->string('route_id');
            $table->string('route_title');
            $table->string('vehicle_name');
            $table->string('vehicle_code');
            $table->string('vehicle_type', 20);
            $table->string('driver_name');
            $table->string('driver_avatar')->nullable();
            $table->string('plate_number');
            $table->string('origin_name');
            $table->string('dest_name');
            $table->string('departure_time');
            $table->string('arrival_time');
            $table->integer('fare');
            $table->integer('passenger_count')->default(1);
            $table->string('passenger_name');
            $table->string('payment_method');
            $table->string('purchased_at');
            $table->string('valid_until');
            $table->string('status', 20)->default('active');
            $table->json('route_data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
