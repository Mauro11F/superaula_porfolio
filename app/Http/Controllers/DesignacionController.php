<?php

namespace App\Http\Controllers;
use App\Models\Cohorte; 
use App\Models\Curso;
use App\Models\Materia;
use App\Models\Designacion;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\alert;

class DesignacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $designaciones=Designacion::with(
            'personal.persona','cohorte','curso','materia')
            ->join('cohortes', 'cohortes.id', '=', 'designacions.fkCohorte')
            ->select('designacions.*')
            ->orderBy('cohortes.CicloLectivo', 'desc')
            ->get();
        
        /*----------------------*/
         $inactivo = Designacion::with(
            'personal.persona', 'cohorte', 'curso', 'materia')
            ->join('cohortes', 'cohortes.id', '=', 'designacions.fkCohorte')
            ->onlyTrashed()
            ->select('designacions.*')             
            ->orderBy('cohortes.CicloLectivo', 'desc')
            ->get();
        return view('admin.designacion.index', compact('designaciones', 'inactivo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {           
        /*firstOrCreate() busca en la tabla cohortes una fila cuyo CicloLectivo coincida con $anioActual.
        Si la encuentra, la devuelve sin crear otra. Si no la encuentra, crea una fila con ese año y la devuelve.*/
        $anioActual = (string) now()->year;

        Cohorte::firstOrCreate([
            'CicloLectivo' => $anioActual,
        ]);

        $cohortes = Cohorte::orderByDesc('CicloLectivo')->get();
        $cursos = Curso::all();
        $materias = Materia::all();
        $designaciones = Designacion::withTrashed()
                        ->with('personal.persona','cohorte','curso','materia')->findOrFail($id);
        return view('admin.designacion.create', compact('cohortes', 'cursos', 'materias', 'designaciones'));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos=$request->validate([
        'fkPersonal' => ['required', 'exists:personals,id'],
        'fkCohorte' => ['required', 'exists:cohortes,id'],
        'fkCurso' => ['required', 'exists:cursos,id'],
        'fkMateria' => ['required', 'exists:materias,id'],
        'turno' => ['required', 'in:Mañana,Tarde'],
        'nombreAdmin'=> ['required','string', 'max:100']
        ]);

        // Verificamos si ya existe esta designación exacta
        $existe = Designacion::where('fkPersonal', $request->fkPersonal)
            ->where('fkCurso', $request->fkCurso)
            ->where('fkMateria', $request->fkMateria)
            ->where('fkCohorte', $request->fkCohorte)
            ->where('turno', $request->turno)
            ->exists();

        if ($existe) {
            return redirect()->back()
                ->with('message', 'Este profesor ya está designado a este curso y materia.')
                ->with('type', 'error')
                ->withInput()
                ->withErrors(['general' => 'Este profesor ya está designado a este curso y materia.']);
        }

        $designacion = DB::transaction(function () use ($datos) {
            return Designacion::create($datos);

        });

        return redirect()->route('designaciones.show', ['id' => $designacion->id])
            ->with('message', 'Designacion creada con exito.')
            ->with('type', 'success');;
    }
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        /*firstOrCreate() busca en la tabla cohortes una fila cuyo CicloLectivo coincida con $anioActual.
        Si la encuentra, la devuelve sin crear otra. Si no la encuentra, crea una fila con ese año y la devuelve.*/
        $anioActual = (string) now()->year;

        Cohorte::firstOrCreate([
            'CicloLectivo' => $anioActual,
        ]);

        $cohortes = Cohorte::orderByDesc('CicloLectivo')->get();
        $cursos = Curso::all();
        $materias = Materia::all();
        $designacion = Designacion::withTrashed()
            ->with('personal.persona', 'cohorte', 'curso', 'materia')
            ->findOrFail($id);
        $designaciones = Designacion::withTrashed()
            ->with('personal.persona', 'cohorte', 'curso', 'materia')
            ->where('fkPersonal', $designacion->fkPersonal)
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('admin.designacion.show', compact('cohortes', 'cursos', 'materias','designacion', 'designaciones'));
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cohortes = Cohorte::orderByDesc('CicloLectivo')->get();
        $cursos = Curso::all();
        $materias = Materia::all();
        $designaciones = Designacion::with('personal.persona','cohorte','curso','materia')->findOrFail($id);
        
        return view('admin.designacion.edit', compact('cohortes', 'cursos', 'materias', 'designaciones'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $datos=$request->validate([
        'fkPersonal' => ['required', 'exists:personals,id'],
        'fkCohorte' => ['required', 'exists:cohortes,id'],
        'fkCurso' => ['required', 'exists:cursos,id'],
        'fkMateria' => ['required', 'exists:materias,id'],
        'turno' => ['required', 'in:Mañana,Tarde']
        ]);

        DB::transaction(function () use ($datos, $id) {
            $designaciones = Designacion::findOrFail($id);
            $designaciones->update($datos);
        });

        return redirect()->route('designaciones.show', ['id' => $id])
            ->with('message', 'Designacion actualizada con exito.')
            ->with('type', 'info');;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        
        DB::transaction(function () use ($id) {
            $designaciones = Designacion::findOrFail($id);
            $designaciones->delete();            
        });

        return redirect()->route('designaciones.show', ['id' => $id])
        ->with('message', 'La Designación se dio de baja correctamente.')
        ->with('type', 'info');
    }

    public function mostrarSinDesignacion()
    {
        $personalesSinDesignacion = Personal::with('persona:id,nombre,apellido')
            ->whereDoesntHave('designaciones')
            ->get(['id', 'fkPersona', 'email']);

        return response()->json($personalesSinDesignacion);
    }

    public function primerDesignacion($id)
    {
        $anioActual = (string) now()->year;

        Cohorte::firstOrCreate([
            'CicloLectivo' => $anioActual,
        ]);

        $cohortes = Cohorte::orderByDesc('CicloLectivo')->get();
        $cursos = Curso::all();
        $materias = Materia::all();                
        $personal=Personal::select('id','fkPersona','email','telefono')
                            ->with('persona:id,nombre,apellido,dni,foto')
                            ->findOrFail($id);
        
        return view('admin.designacion.primera', compact('personal','materias','cursos','cohortes'));
    }

}
