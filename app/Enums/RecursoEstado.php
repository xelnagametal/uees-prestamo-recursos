<?php

namespace App\Enums;

enum RecursoEstado: string
{
    case Disponible = 'disponible';
    case Prestado = 'prestado';
    case Mantenimiento = 'mantenimiento';
}
