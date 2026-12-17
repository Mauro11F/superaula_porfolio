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
        Schema::create('materias', function (Blueprint $table) {
            $table->id();
            $table->enum('nombreMateria',['Matematica', 'Lengua', 'Ingles', 'Historia', 'Geografia', 'Biologia', 'Fisica', 'Quimica', 'Educacion Fisica', 'Musica', 'Arte', 'Tecnologia', 'Tejido']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materias');
    }
};
