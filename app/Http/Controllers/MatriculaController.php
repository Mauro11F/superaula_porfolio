<?php

namespace App\Http\Controllers;
use App\Models\Cohorte; 
use App\Models\Curso;
use App\Models\Materia;
use App\Models\Alumno;
use App\Models\Matricula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MatriculaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matricula=Matricula::with(
            'alumno.persona','cohorte','curso','materia')
            ->join('cohortes', 'cohortes.id', '=', 'matriculas.fkCohorte')
            ->select('Matriculas.*')
            ->orderBy('cohortes.CicloLectivo', 'desc')
            ->get();
        
        /*----------------------*/
         $inactivo = Matricula::with(
            'alumno.persona', 'cohorte', 'curso', 'materia')
            ->join('cohortes', 'cohortes.id', '=', 'matriculas.fkCohorte')
            ->onlyTrashed()
            ->select('matriculas.*')             
            ->orderBy('cohortes.CicloLectivo', 'desc')
            ->get();
        return view('admin.matricula.index', compact('matricula', 'inactivo'));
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
        $matricula = Matricula::withTrashed()
                    ->with('alumno.persona','cohorte','curso','materia')->findOrFail($id);
        return view('admin.matricula.create', compact('cohortes', 'cursos', 'materias', 'matricula'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos=$request->validate([
        'fkAlumno' => ['required', 'exists:alumnos,id'],
        'fkCohorte' => ['required', 'exists:cohortes,id'],
        'fkCurso' => ['required', 'exists:cursos,id'],
        'fkMateria' => ['required', 'exists:materias,id'],
        'turno' => ['required', 'in:Mañana,Tarde'],
        'nombreAdmin'=> ['required','string', 'max:100']
        ]);

        // Verificamos si ya existe esta Matricula exacta
        $existe = Matricula::where('fkAlumno', $request->fkAlumno)
            ->where('fkCohorte', $request->fkCohorte)
            ->where('fkCurso', $request->fkCurso)
            ->where('fkMateria', $request->fkMateria)
            ->where('turno', $request->turno)
            ->exists();

        if ($existe) {
            return redirect()->back()
                ->with('message', 'Esta matricula ya existe.')
                ->with('type', 'error')
                ->withInput()
                ->withErrors(['general' => 'Este alumno ya está matriculado en este curso y materia.']);
        }

        $matricula=DB::transaction(function () use ($datos) {
            return Matricula::create($datos);

        });

        return redirect()->route('matricula.show', ['id' => $matricula->id])
            ->with('message', 'Matricula creada con exito.')
            ->with('type', 'success');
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
        $matricula = Matricula::withTrashed()
            ->with('alumno.persona', 'cohorte', 'curso', 'materia')
            ->findOrFail($id);
        $matriculas = Matricula::withTrashed()
            ->with('alumno.persona', 'cohorte', 'curso', 'materia')
            ->where('fkAlumno', $matricula->fkAlumno)
            ->orderBy('updated_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();
        return view('admin.matricula.show', compact('cohortes', 'cursos', 'materias','matricula', 'matriculas'));
      
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cohortes = Cohorte::orderByDesc('CicloLectivo')->get();
        $cursos = Curso::all();
        $materias = Materia::all();
        $matricula = Matricula::with('alumno.persona','cohorte','curso','materia')->findOrFail($id);
        return view('admin.matricula.edit', compact('cohortes', 'cursos', 'materias', 'matricula'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $datos=$request->validate([
        'fkAlumno' => ['required', 'exists:alumnos,id'],
        'fkCohorte' => ['required', 'exists:cohortes,id'],
        'fkCurso' => ['required', 'exists:cursos,id'],
        'fkMateria' => ['required', 'exists:materias,id'],
        'turno' => ['required', 'in:Mañana,Tarde']
        ]);

        DB::transaction(function () use ($datos, $id) {
            $matricula = Matricula::findOrFail($id);
            $matricula->update($datos);
        });

        return redirect()->route('matricula.show', ['id' => $id])
            ->with('message', 'Matricula actualizada  successfully.')
            ->with('type', 'info');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         DB::transaction(function () use ($id) {
            $matricula = Matricula::findOrFail($id);
            $matricula->delete();            
        });

        return redirect()->route('matricula.show', ['id' => $id])
        ->with('message', 'Designación eliminada correctamente.')
        ->with('type', 'info');
    }

     public function mostrarSinMatricula()
    {
        $alumnosSinMaticula = Alumno::with('persona:id,nombre,apellido')
            ->whereDoesntHave('matricula')
            ->get(['id', 'fkPersona', 'grupoSanguineo']);

        return response()->json($alumnosSinMaticula);
    }

    public function primerMatriculacion($id)
    {
        $anioActual = (string) now()->year;

        Cohorte::firstOrCreate([
            'CicloLectivo' => $anioActual,
        ]);

        $cohortes = Cohorte::orderByDesc('CicloLectivo')->get();
        $cursos = Curso::all();
        $materias = Materia::all();                
        $alumno=Alumno::select('id','fkPersona','grupoSanguineo')
                            ->with('persona:id,nombre,apellido,dni,fechaNacimiento,foto')
                            ->findOrFail($id);
        
        return view('admin.matricula.primera', compact('alumno','materias','cursos','cohortes'));
    }
}
