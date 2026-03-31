<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PrestamoController; 
use App\Http\Controllers\ReservaController; 
use App\Http\Controllers\UserController;

// 👉 REDIRIGE AL LOGIN
Route::get('/', function () {
    return redirect()->route('login');
});


Route::middleware(['auth'])->group(function () {

    // TODOS PUEDEN VER PRÉSTAMOS
    Route::resource('prestamos', PrestamoController::class);

    // SOLO ADMIN
    Route::middleware(['admin'])->group(function () {
        Route::resource('libros', LibroController::class);
        Route::resource('categorias', CategoriaController::class);
    });

}); 

Route::middleware(['auth'])->group(function () {

    Route::resource('reservas', ReservaController::class);

});

require __DIR__.'/auth.php'; 

Route::get('/dashboard', function () {

    // 📊 TOTAL LIBROS
    $totalLibros = \App\Models\Libro::count();

    // 📊 PRÉSTAMOS ACTIVOS
    $prestamosActivos = \App\Models\Prestamo::where('estado','prestado')->count();

    // 📊 TOTAL USUARIOS
    $usuarios = \App\Models\User::count();

    // 📊 RESERVAS ACTIVAS
    $reservas = \App\Models\Reserva::where('estado','activa')->count();

    // 📊 LIBROS SIN STOCK
    $sinStock = \App\Models\Libro::where('stock','<=',0)->count();

    return view('dashboard', compact(
        'totalLibros',
        'prestamosActivos',
        'usuarios',
        'reservas',
        'sinStock'
    ));

})->middleware(['auth'])->name('dashboard'); 

Route::get('/prestamos-pdf', [PrestamoController::class, 'pdf'])
    ->name('prestamos.pdf')
    ->middleware('auth'); 

    Route::get('/usuarios/{id}/historial', [UserController::class, 'historial'])
    ->name('usuarios.historial')
    ->middleware('auth');
