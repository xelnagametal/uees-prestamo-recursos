<?php

namespace App\Http\Controllers;

use App\Enums\RecursoEstado;
use App\Models\Recurso;
use App\Models\Usuario;
use App\Services\PrestamoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class PrestamoController extends Controller
{
    public function __construct(private readonly PrestamoService $prestamoService)
    {
    }

    public function create(Request $request): View
    {
        $recursos = Recurso::where('estado', RecursoEstado::Disponible)->get();
        $usuarios = Usuario::all();
        $recursoSeleccionado = $request->input('recurso_id');

        return view('prestamos.create', compact('recursos', 'usuarios', 'recursoSeleccionado'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recurso_id' => 'required|exists:recursos,id',
            'usuario_id' => 'required|exists:usuarios,id',
            'fecha_devolucion_prevista' => 'required|date|after:today',
        ]);

        $recurso = Recurso::findOrFail($validated['recurso_id']);

        try {
            $this->prestamoService->registrar($recurso, $validated['usuario_id'], $validated['fecha_devolucion_prevista']);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('recursos.index')->with('success', 'Préstamo registrado exitosamente.');
    }
}
