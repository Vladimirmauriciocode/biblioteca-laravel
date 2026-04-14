@extends('layout')

@section('content')

<h2>Mis Préstamos</h2>

<table class="table table-bordered mt-3">
<tr>
    <th>Libro</th>
    <th>Fecha préstamo</th>
    <th>Fecha devolución</th>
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

@endsection