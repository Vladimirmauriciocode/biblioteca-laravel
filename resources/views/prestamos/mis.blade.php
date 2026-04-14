@extends('layout')

@section('content')

<h2 class="mb-4">Mis Préstamos</h2>

<div class="card shadow">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Libro</th>
                    <th>Fecha préstamo</th>
                    <th>Fecha devolución</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
                @forelse($prestamos as $p)
                <tr>
                    <td>{{ $p->libro->titulo }}</td>

                    <td>
                        {{ \Carbon\Carbon::parse($p->fecha_prestamo)->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ $p->fecha_devolucion 
                        ? \Carbon\Carbon::parse($p->fecha_devolucion)->format('d/m/Y') 
                        : '---' }}
                    </td>

                    <td>
                        @if($p->estado == 'prestado')
                            <span class="badge bg-warning text-dark">
                                Prestado
                            </span>
                        @else
                            <span class="badge bg-success">
                                Devuelto
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">
                        No tienes préstamos registrados
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>
</div>

@endsection