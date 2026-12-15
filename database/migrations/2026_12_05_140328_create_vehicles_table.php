<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number');
            $table->enum('type', ['truck', 'tanker', 'trailer',])->default('truck');
            $table->float('capacity_kg');
            $table->float('fuel_consumption_per_100km');
            $table->enum('status', ['available', 'in_use', 'maintenance',])->default('maintenance');
            $table->boolean('is_active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};

