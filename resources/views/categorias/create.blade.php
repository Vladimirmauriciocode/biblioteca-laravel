@extends('layout')

@section('content')

<h2>Nueva Categoría</h2>

<form action="{{ route('categorias.store') }}" method="POST">
    @csrf

    <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre">

    <textarea name="descripcion" class="form-control mb-2" placeholder="Descripción"></textarea>

    <button class="btn btn-success">Guardar</button>
</form>

@endsection