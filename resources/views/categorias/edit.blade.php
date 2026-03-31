@extends('layout')

@section('content')

<h2>Editar Categoría</h2>

<form action="{{ route('categorias.update', $categoria->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nombre" value="{{ $categoria->nombre }}" class="form-control mb-2">

    <textarea name="descripcion" class="form-control mb-2">{{ $categoria->descripcion }}</textarea>

    <button class="btn btn-primary">Actualizar</button>
</form>

@endsection