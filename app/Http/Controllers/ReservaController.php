<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserva;
use App\Models\Libro;
use Illuminate\Support\Facades\Auth;

class ReservaController extends Controller
{
    // 📋 LISTAR RESERVAS
    public function index()
    {
        $reservas = Reserva::with(['user','libro'])->get();

        return view('reservas.index', compact('reservas'));
    }

    // 📝 FORMULARIO
    public function create()
    {
        $libros = Libro::all();

        return view('reservas.create', compact('libros'));
    }

    // 💾 GUARDAR RESERVA
    public function store(Request $request)
    {
        $request->validate([
            'libro_id' => 'required|exists:libros,id'
        ]);

        // 🚫 EVITAR DUPLICADOS
        $existe = Reserva::where('user_id', Auth::id())
            ->where('libro_id', $request->libro_id)
            ->where('estado', 'activa')
            ->exists();

        if ($existe) {
            return back()->with('error', 'Ya tienes una reserva de este libro');
        }

        Reserva::create([
            'user_id' => Auth::id(),
            'libro_id' => $request->libro_id,
            'fecha_reserva' => now(),
            'estado' => 'activa'
        ]);

        return redirect()->route('reservas.index')
    ->with('success', 'Reserva realizada correctamente. Se te notificará cuando esté disponible.');
    }

    // ❌ CANCELAR RESERVA
    public function destroy($id)
    {
        $reserva = Reserva::findOrFail($id);

        $reserva->delete();

        return back()->with('success','Reserva cancelada');
    }
}
