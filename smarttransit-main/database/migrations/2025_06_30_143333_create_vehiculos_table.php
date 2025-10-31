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
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();
            $table->string('modelo', 50);
            $table->string('año', 10);
            $table->string('placa', 20)->unique();
            $table->string('color', 20)->nullable();
            $table->string('fotoPlaca', 255);                // Ruta de la foto de la placa (obligatoria)
            $table->string('fotoFrontalLateral', 255);       // Ruta de la foto frontal/diagonal (obligatoria)
            $table->boolean('isActive')->default(false);
            $table->boolean('isApproved')->default(false);
            $table->unsignedBigInteger('linea_id');
            $table->unsignedBigInteger('conductor_id')->nullable();
            $table->timestamps();

            $table->foreign('linea_id')->references('id')->on('lineas')->onDelete('cascade');
            $table->foreign('conductor_id')->references('id')->on('conductors')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
