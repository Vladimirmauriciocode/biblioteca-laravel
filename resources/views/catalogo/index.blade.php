@extends('layout')

@section('content')

<h2>Catálogo de Libros</h2>

<form method="GET" class="mb-3 d-flex">
    <input type="text" name="buscar" value="{{ $buscar }}" class="form-control me-2" placeholder="Buscar libro o autor">
    <button class="btn btn-primary">Buscar</button>
</form>

<div class="row">

@foreach($libros as $libro)

<div class="col-md-4">
    <div class="card mb-3 shadow">
        <div class="card-body">

            <h5>{{ $libro->titulo }}</h5>

            <p><b>Autor:</b> {{ $libro->autor->nombre ?? 'N/A' }}</p>
            <p><b>Categoría:</b> {{ $libro->categoria->nombre ?? 'N/A' }}</p>
            <p><b>Stock:</b> {{ $libro->stock }}</p>

            @if($libro->stock > 0)
                <span class="badge bg-success">Disponible</span>
            @else
                <span class="badge bg-danger">No disponible</span>
            @endif

        </div>
    </div>
</div>

@endforeach

</div>

@endsection