<?php

namespace Database\Factories;

use App\Models\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends Factory<Model>
 */
class PersonaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 1. Elegimos el género al azar
        $genero = $this->faker->randomElement(['masculino', 'femenino']);
        $sufijo = ($genero === 'masculino') ? '02' : '01';

        // 2. Leemos el tipo de foto (si el Seeder no lo cambió, será 'personal')
        $tipo = $this->tipoFoto ?? 'personal'; 

        // 3. Armamos el nombre del archivo (ej: avatar_personal_01.jpg)
        $fotoOrigen = "avatar_{$tipo}_{$sufijo}.jpg";
        
        $dni = $this->faker->unique()->numerify('########');
        $nombreArchivo = "personas/{$dni}/foto/" . Str::random(6) . '_' . $fotoOrigen;

        // 4. Copiamos la imagen de la carpeta defaults a la carpeta de la persona
        if (Storage::disk('public')->exists("defaults/{$fotoOrigen}")) {
            Storage::disk('public')->copy("defaults/{$fotoOrigen}", $nombreArchivo);
        }

        return [
            'nombre' => $this->faker->firstName($genero === 'masculino' ? 'male' : 'female'),
            'apellido' => $this->faker->lastName(),
            'dni' => $dni,
            'genero' => $genero,
            'fechaNacimiento' => $this->faker->date('Y-m-d', '2010-12-31'),
            'fechaAlta' => now(),
            'fechaBaja' => null,
            'foto' => $nombreArchivo,
            'estado' => 'activo',
        ];
    }

    public function para($tipo)
    {
        return $this->state(function (array $attributes) use ($tipo) {
            return ['tipoFoto' => $tipo];
        });
    }

    // Evita que Laravel intente guardar 'tipoFoto' en la tabla personas
    public function configure()
    {
        return $this->afterMaking(function (Persona $persona) {
            unset($persona->tipoFoto);
        })->afterCreating(function (Persona $persona) {
            unset($persona->tipoFoto);
        });
    }

}
