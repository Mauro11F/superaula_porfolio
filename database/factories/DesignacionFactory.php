<?php

namespace Database\Factories;
use App\Models\curso;
use app\Models\materia;
use app\Models\Personal;
use App\Models\Cohorte;
use App\Models\designacion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<designacion>
 */
class DesignacionFactory extends Factory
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
            'fkPersonal' => Personal::inrandomorder()->value('id'),
            'turno' => $this->faker->randomElement(['Mañana', 'Tarde']),
            'nombreAdmin' => $this->faker->firstName(),
        ];
    }
}
