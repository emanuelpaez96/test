<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\MateriaController;
Route::get('/saludo', function (Request $request) {
return response()->json(['mensaje' => 'Hola Mundo']);
});

Route::get('/carreras', [CarreraController::class, 'index']);

Route::get('/materias', [MateriaController::class, 'index']);
