@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">↩️ Registrar Devolución</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('devoluciones.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="prestamo_id" class="form-label">Préstamo Activo <span class="text-danger">*</span></label>
                        <select class="form-select @error('prestamo_id') is-invalid @enderror" id="prestamo_id" name="prestamo_id" required>
                            <option value="">-- Seleccionar préstamo --</option>
                            @foreach($prestamosActivos as $prestamo)
                                <option value="{{ $prestamo->id }}" {{ (old('prestamo_id', $prestamoSeleccionado ?? '') == $prestamo->id) ? 'selected' : '' }}>
                                    {{ $prestamo->recurso->nombre }} → {{ $prestamo->usuario->nombre }}
                                    (prevista: {{ $prestamo->fecha_devolucion_prevista }})
                                </option>
                            @endforeach
                        </select>
                        @error('prestamo_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Selecciona el préstamo que deseas cerrar.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success">✅ Registrar Devolución</button>
                        <a href="{{ route('recursos.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection