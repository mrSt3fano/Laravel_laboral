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
        Schema::create('perfil', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id')->nullable();

            $table->string('carrera', 100)->nullable();
            $table->string('grado', 100)->nullable();
            $table->string('posgrado', 100)->nullable();
            $table->date('fechaPosgrado')->nullable();
            $table->string('universidad', 100)->nullable();
            $table->boolean('disponibilidad')->nullable();
            $table->unsignedTinyInteger('añosExperienciaGeneral')->nullable();

            $table->timestamps();

            $table->foreign('usuario_id')
                ->references('id')
                ->unique()
                ->on('users')
                ->cascadeOnDelete();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfils');
    }
};
