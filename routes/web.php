<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('auth');
Route::get('/admin', [App\Http\Controllers\HomeController::class, 'index'])->name('admin.index')->middleware('auth');


// Ruta protegida: SOLO Directora y Secretaria pueden crear
Route::middleware(['role:Directora|Secretaria'])->group(function () {
    // Rutas gestion Personal
    Route::get('/admin/personal', [App\Http\Controllers\PersonalController::class, 'index'])->name('personal.index')->middleware('auth');
    Route::get('/admin/personal/create', [App\Http\Controllers\PersonalController::class, 'create'])->name('personal.create')->middleware('auth');
    Route::post('/admin/personal/create', [App\Http\Controllers\PersonalController::class, 'store'])->name('personal.store')->middleware('auth');
    Route::get('/admin/personal/{id}', [App\Http\Controllers\PersonalController::class, 'show'])->name('personal.show')->middleware('auth');
    Route::get('/admin/personal/{id}/edit', [App\Http\Controllers\PersonalController::class, 'edit'])->name('personal.edit')->middleware('auth');
    Route::put('/admin/personal/{id}', [App\Http\Controllers\PersonalController::class, 'update'])->name('personal.update')->middleware('auth');
    Route::delete('/admin/personal/{id}', [App\Http\Controllers\PersonalController::class, 'destroy'])->name('personal.destroy')->middleware('auth');

    // Rutas Designaciones
    Route::get('/admin/designaciones', [App\Http\Controllers\DesignacionController::class, 'index'])->name('designaciones.index')->middleware('auth');
    Route::get('/admin/designaciones/{id}/create', [App\Http\Controllers\DesignacionController::class, 'create'])->name('designaciones.create')->middleware('auth');
    Route::post('/admin/designaciones/create', [App\Http\Controllers\DesignacionController::class, 'store'])->name('designaciones.store')->middleware('auth');
    Route::get('/admin/designaciones/{id}/primera', [App\Http\Controllers\DesignacionController::class, 'primerDesignacion'])->name('designaciones.primera')->middleware('auth');
    Route::get('/admin/designaciones/mostrarSinDesignacion', [App\Http\Controllers\DesignacionController::class, 'mostrarSinDesignacion'])->name('designaciones.mostrarSinDesignacion')->middleware('auth');
    Route::get('/admin/designaciones/{id}', [App\Http\Controllers\DesignacionController::class, 'show'])->name('designaciones.show')->middleware('auth');
    Route::get('/admin/designaciones/{id}/edit', [App\Http\Controllers\DesignacionController::class, 'edit'])->name('designaciones.edit')->middleware('auth');
    Route::put('/admin/designaciones/{id}', [App\Http\Controllers\DesignacionController::class, 'update'])->name('designaciones.update')->middleware('auth');
    Route::delete('/admin/designaciones/{id}', [App\Http\Controllers\DesignacionController::class, 'destroy'])->name('designaciones.destroy')->middleware('auth');
});

