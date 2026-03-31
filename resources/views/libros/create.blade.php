@extends('layout')

@section('content')

<h2>📚 Nuevo Libro</h2>

<form action="{{ route('libros.store') }}" method="POST">
    @csrf

    <input type="text" name="titulo" class="form-control mb-2" placeholder="Título" required>

    @error('titulo')
    <small class="text-danger">{{ $message }}</small>
    @enderror

    <input type="text" name="autor" class="form-control mb-2" placeholder="Autor">

    <input type="text" name="editorial" class="form-control mb-2" placeholder="Editorial">

    <input type="number" name="anio_publicacion" class="form-control mb-2" placeholder="Año">

    <select name="categoria_id" class="form-control mb-2">
        @foreach($categorias as $cat)
            <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
        @endforeach
    </select>

    <input type="number" name="stock" class="form-control mb-2" placeholder="Stock">

    <button class="btn btn-success">Guardar</button>
</form>

@endsection