@extends('layout')

@section('content')

<h2>👤 Historial de {{ $usuario->name }}</h2>

<hr>

{{-- 📚 PRÉSTAMOS --}}
<h4>📖 Préstamos</h4>

<table class="table table-bordered">
<tr>
    <th>Libro</th>
    <th>Fecha Préstamo</th>
    <th>Fecha Devolución</th>
    <th>Estado</th>
</tr>

@foreach($prestamos as $p)
<tr>
    <td>{{ $p->libro->titulo }}</td>
    <td>{{ $p->fecha_prestamo }}</td>
    <td>{{ $p->fecha_devolucion ?? '---' }}</td>
    <td>
        @if($p->estado == 'prestado')
            <span class="badge bg-warning">Prestado</span>
        @else
            <span class="badge bg-success">Devuelto</span>
        @endif
    </td>
</tr>
@endforeach

</table>

<hr>

{{-- 📌 RESERVAS --}}
<h4>📌 Reservas</h4>

<table class="table table-bordered">
<tr>
    <th>Libro</th>
    <th>Fecha</th>
    <th>Estado</th>
</tr>

@foreach($reservas as $r)
<tr>
    <td>{{ $r->libro->titulo }}</td>
    <td>{{ $r->fecha_reserva }}</td>
    <td>
        <span class="badge bg-info">Activa</span>
    </td>
</tr>
@endforeach

</table>

@endsection