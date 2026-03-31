<!DOCTYPE html>
<html>
<head>
    <title>Biblioteca</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand">📚 Biblioteca</a>

        <div>
            <a href="/dashboard" class="btn btn-light">Dashboard</a>
            <a href="/libros" class="btn btn-light">Libros</a>
            <a href="/prestamos" class="btn btn-light">Préstamos</a>
            <a href="/categorias" class="btn btn-light">Categorías</a> 
            <a href="/reservas" class="btn btn-light">Reservas</a>
        </div>
    </div>
</nav>

<div class="container mt-4"> 

@yield('content')

    {{-- ✅ MENSAJES GENERALES --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if(session('info'))
    <div class="alert alert-warning">
        {{ session('info') }}
    </div>
@endif
</div>

</body>
</html>