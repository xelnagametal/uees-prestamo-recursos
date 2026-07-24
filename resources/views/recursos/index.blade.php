@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2>📦 Recursos Disponibles</h2>
        <p class="text-muted">Listado de todos los recursos y su estado actual.</p>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recursos as $recurso)
                        <tr>
                            <td>{{ $recurso->id }}</td>
                            <td><strong>{{ $recurso->nombre }}</strong><br>
                                <small class="text-muted">{{ $recurso->descripcion ?? 'Sin descripción' }}</small>
                            </td>
                            <td>{{ $recurso->categoria->nombre ?? 'Sin categoría' }}</td>
                            <td>
                                @if($recurso->estado == 'disponible')
                                    <span class="badge bg-success">🟢 Disponible</span>
                                @elseif($recurso->estado == 'prestado')
                                    <span class="badge bg-warning text-dark">🟡 Prestado</span>
                                @else
                                    <span class="badge bg-secondary">🔧 Mantenimiento</span>
                                @endif
                            </td>
                            <td>
                                @if($recurso->estado == 'disponible')
                                    {{-- <a href="{{ route('prestamos.create', ['recurso_id' => $recurso->id]) }}" class="btn btn-sm btn-primary">
                                        ➕ Prestar
                                    </a> --}}
                                    <a href="" class="btn btn-sm btn-primary">
                                        ➕ Prestar
                                    </a>
                                @elseif($recurso->estado == 'prestado')
                                    {{-- @php
                                        $prestamoActivo = $recurso->prestamos()->where('estado', 'activo')->first();
                                    @endphp
                                    @if($prestamoActivo)
                                        <a href="{{ route('devoluciones.create', ['prestamo_id' => $prestamoActivo->id]) }}" class="btn btn-sm btn-success">
                                            ↩️ Devolver
                                        </a>
                                        <a href="" class="btn btn-sm btn-success">
                                            ↩️ Devolver
                                        </a>
                                    @else
                                        <span class="badge bg-danger">Error: sin préstamo activo</span>
                                    @endif --}}
                                @else
                                    <span class="text-muted">No disponible</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="bi bi-inbox"></i> No hay recursos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $recursos->links() }}
    </div>
</div>
@endsection