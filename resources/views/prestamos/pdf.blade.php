<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Préstamos</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

<h2>📊 Reporte de Préstamos</h2>

<table>
    <thead>
        <tr>
            <th>Usuario</th>
            <th>Libro</th>
            <th>Fecha Préstamo</th>
            <th>Fecha Devolución</th>
            <th>Estado</th>
        </tr>
    </thead>

    <tbody>
        @foreach($prestamos as $p)
        <tr>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->libro->titulo }}</td>
            <td>{{ $p->fecha_prestamo }}</td>
            <td>{{ $p->fecha_devolucion ?? '---' }}</td>
            <td>{{ $p->estado }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>