<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telefono',
        'direccion',
        'motivo_adopcion',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relación: Un refugio registra muchas mascotas
    public function mascotas()
    {
        return $this->hasMany(Mascota::class, 'user_id');
    }

    // Relación: Un adoptante tiene muchas solicitudes de adopción
    public function solicitudes()
    {
        return $this->hasMany(SolicitudAdopcion::class, 'user_id');
    }
}