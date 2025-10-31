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
        Schema::create('solicitud_vehiculos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehiculo_id')->nullable();
            $table->string('tipoSolicitud', 30);                // 'alta' o 'edicion'
            $table->text('observacion')->nullable();
            $table->boolean('isPending')->default(true);
            $table->boolean('isApproved')->default(false);
            $table->string('fotoPlacaNueva', 255)->nullable();          // Solo llena si sube nueva
            $table->string('fotoFrontalLateralNueva', 255)->nullable(); // Solo llena si sube nueva
            // Campos para conservar datos relevantes aunque el vehículo sea eliminado:
            $table->string('modelo', 50)->nullable();
            $table->string('año', 10)->nullable();
            $table->string('placa', 20)->nullable();
            $table->string('color', 20)->nullable();
            $table->string('linea_nombre', 100)->nullable();
            $table->string('asociacion_nombre', 100)->nullable();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamps();

            $table->foreign('vehiculo_id')->references('id')->on('vehiculos')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitud_vehiculos');
    }
};
