<?php

use App\Models\Categoria;
use App\Models\Recurso;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

use function Pest\Laravel\get;

uses(TestCase::class, LazilyRefreshDatabase::class);

test('el listado de recursos muestra los recursos con su categoria', function () {
    $categoria = Categoria::create(['nombre' => 'Audiovisuales']);

    Recurso::create([
        'nombre' => 'Proyector Epson',
        'descripcion' => 'Proyector full HD',
        'estado' => 'disponible',
        'categoria_id' => $categoria->id,
    ]);

    $response = get(route('recursos.index'));

    $response->assertOk();
    $response->assertSee('Proyector Epson');
    $response->assertSee('Audiovisuales');
});

test('el listado de recursos pagina de a 10 elementos', function () {
    $categoria = Categoria::create(['nombre' => 'Audiovisuales']);

    Recurso::factory()->count(15)->create(['categoria_id' => $categoria->id]);

    $response = get(route('recursos.index'));

    $response->assertOk();
    $response->assertViewHas('recursos', function ($recursos) {
        return $recursos->count() === 10 && $recursos->total() === 15;
    });
});
