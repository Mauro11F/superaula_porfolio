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
        Schema::create('registro_medicos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fkAlumno')->constrained('alumnos')->onDelete('cascade');
            $table->enum('tipoArchivo', ['calendarioVacunacion', 'certificadoDiscapacidad', 'otros']);
            $table->string('archivo');
            $table->string('descripcion')->nullable();
            $table->dateTime('fechaAlta')->useCurrent();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registro_medicos');
    }
};
