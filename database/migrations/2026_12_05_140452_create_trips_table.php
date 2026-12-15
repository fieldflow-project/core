<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->integer('transport_request_id')->unsigned();
            $table->integer('vehicle_id')->unsigned();
            $table->integer('driver_id')->unsigned();
            $table->enum('status', ['assigned', 'started', 'completed', 'cancelled',])->default('cancelled')->index();
            $table->datetime('started_at')->nullable();
            $table->datetime('completed_at')->nullable();
            $table->decimal('actual_distance_km')->nullable();
            $table->decimal('actual_fuel_l')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('transport_request_id')->references('id')->on('transport_requests');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('driver_id')->references('id')->on('drivers');

            $table->index(['status', 'driver_id']);
            $table->index(['status', 'vehicle_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};



