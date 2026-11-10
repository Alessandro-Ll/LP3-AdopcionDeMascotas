<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudAdopcion extends Model
{
    use HasFactory;

    protected $table = 'solicitud_adopcions';

    protected $fillable = [
        'user_id',
        'mascota_id',
        'fecha_solicitud',
        'estado',
        'observaciones',
    ];

    // Relación: Pertenece a un adoptante
    public function adoptante()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación: Pertenece a una mascota
    public function mascota()
    {
        return $this->belongsTo(Mascota::class, 'mascota_id');
    }
}