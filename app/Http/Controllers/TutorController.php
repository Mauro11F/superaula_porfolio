<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Persona;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TutorController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Alumno $alumno)
    {
        // load() carga la relacion sobre el modelo ya cargado. no hace consulta nueva
        $datosAlumno = $alumno->load([
            'persona',
            'tutores.persona'
            ]);

        return view('admin.tutor.create', compact('datosAlumno'));
    }

    /**
     * datatable se usará para hacer las peticiones AJAX desde DataTables y devolver los datos en formato JSON.
     */
    public function datatable(Request $request, Alumno $alumno)
    {
        // 1. Capturamos los parámetros que envía DataTables
        $draw = $request->input('draw');
        $start = $request->input('start', 0);
        $length = $request->input('length', 10); // cada pagina mostrará 3 registros.
        $searchValue = $request->input('search')['value'] ?? '';

        // 2. Armamos la consulta base
        // whereDoesntHave() significa "traeme los tutores que NO tengan relación con...
        
        // 'alumnos' es la relacion entre Tutor y Alumno
        // segundo parámetro es una funccion anonima que recibe una $query que dentro de esa $query
        // debemos definir que condicion se debe cumplir para descartar ese Tutor
        $tutoresTodos = Tutor::whereDoesntHave('alumnos', function ($query) use ($alumno) {
                $query->where('alumnos.id', $alumno->id);
            })
            ->whereHas('persona', function ($query) {
                $query->where('estado', 'activo'); // Solo tutores activos
            })
            ->select('id', 'fkPersona', 'tipoTutor', 'telefono')
            ->with('persona:id,nombre,apellido,dni,foto')
            ->withCount('alumnos as total_alumnos_asignados');

        // 3. Aplicamos el filtro de búsqueda si el usuario escribió algo
        if (!empty($searchValue)) {
            $tutoresTodos->whereHas('persona', function ($q) use ($searchValue) {
                $q->where('dni', 'like', "%{$searchValue}%")
                ->orWhere('nombre', 'like', "%{$searchValue}%")
                ->orWhere('apellido', 'like', "%{$searchValue}%");
            });
        }

        // 4. Contamos el total ANTES de paginar (necesario para DataTables)
        $totalData = $tutoresTodos->count();

        // 5. Paginamos (traemos solo los tutores de la página actual) osea cada 3 tutores hasta que busque o de en siguiente en la tabla
        $tutores = $tutoresTodos->skip($start)->take($length)->get();

        // 6. Formateamos los datos para que el HTML de la tarjeta se genere en el JS
        $data = $tutores->map(function ($tutor) {
            return [
                'id' => $tutor->id,
                'dni' => $tutor->persona->dni,
                'nombre_completo' => $tutor->persona->nombre . ' ' . $tutor->persona->apellido,
                'tipoTutor' => $tutor->tipoTutor,
                'telefono' => $tutor->telefono,
                'foto' => Storage::url($tutor->persona->foto),
                'total_alumnos' => $tutor->total_alumnos_asignados
            ];
        });

        // 7. Devolvemos el JSON con el formato estricto de DataTables
        return response()->json([
            "draw" => intval($draw),
            "recordsTotal" => $totalData,
            "recordsFiltered" => $totalData, // En este caso, el total filtrado es el mismo que el total
            "data" => $data
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
    {
        // return response()->json(['datos' => $request->all(),'id' => $id]);
        
        $validacion = Validator::make($request->all(), [
            "nombre" => 'required|string|max:255',
            "apellido" => 'required|string|max:255',
            "dni" => 'required|string|max:10|unique:personas,dni',
            "telefono" => 'required|string|max:20',
            "genero" => ['required', Rule::in(['masculino', 'femenino', 'Otro'])],
            "correo" => 'required|email|max:255|unique:tutors,email',
            "direccion" => 'required|string|max:255',
            "foto" => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            "tipoTutor" => ['required', Rule::in(['Padre', 'Madre', 'Tio/a', 'Hermano/a', 'Otro'])],
            "observacion" => 'nullable|string|max:255'
        ]);

        if ($validacion->fails()) {
            return redirect()
            ->back()
            ->withFragment('tutores')
            ->withErrors($validacion)
            ->withInput()
            ->with('message', 'Problemas con Crear Tutor')
            ->with('type', 'error');
        }

        // Guardar los datos de Tutor, Persona y alumno_tutor
        DB::beginTransaction();

        try {
            // creacion de la ruta con el dni
            $dni = $request->input('dni');
            $basePath = "personas/{$dni}";

            // Guardado de archivos
            $fotoPath = $request->file('foto')->store("{$basePath}/foto", 'public');

            // Creamos a la Persona
            $persona = new Persona();
            $persona->nombre = $request->nombre;
            $persona->apellido = $request->apellido;
            $persona->dni = $request->dni;
            $persona->genero = $request->genero;
            $persona->fechaNacimiento = date('Y-m-d'); // Es necesario para Tutores y Personal ???
            $persona->fechaAlta = date('Y-m-d H:i:s');
            $persona->fechaBaja = null;
            $persona->foto = $fotoPath; // Directorio con la Foto
            $persona->estado = 'activo';
            $persona->save();

            // Creamos el Tutor
            $tutor = new Tutor();
            $tutor->fkPersona = $persona->id;
            $tutor->tipoTutor = $request->tipoTutor;
            $tutor->email = $request->correo;
            $tutor->direccion = $request->direccion;
            $tutor->telefono = $request->telefono;
            $tutor->save();
            // $tutor->observacion = $request->observacion; faltaría agregar a la tabla como un campo más
            
            // Guardar en su tabla intermedia
            // verificamos si existe el alumno
            $alumno = Alumno::findOrFail($id);
            // Guarda la relacion en la tabla pivote
            $alumno->tutores()->attach($tutor->id);

            DB::commit();

            return redirect()
                ->back()
                ->withFragment('tutores')
                ->with('message', 'Tutor Creado exitosamente')
                ->with('type', 'info');
            // return redirect()
            //     ->route('tutores.create', ['alumno' => $alumno->id])
            //     ->with('success', 'Tutor creado / asginado.');

        } catch (\Throwable $th) {
            DB::rollBack();

            // Borrar los archivos que se alcanzaron a subir
            Storage::disk('public')->deleteDirectory("personas/{$dni}");

            dd($th->getMessage(), $th->getFile(), $th->getLine()); // Para visualizar errores, pero se debe quitar el return claro
            
            // return redirect()->back()
            // ->withErrors(['error' => 'Ocurrió un error al guardar: ' . $th->getMessage()])
            // ->withInput();
            
        }

    }

    /** 
     * Guardar el Tutor Asignado 
    */
    public function asignarTutor(Request $request, $idAlumno)
    {
        $validacion = Validator::make($request->all(), [
            'fkTutor' => 'required|exists:tutors,id',
        ]);

        if ($validacion->fails()) {
            return redirect()
            ->back()
            ->withFragment('tutores')
            ->withErrors($validacion)
            ->withInput()
            ->with('message', 'El tutor que intentan asignar no existe...')
            ->with('type', 'error');
        }

        DB::begintransaction();

        try {
            // Buscamos el alumno
            $alumno = Alumno::findOrFail($idAlumno);
            $tutor = Tutor::findOrFail($request->fkTutor);

            // Verificar que el tutor ya no este asignado para evitar duplicados
            if ($alumno->tutores()->where('fkTutor', $request->fkTutor)->exists()) {
                return redirect()->back()->with('Warning', 'Este Tutor ya esta asignado a este Alumno');
            }
            
            // guardamos la relacion
            $alumno->tutores()->attach($request->fkTutor);

            if ($tutor->persona->estado == 'inactivo') {
                $tutor->persona->update([
                    'estado' => 'activo', // Registra la fecha y hora actual
                ]);
            }

            DB::commit();

            return redirect()
                ->back()
                ->withFragment('tutores')
                ->with('message', 'Tutor Asignado correctamente')
                ->with('type', 'info');
            // return redirect()
            // ->route('tutores.create', ['alumno' => $alumno->id])
            // ->with('success', 'Tutor existente asignado correctamente.');


        } catch (\Throwable $th) {

            DB::rollBack();
            
            return redirect()->back()
            ->withErrors(['error' => 'Ocurrió un error al guardar: ' . $th->getMessage()])
            ->withInput();
        }

        // return response()->json([
        //     'idTutor' => $request->fkTutor,
        //     'idAlumno' => $idAlumno,
        // ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tutor $tutor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tutor $tutor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $idTutor)
    {

        $tutor = Tutor::findOrFail($idTutor);
        $persona = $tutor->persona;

        $validacion = Validator::make($request->all(), [
            "nombre" => 'required|string|max:255',
            "apellido" => 'required|string|max:255',
            'dni' => 'required|string|max:10|unique:personas,dni,' . $persona->id,
            "telefono" => 'required|string|max:20',
            "genero" => ['required', Rule::in(['masculino', 'femenino', 'Otro'])],
            "correo" => 'required|email|max:255|unique:tutors,email,' . $tutor->id,
            "direccion" => 'required|string|max:255',
            "tipoTutor" => ['required', Rule::in(['Padre', 'Madre', 'Tio/a', 'Hermano/a', 'Otro'])],
            "observacion" => 'nullable|string|max:255'
        ]);

        if ($validacion->fails()) {
            return redirect()
            ->back()
            ->withFragment('tutores')
            ->withErrors($validacion)
            ->withInput()
            ->with('message', 'Problemas con Modificar Tutor')
            ->with('type', 'error');
        }

        DB::beginTransaction();

        try {

            $persona->nombre = $request->nombre;
            $persona->apellido = $request->apellido;
            $persona->dni = $request->dni;
            $persona->genero = $request->genero;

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
            
            $persona->save();

            $tutor->tipoTutor = $request->tipoTutor;
            $tutor->email = $request->correo;
            $tutor->direccion = $request->direccion;
            $tutor->telefono = $request->telefono;
            $tutor->save();

            DB::commit();

            // Redireccionamos a la lista de Tutores
            return redirect()
                ->back()
                ->withFragment('tutores')
                ->with('message', 'Tutor Actualizado correctamente')
                ->with('type', 'success');

        
        } catch (\Throwable $th) {
            DB::rollBack();

            dd($th->getMessage(), $th->getFile(), $th->getLine());

            return redirect()->back()
                ->withErrors(['error' => 'Ocurrió un error al guardar: ' . $th->getMessage()])
                ->withInput();
        }
        // return response()->json([
        //     'request' => $request->all(),
        //     'idTutor' => $idTutor
        // ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($idTutor, $idAlumno)
    {
        // La idea es "desasociar" al tutor del alumno elegido
        // pero si el tutor ya no cuenta con alumnos en el sistema 
        // se le daría de baja del mismo y se cambiaría su estado a "inactivo"
        DB::beginTransaction();
        try {
            
            $tutor = Tutor::findOrFail($idTutor);
            $alumno = Alumno::findOrFail($idAlumno);

            // rompemos la relacion en latabla intermedia
            $alumno->tutores()->detach($tutor->id);

            // Verificamos si el tutor se quedo sin alumnos
            if ($tutor->alumnos()->count() == 0) {
                $tutor->persona->update([
                    'estado' => 'inactivo',
                    'fechaBaja' => now(),
                ]);
            }
        
            DB::commit();

            return redirect()
                ->back()
                ->withFragment('tutores')
                ->with('message', 'Tutor eliminado correctamente')
                ->with('type', 'success');
        } catch (\Throwable $th) {

            DB::rollBack();
            dd($th->getMessage(), $th->getFile(), $th->getLine());

            return redirect()
                ->back()
                ->withFragment('tutores')
                ->with('error', 'Ocurrió un error al dar de baja al tutor: ' . $th->getMessage());
        }


        return response()->json([
            'idTutor' => $idTutor,
            'idAlumno' => $idAlumno
        ]);
    }
}
