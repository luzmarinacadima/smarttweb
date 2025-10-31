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
        Schema::create('lineas', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 30)->unique();
            $table->time('horaInicio')->nullable();
            $table->time('horaFin')->nullable();
            $table->unsignedBigInteger('asociacion_id');
            $table->string('foto')->nullable();
            $table->timestamps();

            $table->foreign('asociacion_id')->references('id')->on('asociacions')->onDelete('cascade');

            // Indexes
            $table->index('asociacion_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lineas');
    }
};
