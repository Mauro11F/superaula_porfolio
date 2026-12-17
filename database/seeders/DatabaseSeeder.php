<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Persona;
use App\Models\Personal;
use App\Models\Alumno;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\Hash;
//use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // Persona::factory(10)->create();

        $this->call([
            RoleSeeder::class, 
            //PermissionSeeder::class,
        ]);

        $cantidad = [
            // 'Directora' => 1,
            'Secretaria' => 1,
            'Coordinadora' => 2,
            'Maestro' => 6
        ];

        // foreach ($cantidad as $nombreRol => $cantidadPersonal) {
        //     for ($i = 0; $i < $cantidadPersonal; $i++) {
        //         // 1_ Crear Personal
        //         $persona = Persona::factory()->para('personal')->create();

        //         // 2_ Crear User con datos de Persona
        //         $user = User::factory()->create([
        //             'name' => $persona->nombre . ' ' . $persona->apellido,
        //             'email' => strtolower(
        //                 $persona->nombre.'@gmail.com'
        //             ),
        //             'email_verified_at' => now(),
        //             // DNI como contraseña
        //             'password' => Hash::make($persona->dni),

        //         ]);

        //         // 3_ Crear Personal
        //         Personal::create([
        //             'fkPersona' => $persona->id,
        //             'fkUser' => $user->id,
        //             'email' => $user->email,
        //             'direccion' => fake()->streetAddress(),
        //             'telefono' => fake()->phoneNumber(),
        //         ]);

        //         // 4_ Asignamos rol con Spatie
        //         $user->assignRole($nombreRol);

        //     }
        // }

        $directora = User::factory()->create([
            'name' => 'directora',
            'email' => 'directora@gmail.com',
            'password' => bcrypt('12345678'),
        ]);

        // Asignamos un rol
        $directora->assignRole('Directora');

        // Creacion de Alumno con sus tutores y registros Medicos

        // $this->call(AlumnoSeeder::class);


        // $this->call(AlumnoSeeder::class);
        $this->call(CursoSeeder::class); // A hora almacena todos
        $this->call(MateriaSeeder::class); // A hora almacena todos
        $this->call(CohorteSeeder::class);
        // $this->call(DesignacionSeeder::class);
        // $this->call(MatriculaSeeder::class);


    }
}
