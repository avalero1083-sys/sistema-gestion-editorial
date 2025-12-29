<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\EditorialController;

// Página principal - Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Rutas de recursos (CRUD completo)
Route::resource('autores', AutorController::class)->parameters([
    'autores' => 'autor'
]);

Route::resource('libros', LibroController::class)->parameters([
    'libros' => 'libro'
]);

Route::resource('editoriales', EditorialController::class)->parameters([
    'editoriales' => 'editorial'
]);