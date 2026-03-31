@extends('layout')

@section('content')

<h2>📚 Reservas</h2>

<a href="{{ route('reservas.create') }}" class="btn btn-primary mb-3">
    Nueva Reserva
</a>

<table class="table table-bordered">
<tr>
    <th>Usuario</th>
    <th>Libro</th>
    <th>Fecha</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

@foreach($reservas as $r)
<tr>
    <td>{{ $r->user->name }}</td>
    <td>{{ $r->libro->titulo }}</td>
    <td>{{ $r->fecha_reserva }}</td>

    <td>
        <span class="badge bg-info">Activa</span>
    </td>

    <td>
        <form action="{{ route('reservas.destroy',$r->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Cancelar</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection