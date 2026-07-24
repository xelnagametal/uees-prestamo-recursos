@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Registrar Nuevo Préstamo</div>
            <div class="card-body">
                <form method="POST" action="{{ route('prestamos.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="recurso_id" class="form-label">Recurso</label>
                        <select class="form-select @error('recurso_id') is-invalid @enderror" id="recurso_id" name="recurso_id" required>
                            <option value="">Seleccionar recurso</option>
                            @foreach($recursos as $recurso)
                                <option value="{{ $recurso->id }}" {{ (old('recurso_id', $recursoSeleccionado ?? '') == $recurso->id) ? 'selected' : '' }}>
                                    {{ $recurso->nombre }} ({{ $recurso->estado }})
                                </option>
                            @endforeach
                        </select>
                        @error('recurso_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="usuario_id" class="form-label">Usuario</label>
                        <select class="form-select @error('usuario_id') is-invalid @enderror" id="usuario_id" name="usuario_id" required>
                            <option value="">Seleccionar usuario</option>
                            @foreach($usuarios as $usuario)
                                <option value="{{ $usuario->id }}" {{ old('usuario_id') == $usuario->id ? 'selected' : '' }}>
                                    {{ $usuario->nombre }} ({{ $usuario->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('usuario_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="fecha_devolucion_prevista" class="form-label">Fecha de Devolución Prevista</label>
                        <input type="date" class="form-control @error('fecha_devolucion_prevista') is-invalid @enderror" id="fecha_devolucion_prevista" name="fecha_devolucion_prevista" value="{{ old('fecha_devolucion_prevista', now()->addDays(7)->toDateString()) }}" required>
                        @error('fecha_devolucion_prevista')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Registrar Préstamo</button>
                    <a href="{{ route('recursos.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection