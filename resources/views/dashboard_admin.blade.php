@extends('layout')

@section('content')

<h2>Panel Administrador</h2>

<div class="row">

    <div class="col-md-3">
        <div class="card bg-primary text-white p-3">
            <h5>Total Libros</h5>
            <h2>{{ $totalLibros }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white p-3">
            <h5>Préstamos Activos</h5>
            <h2>{{ $prestamosActivos }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-dark p-3">
            <h5>Reservas</h5>
            <h2>{{ $reservas }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-danger text-white p-3">
            <h5>Sin Stock</h5>
            <h2>{{ $sinStock }}</h2>
        </div>
    </div>

</div>

@endsection