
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

// Módulo de pacientes
Route::resource('pacientes', PacienteController::class);

// Módulo de atenciones
Route::resource('atenciones', AtencionController::class);

// Módulo de personal médico
Route::resource('personal-medico', PersonalMedicoController::class)
    ->parameters(['personal-medico' => 'personalMedico'])
    ->except(['destroy']);

Route::patch(
    'personal-medico/{personalMedico}/estado',
    [PersonalMedicoController::class, 'cambiarEstado']
)->name('personal-medico.estado');

// Módulo de citas
Route::resource('citas', CitaController::class);

// Autenticación: usuarios que no han iniciado sesión
Route::middleware('guest')->group(function () {

    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');

    Route::post('/login', [SesionController::class, 'store'])
        ->name('login.store');

});

// Cerrar sesión: solamente usuarios autenticados
Route::post('/logout', [SesionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
