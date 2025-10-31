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
        Schema::create('punto_rutas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ruta_id');
            $table->integer('orden');
            $table->double('latitud', 10, 7);
            $table->double('longitud', 10, 7);
            $table->string('nombre', 100)->nullable();
            $table->timestamps();

            $table->foreign('ruta_id')->references('id')->on('rutas')->onDelete('cascade');

            // índices para optimizar consultas
            $table->index('ruta_id');
            $table->index('orden');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('punto_rutas');
    }
};
