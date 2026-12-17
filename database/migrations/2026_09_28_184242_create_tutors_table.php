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
        Schema::create('tutors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fkPersona')->constrained('personas')->onDelete('cascade');
            $table->enum('tipoTutor', ['Padre', 'Madre', 'Tio/a', 'Hermano/a', 'Otro']);
            $table->string('email');
            $table->string('direccion');
            $table->string('telefono');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutors');
    }
};
