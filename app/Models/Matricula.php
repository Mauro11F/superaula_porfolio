<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Matricula extends Model
{
    /** @use HasFactory<\Database\Factories\MatriculaFactory> */
    use HasFactory, SoftDeletes;
    protected $table = 'matriculas';
    protected $fillable = [
        'fkCohorte',
        'fkCurso',
        'fkMateria',
        'fkAlumno',
        'turno',
        'nombreAdmin'
    ];

    public function cohorte()
    {
        return $this->belongsTo(Cohorte::class, 'fkCohorte');
    }
    public function curso()
    {
        return $this->belongsTo(Curso::class, 'fkCurso');
    }
    public function materia()
    {
        return $this->belongsTo(Materia::class, 'fkMateria');
    }
    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'fkAlumno');
    }

    public function informesPedagogicos()
    {
        return $this->hasMany(InformePedagogico::class,'fkMatricula');
    }
}
