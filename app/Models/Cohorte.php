<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cohorte extends Model
{
    /** @use HasFactory<\Database\Factories\CohorteFactory> */
    use HasFactory;

    protected $table = 'cohortes';

    protected $fillable = [
        'CicloLectivo',
    ];

    public function designaciones()
    {
        return $this->hasMany(Designacion::class, 'fkCohorte');
    }

    
    public function matricula()
    {
        return $this->hasMany(matricula::class, 'fkCohorte');
    }
}
