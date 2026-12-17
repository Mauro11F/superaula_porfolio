<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tutor extends Model
{
    use HasFactory;

    protected $table = 'tutors';

    protected $fillable = [
        'fkPersona',
        'tipoTutor',
        'email',
        'direccion',
        'telefono'
    ];
    

    // relacion con el su padre Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'fkPersona');
    }
    
    // relacion N:M con Tutor
    public function alumnos()
    {
        return $this->belongsToMany
        (
            Alumno::class, // modelo relacionado
            'alumno_tutor', // tabla pivote
            'fkTutor', // FK de *este* modelo ( Tutor )
            'fkAlumno' // FK del modelo relacionado ( Alumno )
        );
    }

}
