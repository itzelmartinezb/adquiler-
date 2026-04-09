<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RentaController;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// CRUD de rentas
Route::resource('rentas', RentaController::class);

// JSON de fechas ocupadas
Route::get('/fechas', [RentaController::class, 'fechas'])->name('fechas');

// Vista del calendario con tu diseño
Route::get('/calendario', function() {
    return view('rentas.calendario');
})->name('calendario');

// Rutas API para Expo
Route::prefix('api')->group(function () {
    Route::get('/rentas', [RentaController::class, 'apiIndex']);
    Route::get('/rentas/{id}', [RentaController::class, 'apiShow']);
});