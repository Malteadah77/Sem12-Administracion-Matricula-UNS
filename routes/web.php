<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\AuthController;

// Login institucional
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// Dashboard protegido
Route::get('/dashboard', function () {

    if (!session('estudiante_id')) {
        return redirect('/login');
    }

    return view('dashboard');
});

use App\Http\Controllers\MatriculaController;

Route::get('/matricula', [MatriculaController::class, 'index']);
Route::post('/matricula', [MatriculaController::class, 'store']);


Route::get('/historial', [MatriculaController::class, 'historial']);


Route::get('/constancia', [MatriculaController::class, 'constancia']);
