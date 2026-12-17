<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasRoles, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Retorna la ruta de la imagen del usuario.
     */
    public function adminlte_image()
    {
        // Accedemos a la foto a través de la relación con Personal
        // Si el usuario es un Personal y tiene foto, la mostramos.
        if ($this->personal && $this->personal->persona && $this->personal->persona->foto) {
            return Storage::url($this->personal->persona->foto);
        }
        
        // Si no tiene foto, devolvemos una por defecto (o un avatar genérico)
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }

    /**
     * Retorna la descripción del usuario (acá va el Rol).
     */
    public function adminlte_desc()
    {
        // Usamos Spatie para obtener el nombre del primer rol
        $roleName = $this->getRoleNames()->first();
        
        // Si tiene rol, lo devolvemos. Si no, un texto genérico.
        return $roleName ?? 'Usuario del Sistema';
    }

    // Relacion con Personal
    public function personal()
    {
        return $this->hasOne(Personal::class, 'fkUser');
    }

    
}
