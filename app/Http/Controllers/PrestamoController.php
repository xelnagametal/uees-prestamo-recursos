<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\Recurso;
use App\Models\Usuario;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function create(Request $request)
    {
        $recursos = Recurso::where('estado', 'disponible')->get();
        $usuarios = Usuario::all();
        $recursoSeleccionado = $request->input('recurso_id');

        return view('prestamos.create', compact('recursos', 'usuarios', 'recursoSeleccionado'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'recurso_id' => 'required|exists:recursos,id',
            'usuario_id' => 'required|exists:usuarios,id',
            'fecha_devolucion_prevista' => 'required|date|after:today',
        ]);

        $recurso = Recurso::findOrFail($request->recurso_id);
        if ($recurso->estado !== 'disponible') {
            return back()->with('error', 'El recurso no está disponible.');
        }

        $prestamo = Prestamo::create([
            'recurso_id' => $recurso->id,
            'usuario_id' => $request->usuario_id,
            'fecha_prestamo' => now()->toDateString(),
            'fecha_devolucion_prevista' => $request->fecha_devolucion_prevista,
            'estado' => 'activo',
        ]);

        $recurso->update(['estado' => 'prestado']);

        return redirect()->route('recursos.index')->with('success', 'Préstamo registrado exitosamente.');
    }
}
