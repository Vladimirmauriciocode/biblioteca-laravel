<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PrestamoController; 
use App\Http\Controllers\ReservaController; 
use App\Http\Controllers\UserController;

// REDIRIGE AL LOGIN
Route::get('/', function () {
    return redirect()->route('login');
});


Route::middleware(['auth'])->group(function () {

    // TODOS
    Route::resource('prestamos', PrestamoController::class);
    Route::resource('reservas', ReservaController::class);

    // SOLO ADMIN
    Route::middleware(['admin'])->group(function () {
        Route::resource('libros', LibroController::class);
        Route::resource('categorias', CategoriaController::class);
    });

});


require __DIR__.'/auth.php'; 

Route::get('/dashboard', function () {

    if (auth()->user()->role == 'admin') {

        $totalLibros = \App\Models\Libro::count();
        $prestamosActivos = \App\Models\Prestamo::where('estado','prestado')->count();
        $usuarios = \App\Models\User::count();
        $reservas = \App\Models\Reserva::where('estado','activa')->count();
        $sinStock = \App\Models\Libro::where('stock','<=',0)->count();

        return view('dashboard_admin', compact(
            'totalLibros',
            'prestamosActivos',
            'usuarios',
            'reservas',
            'sinStock'
        ));

    } else {

        $misPrestamos = \App\Models\Prestamo::where('user_id', auth()->id())->count();
        $misReservas = \App\Models\Reserva::where('user_id', auth()->id())->count();

        return view('dashboard_user', compact('misPrestamos','misReservas'));
    }

})->middleware(['auth'])->name('dashboard');
Route::get('/prestamos-pdf', [PrestamoController::class, 'pdf'])
    ->name('prestamos.pdf')
    ->middleware('auth'); 

    Route::get('/usuarios/{id}/historial', [UserController::class, 'historial'])
    ->name('usuarios.historial')
    ->middleware('auth'); 

    Route::get('/mis-prestamos', [PrestamoController::class, 'misPrestamos'])
    ->name('mis.prestamos')
    ->middleware('auth'); 

    Route::get('/catalogo', [LibroController::class, 'catalogo'])
    ->name('catalogo')
    ->middleware('auth');
