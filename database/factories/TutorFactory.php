<?php

namespace Database\Factories;

use App\Models\Persona;
use App\Models\Tutor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tutor>
 */
class TutorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 'fkPersona' => Persona::factory(),
            'tipoTutor' => $this->faker->randomElement(['Padre', 'Madre', 'Tio/a', 'Hermano/a', 'Otro']),
            'email' => $this->faker->unique()->safeEmail(),
            'direccion' => $this->faker->address(),
            'telefono' => $this->faker->phoneNumber(),
        ];
    }
}
