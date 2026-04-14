<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;
use App\Models\Categoria;

class LibroController extends Controller
{ 
    // LISTAR LIBROS (Panel Administrativo)
    public function index(Request $request)
{ 
    // Captura lo que el usuario escribe en el buscador del panel
    $buscar = $request->buscar; 

        //Busca libros cuyo título coincida con la búsqueda. 
        // 'with' carga la categoría para evitar hacer muchas consultas a la DB (Eager Loading).
        // 'paginate(10)' divide los resultados en grupos de 10 para no saturar la vista.
    
    $libros = Libro::with('categoria')
        ->where('titulo', 'like', "%$buscar%")
        ->paginate(10); 

        // Envía los datos a la vista del administrador
    return view('libros.index', compact('libros','buscar'));
}

    // FORMULARIO CREAR
    public function create()
{    
    // Obtiene todas las categorías y autores de la base de datos
        // para que aparezcan en los menús desplegables (selects) del formulario.
    $categorias = Categoria::all();
    $autores = \App\Models\Autor::all();

    return view('libros.create', compact('categorias','autores'));
} 
    //Guarda en la BD
    public function store(Request $request)
{   
    // Validaciones: se asegura de que los campos obligatorios no lleguen vacíos
        // y que el stock sea un número entero.
    $request->validate([
        'titulo' => 'required',
        'autor_id' => 'required',
        'categoria_id' => 'required',
        'stock' => 'required|integer'
    ]); 

    // Crea el registro en la tabla 'libros' con la información enviada desde el formulario.
    Libro::create([
        'titulo' => $request->titulo,
        'autor_id' => $request->autor_id,
        'editorial' => $request->editorial,
        'anio_publicacion' => $request->anio_publicacion,
        'stock' => $request->stock,
        'categoria_id' => $request->categoria_id
    ]); 

    // Al terminar, devuelve al usuario al listado principal.
    return redirect()->route('libros.index');
}

    // FORMULARIO EDITAR
    public function edit($id)
{ 
    // Busca el libro por su ID. Si no existe, lanza un error 404 (Not Found).
    $libro = Libro::findOrFail($id);
    $categorias = Categoria::all();
    $autores = \App\Models\Autor::all();

    return view('libros.edit', compact('libro','categorias','autores'));
}
    // ACTUALIZAR
    public function update(Request $request, $id)
    {   
        // Busca el libro y actualiza todos sus campos con la nueva información del formulario.
        $libro = Libro::findOrFail($id);

        $libro->update($request->all());

        return redirect()->route('libros.index');
    }

    // ELIMINAR
    public function destroy($id)
{
    $libro = Libro::findOrFail($id);

    // 🔥 eliminar préstamos relacionados
    \App\Models\Prestamo::where('libro_id', $id)->delete();

    // 🔥 eliminar reservas relacionadas
    \App\Models\Reserva::where('libro_id', $id)->delete();

    // ahora sí elimina el libro
    $libro->delete();

    return redirect()->route('libros.index')
        ->with('success', 'Libro eliminado correctamente');
}

    //catalogo vista publica para lector 
    public function catalogo(Request $request)
{
    $buscar = $request->buscar; 
    // Lógica de búsqueda más flexible:

    $libros = Libro::with(['autor','categoria'])
        ->where('titulo', 'like', "%$buscar%") //busca por titulo
        ->orWhereHas('autor', function ($q) use ($buscar) { 
            // ...O también busca si el nombre del autor coincide con la búsqueda.
            $q->where('nombre', 'like', "%$buscar%");
        })
        ->get(); // Trae todos los resultados sin paginar.

    return view('catalogo.index', compact('libros','buscar'));
} 
}