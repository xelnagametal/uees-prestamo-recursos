<?php

use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\RecursoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RecursoController::class, 'index'])->name('recursos.index');
Route::resource('recursos', RecursoController::class)->only(['index']);

Route::get('/prestamos/create', [PrestamoController::class, 'create'])->name('prestamos.create');
Route::post('/prestamos', [PrestamoController::class, 'store'])->name('prestamos.store');

Route::get('/devoluciones/create', [DevolucionController::class, 'create'])->name('devoluciones.create');
Route::post('/devoluciones', [DevolucionController::class, 'store'])->name('devoluciones.store');
