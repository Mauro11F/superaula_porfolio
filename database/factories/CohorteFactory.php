<?php

namespace Database\Factories;

use App\Models\Cohorte;
use App\Models\Personal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cohorte>
 */
class CohorteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'CicloLectivo' => $this->faker->year(),
        ];
    }
}
