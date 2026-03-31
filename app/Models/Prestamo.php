<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $table = 'prestamos';

    protected $fillable = [
        'user_id',
        'libro_id',
        'fecha_prestamo',
        'fecha_devolucion',
        'estado'
    ];

    // RELACIÓN: pertenece a usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // RELACIÓN: pertenece a libro
    public function libro()
    {
        return $this->belongsTo(Libro::class);
    }
}