<?php

declare(strict_type=1);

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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
			$table->integer('counterparty_id')->unsigned();
            $table->integer('number')->unsigned();
            $table->dateTime('signed_at');
            $table->string('valid_until');
            $table->string('amount_limit');
            $table->enum('status', ['active', 'expired', 'closed',]);
            $table->timestamps();

            $table->foreign('counterparty_id')->references('id')->on('counterparties');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};


