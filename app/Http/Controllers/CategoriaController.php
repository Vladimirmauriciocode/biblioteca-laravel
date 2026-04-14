<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{ 

    
    //listar categorias
    public function index()
    {   
         // Obtiene todas las categorías (ej: Novela, Terror, Ciencia Ficción)
        // para mostrarlas en una tabla administrativa.
        $categorias = Categoria::all();
        return view('categorias.index', compact('categorias'));
    }

    //formulario de creacion 
    public function create()
    {   
        // Simplemente muestra el formulario para escribir el nombre de una nueva categoría.
        return view('categorias.create');
    }

    public function store(Request $request)
    {   
        // Valida que el nombre de la categoría no esté vacío.
        $request->validate([
            'nombre' => 'required'
        ]);
        // Crea el registro usando "asignación masiva" ($request->all()).    
        Categoria::create($request->all()); 

         // Redirige al listado tras guardar.    
        return redirect()->route('categorias.index');
    }
    
    //formulario de edición 
    public function edit($id)
    {   
        // Busca la categoría por su ID para que el administrador pueda ver el nombre actual y cambiarlo.
        $categoria = Categoria::findOrFail($id);
        return view('categorias.edit', compact('categoria'));
    } 
    
    //Actualizar registro
    public function update(Request $request, $id)
    {   // Busca el registro existente y sobrescribe los datos con los nuevos del formulario.
        $categoria = Categoria::findOrFail($id);
        $categoria->update($request->all());

        return redirect()->route('categorias.index');
    }

    public function destroy($id)
{
    $categoria = Categoria::findOrFail($id);

    // 🔴 1. Obtener libros de esa categoría
    $libros = \App\Models\Libro::where('categoria_id', $id)->get();

    foreach ($libros as $libro) {

        // 🔥 eliminar préstamos
        \App\Models\Prestamo::where('libro_id', $libro->id)->delete();

        // 🔥 eliminar reservas
        \App\Models\Reserva::where('libro_id', $libro->id)->delete();

        // 🔥 eliminar libro
        $libro->delete();
    }

    // 🔥 eliminar categoría
    $categoria->delete();

    return redirect()->route('categorias.index')
        ->with('success', 'Categoría eliminada correctamente');
}
}