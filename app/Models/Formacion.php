<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formacion extends Model
{
    use HasFactory;

    protected $table = 'formacions';
    
    protected $fillable = [
        'fkPersonal',
        'titulo',
        'institucion',
        'archivo'
    ];

    // Relación: Una formación pertenece a un Personal
    public function personal()
    {
        return $this->belongsTo(Personal::class, 'fkPersonal');
    }
}
