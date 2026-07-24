<?php

namespace App\Http\Controllers;

use App\Models\Multa;
use App\Models\Prestamo;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DevolucionController extends Controller
{
    public function create(Request $request)
    {
        $prestamosActivos = Prestamo::with('recurso', 'usuario')
            ->where('estado', 'activo')
            ->get();
        $prestamoSeleccionado = $request->input('prestamo_id');

        return view('devoluciones.create', compact('prestamosActivos', 'prestamoSeleccionado'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'prestamo_id' => 'required|exists:prestamos,id',
        ]);

        $prestamo = Prestamo::with('recurso')->findOrFail($request->prestamo_id);
        if ($prestamo->estado !== 'activo') {
            return back()->with('error', 'Este préstamo ya fue devuelto.');
        }

        $prestamo->fecha_devolucion_real = now()->toDateString();
        $fechaActual = now()->startOfDay();
        $fechaDevolucionPrevista = Carbon::parse($prestamo->fecha_devolucion_prevista)->startOfDay();

        if ($fechaActual->gt($fechaDevolucionPrevista)) {
            $diasRetraso = $fechaActual->diffInDays($fechaDevolucionPrevista, true);
            $monto = $diasRetraso * 0.50; // $0.50 por día de retraso
            Multa::create([
                'prestamo_id' => $prestamo->id,
                'monto' => $monto,
                'pagada' => false,
            ]);
            $prestamo->estado = 'vencido';
            $mensaje = 'Devolución registrada con multa de $'.number_format($monto, 2);
        } else {
            $prestamo->estado = 'devuelto';
            $mensaje = 'Devolución registrada sin multa.';
        }
        $prestamo->save();

        $prestamo->recurso->update(['estado' => 'disponible']);

        return redirect()->route('recursos.index')->with('success', $mensaje);
    }
}
