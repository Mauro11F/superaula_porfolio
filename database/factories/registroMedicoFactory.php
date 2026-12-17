<?php

namespace Database\Factories;

use App\Models\Alumno;
use App\Models\registroMedico;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends Factory<registroMedico>
 */
class registroMedicoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    // public $dniPersona = null;

    public function definition(): array
    {

        $pdfOrigen = $this->faker->randomElement(['documento_01.pdf', 'documento_02.pdf']);

        // 2. Usamos el DNI si nos lo pasaron, si no, un texto genérico
        $dni = $this->dniPersona ?? 'sin_dni';

        // 3. Armamos la ruta correcta: personas/{dni}/medicos/...
        $nombreArchivo = "personas/{$dni}/medicos/" . Str::random(6) . '_' . $pdfOrigen;

        // 4. Copiamos el archivo
        Storage::disk('public')->copy("defaults/{$pdfOrigen}", $nombreArchivo);

        return [
            'fkAlumno' => Alumno::factory(),
            'tipoArchivo' => $this->faker->randomElement(['calendarioVacunacion', 'certificadoDiscapacidad', 'otros']),
            'archivo' => $nombreArchivo,
            'descripcion' => $this->faker->sentence(5),
        ];
    }


    public function conDni($dni)
    {
        return $this->state(function (array $attributes) use ($dni) {
            return ['dniPersona' => $dni];
        });
    }

    // Evita que Laravel intente guardar 'tipoFoto' en la tabla personas
    public function configure()
    {
        return $this->afterMaking(function (registroMedico $registroMedico) {
            unset($registroMedico->dniPersona);
        })->afterCreating(function (registroMedico $registroMedico) {
            unset($registroMedico->dniPersona);
        });
    }


}
