<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;

    protected $table = 'personas';

    protected $fillable = [
        'nombre',
        'apellido',
        'dni',
        'genero',
        'fechaNacimiento',
        'fechaAlta',
        'fechaBaja',
        'foto',
        'estado',
    ];
    // Relacion con sus herencias

    // relacion 1:1 con Alumno
    public function alumno()
    {
        return $this->hasOne(Alumno::class, 'fkPersona');
    }
    // relacion 1:1 con Personal
    public function personal()
    {
        return $this->hasOne(Personal::class, 'fkPersona');
    }
    // relacion 1:1 con Tutor
    public function tutor()
    {
        return $this->hasOne(Tutor::class, 'fkPersona');
    }
  
}
