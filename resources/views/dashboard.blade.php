@extends('layout')

@section('content')

<h2 class="mb-4">📊 Dashboard</h2>

<div class="row">

    {{-- 📚 TOTAL LIBROS --}}
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3 shadow">
            <div class="card-body">
                <h5>Total Libros</h5>
                <h2>{{ $totalLibros }}</h2>
            </div>
        </div>
    </div>

    {{-- 📖 PRÉSTAMOS --}}
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3 shadow">
            <div class="card-body">
                <h5>Préstamos Activos</h5>
                <h2>{{ $prestamosActivos }}</h2>
            </div>
        </div>
    </div>

    {{-- 👥 USUARIOS --}}
    <div class="col-md-3">
        <div class="card text-white bg-dark mb-3 shadow">
            <div class="card-body">
                <h5>Usuarios</h5>
                <h2>{{ $usuarios }}</h2>
            </div>
        </div>
    </div>

    {{-- 📌 RESERVAS --}}
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3 shadow">
            <div class="card-body">
                <h5>Reservas Activas</h5>
                <h2>{{ $reservas }}</h2>
            </div>
        </div>
    </div>

</div>

<div class="row">

    {{-- ⚠️ LIBROS SIN STOCK --}}
    <div class="col-md-4">
        <div class="card text-white bg-danger mb-3 shadow">
            <div class="card-body">
                <h5>Libros sin Stock</h5>
                <h2>{{ $sinStock }}</h2>
            </div>
        </div>
    </div>

</div> 

@if($sinStock > 0)
    <div class="alert alert-danger">
        ⚠️ Hay libros sin stock disponibles
    </div>
@endif

@if($reservas > 0)
    <div class="alert alert-warning">
        📌 Hay usuarios esperando libros (reservas activas)
    </div>
@endif

@if($sinStock > 0)
    <div class="alert alert-danger">
        ⚠️ Existen libros sin stock disponibles
    </div>
@endif

@endsection