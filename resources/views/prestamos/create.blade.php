@extends('layout')

@section('content')

<h2>📖 Nuevo Préstamo</h2>

<form action="{{ route('prestamos.store') }}" method="POST">
    @csrf

    <label>Seleccionar Libro</label>

    <select name="libro_id" class="form-control mb-3">
    @foreach($libros as $l)

        @php
            $reservas = $l->reservas->where('estado','activa')->count();
        @endphp

        <option value="{{ $l->id }}"
            {{ ($l->stock <= 0 && $reservas > 0) ? 'disabled' : '' }}>
            
            {{ $l->titulo }}

            | Stock: {{ $l->stock }}

            | Reservas: {{ $reservas }}

            @if($l->stock <= 0)
                (No disponible)
            @endif

        </option>

    @endforeach
</select>
    <button class="btn btn-primary">Registrar Préstamo</button>
</form>

@endsection