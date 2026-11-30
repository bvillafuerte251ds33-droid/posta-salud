<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\PersonalMedicoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\AtencionController;
use App\Http\Controllers\SesionController;

// Página principal
Route::get('/', function () {
    return view('layouts.inicio');
})->name('inicio');

// Login: usuarios invitados
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');

    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Cerrar sesión
Route::post('/logout', [SesionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Módulos protegidos: requieren iniciar sesión
Route::middleware('auth')->group(function () {

    Route::resource('pacientes', PacienteController::class);

    Route::resource('atenciones', AtencionController::class);

    Route::resource('personal-medico', PersonalMedicoController::class)
        ->parameters(['personal-medico' => 'personalMedico'])
        ->except(['destroy']);

    Route::patch(
        'personal-medico/{personalMedico}/estado',
        [PersonalMedicoController::class, 'cambiarEstado']
    )->name('personal-medico.estado');

    Route::resource('citas', CitaController::class);

});
