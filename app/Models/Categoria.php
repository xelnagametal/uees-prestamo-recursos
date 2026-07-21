<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Recurso;

class Categoria extends Model
{
    protected $fillable = [
        'nombre',
    ];
}
