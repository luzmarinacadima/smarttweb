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
        Schema::create('asociacions', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('ubicacion', 200)->nullable();
            $table->double('saldo')->default(0);
            $table->unsignedBigInteger('gerente_id')->nullable(); // FK a gerentes.id
            $table->boolean('isActive')->default(true);
            $table->timestamps();

            $table->foreign('gerente_id')->references('id')->on('gerentes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asociacions');
    }
};
