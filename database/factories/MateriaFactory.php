<?php

namespace Database\Factories;

use App\Models\materia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<materia>
 */
class MateriaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombreMateria' => $this->faker->randomElement([
               'Matematica', 'Lengua', 'Ingles', 'Historia', 'Geografia', 'Biologia', 'Fisica', 'Quimica', 'Educacion Fisica', 'Musica', 'Arte', 'Tecnologia', 'Tejido']),
        ];
    }
}
