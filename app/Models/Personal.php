<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personal extends Model
{
    use HasFactory;

    protected $table = 'personals';

    protected $fillable = [
        'fkPersona',
        'fkUser',
        'email',
        'direccion',
        'telefono',
    ];
    
    // relacion con el su padre Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'fkPersona');
    }
    
    // relacion 1:1 con User
    public function user()
    {
        return $this->belongsTo(User::class, 'fkUser');
    }

    public function formaciones()
    {
        return $this->hasMany(Formacion::class, 'fkPersonal');
    }

    public function designaciones()
    {
        return $this->hasMany(Designacion::class, 'fkPersonal');
    }

}
