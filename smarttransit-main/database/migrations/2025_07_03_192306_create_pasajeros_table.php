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
        Schema::create('pasajeros', function (Blueprint $table) {
            $table->id(); // Igual al id del usuario (herencia)
            $table->double('saldo')->default(0);
            $table->boolean('isEstudiante')->default(false);
            $table->string('fotoCarnet', 255)->nullable(); // Ruta a foto carnet de estudiante, opcional
            $table->string('push_token', 255)->nullable(); // Token de notificaciones push
            $table->timestamps();

            $table->foreign('id')->references('id')->on('users')->onDelete('cascade');

            // Índices para mejorar el rendimiento de consultas
            $table->index('isEstudiante');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasajeros');
    }
};
