<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'usuario_id',
        'recurso_id',
        'fecha_reserva',
        'fecha_expiracion',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function recurso()
    {
        return $this->belongsTo(Recurso::class);
    }
}
