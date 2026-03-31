<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reservas';

    protected $fillable = [
        'user_id',
        'libro_id',
        'fecha_reserva',
        'estado'
    ];

    // 🔗 Relación con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔗 Relación con libro
    public function libro()
    {
        return $this->belongsTo(Libro::class);
    }
}
