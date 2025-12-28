<?php

use App\Http\Controllers\Bpt\ProfileController;
use App\Http\Controllers\Bpt\PageController;
use App\Http\Controllers\Tienda\ProductoController;
use App\Http\Controllers\Tienda\CarritoController;
use App\Http\Controllers\Tienda\PedidoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (Cualquiera puede verlas)
|--------------------------------------------------------------------------
*/

// Portada
Route::get('/', [PageController::class, 'home'])->name('home');

// Servir imágenes desde resources/images o public/images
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

// Complejos
Route::get('/complejos', [PageController::class, 'complejos'])
    ->name('complejos.index');

// Pistas
Route::get('/pistas', [PageController::class, 'pistas'])
    ->name('pistas.index');

// Detalle pista
Route::get('/pistas/{id}', [PageController::class, 'pistaDetalle'])
    ->name('pistas.detalle');

// Página informativa de tienda (landing / info)
Route::get('/tienda', [PageController::class, 'tienda'])
    ->name('tienda.index');

/*
|--------------------------------------------------------------------------
| RESERVAS (requiere autenticación)
|--------------------------------------------------------------------------
*/

// Formulario de reserva
Route::get('/reservar/{pistaId}', [PageController::class, 'reservarFormulario'])
    ->middleware('auth')
    ->name('reservas.formulario');

// Guardar reserva
Route::post('/reservar/{pistaId}', [PageController::class, 'guardarReserva'])
    ->middleware('auth')
    ->name('reservas.guardar');

// Mis reservas
Route::get('/mis-reservas', [PageController::class, 'misReservas'])
    ->middleware('auth')
    ->name('reservas.mis-reservas');

/*
|--------------------------------------------------------------------------
| TIENDA - Productos y Carrito (Público)
|--------------------------------------------------------------------------
*/

Route::prefix('tienda')->group(function () {

    // Listado de productos (público)
    Route::get('/productos', [ProductoController::class, 'index'])
        ->name('tienda.productos');

    // Detalle de producto (público)
    Route::get('/productos/{id}', [ProductoController::class, 'show'])
        ->name('tienda.producto');

    // Carrito (público)
    Route::get('/carrito', [CarritoController::class, 'index'])
        ->name('tienda.carrito');

    Route::get('/carrito/add/{id}', [CarritoController::class, 'add'])
        ->name('tienda.carrito.add');

    Route::delete('/carrito/remove/{id}', [CarritoController::class, 'remove'])
        ->name('tienda.carrito.remove');

    Route::post('/carrito/update/{id}', [CarritoController::class, 'updateQuantity'])
        ->name('tienda.carrito.update');

    Route::get('/carrito/clear', [CarritoController::class, 'clear'])
        ->name('tienda.carrito.clear');
});

/*
|--------------------------------------------------------------------------
| TIENDA - Pedidos (Requiere Login)
|--------------------------------------------------------------------------
*/

Route::prefix('tienda')->middleware('auth')->group(function () {
    // Pedido (requiere login)
    Route::post('/pedido', [PedidoController::class, 'store'])
        ->name('tienda.pedido.store');

    Route::get('/pedidos', [PedidoController::class, 'index'])
        ->name('tienda.pedidos');

});

/*
|--------------------------------------------------------------------------
| RUTAS PRIVADAS (Dashboard / Perfil)
|--------------------------------------------------------------------------
*/

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Perfil (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/medidas', [ProfileController::class, 'updateMedidas'])->name('profile.update-medidas');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| GUÍAS Y RECOMENDACIONES
|--------------------------------------------------------------------------
*/
Route::get('/guias', function () {
    return view('guias.index');
})->name('guias.index');

/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
