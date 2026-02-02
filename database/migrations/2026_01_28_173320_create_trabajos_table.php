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
        Schema::create('trabajo', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 50)->nullable();
            $table->text('descripcion')->nullable();
            $table->string('ubicacion', 80)->nullable();
            $table->string('area', 80)->nullable();
            $table->string('web', 80)->nullable();
            $table->string('numContacto', 20)->nullable();
            $table->enum('estado', ['activo', 'inactivo'])->nullable();

            $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trabajos');
    }
};
