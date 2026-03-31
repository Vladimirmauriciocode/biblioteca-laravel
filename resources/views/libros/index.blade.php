@extends('layout')

@section('content')

<h2>📚 Libros</h2>

<a href="{{ route('libros.create') }}" class="btn btn-success mb-3">Nuevo Libro</a>

{{-- BUSCADOR --}}
<form method="GET" class="mb-3 d-flex">
    <input type="text" name="buscar" value="{{ $buscar }}" class="form-control me-2" placeholder="Buscar libro">
    <button class="btn btn-primary">Buscar</button>
</form>

<table class="table table-bordered">
<tr>
    <th>Titulo</th>
    <th>Autor</th>
    <th>Categoria</th>
    <th>Acciones</th>
    <th>Reservas</th>
</tr>

@foreach($libros as $libro)
<tr>
    <td>{{ $libro->titulo }}</td>
    <td>{{ $libro->autor }}</td>
    <td>{{ $libro->categoria->nombre ?? 'Sin categoría' }}</td>

    <td>
        <a href="{{ route('libros.edit', $libro->id) }}" class="btn btn-warning btn-sm">Editar</a>

        <form action="{{ route('libros.destroy', $libro->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Eliminar</button>
        </form>
    </td>  
    <td>
    {{ $libro->reservas->where('estado','activa')->count() }}
</td>
</tr>
@endforeach

</table>

{{-- 📄 PAGINACIÓN --}}
{{ $libros->links() }}

@endsection