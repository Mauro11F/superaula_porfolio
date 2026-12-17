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
        Schema::create('alumno_tutor', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fkAlumno')->constrained('alumnos')->onDelete('cascade');
            $table->foreignId('fkTutor')->constrained('tutors')->onDelete('cascade');

            $table->timestamps();

            $table->unique(['fkAlumno', 'fkTutor']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumno_tutor');
    }
};
