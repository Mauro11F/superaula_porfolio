<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistroMedico extends Model
{
    use HasFactory;

    protected $table = 'registro_medicos';
    public $timestamps = false;

    protected $fillable = [
        'fkAlumno',
        'tipoArchivo',
        'archivo',
        'descripcion',
        'fechaAlta'
    ];

    // Un registro le pertenece a un unico alumno
    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'fkAlumno');
    }



}
