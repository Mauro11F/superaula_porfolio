<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InformePedagogico extends Model
{

    use HasFactory;

    protected $table = 'informe_pedagogicos';
    
    protected $fillable = [
        'fkDesignacion',
        'fkMatricula',
        'situacionActual',
        'objetivos',
        'estrategias',
        'avancesYdificultades',
        'proximosPasos',
        'estadoProgreso',
        'periodo',
        'archivo',
    ];

    public function matricula()
    {
        return $this->belongsTo(Matricula::class,'fkMatricula');
    }

    public function designacion()
    {
        return $this->belongsTo(Designacion::class,'fkDesignacion');
    }
}
