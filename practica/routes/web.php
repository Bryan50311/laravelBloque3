<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PruebaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/prueba', [PruebaController::class, 'index']);
Route::get('/catalogo', [PruebaController::class, 'catalogo']);
Route::get('/catalogo/{id}', [PruebaController::class, 'mostrarProducto']);
