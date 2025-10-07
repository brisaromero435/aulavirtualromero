<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\DisponibilidadController;
use App\Http\Controllers\AulaController;

// Rutas para Aulas
Route::resource('aulas', AulaController::class);

// Rutas adicionales para aulas
Route::get('aulas-disponibles', [AulaController::class, 'disponibles'])->name('aulas.disponibles');
Route::post('aulas/{id}/ocupar', [AulaController::class, 'ocupar'])->name('aulas.ocupar');
Route::post('aulas/{id}/liberar', [AulaController::class, 'liberar'])->name('aulas.liberar');
Route::post('aulas/{id}/cambiar-estado/{estado}', [AulaController::class, 'cambiarEstado'])->name('aulas.cambiar-estado');
// Rutas para disponibilidad
Route::get('disponibilidad', [DisponibilidadController::class, 'index'])->name('disponibilidad.index');
Route::get('disponibilidad/tiempo-real', [DisponibilidadController::class, 'tiempoReal'])->name('disponibilidad.tiempo-real');
Route::get('disponibilidad/horarios', [DisponibilidadController::class, 'horarios'])->name('disponibilidad.horarios');

// Rutas API
Route::get('api/disponibilidad/{aula}/{fecha}', [DisponibilidadController::class, 'apiDisponibilidad']);
Route::post('api/verificar-disponibilidad', [DisponibilidadController::class, 'apiVerificarDisponibilidad']);

// Rutas para Docentes (CRUD completo)
Route::resource('docentes', DocenteController::class);

// Ruta adicional para cambiar estado
Route::post('docentes/{id}/cambiar-estado', [DocenteController::class, 'cambiarEstado'])
    ->name('docentes.cambiar-estado');

// Ruta principal
Route::get('/', function () {
    return redirect()->route('docentes.index');
});