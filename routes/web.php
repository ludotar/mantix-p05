<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MantenerHoyController;

// Carga la pantalla principal con los datos y alertas
Route::get('/', [MantenerHoyController::class, 'index']);
// Guarda un equipo nuevo desde el formulario
Route::post('/equipos', [MantenerHoyController::class, 'storeEquipo']);
// Borra un equipo extra que hayamos agregado
Route::delete('/equipos/{id}', [MantenerHoyController::class, 'destroyEquipo']);
// Registra un nuevo mantenimiento y recalcula las vistas
Route::post('/mantenimientos', [MantenerHoyController::class, 'storeMantenimiento']);
// Borra un registro de mantenimiento de prueba
Route::delete('/mantenimientos/{id}', [MantenerHoyController::class, 'destroyMantenimiento']);