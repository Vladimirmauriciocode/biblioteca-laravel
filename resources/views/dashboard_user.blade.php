@extends('layout')

@section('content')

<h2>👤 Mi Panel</h2>

<div class="row">

    <div class="col-md-6">
        <div class="card bg-primary text-white p-3">
            <h5>Mis Préstamos</h5>
            <h2>{{ $misPrestamos }}</h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card bg-warning text-dark p-3">
            <h5>Mis Reservas</h5>
            <h2>{{ $misReservas }}</h2>
        </div>
    </div>

</div>

@endsection