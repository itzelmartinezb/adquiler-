<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RentaController;

Route::get('/rentas', [RentaController::class, 'apiIndex']);
Route::get('/rentas/{id}', [RentaController::class, 'apiShow']);