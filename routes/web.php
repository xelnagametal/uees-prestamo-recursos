<?php

use App\Http\Controllers\RecursoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RecursoController::class, 'index'])->name('recursos.index');
// Route::resource('recursos', RecursoController::class)->only(['index']);
