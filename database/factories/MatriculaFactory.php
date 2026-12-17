<?php

namespace Database\Factories;

use App\Models\Alumno;
use App\Models\Cohorte;
use App\Models\Curso;
use App\Models\Materia;
use App\Models\Matricula;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Matricula>
 */
class MatriculaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fkCohorte' => Cohorte::inrandomorder()->value('id'),
            'fkCurso' => Curso::inrandomorder()->value('id'),
            'fkMateria' => Materia::inrandomorder()->value('id'),
            'fkAlumno' => Alumno::inrandomorder()->value('id'),
            'turno' => $this->faker->randomElement(['Mañana', 'Tarde']),
            'nombreAdmin' => $this->faker->firstName(),
        ];
    }
}
