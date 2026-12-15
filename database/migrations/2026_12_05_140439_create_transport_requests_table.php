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
        Schema::create('transport_requests', function (Blueprint $table) {
            $table->id();
            $table->integer('counterparty_id')->unsigned();
            $table->integer('contract_id')->unsigned()->nullable();
            $table->integer('cargo_type_id')->unsigned();
            $table->integer('from_location_id')->unsigned();
            $table->integer('to_location_id')->unsigned();
            $table->decimal('cargo_weight_kg', total: 8, places: 2);
            $table->text('cargo_description');
            $table->enum('priority', ['low', 'normal', 'high', 'critical',]);
            $table->datetime('requested_pickup_at');
            $table->datetime('requested_delivery_at');
            $table->enum('status', ['new', 'planned', 'assigned', 'in_transit', 'delivered', 'closed', 'cancelled']);
            $table->integer('created_by')->unsigned();
            $table->integer('assigned_dispatcher_id')->unsigned()->nullable();
            $table->decimal('estimated_distance_km', total: 8, places: 2)->nullable();
            $table->decimal('estimated_cost', total: 8, places: 2)->nullable();
            $table->decimal('estimated_fuel_l', total: 8, places: 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('counterparty_id')->references('id')->on('counterparties');
            $table->foreign('contract_id')->references('id')->on('contracts');
            $table->foreign('cargo_type_id')->references('id')->on('cargo_types');
            $table->foreign('from_location_id')->references('id')->on('locations');
            $table->foreign('to_location_id')->references('id')->on('locations');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('assigned_dispatcher_id')->references('id')->on('users');

            $table->index(['status', 'requested_delivery_at']);
            $table->index(['status', 'counterparty_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_requests');
    }
};



