<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\Personal;
use App\Models\User;
use App\Models\Formacion;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PersonalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personal = Personal::with(
            'persona',
            'user.roles'
        )
        ->orderBy('id', 'desc')
        ->get();

        // ->whereHas('persona', function ($query) {
        //     $query->where('estado', 'activo'); 
        // })

        // return response()->json($personal);
        return view('admin.personal.index', compact('personal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.personal.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return response()->json($request->all());
        $validacion = Validator::make($request->all(), [
            "nombre" => 'required|string|max:255',
            "apellido" => 'required|string|max:255',
            "genero" => ['required', Rule::in(['masculino', 'femenino', 'Otro'])],
            "direccion" => 'required|string|max:255',
            "correo" => 'required|email|max:255|unique:users,email',
            "dni" => 'required|string|max:8|unique:personas,dni',
            "telefono" => 'required|string|max:255',
            'rol' => 'required|exists:roles,name', // Valida que el rol exista en Spatie
            "formacion" => 'required|string|max:255',
            "institucion" => 'required|string|max:255',
            "archivo" => 'required|file|mimes:pdf,docx|max:5120',
            "foto" => 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        if ($validacion->fails()) {
            return redirect()
            ->back()
            ->withErrors($validacion)
            ->withInput()
            ->with('message', 'Problemas con Crear Personal')
            ->with('type', 'error');
        }
        
        // Hay que guardar en latabla *Persona*, *Personal*, *User*, y tambien *Formacion*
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
            $persona->estado = 'activo'; // activo cuandro se lo crea
            $persona->save();
            
            // Crear el User (La cuenta de acceso)
            $user = new User();
            $user->name = $persona->nombre . ' ' . $persona->apellido;
            $user->email = $request->correo;
            $user->password = Hash::make($dni);
            $user->save();

            // Asignar el Rol con Spatie
            $user->assignRole($request->rol);

            // Creamos el Personal
            $personal = new Personal();
            $personal->fkPersona = $persona->id;
            $personal->fkUser = $user->id;
            $personal->email = $request->correo;
            $personal->direccion = $request->direccion;
            $personal->telefono = $request->telefono;
            $personal->save();

            $archivoPath = null;
            if ($request->hasFile('archivo')) {
                $archivoPath = $request->file('archivo')->store("personas/{$dni}/formacion", 'public');
            }
                
            // Crear la Formación
            $formacion = new Formacion();
            $formacion->fkPersonal = $personal->id;
            $formacion->titulo = $request->formacion;
            $formacion->institucion = $request->institucion;
            $formacion->archivo =$archivoPath;
            $formacion->save();

            DB::commit();

            return redirect()
                ->route('personal.index')
                ->with('message', 'Personal Creado exitosamente')
                ->with('type', 'success');

        } catch (\Throwable $th) {
            DB::rollBack();

            // Borrar los archivos que se alcanzaron a subir
            // Limpiar archivos si falló
            if (isset($fotoPath) && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            if (isset($archivoPath) && Storage::disk('public')->exists($archivoPath)) {
                Storage::disk('public')->delete($archivoPath);
            }

            dd($th->getMessage(), $th->getFile(), $th->getLine()); // Para visualizar errores, pero se debe quitar el return claro
            
            return redirect()->back()
            ->withErrors(['error' => 'Ocurrió un error al guardar: ' . $th->getMessage()])
            ->withInput();
        }

    }

    /**
     * Display the specified resource.
     */
    public function show($idPersonal)
    {
        // que mostrar ? foto, nombre completo,dni, direccion, rol, correo, telefono, fecha de registro,
        // formacion profesional, documento, 
        
        // $personal = Personal::with([
        //     'persona',
        //     'user',
        //     'formaciones'
        // ])->findOrFail($idPersonal);
            
        // return response($personal);

        // return view('admin.personal.show', compact('personal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $datosPersonal = Personal::with(
            'persona',
            'user',
            'formaciones'
        )->findOrFail($id);

        $roles = Role::all();

        // return response()->json([
        //     'datosPersonal' => $datosPersonal,
        //     'roles' => $roles
        // ]);

        return view('admin.personal.edit', compact('datosPersonal', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        // return response()->json([
        //     'datos' => $request->all(),
        //     'id' => $id
        // ]);

        $personal = Personal::with('persona', 'user')->findOrFail($id);
        $persona = $personal->persona;
        $user = $personal->user;

        // 1. Validar
        $validacion = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'genero' => ['required', Rule::in(['masculino', 'femenino', 'Otro'])],
            'direccion' => 'required|string|max:255',
            'correo' => 'required|email|unique:users,email,' . $user->id,
            // Validamos el DNI ignorando el ID actual de la persona
            'dni' => 'required|string|max:8|unique:personas,dni,' . $persona->id,
            'telefono' => 'required|string|max:255',
            'rol' => 'required|exists:roles,name',
            'titulo' => 'nullable|string|max:255',
            'institucion' => 'nullable|string|max:255',
            'archivo' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($validacion->fails()) {
            return redirect()
            ->back()
            ->withErrors($validacion)
            ->withInput()
            ->with('message', 'Problemas con Modificar Personal')
            ->with('type', 'error');
        }

        DB::beginTransaction();

        $archivoPath = null;
        $fotoPath = null;

        try {
            // 2. Actualizar Persona
            if ($request->hasFile('foto')) {
                // Si sube foto nueva, borramos la vieja
                if ($persona->foto && Storage::disk('public')->exists($persona->foto)) {
                    Storage::disk('public')->delete($persona->foto);
                }
                $fotoPath = $request->file('foto')->store("personas/{$request->dni}/foto", 'public');
                $persona->foto = $fotoPath;
            }

            if ($request->has('estado') && $request->estado === 'activo') {
                // Si lo están reactivando, cambiamos el estado y limpiamos la fecha de baja
                $persona->estado = 'activo';
                $persona->fechaBaja = null;
                
            }

            $persona->nombre = $request->nombre;
            $persona->apellido = $request->apellido;
            $persona->dni = $request->dni;
            $persona->save();

            // 3. Actualizar User
            $user->name = $persona->nombre . ' ' . $persona->apellido;
            $user->email = $request->correo;
            $user->save();

            // 4. Actualizar Rol (syncRoles elimina los anteriores y pone el nuevo)
            $user->syncRoles([$request->rol]);

            // 5. Actualizar tabla Personal
            $personal->email = $request->correo;
            $personal->telefono = $request->telefono;
            $personal->direccion = $request->direccion;
            $personal->save();

            // 6. (Opcional) Agregar nueva formación si se llenó
            if ($request->filled('titulo') && $request->filled('institucion')) {
                $archivoPath = null;
                if ($request->hasFile('archivo')) {
                    $archivoPath = $request->file('archivo')->store("personas/{$request->dni}/formacion", 'public');
                }
                Formacion::create([
                    'fkPersonal' => $personal->id,
                    'titulo' => $request->titulo,
                    'institucion' => $request->institucion,
                    'archivo' => $archivoPath,
                ]);
            }

            DB::commit();

            return redirect()->route('personal.index')
            ->with('message', 'Personal Editado correctamente')
            ->with('type', 'success');

        } catch (\Throwable $th) {
            DB::rollBack();
            // control de nueva imagen ?
            // Si se subió una foto nueva pero falló la transacción, la borramos
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            
            // control de borrar nuevos archivos subidos
            if ($archivoPath && Storage::disk('public')->exists($archivoPath)) {
                Storage::disk('public')->delete($archivoPath);
            }

            return redirect()->back()
            ->with('message', 'Error al actualizar: ' . $th->getMessage())
            ->with('type', 'error')
            ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $personal = Personal::with(['persona', 'user'])->findOrFail($id);

            $personal->persona->update([
                'estado' => 'inactivo',
                'fechaBaja' => now(),
            ]);

            // Bloqueamos el acceso a esa cuenta
            if ($personal->user) {
                $personal->user->update([
                    // Le agregamos el sufijo "_baja" al correo actual
                    'email' => $personal->user->email . '_baja_' . now()->timestamp,
                ]);
                // No cambiaria el correo de personal por si por alguna razon hay que contactacse con este inactivo
            }

            return redirect()->route('personal.index')
            ->with('message', 'Personal dado de baja correctamente.')
            ->with('type', 'success');
            
        } catch (\Throwable $th) {

            return redirect()->back()
            ->with('message', 'Error al dar de baja: ' . $th->getMessage())
            ->with('type', 'error');
        }
    }

}
