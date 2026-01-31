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
        Schema::create('detalles_trabajo', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trabajo_id')->nullable();

            $table->enum('modalidad', ['presencial', 'remoto', 'hibrido'])->nullable();
            $table->enum('jornada', ['tiempo_completo', 'medio_tiempo'])->nullable();
            $table->dateTime('fechaPublicacion')->nullable();

            $table->timestamps();

            $table->foreign('trabajo_id')
                ->unique()
                ->references('id')
                ->on('trabajo')
                ->cascadeOnDelete();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalles_trabajos');
    }
};
