<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';

    protected $fillable = [
        'fkPersona',
        'grupoSanguineo',
    ];

    
    // relacion con el su padre Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'fkPersona');
    }
    
    // relacion N:M con Tutor
    public function tutores()
    {
        return $this->belongsToMany
        (
            Tutor::class, // modelo relacionado
            'alumno_tutor', // tabla pivote
            'fkAlumno', // FK de *este* modelo ( Alumno )
            'fkTutor' // FK del modelo relacionado ( Tutor )
        );
    }

    // Un alumno puede tener varios registros Médics
    public function registrosMedicos()
    {
        return $this->hasMany(RegistroMedico::class, 'fkAlumno');
    }

    
    public function matricula()
    {
        return $this->hasMany(matricula::class, 'fkAlumno');
    }
}