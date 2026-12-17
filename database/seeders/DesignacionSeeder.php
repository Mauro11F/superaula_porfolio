<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Designacion;

use Illuminate\Database\Seeder;

class DesignacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         
        Designacion::factory()->count(5)->create();

    }

       
}