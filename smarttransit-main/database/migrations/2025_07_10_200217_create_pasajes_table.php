<?php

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
        Schema::create('pasajes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('turno_id');
            $table->unsignedBigInteger('pasajero_id');
            $table->double('costo');
            $table->dateTime('fecha');
            $table->string('numeroLinea', 30);
            $table->string('tipoPago', 30);
            $table->timestamps();

            $table->foreign('turno_id')->references('id')->on('turnos')->onDelete('cascade');
            $table->foreign('pasajero_id')->references('id')->on('pasajeros')->onDelete('cascade');
            $table->index('turno_id');
            $table->index('pasajero_id');
            $table->index('fecha');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasajes');
    }
};
