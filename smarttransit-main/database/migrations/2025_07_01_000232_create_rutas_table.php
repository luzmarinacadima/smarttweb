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
        Schema::create('rutas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('linea_id');
            $table->string('descripcion', 200);
            $table->integer('longitud');
            $table->integer('frecuencia');
            $table->integer('duracionRecorrido');
            $table->string('sentido', 30); // ejemplo: "ida", "vuelta"
            $table->timestamps();

            $table->foreign('linea_id')->references('id')->on('lineas')->onDelete('cascade');

            // Indices para mejorar el rendimiento de las consultas
            $table->index('linea_id');
            $table->index('sentido');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rutas');
    }
};
