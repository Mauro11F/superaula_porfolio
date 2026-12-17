<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Designacion extends Model
{
    /** @use HasFactory<\Database\Factories\DesignacionFactory> */
    use HasFactory;
    use softDeletes;

    protected $table = 'designacions';
    protected $fillable = [
        'fkCohorte',
        'fkCurso',
        'fkMateria',
        'fkPersonal',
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
    public function personal()
    {
        return $this->belongsTo(Personal::class, 'fkPersonal');
    }

    public function informesPedagogicos()
    {
        return $this->hasMany(InformePedagogico::class,'fkDesignacion');
    }

}

