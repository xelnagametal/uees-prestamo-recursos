<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $fillable = [
        'usuario_id',
        'recurso_id',
        'fecha_prestamo',
        'fecha_devolucion_prevista',
        'estado',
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
