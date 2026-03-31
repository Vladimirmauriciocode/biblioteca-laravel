<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // 📊 HISTORIAL DE USUARIO
    public function historial($id)
    {
        // 🔍 Buscar usuario
        $usuario = User::findOrFail($id);

        // 📚 Préstamos del usuario
        $prestamos = $usuario->prestamos()->with('libro')->get();

        // 📌 Reservas del usuario
        $reservas = $usuario->reservas()->with('libro')->get();

        return view('usuarios.historial', compact('usuario','prestamos','reservas'));
    }
}
