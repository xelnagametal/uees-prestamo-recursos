<?php

use App\Enums\PrestamoEstado;
use App\Enums\RecursoEstado;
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
    expect($prestamo->estado)->toBe(PrestamoEstado::Activo);
    expect($recurso->fresh()->estado)->toBe(RecursoEstado::Prestado);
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
    expect($prestamo->estado)->toBe(PrestamoEstado::Vencido);
    expect($recurso->fresh()->estado)->toBe(RecursoEstado::Disponible);
    expect($multa)->not->toBeNull();
    expect(Multa::query()->whereKey($multa->getKey())->exists())->toBeTrue();
    expect((float) $multa->monto)->toBe(1.5);
    expect((bool) $multa->pagada)->toBeFalse();
});

test('test_prestamo_fallido_por_recurso_no_disponible', function () {
    $categoria = Categoria::create([
        'nombre' => 'Categoria general',
    ]);

    $usuario = Usuario::create([
        'nombre' => 'Carlos Ruiz',
        'email' => 'carlos.ruiz@example.com',
        'telefono' => '3009876543',
    ]);

    $recurso = Recurso::create([
        'nombre' => 'Proyector',
        'descripcion' => 'Proyector en uso',
        'estado' => 'prestado',
        'categoria_id' => $categoria->id,
    ]);

    $response = post(route('prestamos.store'), [
        'recurso_id' => $recurso->id,
        'usuario_id' => $usuario->id,
        'fecha_devolucion_prevista' => now()->addDays(7)->toDateString(),
    ]);

    $response->assertSessionHas('error', 'El recurso no está disponible.');

    expect(Prestamo::query()->count())->toBe(0);
    expect($recurso->fresh()->estado)->toBe(RecursoEstado::Prestado);
});

test('test_devolucion_sin_multa', function () {
    $categoria = Categoria::create([
        'nombre' => 'Categoria general',
    ]);

    $usuario = Usuario::create([
        'nombre' => 'Ana Torres',
        'email' => 'ana.torres@example.com',
        'telefono' => '3001112233',
    ]);

    $recurso = Recurso::create([
        'nombre' => 'Camara',
        'descripcion' => 'Camara fotografica',
        'estado' => 'prestado',
        'categoria_id' => $categoria->id,
    ]);

    $prestamo = Prestamo::create([
        'recurso_id' => $recurso->id,
        'usuario_id' => $usuario->id,
        'fecha_prestamo' => now()->subDays(2)->toDateString(),
        'fecha_devolucion_prevista' => now()->addDays(3)->toDateString(),
        'estado' => 'activo',
    ]);

    $response = post(route('devoluciones.store'), [
        'prestamo_id' => $prestamo->id,
    ]);

    $response->assertRedirect(route('recursos.index'));
    $response->assertSessionHas('success', 'Devolución registrada sin multa.');

    expect($prestamo->fresh()->estado)->toBe(PrestamoEstado::Devuelto);
    expect($recurso->fresh()->estado)->toBe(RecursoEstado::Disponible);
    expect(Multa::query()->count())->toBe(0);
});

test('test_devolucion_fallida_prestamo_ya_no_activo', function () {
    $categoria = Categoria::create([
        'nombre' => 'Categoria general',
    ]);

    $usuario = Usuario::create([
        'nombre' => 'Luis Gomez',
        'email' => 'luis.gomez@example.com',
        'telefono' => '3004445566',
    ]);

    $recurso = Recurso::create([
        'nombre' => 'Micrófono',
        'descripcion' => 'Micrófono inalámbrico',
        'estado' => 'disponible',
        'categoria_id' => $categoria->id,
    ]);

    $prestamo = Prestamo::create([
        'recurso_id' => $recurso->id,
        'usuario_id' => $usuario->id,
        'fecha_prestamo' => now()->subDays(10)->toDateString(),
        'fecha_devolucion_prevista' => now()->subDays(5)->toDateString(),
        'estado' => 'devuelto',
    ]);

    $response = post(route('devoluciones.store'), [
        'prestamo_id' => $prestamo->id,
    ]);

    $response->assertSessionHas('error', 'Este préstamo ya fue devuelto.');

    expect(Multa::query()->count())->toBe(0);
    expect($recurso->fresh()->estado)->toBe(RecursoEstado::Disponible);
});

test('test_prestamo_validacion_falla_con_recurso_inexistente', function () {
    $usuario = Usuario::create([
        'nombre' => 'Pedro Diaz',
        'email' => 'pedro.diaz@example.com',
        'telefono' => '3007778899',
    ]);

    $response = post(route('prestamos.store'), [
        'recurso_id' => 99999,
        'usuario_id' => $usuario->id,
        'fecha_devolucion_prevista' => now()->addDays(7)->toDateString(),
    ]);

    $response->assertSessionHasErrors('recurso_id');
    expect(Prestamo::query()->count())->toBe(0);
});

test('test_prestamo_validacion_falla_con_fecha_en_el_pasado', function () {
    $categoria = Categoria::create([
        'nombre' => 'Categoria general',
    ]);

    $usuario = Usuario::create([
        'nombre' => 'Sofia Mora',
        'email' => 'sofia.mora@example.com',
        'telefono' => '3002223344',
    ]);

    $recurso = Recurso::create([
        'nombre' => 'Trípode',
        'descripcion' => 'Trípode de aluminio',
        'estado' => 'disponible',
        'categoria_id' => $categoria->id,
    ]);

    $response = post(route('prestamos.store'), [
        'recurso_id' => $recurso->id,
        'usuario_id' => $usuario->id,
        'fecha_devolucion_prevista' => now()->subDay()->toDateString(),
    ]);

    $response->assertSessionHasErrors('fecha_devolucion_prevista');
    expect(Prestamo::query()->count())->toBe(0);
    expect($recurso->fresh()->estado)->toBe(RecursoEstado::Disponible);
});

test('test_devolucion_validacion_falla_con_prestamo_inexistente', function () {
    $response = post(route('devoluciones.store'), [
        'prestamo_id' => 99999,
    ]);

    $response->assertSessionHasErrors('prestamo_id');
});
