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
        Schema::create('personas', function (Blueprint $table) {
            $table->id();

            $table->string('nombre');
            $table->string('apellido');
            $table->string('dni', 8);
            $table->enum('genero', ['masculino', 'femenino', 'Otro']);
            $table->date('fechaNacimiento');
            $table->dateTime('fechaAlta');
            $table->dateTime('fechaBaja')->nullable();
            $table->string('foto');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
