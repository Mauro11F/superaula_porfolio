<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Curso;

use Illuminate\Database\Seeder;

class CursoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Curso::factory()->count(5)->create();
        $cursos = [
            '1A', '1B', '2A', '2B', '3A', '3B',
            '4A', '4B', '5A', '5B', '6A', '6B',
            '7A', '7B', 'Taller'
        ];

        foreach ($cursos as $nombre) {
            Curso::firstOrCreate(['nombreCurso' => $nombre]);
        }

        
    }

       
}