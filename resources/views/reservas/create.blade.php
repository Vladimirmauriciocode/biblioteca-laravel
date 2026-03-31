@extends('layout')

@section('content')

<h2>Nueva Reserva</h2>

<form action="{{ route('reservas.store') }}" method="POST">
    @csrf

    <select name="libro_id" class="form-control mb-3">
        @foreach($libros as $l)
            <option value="{{ $l->id }}">
                {{ $l->titulo }} (Stock: {{ $l->stock }})
            </option>
        @endforeach
    </select>

    <button class="btn btn-success">Reservar</button>
</form>

@endsection