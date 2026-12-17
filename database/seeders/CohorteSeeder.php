<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Cohorte;

use Illuminate\Database\Seeder;

class CohorteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $anioActual = now()->year;

        // Año actual y los 3 anteriores: [2026, 2025, 2024, 2023] (según el año en que lo corras)
        $anios = range($anioActual, $anioActual - 3);

        foreach ($anios as $anio) {
            Cohorte::firstOrCreate([
                'CicloLectivo' => $anio,
            ]);
        }
    }  
}