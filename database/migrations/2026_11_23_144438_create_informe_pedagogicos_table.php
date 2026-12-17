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
        Schema::create('informe_pedagogicos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fkDesignacion')->constrained('designacions')->restrictOnDelete();
            $table->foreignId('fkMatricula')->constrained('matriculas')->restrictOnDelete();
            $table->text('situacionActual');
            $table->text('objetivos');
            $table->text('estrategias');
            $table->text('avancesYdificultades');
            $table->text('proximosPasos');
            $table->enum('estadoProgreso', ['en_desarrollo', 'progreso_favorable', 'requiere_acompanamiento']);
            $table->tinyInteger('periodo');
            $table->string('archivo')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('informe_pedagogicos');
    }
};
