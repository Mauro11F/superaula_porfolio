<?php

namespace App\Http\Controllers;

use App\Models\RegistroMedico;
use App\Models\Alumno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RegistroMedicoController extends Controller
{

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $idAlumno)
    {

        $request->validate([
            // Asegurate de que los valores coincidan con tu <select> en el HTML
            'tipoArchivo' => 'required|in:calendarioVacunacion,certificadoDiscapacidad,otros',
            'descripcion' => 'nullable|string|max:255',
            'archivo' => 'required|file|mimes:pdf,jpg,jpeg,png,docx,doc|max:5120', // Máximo 5MB
        ]);

        $rutaArchivo = null;

        try {
            // Buscamos al alumno (con su persona para obtener el DNI)
            $alumno = Alumno::with('persona')->findOrFail($idAlumno);

            // Guardamos el archivo físico en el disco
            $dni = $alumno->persona->dni;
            $rutaArchivo = $request->file('archivo')->store("personas/{$dni}/medicos", 'public');

            // Guardamos el registro en la base de datos
            $alumno->registrosMedicos()->create([
                'tipoArchivo' => $request->tipoArchivo,
                'descripcion' => $request->descripcion,
                'archivo' => $rutaArchivo,
                'fechaAlta' => now(),
            ]);
            
            return redirect()
                ->back()
                ->withFragment('medicos') // Esto asegura que el se quede en la pestaña "medicos"
                ->with('message', 'Documento médico subido correctamente.')
                ->with('type', 'success');

        } catch (\Throwable $th) {

            // Tendriamos que eliminar el archivo recien cargado si ocurre un error
            if ($rutaArchivo && Storage::disk('public')->exists($rutaArchivo)) {
                Storage::disk('public')->delete($rutaArchivo);
            }

            return redirect()->back()
                ->withInput()
                ->withFragment('medicos') // Esto asegura que el se quede en la pestaña "medicos"
                ->with('message', 'Ocurrió un error al subir el documento: ' . $th->getMessage())
                ->with('type', 'error');
        }

        // return response()->json([
        //     'request' => $request->all(),
        //     'idAlumno' => $idAlumno
        // ]);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(RegistroMedico $registroMedico)
    {
        //
    }

}
