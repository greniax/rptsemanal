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
    Schema::create('actividads', function (Blueprint $table) {
        $table->id();
        $table->date('fecha'); // El día
        $table->string('tipo_actividad'); // Soporte, Desarrollo, Mantenimiento, etc.
        $table->string('solicitud'); // Actividad (título corto)
        $table->text('descripcion'); // Descripción detallada
        $table->string('area'); // Área que solicitó
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actividads');
    }
};
