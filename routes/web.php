<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (Cualquiera puede verlas)
|--------------------------------------------------------------------------
*/

// Portada: Usamos tu PageController para cargar los clubes
Route::get('/', [PageController::class, 'home'])->name('home');

// Listado de Pistas
Route::get('/pistas', [PageController::class, 'pistas'])->name('pistas.index');

/*
|--------------------------------------------------------------------------
| RUTAS PRIVADAS (Solo usuarios registrados)
|--------------------------------------------------------------------------
*/

// Panel de control del usuario (Dashboard)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Gestión del perfil de usuario (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| RUTAS DE AUTENTICACIÓN (Login, Registro, etc.)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';