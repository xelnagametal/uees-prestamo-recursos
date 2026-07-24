<?php

use App\Models\Categoria;
use App\Models\Multa;
use App\Models\Prestamo;
use App\Models\Recurso;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

use function Pest\Laravel\post;

uses(TestCase::class, LazilyRefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow(Carbon::parse('2026-07-24 12:00:00'));
});

afterEach(function () {
    Carbon::setTestNow();
});

test('test_prestamo_exitoso', function () {
    $categoria = Categoria::create([
        'nombre' => 'Categoria general',
    ]);

    $usuario = Usuario::create([
        'nombre' => 'Juan Perez',
        'email' => 'juan.perez@example.com',
        'telefono' => '3001234567',
    ]);

    $recurso = Recurso::create([
        'nombre' => 'Laptop',
        'descripcion' => 'Portatil para prestamos',
        'estado' => 'disponible',
        'categoria_id' => $categoria->id,
    ]);

    $response = post(route('prestamos.store'), [
        'recurso_id' => $recurso->id,
        'usuario_id' => $usuario->id,
        'fecha_devolucion_prevista' => now()->addDays(7)->toDateString(),
    ]);

    $response->assertRedirect(route('recursos.index'));
    $response->assertSessionHas('success', 'Préstamo registrado exitosamente.');

    $prestamo = Prestamo::query()->first();

    expect($prestamo)->not->toBeNull();
    expect(Prestamo::query()->whereKey($prestamo->getKey())->exists())->toBeTrue();
    expect($prestamo->fecha_prestamo)->toBe(now()->toDateString());
    expect($prestamo->estado)->toBe('activo');
    expect($recurso->fresh()->estado)->toBe('prestado');
});

test('test_devolucion_con_multa', function () {
    $categoria = Categoria::create([
        'nombre' => 'Categoria general',
    ]);

    $usuario = Usuario::create([
        'nombre' => 'Maria Lopez',
        'email' => 'maria.lopez@example.com',
        'telefono' => '3007654321',
    ]);

    $recurso = Recurso::create([
        'nombre' => 'Tablet',
        'descripcion' => 'Tablet para devolucion con multa',
        'estado' => 'prestado',
        'categoria_id' => $categoria->id,
    ]);

    $prestamo = Prestamo::create([
        'recurso_id' => $recurso->id,
        'usuario_id' => $usuario->id,
        'fecha_prestamo' => now()->subDays(10)->toDateString(),
        'fecha_devolucion_prevista' => now()->subDays(3)->toDateString(),
        'estado' => 'activo',
    ]);

    $response = post(route('devoluciones.store'), [
        'prestamo_id' => $prestamo->id,
    ]);

    $response->assertRedirect(route('recursos.index'));
    $response->assertSessionHas('success', 'Devolución registrada con multa de $1.50');

    $prestamo->refresh();
    $multa = Multa::query()->first();

    expect($prestamo->fecha_devolucion_real)->toBe(now()->toDateString());
    expect($prestamo->estado)->toBe('vencido');
    expect($recurso->fresh()->estado)->toBe('disponible');
    expect($multa)->not->toBeNull();
    expect(Multa::query()->whereKey($multa->getKey())->exists())->toBeTrue();
    expect((float) $multa->monto)->toBe(1.5);
    expect((bool) $multa->pagada)->toBeFalse();
});
