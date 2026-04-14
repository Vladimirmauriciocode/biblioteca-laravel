<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Prestamo;
use App\Models\Libro;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class PrestamoController extends Controller
{ 
    public function misPrestamos()
{
    $prestamos = Prestamo::with('libro')
        ->where('user_id', auth()->id())
        ->get();

    return view('prestamos.mis', compact('prestamos'));
}
    // LISTAR PRÉSTAMOS
    public function index()
{
    if (auth()->user()->role == 'admin') {
        $prestamos = Prestamo::with(['user','libro'])->get();
    } else {
        $prestamos = Prestamo::with(['libro'])
            ->where('user_id', auth()->id())
            ->get();
    }

    return view('prestamos.index', compact('prestamos'));
}

    //  FORMULARIO CREAR
    public function create()
    {
        $usuarios = User::all();
        $libros = Libro::all();

        return view('prestamos.create', compact('usuarios','libros'));
    }

    

    public function store(Request $request)
{
    $request->validate([
        'libro_id' => 'required|exists:libros,id'
    ]);

    $libro = Libro::findOrFail($request->libro_id);

    // VERIFICAR RESERVAS ACTIVAS
    $reserva = \App\Models\Reserva::where('libro_id', $libro->id)
        ->where('estado', 'activa')
        ->orderBy('fecha_reserva', 'asc') // el más antiguo primero
        ->first();

    // SI EXISTE RESERVA Y NO ES DEL USUARIO ACTUAL → BLOQUEAR
    if ($reserva && $reserva->user_id != Auth::id()) {
        return back()->with('error', 'Este libro está reservado por otro usuario');
    }

    // VALIDAR STOCK
    if ($libro->stock <= 0) {
        return back()->with('error', 'No hay stock disponible');
    }

    // CREAR PRÉSTAMO
    Prestamo::create([
        'user_id' => Auth::id(),
        'libro_id' => $libro->id,
        'fecha_prestamo' => now(),
        'estado' => 'prestado'
    ]);

    // REDUCIR STOCK
    $libro->decrement('stock');

    //  SI HABÍA RESERVA DEL USUARIO → ELIMINARLA
    if ($reserva && $reserva->user_id == Auth::id()) {
        $reserva->delete();
    }

    return redirect()->route('prestamos.index')
        ->with('success', 'Préstamo realizado correctamente');
}


    // ✏️ EDITAR (opcional)
    public function edit($id)
    {
        $prestamo = Prestamo::findOrFail($id);
        $usuarios = User::all();
        $libros = Libro::all();

        return view('prestamos.edit', compact('prestamo','usuarios','libros'));
    }

    public function update(Request $request, $id)
{
    $prestamo = Prestamo::findOrFail($id);

    if ($prestamo->estado === 'devuelto') {
        return back()->with('error','Ya fue devuelto');
    }

    $prestamo->update([
        'fecha_devolucion' => now(),
        'estado' => 'devuelto'
    ]);

    // AUMENTAR STOCK
    $prestamo->libro->increment('stock');

    // BUSCAR SI HAY RESERVAS PENDIENTES
    $siguienteReserva = \App\Models\Reserva::where('libro_id', $prestamo->libro_id)
        ->where('estado', 'activa')
        ->orderBy('fecha_reserva', 'asc')
        ->first();

    if ($siguienteReserva) {
        // Aquí luego puedes notificar usuario 
        session()->flash('info', 'Hay una reserva pendiente para este libro');
    }

    return redirect()->route('prestamos.index')
        ->with('success','Libro devuelto correctamente'); 

        // NOTIFICACIÓN SI HAY RESERVA
if ($siguienteReserva) {

    session()->flash(
        'info',
        'El libro ahora está disponible para el usuario: ' . $siguienteReserva->user->name
    );
}
} 


    public function destroy($id)
    {
        Prestamo::destroy($id);

        return redirect()->route('prestamos.index');
    } 

    // GENERAR PDF DE PRÉSTAMOS
public function pdf()
{
    // Traer datos con relaciones
    $prestamos = \App\Models\Prestamo::with(['user','libro'])->get();

    // Cargar vista PDF
    $pdf = Pdf::loadView('prestamos.pdf', compact('prestamos'));

    // Descargar archivo
    return $pdf->download('reporte_prestamos.pdf');
}
}