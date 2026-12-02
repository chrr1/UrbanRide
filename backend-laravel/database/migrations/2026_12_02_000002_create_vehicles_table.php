<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('code_id')->unique();
            $table->string('name');
            $table->string('code');
            $table->string('type', 20);
            $table->string('driver_name');
            $table->string('driver_avatar')->nullable();
            $table->string('plate_number');
            $table->string('status', 20)->default('on-time');
            $table->string('status_text');
            $table->integer('delay_minutes')->nullable();
            $table->string('current_location_name');
            $table->string('next_stop_name');
            $table->string('estimated_arrival_next_stop');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
