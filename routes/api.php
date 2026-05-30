<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::resource('/cursos', App\Http\Controllers\CursoController::class);
Route::put ('/cursos/{id}',[CursoController::class,'update']);
