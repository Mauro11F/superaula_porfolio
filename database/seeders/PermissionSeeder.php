<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // public function run(): void
    // {
    //     // Limpiar caché de permisos
    //     app()[PermissionRegistrar::class]
    //         ->forgetCachedPermissions();

    //     // 1. Crear permisos
    //     $permisos = [
    //         'gestionar-personal',
    //         'gestionar-alumnos',
    //         'gestionar-cursos',
    //         'ver-informes',
    //         'crear-informes',
    //         'editar-informes',
    //         'eliminar-informes',
    //     ];

    //     foreach ($permisos as $permiso) {
    //         Permission::findOrCreate($permiso, 'web');
    //     }

    //     // 2. Obtener roles existentes
    //     $directora = Role::findByName('Directora', 'web');
    //     $secretaria = Role::findByName('Secretaria', 'web');
    //     $coordinadora = Role::findByName('Coordinadora', 'web');
    //     $maestro = Role::findByName('Maestro', 'web');

    //     // 3. Asignar permisos

    //     $directora->syncPermissions($permisos);

    //     $secretaria->syncPermissions([
    //         'gestionar-personal',
    //         'gestionar-alumnos',
    //         'gestionar-asistencias',
    //         'ver-informes',
    //     ]);

    //     $coordinadora->syncPermissions([
    //         'gestionar-alumnos',
    //         'gestionar-cursos',
    //         'gestionar-asistencias',
    //         'ver-informes',
    //     ]);

    //     $maestro->syncPermissions([
    //         'gestionar-asistencias',
    //         'ver-informes',
    //         'crear-informes',
    //         'editar-informes',
    //     ]);

    //     // Actualizar caché
    //     app()[PermissionRegistrar::class]
    //         ->forgetCachedPermissions();
    // }
}
