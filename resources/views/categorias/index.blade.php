@extends('layout')

@section('content')

<h2>📂 Categorías</h2>

<a href="{{ route('categorias.create') }}" class="btn btn-success mb-3">Nueva Categoría</a>

<table class="table table-bordered">
<tr>
    <th>Nombre</th>
    <th>Descripción</th>
    <th>Acciones</th>
</tr>

@foreach($categorias as $cat)
<tr>
    <td>{{ $cat->nombre }}</td>
    <td>{{ $cat->descripcion }}</td>
    <td>
        <a href="{{ route('categorias.edit', $cat->id) }}" class="btn btn-warning btn-sm">Editar</a>

        <form action="{{ route('categorias.destroy', $cat->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Eliminar</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection