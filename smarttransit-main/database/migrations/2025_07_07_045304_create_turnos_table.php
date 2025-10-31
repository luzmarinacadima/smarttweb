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
        Schema::create('turnos', function (Blueprint $table) {
            $table->id();
            $table->datetime('fechaInicio');
            $table->datetime('fechaFin')->nullable();
            $table->decimal('totalPasaje', 8, 2)->default(0);
            $table->integer('cantidadPasaje')->default(0);
            $table->boolean('isActive')->default(true);

            // Foreign Keys
            $table->unsignedBigInteger('conductor_id');
            $table->unsignedBigInteger('ruta_id');
            $table->unsignedBigInteger('vehiculo_id');
            $table->foreign('conductor_id')->references('id')->on('conductors')->onDelete('cascade');
            $table->foreign('ruta_id')->references('id')->on('rutas')->onDelete('cascade');
            $table->foreign('vehiculo_id')->references('id')->on('vehiculos')->onDelete('cascade');

            $table->timestamps();

            // Índices para performance
            $table->index(['isActive', 'ruta_id']);
            $table->index(['conductor_id', 'isActive']);
            $table->index('conductor_id');
            $table->index('vehiculo_id');
            $table->index('ruta_id');
            $table->index('isActive');
            $table->index('fechaInicio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('turnos');
    }
};
