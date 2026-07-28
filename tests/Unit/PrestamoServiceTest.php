<?php

use App\Enums\PrestamoEstado;
use App\Enums\RecursoEstado;
use App\Models\Categoria;
use App\Models\Multa;
use App\Models\Prestamo;
use App\Models\Recurso;
use App\Models\Usuario;
use App\Services\PrestamoService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

uses(TestCase::class, LazilyRefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow(Carbon::parse('2026-07-24 12:00:00'));
});

afterEach(function () {
    Carbon::setTestNow();
});

test('registrar lanza excepcion si el recurso ya no esta disponible', function () {
    $categoria = Categoria::create(['nombre' => 'Categoria general']);

    $usuario = Usuario::create([
        'nombre' => 'Elena Vidal',
        'email' => 'elena.vidal@example.com',
        'telefono' => '3005556677',
    ]);

    $recurso = Recurso::create([
        'nombre' => 'Escáner',
        'descripcion' => 'Escáner portátil',
        'estado' => 'disponible',
        'categoria_id' => $categoria->id,
    ]);

    $service = app(PrestamoService::class);

    // Primera "solicitud": tiene éxito y deja el recurso en 'prestado'.
    $service->registrar($recurso, $usuario->id, now()->addDays(5)->toDateString());

    // Segunda "solicitud" sobre el mismo recurso: esto no simula una carrera
    // real entre dos procesos (eso requeriría dos requests concurrentes),
    // pero sí valida que el guard dentro de la transacción rechaza un
    // segundo préstamo sobre un recurso que ya no está disponible.
    expect(fn () => $service->registrar($recurso->fresh(), $usuario->id, now()->addDays(5)->toDateString()))
        ->toThrow(RuntimeException::class, 'El recurso no está disponible.');

    expect(Prestamo::query()->count())->toBe(1);
});

test('registrar devolucion no genera multa cuando la fecha de devolucion prevista es hoy', function () {
    $categoria = Categoria::create(['nombre' => 'Categoria general']);

    $usuario = Usuario::create([
        'nombre' => 'Diego Paredes',
        'email' => 'diego.paredes@example.com',
        'telefono' => '3008889900',
    ]);

    $recurso = Recurso::create([
        'nombre' => 'Micrófono de solapa',
        'descripcion' => 'Micrófono inalámbrico',
        'estado' => 'prestado',
        'categoria_id' => $categoria->id,
    ]);

    $prestamo = Prestamo::create([
        'recurso_id' => $recurso->id,
        'usuario_id' => $usuario->id,
        'fecha_prestamo' => now()->subDays(5)->toDateString(),
        'fecha_devolucion_prevista' => now()->toDateString(),
        'estado' => 'activo',
    ]);

    $multa = app(PrestamoService::class)->registrarDevolucion($prestamo);

    expect($multa)->toBeNull();
    expect(Multa::query()->count())->toBe(0);
    expect($prestamo->fresh()->estado)->toBe(PrestamoEstado::Devuelto);
    expect($recurso->fresh()->estado)->toBe(RecursoEstado::Disponible);
});
