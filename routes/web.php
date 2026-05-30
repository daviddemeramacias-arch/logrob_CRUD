<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CursoWebController;

Route::get('/curso', [CursoWebController::class, 'index']);
