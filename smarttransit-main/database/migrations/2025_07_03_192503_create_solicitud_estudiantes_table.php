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
        Schema::create('solicitud_estudiantes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pasajero_id');
            $table->string('fotoComprobante', 255);
            $table->string('observacion')->nullable();
            $table->boolean('isPending')->default(true);
            $table->boolean('isApproved')->default(false);
            $table->timestamps();

            $table->foreign('pasajero_id')->references('id')->on('pasajeros')->onDelete('cascade');

            // Índices para mejorar el rendimiento de las consultas
            $table->index('pasajero_id');
            $table->index('isPending');
            $table->index('isApproved');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitud_estudiantes');
    }
};
