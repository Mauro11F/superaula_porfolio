<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Materia;

use Illuminate\Database\Seeder;

class MateriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Materia::factory()->count(5)->create();

        $materias = [
            'Matematica', 'Lengua', 'Ingles', 'Historia', 'Geografia', 'Biologia', 'Fisica', 'Quimica', 'Educacion Fisica', 'Musica', 'Arte', 'Tecnologia', 'Tejido'
        ];

        foreach ($materias as $nombre) {
            Materia::firstOrCreate(['nombreMateria' => $nombre]);
        }
    }

       
}