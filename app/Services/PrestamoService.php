<?php

namespace App\Services;

use App\Enums\PrestamoEstado;
use App\Enums\RecursoEstado;
use App\Models\Multa;
use App\Models\Prestamo;
use App\Models\Recurso;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PrestamoService
{
    public function registrar(Recurso $recurso, int $usuarioId, string $fechaDevolucionPrevista): Prestamo
    {
        return DB::transaction(function () use ($recurso, $usuarioId, $fechaDevolucionPrevista) {
            $recurso = Recurso::whereKey($recurso->id)->lockForUpdate()->firstOrFail();

            if ($recurso->estado !== RecursoEstado::Disponible) {
                throw new RuntimeException('El recurso no está disponible.');
            }

            $prestamo = Prestamo::create([
                'recurso_id' => $recurso->id,
                'usuario_id' => $usuarioId,
                'fecha_prestamo' => now()->toDateString(),
                'fecha_devolucion_prevista' => $fechaDevolucionPrevista,
                'estado' => PrestamoEstado::Activo,
            ]);

            $recurso->update(['estado' => RecursoEstado::Prestado]);

            return $prestamo;
        });
    }

    public function registrarDevolucion(Prestamo $prestamo): ?Multa
    {
        return DB::transaction(function () use ($prestamo) {
            $prestamo = Prestamo::whereKey($prestamo->id)->lockForUpdate()->firstOrFail();

            if ($prestamo->estado !== PrestamoEstado::Activo) {
                throw new RuntimeException('Este préstamo ya fue devuelto.');
            }

            $prestamo->fecha_devolucion_real = now()->toDateString();
            $multa = $this->calcularMulta($prestamo);
            $prestamo->estado = $multa ? PrestamoEstado::Vencido : PrestamoEstado::Devuelto;
            $prestamo->save();

            $prestamo->recurso->update(['estado' => RecursoEstado::Disponible]);

            return $multa;
        });
    }

    private function calcularMulta(Prestamo $prestamo): ?Multa
    {
        $fechaActual = now()->startOfDay();
        $fechaPrevista = Carbon::parse($prestamo->fecha_devolucion_prevista)->startOfDay();

        if ($fechaActual->lte($fechaPrevista)) {
            return null;
        }

        $diasRetraso = $fechaActual->diffInDays($fechaPrevista, true);

        return Multa::create([
            'prestamo_id' => $prestamo->id,
            'monto' => $diasRetraso * config('prestamos.tarifa_multa_diaria'),
            'pagada' => false,
        ]);
    }
}
