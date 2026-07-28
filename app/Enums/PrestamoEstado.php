<?php

namespace App\Enums;

enum PrestamoEstado: string
{
    case Activo = 'activo';
    case Devuelto = 'devuelto';
    case Vencido = 'vencido';
}
