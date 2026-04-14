@extends('layout')

@section('content')

<h2 class="mb-4">Editar Libro</h2>

<div class="card shadow p-4">

<form action="{{ route('libros.update', $libro->id) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- TÍTULO --}}
    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" value="{{ $libro->titulo }}" class="form-control">
    </div>

    {{-- AUTOR --}}
    <div class="mb-3">
        <label class="form-label">Autor</label>
        <select name="autor_id" class="form-control">

            @foreach($autores as $autor)
                <option value="{{ $autor->id }}"
                    {{ $libro->autor_id == $autor->id ? 'selected' : '' }}>
                    
                    {{ $autor->nombre }}
                </option>
            @endforeach

        </select>
    </div>

    {{-- CATEGORÍA --}}
    <div class="mb-3">
        <label class="form-label">Categoría</label>
        <select name="categoria_id" class="form-control">

            @foreach($categorias as $cat)
                <option value="{{ $cat->id }}"
                    {{ $libro->categoria_id == $cat->id ? 'selected' : '' }}>
                    
                    {{ $cat->nombre }}
                </option>
            @endforeach

        </select>
    </div>

    {{-- EDITORIAL --}}
    <div class="mb-3">
        <label class="form-label">Editorial</label>
        <input type="text" name="editorial" value="{{ $libro->editorial }}" class="form-control">
    </div>

    {{-- AÑO --}}
    <div class="mb-3">
        <label class="form-label">Año</label>
        <input type="number" name="anio_publicacion" value="{{ $libro->anio_publicacion }}" class="form-control">
    </div>

    {{-- STOCK --}}
    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" value="{{ $libro->stock }}" class="form-control">
    </div>

    {{-- BOTÓN --}}
    <button class="btn btn-primary">
        //Actualizar
    </button>

</form>

</div>

@endsection