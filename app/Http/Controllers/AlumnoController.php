<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Persona;
use App\Models\RegistroMedico;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AlumnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alumnos = Alumno::with(
            'persona',
            'tutores.persona',
        )
        ->orderBy('id', 'desc')
        ->get();

        // ->whereHas('persona', function ($query) {
        //     $query->where('estado', 'activo'); 
        // })

        // return response()->json($alumnos);
        return view('admin.alumno.index', compact('alumnos'));
        
        // echo "Hola desde el controlador de alumnos";
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Podriamos traer los datos de "grupoSanguineo" y "genero"
        // Al final es muy complejo desarmar un valor del tipo "enum". Mejor hardcodeamos el dato en la vista
        
        return view('admin.alumno.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return response()->json($request->all());
        // verificacion de datos el 'estado' lo manejamos internamente en la creacion
        $validacion = Validator::make($request->all(), [
            "nombre" => 'required|string|max:255',
            "apellido" => 'required|string|max:255',
            "dni" => 'required|string|max:8|unique:personas,dni',
            "fechaNacimiento" => 'required|date',
            "genero" => ['required', Rule::in(['masculino', 'femenino', 'Otro'])],
            "grupoSanguineo" => ['required', Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            "certificado_discapacidad" => 'required|file|mimes:pdf,docx|max:5120',
            "calendario_vacunacion" => 'required|file|mimes:pdf,docx|max:5120',
            "otros_documentos" => 'nullable|file|mimes:pdf,docx|max:5120',
            "foto" => 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        if ($validacion->fails()) {
            return redirect()
            ->back()
            ->withErrors($validacion)
            ->withInput()
            ->with('message', 'Problemas con Crear Alumno')
            ->with('type', 'error');
        }
            
        // Guardamos los datos del Alumno, Persona y registroMedicos
        // transaccion: si algo falla, no quedaría basura en la DB
        DB::beginTransaction();

        try {
            $dni = $request->input('dni');
            $basePath = "personas/{$dni}";

            // Guardado de archivos
            $fotoPath = $request->file('foto')
            ->store("{$basePath}/foto", 'public');
            
            // Creamos a la Persona
            $persona = new Persona();
            $persona->nombre = $request->nombre;
            $persona->apellido = $request->apellido;
            $persona->dni = $request->dni;
            $persona->genero = $request->genero;
            $persona->fechaNacimiento = $request->fechaNacimiento;
            $persona->fechaAlta = date('Y-m-d H:i:s');
            $persona->fechaBaja = null;
            $persona->foto = $fotoPath; // Directorio con la Foto
            $persona->estado = 'activo'; // El usuario creado siempre es activo
            $persona->save();

            // Creamos el Alumno
            $alumno = new Alumno();
            $alumno->fkPersona = $persona->id;
            $alumno->grupoSanguineo = $request->grupoSanguineo;
            $alumno->save();
            
            // Registro medicos
            $archivosMedicos = [
                'certificado_discapacidad' => 'calendarioVacunacion',
                'calendario_vacunacion' => 'certificadoDiscapacidad',
                'otros_documentos' => 'otros',
            ];

            foreach ($archivosMedicos as $inputName => $tipoDB) {
                if ($request->hasFile($inputName)) {
                    // 1_ guardamos el archivo 
                    $ruta = $request->file($inputName)->store("{$basePath}/medicos", 'public');
    
                    // 2. Creamos el registro en la tabla
                    $alumno->registrosMedicos()->create([
                        'tipoArchivo' => $tipoDB,
                        'archivo' => $ruta,
                        'descripcion' => ($tipoDB == 'otros') ? 'Documento adicional' : null,
                    ]);
                }
            }

            DB::commit();

            // Redireccionamos al siguiente paso que va a ser la carga de Tutor
            return redirect()
                ->route('tutores.create', ['alumno' => $alumno->id])
                ->with('message', 'Paso 1 realizado... Alumno creado.')
                ->with('type', 'info');
                


        } catch (\Throwable $th) {
            DB::rollBack();

            // Borrar los archivos que se alcanzaron a subir
            Storage::disk('public')->deleteDirectory("personas/{$dni}");

            dd($th->getMessage(), $th->getFile(), $th->getLine());

            return redirect()->back()
                ->withErrors(['error' => 'Ocurrió un error al guardar: ' . $th->getMessage()])
                ->withInput();
        }

        // return redirect()
        // ->route('tutores.create')
        // ->with('success', 'Alumno creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $datosAlumno = Alumno::with(
            'persona',
            'registrosMedicos',
            'tutores.persona',
        )->findOrFail($id);

        // return response()->json($datosAlumno);
        return view('admin.alumno.show', compact('datosAlumno'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Los parámetros que pasemos a las vistas deben ser los mismos
        // a los que pasamos en las vista de crear Tutor
        // cambiar $alumnoTutores por $datosAlumno
        $datosAlumno = Alumno::with([
            'persona',
            'registrosMedicos' => function ($query) {
                $query->orderByDesc('fechaAlta');
            },
            'tutores' => function ($query) {
                $query->orderByDesc('created_at');
            },
            'tutores.persona',
        ])
        ->findOrFail($id);

        
        // ->whereHas('persona', function ($query) {
        //     $query->where('estado', 'activo');
        // })

        return view('admin.alumno.edit', compact('datosAlumno'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $idAlumno)
    {

        $alumno = Alumno::findOrFail($idAlumno);
        $persona = $alumno->persona;


        $validacion = Validator::make($request->all(), [
            "nombre" => 'required|string|max:255',
            "apellido" => 'required|string|max:255',
            'dni' => 'required|string|max:8|unique:personas,dni,' . $persona->id,
            "fechaNacimiento" => 'required|date',
            "genero" => ['required', Rule::in(['masculino', 'femenino', 'Otro'])],
            "grupoSanguineo" => ['required', Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            "foto" => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($validacion->fails()) {
            return redirect()
            ->back()
            ->withErrors($validacion)
            ->withInput()
            ->with('message', 'Problemas con Modificar Alumno')
            ->with('type', 'error');
        }

        // Modificar datos en Persona - Alumno
        DB::beginTransaction();

        try {
            
            // $alumno = Alumno::findOrFail($idAlumno);
            
            // Modificamos ese Persona 1ero
            // Accedemos a su Persona a traves de la relacion
            // $persona = $alumno->persona;

            $persona->nombre = $request->nombre;
            $persona->apellido = $request->apellido;
            $persona->dni = $request->dni;
            $persona->genero = $request->genero;
            $persona->fechaNacimiento = $request->fechaNacimiento;

            if ($request->hasFile('foto')) {
                // Guardamos la nueva foto
                $dni = $request->dni;
                $fotoPath = $request->file('foto')->store("personas/{$dni}/foto", 'public');

                // Borramos la anterior si existe
                if ($persona->foto && Storage::disk('public')->exists($persona->foto)) {
                     Storage::disk('public')->delete($persona->foto);
                }
                
                $persona->foto = $fotoPath; // Directorio con nueva foto (nombre foto)
            }
            
            if ($request->has('estado') && $request->estado === 'activo') {
                // Si lo están reactivando, cambiamos el estado y limpiamos la fecha de baja
                $persona->estado = 'activo';
                $persona->fechaBaja = null;
                
            }

            $persona->save();

            // Modificamos ese Alumno
            $alumno->grupoSanguineo = $request->grupoSanguineo;
            $alumno->save();

            DB::commit();

            // Redireccionamos a la lista de alumnos
            return redirect()
                ->route('alumnos.edit', ['id' => $alumno->id])
                ->with('message', 'Alumno Modificado exitosamente...')
                ->with('type', 'success');


        } catch (\Throwable $th) {
             DB::rollBack();

            // Si se subió una foto nueva y falló el guardado, borramos SOLO esa foto nueva
            if (isset($fotoPath) && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }

            dd($th->getMessage(), $th->getFile(), $th->getLine());

            // Loguear el error para debug
            \Illuminate\Support\Facades\Log::error('Error al actualizar alumno: ' . $th->getMessage());

            return redirect()->back()
                ->withErrors(['error' => 'Ocurrió un error al guardar: ' . $th->getMessage()])
                ->withInput();
        }

        // return response()->json([
        //     'datos' => $request->all(),
        //     'alumno' => $idAlumno
        // ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $alumno = Alumno::with('persona')->findOrFail($id);

            $alumno->persona->update([
                'estado' => 'inactivo',
                'fechaBaja' => now(),
            ]);

            return redirect()->route('alumnos.index')
            ->with('message', 'Alumno dado de baja correctamente.')
            ->with('type', 'success');
            
        } catch (\Throwable $th) {

            return redirect()->back()
            ->with('message', 'Error al dar de baja: ' . $th->getMessage())
            ->with('type', 'error');
        }
    }
}
