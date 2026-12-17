<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Alumno;
use App\Models\Personal;
use App\Models\Matricula;
use App\Models\Designacion;
use App\Models\Tutor;
use App\Models\RegistroMedico;
use App\Models\InformePedagogico;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $usuario = auth()->user(); // mas que un error es uan advertencia que vsCode no reconoce el auth()
        /*
        |--------------------------------------------------------------------------
        | DIRECTORA Y SECRETARIA
        |--------------------------------------------------------------------------
        */

        if ($usuario->hasAnyRole(['Directora', 'Secretaria'])) {

            $totalAlumnos = Alumno::count();

            $totalPersonal = Personal::count();

            $totalMatriculas = Matricula::count();

            $totalDesignaciones = Designacion::count();

            $ultimosUsuarios = User::with('roles')
                ->latest()
                ->take(5)
                ->get();

            return view('home', compact(
                'totalAlumnos',
                'totalPersonal',
                'totalMatriculas',
                'totalDesignaciones',
                'ultimosUsuarios'
            ));
        }

        /*
        |--------------------------------------------------------------------------
        | COORDINADORA
        |--------------------------------------------------------------------------
        */

        if ($usuario->hasRole('Coordinadora')) {

            $totalAlumnos = Alumno::count();

            $totalMatriculas = Matricula::count();

            $totalTutores = Tutor::count();

            $totalRegistrosMedicos = RegistroMedico::count();

            $ultimosAlumnos = Alumno::with('persona')
                ->latest()
                ->take(5)
                ->get();

            return view('home', compact(
                'totalAlumnos',
                'totalMatriculas',
                'totalTutores',
                'totalRegistrosMedicos',
                'ultimosAlumnos'
            ));
        }

        /*
        |--------------------------------------------------------------------------
        | MAESTRO
        |--------------------------------------------------------------------------
        */

        if ($usuario->hasRole('Maestro')) {

            // Buscamos el registro de Personal asociado al usuario autenticado.
            $personal = Personal::where('fkUser', $usuario->id)->first();

            // Valores iniciales por si el usuario no tiene un registro de Personal.
            $misDesignaciones = collect();
            $informesRecientes = collect();
            $totalInformes = 0;
            $totalAlumnosCargo = 0;

            if ($personal) {

                // Designaciones pertenecientes exclusivamente a este maestro.
                // y SOLO del ciclo lectivo actual
                $cicloActual = date('Y'); // Devuelve "2026" (string)

                $misDesignaciones = Designacion::with([
                    'cohorte',
                    'curso',
                    'materia'
                ])
                    ->where('fkPersonal', $personal->id)
                    ->whereHas('cohorte', function ($query) use ($cicloActual) {
                        $query->where('CicloLectivo', $cicloActual);
                    })
                    ->latest()
                    ->get();

                // Informes vinculados a las designaciones de este maestro.
                $consultaInformes = InformePedagogico::whereHas(
                    'designacion',
                    function ($query) use ($personal) {
                        $query->where('fkPersonal', $personal->id);
                    }
                );

                $totalInformes = (clone $consultaInformes)->count();

                $informesRecientes = (clone $consultaInformes)
                    ->with([
                        'matricula.alumno.persona',
                        'designacion.curso',
                        'designacion.materia'
                    ])
                    ->latest()
                    ->take(5)
                    ->get();

                /*
                 * Las matrículas no tienen fkDesignacion.
                 * Relacionamos las matrículas con las designaciones
                 * mediante cohorte, curso, materia y turno.
                 */
                $totalAlumnosCargo = DB::table('matriculas as m')
                    ->join('designacions as d', function ($join) {
                        $join->on('m.fkCohorte', '=', 'd.fkCohorte')
                            ->on('m.fkCurso', '=', 'd.fkCurso')
                            ->on('m.fkMateria', '=', 'd.fkMateria')
                            ->on('m.turno', '=', 'd.turno');
                    })
                    ->where('d.fkPersonal', $personal->id)
                    ->whereNull('d.deleted_at')
                    ->whereNull('m.deleted_at')
                    ->distinct()
                    ->count('m.fkAlumno');
            }

            // return response()->json([
            //     'misDesignaciones' => $misDesignaciones,
            //     'totalAlumnosCargo' => $totalAlumnosCargo,
            //     'totalInformes' => $totalInformes,
            //     'informesRecientes' => $informesRecientes
            // ]);

            return view('home', compact(
                'misDesignaciones',
                'totalAlumnosCargo',
                'totalInformes',
                'informesRecientes'
            ));
        }

        /*
        |--------------------------------------------------------------------------
        | USUARIO SIN ROL RECONOCIDO
        |--------------------------------------------------------------------------
        */

        return view('home');
    }
}
