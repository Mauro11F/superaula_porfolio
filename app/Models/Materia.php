<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class materia extends Model
{
    /** @use HasFactory<\Database\Factories\MateriaFactory> */
    use HasFactory;
    protected $table = 'materias';
    protected $fillable = [
        'nombreMateria',
    ];

    public function designaciones()
    {
        return $this->hasMany(Designacion::class, 'fkMateria');
    }

    public function matricula()
    {
        return $this->hasMany(matricula::class, 'fkMateria');
    }
}