Route::middleware(['role:Directora|Secretaria|Coordinadora'])->group(function () {
    // Rutas Matricula
    Route::get('/admin/matricula', [App\Http\Controllers\MatriculaController::class, 'index'])->name('matricula.index')->middleware('auth');
    Route::get('/admin/matricula/{id}/create', [App\Http\Controllers\MatriculaController::class, 'create'])->name('matricula.create')->middleware('auth');
    Route::post('/admin/matricula/create', [App\Http\Controllers\MatriculaController::class, 'store'])->name('matricula.store')->middleware('auth');
    Route::get('/admin/matricula/{id}/primera', [App\Http\Controllers\MatriculaController::class, 'primerMatriculacion'])->name('matricula.primera')->middleware('auth');
    Route::get('/admin/matricula/mostrarSinMatricula', [App\Http\Controllers\MatriculaController::class, 'mostrarSinMatricula'])->name('matricula.mostrarSinMatricula')->middleware('auth');
    Route::get('/admin/matricula/{id}', [App\Http\Controllers\MatriculaController::class, 'show'])->name('matricula.show')->middleware('auth');
    Route::get('/admin/matricula/{id}/edit', [App\Http\Controllers\MatriculaController::class, 'edit'])->name('matricula.edit')->middleware('auth');
    Route::put('/admin/matricula/{id}', [App\Http\Controllers\MatriculaController::class, 'update'])->name('matricula.update')->middleware('auth');
    Route::delete('/admin/matricula/{id}', [App\Http\Controllers\MatriculaController::class, 'destroy'])->name('matricula.destroy')->middleware('auth');

    // Rutas de Gestion Alumnos
    Route::get('/admin/alumnos', [App\Http\Controllers\AlumnoController::class, 'index'])->name('alumnos.index')->middleware('auth');
    Route::get('/admin/alumnos/create', [App\Http\Controllers\AlumnoController::class, 'create'])->name('alumnos.create')->middleware('auth');
    Route::post('/admin/alumnos/create', [App\Http\Controllers\AlumnoController::class, 'store'])->name('alumnos.store')->middleware('auth');
    Route::get('/admin/alumno/{id}', [App\Http\Controllers\AlumnoController::class, 'show'])->name('alumnos.show')->middleware('auth');
    Route::get('/admin/alumno/{id}/edit', [App\Http\Controllers\AlumnoController::class, 'edit'])->name('alumnos.edit')->middleware('auth');
    Route::put('/admin/alumno/{id}', [App\Http\Controllers\AlumnoController::class, 'update'])->name('alumnos.update')->middleware('auth');
    Route::delete('/admin/alumno/{id}', [App\Http\Controllers\AlumnoController::class, 'destroy'])->name('alumnos.destroy')->middleware('auth');

    // Ruta para la petición AJAX de DataTables
    Route::get('/admin/alumnos/{alumno}/tutores/datatable', [App\Http\Controllers\TutorController::class, 'datatable'])->name('tutores.datatable')->middleware('auth');

    // Manejar Tutores
    Route::get('/admin/tutores/create/{alumno}', [App\Http\Controllers\TutorController::class, 'create'])->name('tutores.create')->middleware('auth');
    Route::post('/admin/tutores/create/{alumno}', [App\Http\Controllers\TutorController::class, 'store'])->name('tutores.store')->middleware('auth');
    Route::post('/admin/tutores/asignar/{alumno}', [App\Http\Controllers\TutorController::class, 'asignarTutor'])->name('tutores.asignar')->middleware('auth');
    Route::put('/admin/tutor/{id}', [App\Http\Controllers\TutorController::class, 'update'])->name('tutor.update')->middleware('auth');
    Route::delete('/admin/tutor/{idTutor}/alumno/{idAlumno}', [App\Http\Controllers\TutorController::class, 'destroy'])->name('tutor.destroy')->middleware('auth');

    // Manejar Documentos Médicos
    Route::post('/admin/documentos/{alumno}', [App\Http\Controllers\RegistroMedicoController::class, 'store'])->name('documentos.store')->middleware('auth');

});

Route::middleware(['role:Maestro'])->group(function () {
    // Rutas de Gestion de Informes Pedagógicos
    Route::get('/admin/misCursos', [App\Http\Controllers\InformePedagogicoController::class, 'misCursos'])->name('informes.misCursos')->middleware('auth');
    Route::get('/admin/misCursos/listaAlumnos/{designacion}', [App\Http\Controllers\InformePedagogicoController::class, 'alumnos'])->name('informes.alumnos')->middleware('auth');
    Route::get('/admin/misCursos/informes/create/{designacion}/{matricula}', [App\Http\Controllers\InformePedagogicoController::class, 'create'])->name('informes.create')->middleware('auth');
    Route::post('/admin/misCursos/informes', [App\Http\Controllers\InformePedagogicoController::class, 'store'])->name('informes.store')->middleware('auth');
    Route::get('/admin/misCursos/informes/{designacion}/{matricula}', [App\Http\Controllers\InformePedagogicoController::class, 'historial'])->name('informes.historial')->middleware('auth'); // ver historial de informes de ese alumno
});

Route::middleware(['role:Directora|Secretaria|Coordinadora|Maestro'])->group(function () {
// show para misCursos e historial de informes de ese alumno
    Route::get('/admin/misCursos/informe/{id}', [App\Http\Controllers\InformePedagogicoController::class, 'show'])->name('informes.show')->middleware('auth');
});

Route::middleware(['role:Directora|Secretaria|Coordinadora'])->group(function () {
    // Rutas del Historico de Informes Pedagógicos
    Route::get('/admin/historial', [App\Http\Controllers\InformePedagogicoController::class, 'historialAlumnos'])->name('informes.todos.alumnos')->middleware('auth');
    Route::get('/admin/historial/{alumnos}/Informes', [App\Http\Controllers\InformePedagogicoController::class, 'historialCompleto'])
        ->name('informes.alumno.historial')
        ->middleware('auth');
});
