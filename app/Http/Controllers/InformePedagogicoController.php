<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Designacion;
use App\Models\InformePedagogico;
use App\Models\Matricula;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class InformePedagogicoController extends Controller
{
    // Designaciones de este Maestro
    public function misCursos()
    {
        // Por alguna razon "Auth::user()" me trae id del user pero
        // al hacer "Auth::user()->personal" el id me cambia al del personal y del user queda fkUser
        $personal = Auth::user()->personal;

        if (!$personal) {
            abort(403, 'El usuario no tiene un registro de Personal asociado.');
        }

        // Traemos el ciclo lectivo actual (el año actual, ej: "2026")
        $cicloActual = date('Y');

        // Buscar las designaciones de ese maestro
        $designaciones = Designacion::with([
            'cohorte',
            'curso',
            'materia'
        ])
        ->where('fkPersonal', $personal->id)
        ->whereHas('cohorte', function ($query) use ($cicloActual) {
            $query->where('CicloLectivo', $cicloActual);
        })
        ->get()
        ->sortByDesc('cohorte.CicloLectivo')
        ->values(); // Opcional: reinicia los índices del array (0, 1, 2...)
        // Ordena en memoria. No recomendable si son muchos registros.

        // return response()->json($designaciones);
        return view('admin.informes.misCursos', compact('designaciones'));
    }

    // Alumnos relacionados con este maestro
    public function alumnos($idDesignacion)
    {

        // Obtener el Personal del maestro autenticado
        $personal = Auth::user()->personal;

        if (!$personal) {
            abort(403, 'El usuario no tiene un registro de Personal asociado.');
        }

        // Buscar la designación y comprobar que pertenezca al maestro
        $designacion = Designacion::with([
            'cohorte',
            'curso',
            'materia'
        ])
        ->where('id', $idDesignacion)
        ->where('fkPersonal', $personal->id)
        ->firstOrFail();

        // Buscar las matriculaciones del mismo contexto académico
        $matriculas = Matricula::with('alumno.persona')
        ->where('fkCohorte', $designacion->fkCohorte)
        ->where('fkCurso', $designacion->fkCurso)
        ->where('fkMateria', $designacion->fkMateria)
        ->where('turno', $designacion->turno)
        ->with(['informesPedagogicos' => function ($query) use ($designacion) {
            $query->where('fkDesignacion', $designacion->id)
            ->orderByDesc('updated_at')
            ->orderByDesc('periodo')
            ->limit(1);
        }])->get();


        // return response()->json([
        //     'designacion' => $designacion,
        //     'matriculas' => $matriculas
        // ]);
        
        return view('admin.informes.misAlumnos', compact(
            'designacion',
            'matriculas'
        ));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.informes.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($idDesignacion, $idMatricula)
    {
        /// Buscamos la matrícula con los datos del alumno
        $matricula = Matricula::with('alumno.persona')->findOrFail($idMatricula);
        
        // Buscamos la designación con los datos del profesor y materia
        $designacion = Designacion::with(['personal.persona','curso', 'materia', 'cohorte'])->findOrFail($idDesignacion);

        // Calculamos el trimestre actual según el mes en que estamos
        $mesActual = now()->month;
        $trimestreActual = 1; // Por defecto

        if ($mesActual >= 3 && $mesActual <= 5) {
            $trimestreActual = 1;
        } elseif ($mesActual >= 6 && $mesActual <= 8) {
            $trimestreActual = 2;
        } elseif ($mesActual >= 9 && $mesActual <= 12) {
            $trimestreActual = 3;
        }

        return view('admin.informes.create', compact('matricula', 'designacion', 'trimestreActual'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validación básica
        $validacion = Validator::make($request->all(), [
            'fkMatricula' => 'required|exists:matriculas,id',
            'fkDesignacion' => 'required|exists:designacions,id',
            'situacionActual' => 'required|string|max:5000',
            'objetivos' => 'required|string|max:5000',
            'estrategias' => 'required|string|max:5000',
            'avancesYdificultades' => 'required|string|max:5000',
            'proximosPasos' => 'required|string|max:5000',
            'estadoProgreso' => ['required', Rule::in(['en_desarrollo', 'progreso_favorable', 'requiere_acompanamiento'])],
            'periodo' => 'required|string',
            'archivo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        if ($validacion->fails()) {
            return redirect()
            ->back()
            ->withErrors($validacion)
            ->withInput()
            ->with('message', 'Problemas con Crear Informe')
            ->with('type', 'error');
        }

        // return response()->json($request->all());
        try {
            $archivoPath = null;
            if ($request->hasFile('archivo')) {
                // Lo guardamos en una carpeta específica
                $archivoPath = $request->file('archivo')
                ->store('informes_pedagogicos', 'public');
            }

            // 2. Crear el Informe
            InformePedagogico::create([
                'fkDesignacion' => $request->fkDesignacion,
                'fkMatricula' => $request->fkMatricula,
                'situacionActual' => $request->situacionActual,
                'objetivos' => $request->objetivos,
                'estrategias' => $request->estrategias,
                'avancesYdificultades' => $request->avancesYdificultades,
                'proximosPasos' => $request->proximosPasos,
                'estadoProgreso' => $request->estadoProgreso,
                'periodo' => $request->periodo,
                'archivo' => $archivoPath,
            ]);

            // 3. Volver a la lista de alumnos
            // Necesitamos la designación para saber a qué lista volver
            return redirect()
                ->route('informes.alumnos', $request->fkDesignacion)
                ->with('message', 'Informe Creado.')
                ->with('type', 'success');

        } catch (\Throwable $th) {

            if (isset($archivoPath) && Storage::disk('public')->exists($archivoPath)) {
                Storage::disk('public')->delete($archivoPath);
            }

            return redirect()->back()
                ->with('message', 'Error al guardar el informe: ' . $th->getMessage())
                ->with('type', 'error')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Cargamos el informe con todas sus relaciones (alumno, materia, maestro)
        $informe = InformePedagogico::with([
            'matricula.alumno.persona', 
            'designacion.materia', 
            'designacion.curso',
            'designacion.personal.persona'
        ])->findOrFail($id);

        // Si la peticion viene de un ajax... trael el partial
        if (request()->ajax()) {
            return view('admin.partials._modal_mostrar_informe_pedagogico', compact('informe'));
        }

        return view('admin.informes.show', compact('informe'));
    }

    // Historial de registro de informes pedagogicos
    public function historial($idDesignacion, $idMatricula)
    {
        // 1. Traemos los datos del alumno y la designación (para la cabecera)
        $matricula = Matricula::with([
            'alumno.persona',
            'curso',
            'cohorte'
        ])->findOrFail($idMatricula);

        $designacion = Designacion::with([
            'personal.persona',
            'materia'])
        ->findOrFail($idDesignacion);

        // 2. Traemos el historial de informes ordenados del más nuevo al más viejo
        $informes = InformePedagogico::where('fkMatricula', $idMatricula)
            ->where('fkDesignacion', $idDesignacion)
            ->orderBy('created_at', 'desc') // Ordenamos por fecha (o por created_at)
            ->get();

        // return response()->json([
        //     'matricula' => $matricula,
        //     'designacion' => $designacion,
        //     'informes' => $informes,
        // ]);

        return view('admin.informes.historial', compact('matricula', 'designacion', 'informes'));
    }

    // ---------------------------
    // Metodos para el historial completo de informes pedagogicos
    // ---------------------------

    public function historialAlumnos()
    {
        $alumnos = Alumno::with([
            'persona',
            'matricula' => function ($query) {
                $query->withTrashed();
            },
            'matricula.curso', 
            'matricula.materia',
            'matricula.informesPedagogicos' => function($query) { // Traemos los informes ordenados para sacar la fecha del último
                $query->latest();
            }
        ])->whereHas('matricula', function ($query) {
            $query->withTrashed()
                ->whereHas('informesPedagogicos');
        })
        ->get();
        

        // Calculamos las estadísticas para las tarjetas
        $alumnosConInformes = $alumnos->count(); // Tanto activos como inactivos
        
        // Cantidad de informes en este Ciclo Lectivo
        $totalInformesCicloActual = InformePedagogico::whereHas('matricula.cohorte', function ($query) {
            $query->where('CicloLectivo', date('Y'));
        })->count();

        // Total de informes pedagógicos en TODO el sistema
        $totalInformes = InformePedagogico::count();

        $alumnos = $alumnos->sortByDesc(function ($alumno) {
            return $alumno->matricula
                ->flatMap(function ($matricula) {
                    return $matricula->informesPedagogicos;
                })
                ->max('created_at');
        })->values();

        return view('admin.historial.index', compact(
            'alumnos', 
            'alumnosConInformes', 
            'totalInformesCicloActual', 
            'totalInformes'
        ));
    }

    public function historialCompleto($idAlumno)
    {
        // Buscamos al alumno y cargamos toda su trayectoria pedagógica
        $alumno = Alumno::with([
        'persona',
        'matricula' => function ($query) {
            $query->withTrashed()
            ->whereHas('informesPedagogicos')
            ->with([
                'cohorte',
                'curso',
                'materia',
                'informesPedagogicos' => function ($query) {
                    $query->with([
                        'designacion' => function ($q) {
                            $q->withTrashed(); // <-- TRAEMOS LA DESIGNACIÓN AUNQUE ESTÉ ELIMINADA
                        },
                        'designacion.personal.persona' // Y las relaciones anidadas
                    ])
                    ->orderByDesc('created_at');
                }
            ]);
        }

        ])->findOrFail($idAlumno);

        // Todos los ciclos
        $matriculasPorCiclo = $alumno->matricula
        ->groupBy(function ($matricula) {
            return $matricula->cohorte->CicloLectivo;
        })
        ->sortKeysDesc();

        // Reunimos todos los informes de todas las matrículas del alumno
        $informes = $alumno->matricula
            ->flatMap(function ($matricula) {
                return $matricula->informesPedagogicos;
            })
            ->sortByDesc('created_at')
            ->values();
        
        $informesPorMatricula = $alumno->matricula->mapWithKeys(function ($matricula) {
            return [
                $matricula->id => $matricula->informesPedagogicos->map(function ($informe) {

                    return [
                        'id' => $informe->id,
                        'fecha' => $informe->created_at->format('d/m/Y'),
                        'periodo' => $informe->periodo,
                        'docente' => $informe->designacion->personal->persona->nombre
                            . ' ' .
                            $informe->designacion->personal->persona->apellido,
                        'estado' => $informe->estadoProgreso,
                    ];

                })->values()
            ];

        });


        return view('admin.historial.historial_alumno', compact('alumno','informes', 'informesPorMatricula', 'matriculasPorCiclo'));
    }
}
