<h1>Editar Libro</h1>

<form action="{{ route('libros.update', $libro->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="titulo" value="{{ $libro->titulo }}"><br>
    <input type="text" name="autor" value="{{ $libro->autor }}"><br>

    <select name="categoria_id">
        @foreach($categorias as $cat)
            <option value="{{ $cat->id }}"
                {{ $libro->categoria_id == $cat->id ? 'selected' : '' }}>
                {{ $cat->nombre }}
            </option>
        @endforeach
    </select><br>

    <input type="number" name="stock" value="{{ $libro->stock }}"><br>

    <button type="submit">Actualizar</button>
</form>