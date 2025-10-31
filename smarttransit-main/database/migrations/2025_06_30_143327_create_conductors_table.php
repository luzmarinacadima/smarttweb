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
        Schema::create('conductors', function (Blueprint $table) {
            $table->id(); // Este id será el id del usuario (herencia)
            $table->string('ci', 30)->unique();
            $table->string('nroLicencia', 50)->unique();
            $table->string('push_token', 255)->nullable();
            $table->unsignedBigInteger('asociacion_id'); // Relación con asociación
            $table->timestamps();

            $table->foreign('id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('asociacion_id')->references('id')->on('asociacions')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conductors');
    }
};
