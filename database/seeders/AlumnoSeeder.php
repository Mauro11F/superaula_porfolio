<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Persona;
use App\Models\Alumno;
use App\Models\Tutor;
use App\Models\RegistroMedico;
use Illuminate\Database\Seeder;

class AlumnoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear Alumnos
        for ($i=0; $i < 8; $i++) { 
            // A. Creamos la Persona (con foto de alumno)
            $persona = Persona::factory()->para('alumno')->create();

            // B. Creamos el Alumno usando su Factory, vinculándolo a la Persona
            $alumno = Alumno::factory()->create([
                'fkPersona' => $persona->id,
            ]);

            // C. Creamos 2 Registros Médicos (UNO POR UNO)
            for ($j = 0; $j < 2; $j++) {
                // Al hacer la Factory acá adentro, creamos una instancia limpia,
                // le pasamos el DNI y la creamos inmediatamente.
                RegistroMedico::factory()
                    ->conDni($persona->dni)
                    ->create([
                        'fkAlumno' => $alumno->id
                    ]);
            }
            // D. Creamos 2 Tutores y los asociamos
            $tutores = Persona::factory()
                ->para('tutor')
                ->count(2)
                ->has(Tutor::factory(), 'tutor')
                ->create();
            
            foreach ($tutores as $tutor) {
                $alumno->tutores()->attach($tutor->tutor->id);
            }
        }
    }
}
