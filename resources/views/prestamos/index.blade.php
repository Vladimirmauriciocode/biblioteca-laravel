@extends('layout')

@section('content')

<h2 class="mb-4">Gestión de Préstamos</h2> 

<a href="{{ route('prestamos.pdf') }}" class="btn btn-danger mb-3">
    Descargar PDF
</a>

@if(auth()->user()->role == 'admin')
<a href="{{ route('prestamos.create') }}" class="btn btn-primary mb-3">
    Nuevo Préstamo
</a>
@endif

<table class="table table-striped table-hover shadow">
    <thead class="table-dark">
        <tr>
            <th>Usuario</th>
            <th>Libro</th>
            <th>Fecha Préstamo</th>
            <th>Fecha Devolución</th> 
            <th>Usuario</th>
            <th>Historial</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($prestamos as $p)
        <tr>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->libro->titulo }}</td>
            <td>{{ \Carbon\Carbon::parse($p->fecha_prestamo)->format('d/m/Y') }}</td>
            <td>
                {{ $p->fecha_devolucion 
                 ? \Carbon\Carbon::parse($p->fecha_devolucion)->format('d/m/Y') 
                : '---' }}
            </td>

            {{--  ESTADO CON COLOR --}}
            <td>
                @if($p->estado == 'prestado')
                    <span class="badge bg-warning text-dark">Prestado</span>
                @else
                    <span class="badge bg-success">Devuelto</span>
                @endif
            </td>

            <td>

                {{-- BOTÓN DEVOLVER --}}
                @if($p->estado == 'prestado')
                <form action="{{ route('prestamos.update',$p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <button class="btn btn-success btn-sm">
                        ✔ Devolver
                    </button>
                </form>
                @endif

                {{-- ELIMINAR --}}
                <form action="{{ route('prestamos.destroy',$p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">
                        🗑 Eliminar
                    </button>
                </form>

            </td> 
            <td>{{ $p->user->name }}</td>

            <td>
            <a href="{{ route('usuarios.historial', $p->user->id) }}" class="btn btn-info btn-sm">
            Ver Historial
            </a>
        </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection