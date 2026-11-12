<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nombre',
        'especie',
        'raza',
        'edad',
        'sexo',
        'descripcion',
        'caracter',
        'requisitos',
        'imagen',
        'estado',
    ];

    // Relación: Una mascota pertenece al refugio que la registró
    public function refugio()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación: Una mascota puede recibir varias solicitudes de adopción
    public function solicitudes()
    {
        return $this->hasMany(SolicitudAdopcion::class, 'mascota_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}