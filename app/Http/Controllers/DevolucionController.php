<?php

namespace App\Http\Controllers;

use App\Enums\PrestamoEstado;
use App\Models\Prestamo;
use App\Services\PrestamoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class DevolucionController extends Controller
{
    public function __construct(private readonly PrestamoService $prestamoService)
    {
    }

    public function create(Request $request): View
    {
        $prestamosActivos = Prestamo::with('recurso', 'usuario')
            ->where('estado', PrestamoEstado::Activo)
            ->get();
        $prestamoSeleccionado = $request->input('prestamo_id');

        return view('devoluciones.create', compact('prestamosActivos', 'prestamoSeleccionado'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'prestamo_id' => 'required|exists:prestamos,id',
        ]);

        $prestamo = Prestamo::findOrFail($validated['prestamo_id']);

        try {
            $multa = $this->prestamoService->registrarDevolucion($prestamo);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $mensaje = $multa
            ? 'Devolución registrada con multa de $'.number_format($multa->monto, 2)
            : 'Devolución registrada sin multa.';

        return redirect()->route('recursos.index')->with('success', $mensaje);
    }
}
