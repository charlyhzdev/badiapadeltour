<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (Cualquiera puede verlas)
|--------------------------------------------------------------------------
*/

// Portada: Usamos tu PageController para cargar los clubes
Route::get('/', [PageController::class, 'home'])->name('home');

// Servir imágenes (logo y otras) desde resources/images sin copiarlas a public
Route::get('/images/{file}', function ($file) {
    $pathResource = resource_path('images/' . $file);
    $pathPublic = public_path('images/' . $file);

    if (file_exists($pathResource)) {
        return Response::file($pathResource);
    }

    if (file_exists($pathPublic)) {
        return Response::file($pathPublic);
    }

    abort(404);
})->where('file', '.*');

// Listado de Complejos
Route::get('/complejos', [PageController::class, 'complejos'])->name('complejos.index');

// Listado de Pistas
Route::get('/pistas', [PageController::class, 'pistas'])->name('pistas.index');

// Listado de Tienda
Route::get('/tienda', [PageController::class, 'tienda'])->name('tienda.index');

// Detalle de una Pista
Route::get('/pistas/{id}', [PageController::class, 'pistaDetalle'])->name('pistas.detalle');

// Formulario de Reserva (requiere autenticación)
Route::get('/reservar/{pistaId}', [PageController::class, 'reservarFormulario'])
    ->middleware('auth')
    ->name('reservas.formulario');

// Guardar Reserva (POST, requiere autenticación)
Route::post('/reservar/{pistaId}', [PageController::class, 'guardarReserva'])
    ->middleware('auth')
    ->name('reservas.guardar');

// Mis Reservas (requiere autenticación)
Route::get('/mis-reservas', [PageController::class, 'misReservas'])
    ->middleware('auth')
    ->name('reservas.mis-reservas');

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