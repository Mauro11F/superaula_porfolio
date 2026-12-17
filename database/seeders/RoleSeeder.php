<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents; // ?
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Limpiar cache de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear Roles
        $roles = [
            'Directora',
            'Secretaria',
            'Coordinadora',
            'Maestro',
        ];

        foreach ($roles as $rol) {
            Role::findOrCreate($rol); // findOrCreate para que no lanse error si ya existe el rol
        }

    }
}
