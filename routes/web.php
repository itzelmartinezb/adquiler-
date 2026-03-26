<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TipoController;
use App\Http\Controllers\RentaController;
use App\Http\Controllers\DetalleRentaController;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('rentas', RentaController::class);

Route::get('/fechas', [RentaController::class, 'fechas'])->name('fechas');