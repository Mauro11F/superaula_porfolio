<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class curso extends Model
{
    /** @use HasFactory<\Database\Factories\CursoFactory> */
    use HasFactory;
    protected $table = 'cursos';
    protected $fillable = [
        'nombreCurso',
    ];

    public function designaciones()
    {
        return $this->hasMany(Designacion::class, 'fkCurso');
    }

    
    public function matricula()
    {
        return $this->hasMany(matricula::class, 'fkCurso');
    }
}
