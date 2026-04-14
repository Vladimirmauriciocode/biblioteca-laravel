<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = 'libros';

    // Campos que se pueden guardar desde formularios
    protected $fillable = [
    'titulo',
    'editorial',
    'anio_publicacion',
    'stock',
    'categoria_id',
    'autor_id'
];

public function autor()
{
    return $this->belongsTo(Autor::class);
}
    // RELACIÓN: un libro pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // RELACIÓN: un libro tiene muchos préstamos
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    } 

    public function reservas()
    {
    return $this->hasMany(\App\Models\Reserva::class);
    }
}