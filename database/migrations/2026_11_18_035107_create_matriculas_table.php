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
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fkCurso')->constrained('cursos')->onDelete('cascade');
            $table->foreignId('fkAlumno')->constrained('alumnos')->onDelete('cascade');
            $table->foreignId('fkCohorte')->constrained('cohortes')->onDelete('cascade');
            $table->foreignId('fkMateria')->constrained('materias')->onDelete('cascade');
            $table->enum('turno',['Mañana','Tarde']);
            $table->string('nombreAdmin', 100);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
