<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;
use App\Models\Categoria;

class LibroController extends Controller
{
    // LISTAR LIBROS
    public function index(Request $request)
{
    $buscar = $request->buscar;

    $libros = Libro::with('categoria')
        ->where('titulo', 'like', "%$buscar%")
        ->paginate(10);

    return view('libros.index', compact('libros','buscar'));
}

    // FORMULARIO CREAR
    public function create()
    {
        $categorias = Categoria::all();

        return view('libros.create', compact('categorias'));
    }

    public function store(Request $request)
{
    // Validación robusta
    $request->validate([
        'titulo' => 'required|string|max:255',
        'autor' => 'required|string|max:255',
        'editorial' => 'nullable|string|max:255',
        'anio_publicacion' => 'nullable|integer|min:1000|max:' . date('Y'),
        'stock' => 'required|integer|min:0',
        'categoria_id' => 'required|exists:categorias,id'
    ]);

    // Guardar SOLO campos necesarios (seguridad)
    Libro::create([
        'titulo' => $request->titulo,
        'autor' => $request->autor,
        'editorial' => $request->editorial,
        'anio_publicacion' => $request->anio_publicacion,
        'stock' => $request->stock,
        'categoria_id' => $request->categoria_id
    ]);

    return redirect()->route('libros.index')->with('success','Libro creado correctamente');
}

    // FORMULARIO EDITAR
    public function edit($id)
    {
        $libro = Libro::findOrFail($id);
        $categorias = Categoria::all();

        return view('libros.edit', compact('libro','categorias'));
    }

    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        $libro = Libro::findOrFail($id);

        $libro->update($request->all());

        return redirect()->route('libros.index');
    }

    // ELIMINAR
    public function destroy($id)
    {
        Libro::destroy($id);

        return redirect()->route('libros.index');
    }
}